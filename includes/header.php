<?php
require_once __DIR__ . '/funcoes.php';
$base = $base ?? '';
$pagina = $pagina ?? '';
$titulo = $titulo ?? 'Universidade Global Draft';
$flash = pegarFlash();
$menu = [
    'inicio' => ['index.php', 'Início'],
    'instituicao' => ['instituicao.php', 'Instituição'],
    'jogadores' => ['jogadores/index.php', 'Jogadores'],
    'modalidades' => ['modalidades/index.php', 'Modalidades'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | UGD</title>
    <link rel="stylesheet" href="<?= e($base) ?>assets/css/style.css">
</head>
<body>
<header class="topo">
    <div class="container topo-linha">
        <a class="marca" href="<?= e($base) ?>index.php">
            <span class="marca-icone">&#9917;</span>
            <span>Universidade <strong>Global Draft</strong></span>
        </a>
        <nav class="abas">
            <?php foreach ($menu as $chave => [$arquivo, $rotulo]): ?>
                <a href="<?= e($base . $arquivo) ?>" class="<?= $pagina === $chave ? 'ativa' : '' ?>"><?= e($rotulo) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alerta alerta-<?= e($flash['tipo']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>
