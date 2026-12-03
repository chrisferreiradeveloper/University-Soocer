<?php

require_once __DIR__ . '/../includes/funcoes.php';

$pdo = conectar();
$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id <= 0) {
    flash('erro', 'Jogador inválido.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT id, nome, email, idade, nivel, status, pais_id, modalidade_id FROM jogadores WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$d = $st->fetch();
if (!$d) {
    flash('erro', 'Jogador não encontrado.');
    redirecionar('index.php');
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$erros, $d] = validarJogador($pdo, $_POST, $id);
    if (!$erros) {
        try {
            $st = $pdo->prepare('UPDATE jogadores SET nome = :nome, email = :email, idade = :idade, nivel = :nivel, status = :status, pais_id = :pais, modalidade_id = :modalidade WHERE id = :id');
            $st->bindValue(':nome', $d['nome']);
            $st->bindValue(':email', $d['email']);
            $st->bindValue(':idade', (int) $d['idade'], PDO::PARAM_INT);
            $st->bindValue(':nivel', (int) $d['nivel'], PDO::PARAM_INT);
            $st->bindValue(':status', $d['status']);
            $st->bindValue(':pais', (int) $d['pais_id'], PDO::PARAM_INT);
            $st->bindValue(':modalidade', (int) $d['modalidade_id'], PDO::PARAM_INT);
            $st->bindValue(':id', $id, PDO::PARAM_INT);
            $st->execute();
            flash('sucesso', 'Jogador atualizado com sucesso!');
            redirecionar('index.php');
        } catch (PDOException $ex) {
            $erros[] = 'Não foi possível atualizar o jogador. Verifique se o e-mail já está em uso.';
        }
    }
}

$paises = $pdo->query('SELECT id, nome FROM paises ORDER BY nome')->fetchAll();
$modalidades = $pdo->query('SELECT id, nome FROM modalidades ORDER BY nome')->fetchAll();

$base = '../';
$pagina = 'jogadores';
$titulo = 'Editar jogador';
$textoBotao = 'Salvar alterações';
require __DIR__ . '/../includes/header.php';
?>
<div class="barra-titulo"><h1>Editar jogador #<?= e($id) ?></h1></div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
