<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Verifica ID
if (!isset($_GET['id'])) {
    die("ID do documento não informado.");
}

$id = intval($_GET['id']);

// Busca dados do documento
$res = $conn->query("SELECT * FROM documentos WHERE id = $id");
if (!$res || $res->num_rows == 0) {
    die("Documento não encontrado.");
}

$documento = $res->fetch_assoc();

// Atualizar documento
if (isset($_POST['salvar'])) {
    $titulo = $_POST['titulo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $periodo = $_POST['periodo_referencia'] ?? ''; // novo campo
    $remover_arquivo = isset($_POST['remover_arquivo']) ? 1 : 0;
    $arquivo_atual = $documento['arquivo'];
    $novo_arquivo = $arquivo_atual;

    // Remover arquivo atual
    if ($remover_arquivo && !empty($arquivo_atual)) {
        if (file_exists("uploads/" . $arquivo_atual)) {
            unlink("uploads/" . $arquivo_atual);
        }
        $novo_arquivo = NULL;
    }

    // Upload de novo arquivo
    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] == 0) {
        $nome_arquivo = time() . "_" . basename($_FILES['arquivo']['name']);
        $caminho = "uploads/" . $nome_arquivo;

        if (move_uploaded_file($_FILES['arquivo']['tmp_name'], $caminho)) {
            if (!empty($arquivo_atual) && file_exists("uploads/" . $arquivo_atual)) {
                unlink("uploads/" . $arquivo_atual);
            }
            $novo_arquivo = $nome_arquivo;
        }
    }

    // Atualiza no banco incluindo o campo periodo_referencia
    $stmt = $conn->prepare("UPDATE documentos SET titulo=?, descricao=?, periodo_referencia=?, arquivo=? WHERE id=?");
    if ($stmt === false) {
        die("Erro no prepare: " . $conn->error);
    }
    $stmt->bind_param("ssssi", $titulo, $descricao, $periodo, $novo_arquivo, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: documentos_pasta.php?pasta_id=" . $documento['pasta_id']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Documento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .btn {
            border-radius: 6px;
            font-size: 14px;
        }
        .btn i, .btn span {
            vertical-align: middle;
        }
        .form-label {
            font-weight: 500;
        }
        .form-check-label {
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h4 class="mb-3">📝 Editar Documento</h4>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Título <span class="text-danger">*</span></label>
                <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($documento['titulo']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Período</label>
                <input type="text" name="periodo_referencia" class="form-control" value="<?= htmlspecialchars($documento['periodo_referencia']) ?>" placeholder="Ex: 2025/2">
            </div>

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($documento['descricao']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Arquivo</label>
                <?php if (!empty($documento['arquivo'])): ?>
                    <div class="mb-2 d-flex align-items-center">
                        <a href="uploads/<?= htmlspecialchars($documento['arquivo']) ?>" target="_blank" class="btn btn-sm btn-info me-3">👁️ Ver arquivo atual</a>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remover_arquivo" id="remover_arquivo">
                            <label class="form-check-label" for="remover_arquivo">Remover arquivo atual</label>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-2">Nenhum arquivo anexado.</p>
                <?php endif; ?>

                <input type="file" name="arquivo" class="form-control">
                <small class="text-muted">O envio de novo arquivo é opcional.</small>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="documentos_pasta.php?pasta_id=<?= $documento['pasta_id'] ?>" class="btn btn-secondary btn-sm">⬅ Voltar</a>
                <button type="submit" name="salvar" class="btn btn-success btn-sm">💾 Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
