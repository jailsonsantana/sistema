<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Nome do usuário logado
$usuario_nome = $_SESSION['usuario_nome'] ?? 'Usuário';

// Verifica se o ID do armário foi passado
if (!isset($_GET['id'])) {
    header("Location: armarios.php");
    exit();
}

$id = (int)$_GET['id'];

// Buscar armário existente
$res = $conn->query("SELECT * FROM armarios WHERE id = $id");
if ($res->num_rows == 0) {
    header("Location: armarios.php");
    exit();
}

$armario = $res->fetch_assoc();

// Atualizar armário
if (isset($_POST['salvar'])) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $predio_id = $_POST['predio_id'];

    $stmt = $conn->prepare("UPDATE armarios SET nome=?, descricao=?, predio_id=? WHERE id=?");
    $stmt->bind_param("ssii", $nome, $descricao, $predio_id, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: armarios.php");
    exit();
}

// Buscar prédios
$res_predios = $conn->query("SELECT id, nome FROM predios");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Armário</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5>Olá, <?= htmlspecialchars($usuario_nome) ?></h5>
    <a href="logout.php" class="btn btn-sm btn-outline-secondary">Sair</a>
</div>

<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h3>✏️ Editar Armário</h3>
    </div>
    <div class="card-body">

        <form method="post" class="row g-3">
            <div class="col-md-4">
                <label>Nome do Armário</label>
                <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($armario['nome']) ?>" required>
            </div>
            <div class="col-md-4">
                <label>Descrição</label>
                <input type="text" name="descricao" class="form-control" value="<?= htmlspecialchars($armario['descricao']) ?>">
            </div>
            <div class="col-md-4">
                <label>Prédio</label>
                <select name="predio_id" class="form-control" required>
                    <option value="">Selecione o Prédio</option>
                    <?php while($row = $res_predios->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>" <?= ($armario['predio_id']==$row['id'])?'selected':'' ?>><?= $row['nome'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-12 d-grid mt-3">
                <button type="submit" name="salvar" class="btn btn-success">Salvar Alterações</button>
                <a href="armarios.php" class="btn btn-secondary mt-2">⬅ Voltar</a>
            </div>
        </form>

    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
