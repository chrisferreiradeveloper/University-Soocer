<?php

require_once __DIR__ . '/../includes/funcoes.php';

$pdo = conectar();
$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id <= 0) {
    $id = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
if ($id <= 0) {
    flash('erro', 'Jogador inválido.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT id, nome, email FROM jogadores WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$jogador = $st->fetch();
if (!$jogador) {
    flash('erro', 'Jogador não encontrado.');
    redirecionar('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('DELETE FROM jogadores WHERE id = :id');
    $st->bindValue(':id', $id, PDO::PARAM_INT);
    $st->execute();
    flash('sucesso', 'Jogador excluído com sucesso.');
    redirecionar('index.php');
}

$base = '../';
$pagina = 'jogadores';
$titulo = 'Excluir jogador';
require __DIR__ . '/../includes/header.php';
?>
<div class="card confirmacao">
    <h2>Confirmar exclusão</h2>
    <p>Tem certeza que deseja excluir o jogador <strong><?= e($jogador['nome']) ?></strong> (<?= e($jogador['email']) ?>)? Esta ação não pode ser desfeita.</p>
    <form method="post" action="">
        <input type="hidden" name="id" value="<?= e($jogador['id']) ?>">
        <div class="acoes" style="justify-content:center">
            <button class="botao botao-perigo" type="submit">Sim, excluir</button>
            <a class="botao botao-sec" href="index.php">Cancelar</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
