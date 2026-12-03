<?php

require_once __DIR__ . '/../includes/funcoes.php';

$pdo = conectar();
$d = ['nome' => '', 'email' => '', 'idade' => '', 'nivel' => '', 'status' => 'em_teste', 'pais_id' => '', 'modalidade_id' => ''];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$erros, $d] = validarJogador($pdo, $_POST, 0);
    if (!$erros) {
        try {
            $st = $pdo->prepare('INSERT INTO jogadores (nome, email, idade, nivel, status, pais_id, modalidade_id) VALUES (:nome, :email, :idade, :nivel, :status, :pais, :modalidade)');
            $st->bindValue(':nome', $d['nome']);
            $st->bindValue(':email', $d['email']);
            $st->bindValue(':idade', (int) $d['idade'], PDO::PARAM_INT);
            $st->bindValue(':nivel', (int) $d['nivel'], PDO::PARAM_INT);
            $st->bindValue(':status', $d['status']);
            $st->bindValue(':pais', (int) $d['pais_id'], PDO::PARAM_INT);
            $st->bindValue(':modalidade', (int) $d['modalidade_id'], PDO::PARAM_INT);
            $st->execute();
            flash('sucesso', 'Jogador recrutado com sucesso!');
            redirecionar('index.php');
        } catch (PDOException $ex) {
            $erros[] = 'Não foi possível salvar o jogador. Verifique se o e-mail já está em uso.';
        }
    }
}

$paises = $pdo->query('SELECT id, nome FROM paises ORDER BY nome')->fetchAll();
$modalidades = $pdo->query('SELECT id, nome FROM modalidades ORDER BY nome')->fetchAll();

$base = '../';
$pagina = 'jogadores';
$titulo = 'Novo jogador';
$textoBotao = 'Cadastrar jogador';
require __DIR__ . '/../includes/header.php';
?>
<div class="barra-titulo"><h1>Novo jogador</h1></div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
