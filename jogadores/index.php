<?php

require_once __DIR__ . '/../includes/funcoes.php';

$pdo = conectar();

$busca = trim($_GET['busca'] ?? '');
$paisFiltro = (int) filter_input(INPUT_GET, 'pais', FILTER_VALIDATE_INT);
$modFiltro = (int) filter_input(INPUT_GET, 'modalidade', FILTER_VALIDATE_INT);
$statusFiltro = $_GET['status'] ?? '';
$ordem = $_GET['ordem'] ?? 'recente';

$ordenacoes = [
    'recente' => 'j.criado_em DESC, j.id DESC',
    'antigo' => 'j.criado_em ASC, j.id ASC',
    'nome_asc' => 'j.nome ASC',
    'nome_desc' => 'j.nome DESC',
    'nivel_desc' => 'j.nivel DESC, j.nome ASC',
];
if (!isset($ordenacoes[$ordem])) {
    $ordem = 'recente';
}

$condicoes = [];
$params = [];
if ($busca !== '') {
    $condicoes[] = '(LOWER(j.nome) LIKE LOWER(:busca_nome) OR LOWER(j.email) LIKE LOWER(:busca_email))';
    $params[':busca_nome'] = '%' . $busca . '%';
    $params[':busca_email'] = '%' . $busca . '%';
}
if ($paisFiltro > 0) {
    $condicoes[] = 'j.pais_id = :pais';
    $params[':pais'] = $paisFiltro;
}
if ($modFiltro > 0) {
    $condicoes[] = 'j.modalidade_id = :modalidade';
    $params[':modalidade'] = $modFiltro;
}
if (array_key_exists($statusFiltro, STATUS_JOGADOR)) {
    $condicoes[] = 'j.status = :status';
    $params[':status'] = $statusFiltro;
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM jogadores j $where");
vincular($st, $params);
$st->execute();
$total = (int) $st->fetchColumn();

$porPagina = 8;
$totalPaginas = max(1, (int) ceil($total / $porPagina));
$paginaAtual = min(max(1, (int) filter_input(INPUT_GET, 'p', FILTER_VALIDATE_INT)), $totalPaginas);
$offset = ($paginaAtual - 1) * $porPagina;

$sql = "SELECT j.id, j.nome, j.email, j.idade, j.nivel, j.status, p.nome AS pais, m.nome AS modalidade
        FROM jogadores j
        INNER JOIN paises p ON p.id = j.pais_id
        INNER JOIN modalidades m ON m.id = j.modalidade_id
        $where
        ORDER BY {$ordenacoes[$ordem]}
        LIMIT :limite OFFSET :offset";
$st = $pdo->prepare($sql);
vincular($st, $params);
$st->bindValue(':limite', $porPagina, PDO::PARAM_INT);
$st->bindValue(':offset', $offset, PDO::PARAM_INT);
$st->execute();
$jogadores = $st->fetchAll();

$paises = $pdo->query('SELECT id, nome FROM paises ORDER BY nome')->fetchAll();
$modalidades = $pdo->query('SELECT id, nome FROM modalidades ORDER BY nome')->fetchAll();

$base = '../';
$pagina = 'jogadores';
$titulo = 'Jogadores';
require __DIR__ . '/../includes/header.php';
?>
<div class="barra-titulo">
    <h1>Jogadores</h1>
    <a class="botao" href="criar.php">+ Novo jogador</a>
</div>

<form class="filtros" method="get" action="">
    <div>
        <label for="busca">Buscar por nome ou e-mail</label>
        <input type="text" id="busca" name="busca" value="<?= e($busca) ?>" placeholder="ex.: luc">
    </div>
    <div>
        <label for="pais">País</label>
        <select id="pais" name="pais">
            <option value="0">Todos</option>
            <?php foreach ($paises as $p): ?>
                <option value="<?= e($p['id']) ?>" <?= $paisFiltro === (int) $p['id'] ? 'selected' : '' ?>><?= e($p['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="modalidade">Modalidade</label>
        <select id="modalidade" name="modalidade">
            <option value="0">Todas</option>
            <?php foreach ($modalidades as $m): ?>
                <option value="<?= e($m['id']) ?>" <?= $modFiltro === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Todos</option>
            <?php foreach (STATUS_JOGADOR as $valor => $rotulo): ?>
                <option value="<?= e($valor) ?>" <?= $statusFiltro === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="ordem">Ordenar por</label>
        <select id="ordem" name="ordem">
            <option value="recente" <?= $ordem === 'recente' ? 'selected' : '' ?>>Mais recente</option>
            <option value="antigo" <?= $ordem === 'antigo' ? 'selected' : '' ?>>Mais antigo</option>
            <option value="nome_asc" <?= $ordem === 'nome_asc' ? 'selected' : '' ?>>Nome A-Z</option>
            <option value="nome_desc" <?= $ordem === 'nome_desc' ? 'selected' : '' ?>>Nome Z-A</option>
            <option value="nivel_desc" <?= $ordem === 'nivel_desc' ? 'selected' : '' ?>>Maior nível</option>
        </select>
    </div>
    <div>
        <button class="botao" type="submit">Filtrar</button>
        <a class="botao botao-sec" href="index.php">Limpar</a>
    </div>
</form>

<p class="resumo"><?= e($total) ?> jogador(es) encontrado(s) &middot; página <?= e($paginaAtual) ?> de <?= e($totalPaginas) ?></p>

<?php if (!$jogadores): ?>
    <div class="card vazio">Nenhum jogador encontrado com esses critérios.</div>
<?php else: ?>
    <div class="tabela-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Nome</th><th>E-mail</th><th>País</th><th>Modalidade</th><th>Idade</th><th>Nível</th><th>Status</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jogadores as $j): ?>
                    <tr>
                        <td><?= e($j['id']) ?></td>
                        <td><?= e($j['nome']) ?></td>
                        <td><?= e($j['email']) ?></td>
                        <td><?= e($j['pais']) ?></td>
                        <td><?= e($j['modalidade']) ?></td>
                        <td><?= e($j['idade']) ?></td>
                        <td><?= e($j['nivel']) ?></td>
                        <td><span class="selo selo-<?= e($j['status']) ?>"><?= e(STATUS_JOGADOR[$j['status']] ?? $j['status']) ?></span></td>
                        <td class="acoes-td">
                            <a class="botao botao-sec botao-peq" href="editar.php?id=<?= e($j['id']) ?>">Editar</a>
                            <a class="botao botao-perigo botao-peq" href="excluir.php?id=<?= e($j['id']) ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= renderizarPaginacao($paginaAtual, $totalPaginas) ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
