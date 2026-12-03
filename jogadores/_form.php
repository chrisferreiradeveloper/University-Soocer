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
        <label for="nome">Nome completo</label>
        <input type="text" id="nome" name="nome" value="<?= e($d['nome']) ?>" maxlength="100">
    </div>
    <div class="campo">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($d['email']) ?>" maxlength="120">
    </div>
    <div class="linha">
        <div class="campo">
            <label for="idade">Idade</label>
            <input type="number" id="idade" name="idade" value="<?= e($d['idade']) ?>">
        </div>
        <div class="campo">
            <label for="nivel">Nível (1 a 100)</label>
            <input type="number" id="nivel" name="nivel" value="<?= e($d['nivel']) ?>">
        </div>
        <div class="campo">
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach (STATUS_JOGADOR as $valor => $rotulo): ?>
                    <option value="<?= e($valor) ?>" <?= $d['status'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="linha">
        <div class="campo">
            <label for="pais_id">País de origem</label>
            <select id="pais_id" name="pais_id">
                <option value="">Selecione</option>
                <?php foreach ($paises as $p): ?>
                    <option value="<?= e($p['id']) ?>" <?= (string) $d['pais_id'] === (string) $p['id'] ? 'selected' : '' ?>><?= e($p['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="modalidade_id">Modalidade</label>
            <select id="modalidade_id" name="modalidade_id">
                <option value="">Selecione</option>
                <?php foreach ($modalidades as $m): ?>
                    <option value="<?= e($m['id']) ?>" <?= (string) $d['modalidade_id'] === (string) $m['id'] ? 'selected' : '' ?>><?= e($m['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="acoes">
        <button class="botao" type="submit"><?= e($textoBotao) ?></button>
        <a class="botao botao-sec" href="index.php">Cancelar</a>
    </div>
</form>
