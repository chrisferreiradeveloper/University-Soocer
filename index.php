<?php

$base = '';
$pagina = 'inicio';
$titulo = 'Início';
require_once __DIR__ . '/includes/funcoes.php';

$stats = ['jogadores' => '-', 'paises' => '-', 'modalidades' => '-'];
try {
    $pdo = conectar();
    $stats['jogadores'] = $pdo->query("SELECT COUNT(*) FROM jogadores WHERE status <> 'desligado'")->fetchColumn();
    $stats['paises'] = $pdo->query('SELECT COUNT(DISTINCT pais_id) FROM jogadores')->fetchColumn();
    $stats['modalidades'] = $pdo->query('SELECT COUNT(*) FROM modalidades')->fetchColumn();
} catch (Throwable $ex) {
}

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <img class="hero-escudo" src="assets/img/escudo-ugd.svg" alt="Escudo da Universidade Global Draft">
    <div>
        <h1>Universidade Global Draft</h1>
        <p class="slogan">Do mundo para o jogo. Do jogo para a glória.</p>
        <p class="tema">Tema: a universidade que recruta jogadores de todos os países</p>
        <a class="botao" href="jogadores/criar.php">Recrutar jogador</a>
        <a class="botao botao-sec" href="jogadores/index.php">Ver elenco</a>
    </div>
</section>

<section class="grade">
    <div class="card"><div class="numero"><?= e($stats['jogadores']) ?></div><p>Jogadores recrutados</p></div>
    <div class="card"><div class="numero"><?= e($stats['paises']) ?></div><p>Países representados</p></div>
    <div class="card"><div class="numero"><?= e($stats['modalidades']) ?></div><p>Cursos esportivos</p></div>
</section>

<h2 class="secao">Principais cursos</h2>
<section class="grade">
    <div class="card"><h3>Futebol de Campo</h3><p>Formação de atletas para o jogo coletivo de alto rendimento.</p></div>
    <div class="card"><h3>Futsal</h3><p>Velocidade, drible curto e tomada de decisão em espaço reduzido.</p></div>
    <div class="card"><h3>E-Sports</h3><p>Estratégia, reflexo e trabalho em equipe nas arenas digitais.</p></div>
</section>

<h2 class="secao">Diferenciais</h2>
<section class="grade">
    <div class="card"><h3>Recrutamento global</h3><p>Olheiros em cinco continentes trazem talentos de todos os cantos do planeta.</p></div>
    <div class="card"><h3>Período de teste</h3><p>Todo recruta começa em teste e é promovido conforme o desempenho.</p></div>
    <div class="card"><h3>Vagas controladas</h3><p>Cada curso tem um limite de vagas para garantir treino de qualidade.</p></div>
</section>

<h2 class="secao">Navegue pelo sistema</h2>
<section class="grade">
    <a class="card" href="instituicao.php"><h3>Instituição</h3><p>História, missão, visão e valores.</p></a>
    <a class="card" href="jogadores/index.php"><h3>Jogadores</h3><p>Cadastro, busca, filtros e edição do elenco.</p></a>
    <a class="card" href="modalidades/index.php"><h3>Modalidades</h3><p>Gerencie os cursos e o número de vagas.</p></a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
