<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Verifica se a pasta foi passada
if (!isset($_GET['pasta_id'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Pasta inválida!</div>";
    exit();
}

$pasta_id = intval($_GET['pasta_id']);

// Busca nome da pasta e hierarquia
$sql_pasta = "SELECT pastas.nome AS pasta_nome, armarios.nome AS armario_nome, predios.nome AS predio_nome
              FROM pastas
              JOIN armarios ON pastas.armario_id = armarios.id
              JOIN predios ON armarios.predio_id = predios.id
              WHERE pastas.id = $pasta_id";
$res_pasta = $conn->query($sql_pasta);
if ($res_pasta->num_rows == 0) {
    echo "<div class='alert alert-danger text-center mt-5'>Pasta não encontrada!</div>";
    exit();
}
$pasta = $res_pasta->fetch_assoc();

// Processa envio do formulário
if (isset($_POST['salvar'])) {
    $nome = $conn->real_escape_string($_POST['titulo']);
    $periodo = $conn->real_escape_string($_POST['periodo_referencia']);
    $arquivo_nome = "";

    // Upload do arquivo
    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] == 0) {
        $extensao = strtolower(pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION));
        $permitidos = ['pdf', 'jpg', 'jpeg', 'png'];
        if (in_array($extensao, $permitidos)) {
            $arquivo_nome = uniqid('doc_') . '.' . $extensao;
            move_uploaded_file($_FILES['arquivo']['tmp_name'], "uploads/" . $arquivo_nome);
        }
    }

    $sql = "INSERT INTO documentos (titulo, periodo_referencia, pasta_id, arquivo)
            VALUES ('$nome', '$periodo', '$pasta_id', '$arquivo_nome')";
    if ($conn->query($sql)) {
        header("Location: documentos_pasta.php?pasta_id=$pasta_id");
        exit();
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>Erro ao salvar documento.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Documento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <h4 class="mb-4 text-center text-primary">Adicionar Documento</h4>

        <p><strong>Pasta:</strong> <?= htmlspecialchars($pasta['pasta_nome']) ?><br>
        <strong>Armário:</strong> <?= htmlspecialchars($pasta['armario_nome']) ?><br>
        <strong>Prédio:</strong> <?= htmlspecialchars($pasta['predio_nome']) ?></p>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nome do Documento</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Período de Referência</label>
                <input type="text" name="periodo_referencia" class="form-control" placeholder="Ex: 2023.2 ou Janeiro/2024" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Anexar Arquivo (PDF, JPG, PNG)</label>
                <input type="file" name="arquivo" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
            </div>

            <div class="d-flex justify-content-between">
                <a href="documentos_pasta.php?pasta_id=<?= $pasta_id ?>" class="btn btn-secondary">⬅ Voltar</a>
                <button type="submit" name="salvar" class="btn btn-success">Salvar Documento</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
