<?php

require_once __DIR__ . '/../includes/funcoes.php';

$pdo = conectar();
$d = ['nome' => '', 'descricao' => '', 'vagas' => ''];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$erros, $d] = validarModalidade($pdo, $_POST, 0);
    if (!$erros) {
        try {
            $st = $pdo->prepare('INSERT INTO modalidades (nome, descricao, vagas) VALUES (:nome, :descricao, :vagas)');
            $st->bindValue(':nome', $d['nome']);
            $st->bindValue(':descricao', $d['descricao']);
            $st->bindValue(':vagas', (int) $d['vagas'], PDO::PARAM_INT);
            $st->execute();
            flash('sucesso', 'Modalidade cadastrada com sucesso!');
            redirecionar('index.php');
        } catch (PDOException $ex) {
            $erros[] = 'Não foi possível salvar a modalidade. Verifique se o nome já está em uso.';
        }
    }
}

$base = '../';
$pagina = 'modalidades';
$titulo = 'Nova modalidade';
$textoBotao = 'Cadastrar modalidade';
require __DIR__ . '/../includes/header.php';
?>
<div class="barra-titulo"><h1>Nova modalidade</h1></div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
