<?php if ($erros): ?>
    <div class="alerta alerta-erro">
        <strong>Corrija os problemas abaixo:</strong>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= e($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<form class="formulario" method="post" action="" novalidate>
    <div class="campo">
        <label for="nome">Nome da modalidade</label>
        <input type="text" id="nome" name="nome" value="<?= e($d['nome']) ?>" maxlength="60">
    </div>
    <div class="campo">
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="3" maxlength="255"><?= e($d['descricao']) ?></textarea>
    </div>
    <div class="campo">
        <label for="vagas">Total de vagas</label>
        <input type="number" id="vagas" name="vagas" value="<?= e($d['vagas']) ?>">
    </div>
    <div class="acoes">
        <button class="botao" type="submit"><?= e($textoBotao) ?></button>
        <a class="botao botao-sec" href="index.php">Cancelar</a>
    </div>
</form>
