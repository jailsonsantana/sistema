<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Verifica se o armário foi informado
if (!isset($_GET['armario_id'])) {
    header("Location: armarios.php");
    exit();
}

$armario_id = (int)$_GET['armario_id'];

// Nome do usuário logado
$usuario_nome = isset($_SESSION['usuario_nome']) ? $_SESSION['usuario_nome'] : 'Usuário';

// Buscar dados do armário
$res_armario = $conn->query("SELECT * FROM armarios WHERE id=$armario_id");
if ($res_armario->num_rows == 0) {
    die("Armário não encontrado.");
}
$armario = $res_armario->fetch_assoc();

// Buscar pastas do armário
$res_pastas = $conn->query("SELECT * FROM pastas WHERE armario_id=$armario_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pastas do Armário <?= htmlspecialchars($armario['nome']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Olá, <?= htmlspecialchars($usuario_nome) ?></h5>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary">Sair</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h3>📁 Pastas do Armário: <?= htmlspecialchars($armario['nome']) ?></h3>
        </div>
        <div class="card-body">
            <?php if ($res_pastas->num_rows > 0): ?>
                <ul class="list-group">
                    <?php while ($pasta = $res_pastas->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= htmlspecialchars($pasta['nome']) ?></strong>
                                <br>
                                <small><?= htmlspecialchars($pasta['descricao']) ?></small>
                            </div>
                            <div>
                                <a href="editar_pasta.php?id=<?= $pasta['id'] ?>" class="btn btn-warning btn-sm" title="Editar">&#9998;</a>
                                <a href="?excluir=<?= $pasta['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir esta pasta?');" title="Excluir">&#128465;</a>
                                <a href="documentos_pasta.php?pasta_id=<?= $pasta['id'] ?>" class="btn btn-info btn-sm" title="Abrir Pastas">&#128194;</a>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p><em>Nenhuma pasta cadastrada neste armário.</em></p>
            <?php endif; ?>
        </div>
    </div>

    <a href="armarios.php" class="btn btn-secondary mt-3">⬅ Voltar</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
