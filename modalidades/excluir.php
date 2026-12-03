<?php

require_once __DIR__ . '/../includes/funcoes.php';

$pdo = conectar();
$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id <= 0) {
    $id = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
if ($id <= 0) {
    flash('erro', 'Modalidade inválida.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT id, nome FROM modalidades WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$modalidade = $st->fetch();
if (!$modalidade) {
    flash('erro', 'Modalidade não encontrada.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT COUNT(*) FROM jogadores WHERE modalidade_id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$vinculados = (int) $st->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($vinculados > 0) {
        flash('erro', "Não é possível excluir {$modalidade['nome']}: existem $vinculados jogador(es) vinculados a ela.");
        redirecionar('index.php');
    }
    try {
        $st = $pdo->prepare('DELETE FROM modalidades WHERE id = :id');
        $st->bindValue(':id', $id, PDO::PARAM_INT);
        $st->execute();
        flash('sucesso', 'Modalidade excluída com sucesso.');
    } catch (PDOException $ex) {
        flash('erro', 'Não foi possível excluir a modalidade porque ela está em uso.');
    }
    redirecionar('index.php');
}

$base = '../';
$pagina = 'modalidades';
$titulo = 'Excluir modalidade';
require __DIR__ . '/../includes/header.php';
?>
<div class="card confirmacao">
    <h2>Confirmar exclusão</h2>
    <?php if ($vinculados > 0): ?>
        <p>A modalidade <strong><?= e($modalidade['nome']) ?></strong> possui <?= e($vinculados) ?> jogador(es) vinculados e não pode ser excluída.</p>
        <a class="botao botao-sec" href="index.php">Voltar</a>
    <?php else: ?>
        <p>Tem certeza que deseja excluir a modalidade <strong><?= e($modalidade['nome']) ?></strong>? Esta ação não pode ser desfeita.</p>
        <form method="post" action="">
            <input type="hidden" name="id" value="<?= e($modalidade['id']) ?>">
            <div class="acoes" style="justify-content:center">
                <button class="botao botao-perigo" type="submit">Sim, excluir</button>
                <a class="botao botao-sec" href="index.php">Cancelar</a>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
