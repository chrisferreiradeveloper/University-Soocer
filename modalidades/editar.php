<?php

require_once __DIR__ . '/../includes/funcoes.php';

$pdo = conectar();
$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id <= 0) {
    flash('erro', 'Modalidade inválida.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT id, nome, descricao, vagas FROM modalidades WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$d = $st->fetch();
if (!$d) {
    flash('erro', 'Modalidade não encontrada.');
    redirecionar('index.php');
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$erros, $d] = validarModalidade($pdo, $_POST, $id);
    if (!$erros) {
        try {
            $st = $pdo->prepare('UPDATE modalidades SET nome = :nome, descricao = :descricao, vagas = :vagas WHERE id = :id');
            $st->bindValue(':nome', $d['nome']);
            $st->bindValue(':descricao', $d['descricao']);
            $st->bindValue(':vagas', (int) $d['vagas'], PDO::PARAM_INT);
            $st->bindValue(':id', $id, PDO::PARAM_INT);
            $st->execute();
            flash('sucesso', 'Modalidade atualizada com sucesso!');
            redirecionar('index.php');
        } catch (PDOException $ex) {
            $erros[] = 'Não foi possível atualizar a modalidade. Verifique se o nome já está em uso.';
        }
    }
}

$base = '../';
$pagina = 'modalidades';
$titulo = 'Editar modalidade';
$textoBotao = 'Salvar alterações';
require __DIR__ . '/../includes/header.php';
?>
<div class="barra-titulo"><h1>Editar modalidade #<?= e($id) ?></h1></div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
