<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Verifica se o ID da pasta foi informado
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger m-3'>Pasta não encontrada!</div>";
    exit;
}

$pasta_id = intval($_GET['id']);

// Busca os dados da pasta
$sql = $conn->query("SELECT * FROM pastas WHERE id = $pasta_id");
if ($sql->num_rows == 0) {
    echo "<div class='alert alert-danger m-3'>Pasta não encontrada!</div>";
    exit;
}

$pasta = $sql->fetch_assoc();

// Atualiza os dados da pasta
if (isset($_POST['salvar'])) {
    $nome = $conn->real_escape_string($_POST['nome']);
    $descricao = $conn->real_escape_string($_POST['descricao']);

    $conn->query("UPDATE pastas SET nome='$nome', descricao='$descricao' WHERE id=$pasta_id");

    echo "<script>alert('Pasta atualizada com sucesso!'); window.location='pastas_armario.php?armario_id={$pasta['armario_id']}';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Pasta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <h4 class="mb-3">Editar Pasta</h4>
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nome da Pasta</label>
                <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($pasta['nome']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Descrição</label>
                <input type="text" name="descricao" class="form-control" value="<?= htmlspecialchars($pasta['descricao']) ?>">
            </div>
            <div class="col-12 d-flex justify-content-between mt-3">
                <a href="pastas_armario.php?armario_id=<?= $pasta['armario_id'] ?>" class="btn btn-secondary">⬅ Voltar</a>
                <button type="submit" name="salvar" class="btn btn-success">💾 Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
