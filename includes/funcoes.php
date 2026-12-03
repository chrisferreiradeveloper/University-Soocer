<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

const STATUS_JOGADOR = [
    'em_teste' => 'Em teste',
    'ativo' => 'Ativo',
    'desligado' => 'Desligado',
];

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function redirecionar(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function pegarFlash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function urlComParametros(array $extra): string
{
    return '?' . http_build_query(array_merge($_GET, $extra));
}

function renderizarPaginacao(int $atual, int $total): string
{
    if ($total <= 1) {
        return '';
    }
    $html = '<nav class="paginacao">';
    if ($atual > 1) {
        $html .= '<a href="' . e(urlComParametros(['p' => $atual - 1])) . '">&laquo; Anterior</a>';
    }
    for ($i = 1; $i <= $total; $i++) {
        $classe = $i === $atual ? ' class="atual"' : '';
        $html .= '<a' . $classe . ' href="' . e(urlComParametros(['p' => $i])) . '">' . $i . '</a>';
    }
    if ($atual < $total) {
        $html .= '<a href="' . e(urlComParametros(['p' => $atual + 1])) . '">Próxima &raquo;</a>';
    }
    return $html . '</nav>';
}

function vincular(PDOStatement $st, array $params): void
{
    foreach ($params as $nome => $valor) {
        $st->bindValue($nome, $valor, is_int($valor) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
}

function validarJogador(PDO $pdo, array $in, int $idAtual): array
{
    $d = [
        'nome' => trim($in['nome'] ?? ''),
        'email' => trim($in['email'] ?? ''),
        'idade' => trim($in['idade'] ?? ''),
        'nivel' => trim($in['nivel'] ?? ''),
        'status' => trim($in['status'] ?? ''),
        'pais_id' => trim($in['pais_id'] ?? ''),
        'modalidade_id' => trim($in['modalidade_id'] ?? ''),
    ];
    $erros = [];

    $tamanho = mb_strlen($d['nome']);
    if ($tamanho < 3 || $tamanho > 100) {
        $erros[] = 'O nome deve ter entre 3 e 100 caracteres.';
    }

    if ($d['email'] === '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM jogadores WHERE LOWER(email) = LOWER(:email) AND id <> :id');
        vincular($st, [':email' => $d['email'], ':id' => $idAtual]);
        $st->execute();
        if ((int) $st->fetchColumn() > 0) {
            $erros[] = 'Já existe um jogador cadastrado com este e-mail.';
        }
    }

    $idade = filter_var($d['idade'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 40]]);
    if ($idade === false) {
        $erros[] = 'A idade deve ser um número inteiro entre 16 e 40 anos.';
    }

    $nivel = filter_var($d['nivel'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
    if ($nivel === false) {
        $erros[] = 'O nível deve ser um número inteiro entre 1 e 100.';
    }

    if (!array_key_exists($d['status'], STATUS_JOGADOR)) {
        $erros[] = 'Selecione um status válido.';
    }

    if ($d['status'] === 'em_teste' && $nivel !== false && $nivel > 70) {
        $erros[] = 'Jogadores em teste não podem ter nível acima de 70. Promova o jogador para ativo.';
    }

    $paisId = filter_var($d['pais_id'], FILTER_VALIDATE_INT);
    $paisOk = false;
    if ($paisId !== false) {
        $st = $pdo->prepare('SELECT COUNT(*) FROM paises WHERE id = :id');
        vincular($st, [':id' => $paisId]);
        $st->execute();
        $paisOk = (int) $st->fetchColumn() > 0;
    }
    if (!$paisOk) {
        $erros[] = 'Selecione um país válido.';
    }

    $modId = filter_var($d['modalidade_id'], FILTER_VALIDATE_INT);
    $modalidade = false;
    if ($modId !== false) {
        $st = $pdo->prepare('SELECT id, nome, vagas FROM modalidades WHERE id = :id');
        vincular($st, [':id' => $modId]);
        $st->execute();
        $modalidade = $st->fetch();
    }
    if (!$modalidade) {
        $erros[] = 'Selecione uma modalidade válida.';
    } elseif ($d['status'] !== 'desligado') {
        $st = $pdo->prepare("SELECT COUNT(*) FROM jogadores WHERE modalidade_id = :m AND status <> 'desligado' AND id <> :id");
        vincular($st, [':m' => (int) $modalidade['id'], ':id' => $idAtual]);
        $st->execute();
        if ((int) $st->fetchColumn() >= (int) $modalidade['vagas']) {
            $erros[] = 'A modalidade ' . $modalidade['nome'] . ' não possui vagas disponíveis.';
        }
    }

    return [$erros, $d];
}

function validarModalidade(PDO $pdo, array $in, int $idAtual): array
{
    $d = [
        'nome' => trim($in['nome'] ?? ''),
        'descricao' => trim($in['descricao'] ?? ''),
        'vagas' => trim($in['vagas'] ?? ''),
    ];
    $erros = [];

    $tamanho = mb_strlen($d['nome']);
    if ($tamanho < 3 || $tamanho > 60) {
        $erros[] = 'O nome deve ter entre 3 e 60 caracteres.';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM modalidades WHERE LOWER(nome) = LOWER(:nome) AND id <> :id');
        vincular($st, [':nome' => $d['nome'], ':id' => $idAtual]);
        $st->execute();
        if ((int) $st->fetchColumn() > 0) {
            $erros[] = 'Já existe uma modalidade com este nome.';
        }
    }

    if (mb_strlen($d['descricao']) > 255) {
        $erros[] = 'A descrição deve ter no máximo 255 caracteres.';
    }

    $vagas = filter_var($d['vagas'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 500]]);
    if ($vagas === false) {
        $erros[] = 'As vagas devem ser um número inteiro entre 1 e 500.';
    } elseif ($idAtual > 0) {
        $st = $pdo->prepare("SELECT COUNT(*) FROM jogadores WHERE modalidade_id = :id AND status <> 'desligado'");
        vincular($st, [':id' => $idAtual]);
        $st->execute();
        $ocupadas = (int) $st->fetchColumn();
        if ($vagas < $ocupadas) {
            $erros[] = "Existem $ocupadas jogadores ocupando vagas. O total de vagas não pode ser menor que isso.";
        }
    }

    return [$erros, $d];
}
