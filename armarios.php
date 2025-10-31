<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Inserir armário
if (isset($_POST['salvar'])) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $conn->query("INSERT INTO armarios (nome, descricao) VALUES ('$nome', '$descricao')");
}

// Excluir armário
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM armarios WHERE id=$id");
}

// Nome do usuário logado
$usuario_nome = isset($_SESSION['usuario_nome']) ? $_SESSION['usuario_nome'] : 'Usuário';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Armários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Olá, <?= htmlspecialchars($usuario_nome) ?></h5>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary">Sair</a>
    </div>

    <!-- Formulário de Inserção -->
    <div class="card mb-4 shadow-sm p-3">
        <h5>Adicionar Armário</h5>
        <form method="post" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="nome" class="form-control" placeholder="Nome do armário" required>
            </div>
            <div class="col-md-5">
                <input type="text" name="descricao" class="form-control" placeholder="Descrição" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="salvar" class="btn btn-success w-100">Adicionar</button>
            </div>
        </form>
    </div>

    <!-- Tabela de Armários -->
    <h5>Lista de Armários</h5>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Armário</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM armarios ORDER BY id DESC");
            while ($row = $res->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nome']) ?></td>
                <td><?= htmlspecialchars($row['descricao']) ?></td>
                <td>
                    <a href="editar_armario.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Editar">&#9998;</a>
                    <a href="?excluir=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir este armário?');" title="Excluir">&#128465;</a>
                    <a href="pastas_armario.php?armario_id=<?= $row['id'] ?>" class="btn btn-info btn-sm" title="Abrir Armário">&#128194;</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary mt-3">⬅ Voltar</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
