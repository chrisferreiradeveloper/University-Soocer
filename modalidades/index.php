<?php

require_once __DIR__ . '/../includes/funcoes.php';

$pdo = conectar();

$busca = trim($_GET['busca'] ?? '');
$ordem = $_GET['ordem'] ?? 'nome_asc';
$ordenacoes = [
    'nome_asc' => 'm.nome ASC',
    'nome_desc' => 'm.nome DESC',
    'vagas_desc' => 'm.vagas DESC, m.nome ASC',
];
if (!isset($ordenacoes[$ordem])) {
    $ordem = 'nome_asc';
}

$where = '';
$params = [];
if ($busca !== '') {
    $where = 'WHERE LOWER(m.nome) LIKE LOWER(:busca)';
    $params[':busca'] = '%' . $busca . '%';
}

$st = $pdo->prepare("SELECT COUNT(*) FROM modalidades m $where");
vincular($st, $params);
$st->execute();
$total = (int) $st->fetchColumn();

$porPagina = 6;
$totalPaginas = max(1, (int) ceil($total / $porPagina));
$paginaAtual = min(max(1, (int) filter_input(INPUT_GET, 'p', FILTER_VALIDATE_INT)), $totalPaginas);
$offset = ($paginaAtual - 1) * $porPagina;

$sql = "SELECT m.id, m.nome, m.descricao, m.vagas,
               (SELECT COUNT(*) FROM jogadores j WHERE j.modalidade_id = m.id AND j.status <> 'desligado') AS ocupadas
        FROM modalidades m
        $where
        ORDER BY {$ordenacoes[$ordem]}
        LIMIT :limite OFFSET :offset";
$st = $pdo->prepare($sql);
vincular($st, $params);
$st->bindValue(':limite', $porPagina, PDO::PARAM_INT);
$st->bindValue(':offset', $offset, PDO::PARAM_INT);
$st->execute();
$modalidades = $st->fetchAll();

$base = '../';
$pagina = 'modalidades';
$titulo = 'Modalidades';
require __DIR__ . '/../includes/header.php';
?>
<div class="barra-titulo">
    <h1>Modalidades</h1>
    <a class="botao" href="criar.php">+ Nova modalidade</a>
</div>

<form class="filtros" method="get" action="">
    <div>
        <label for="busca">Buscar por nome</label>
        <input type="text" id="busca" name="busca" value="<?= e($busca) ?>" placeholder="ex.: fut">
    </div>
    <div>
        <label for="ordem">Ordenar por</label>
        <select id="ordem" name="ordem">
            <option value="nome_asc" <?= $ordem === 'nome_asc' ? 'selected' : '' ?>>Nome A-Z</option>
            <option value="nome_desc" <?= $ordem === 'nome_desc' ? 'selected' : '' ?>>Nome Z-A</option>
            <option value="vagas_desc" <?= $ordem === 'vagas_desc' ? 'selected' : '' ?>>Mais vagas</option>
        </select>
    </div>
    <div>
        <button class="botao" type="submit">Filtrar</button>
        <a class="botao botao-sec" href="index.php">Limpar</a>
    </div>
</form>

<p class="resumo"><?= e($total) ?> modalidade(s) &middot; página <?= e($paginaAtual) ?> de <?= e($totalPaginas) ?></p>

<?php if (!$modalidades): ?>
    <div class="card vazio">Nenhuma modalidade encontrada.</div>
<?php else: ?>
    <div class="tabela-wrap">
        <table>
            <thead>
                <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Vagas ocupadas</th><th>Ações</th></tr>
            </thead>
            <tbody>
                <?php foreach ($modalidades as $m): ?>
                    <tr>
                        <td><?= e($m['id']) ?></td>
                        <td><?= e($m['nome']) ?></td>
                        <td><?= e($m['descricao']) ?></td>
                        <td><?= e($m['ocupadas']) ?> / <?= e($m['vagas']) ?></td>
                        <td class="acoes-td">
                            <a class="botao botao-sec botao-peq" href="editar.php?id=<?= e($m['id']) ?>">Editar</a>
                            <a class="botao botao-perigo botao-peq" href="excluir.php?id=<?= e($m['id']) ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= renderizarPaginacao($paginaAtual, $totalPaginas) ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
