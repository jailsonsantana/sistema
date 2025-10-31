<?php
session_start();
include("conexao.php");

// Verifica login (opcional)
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Verifica parâmetros
if (!isset($_GET['id']) || !isset($_GET['pasta_id'])) {
    die("Parâmetros inválidos.");
}

$id = intval($_GET['id']);
$pasta_id = intval($_GET['pasta_id']);

// Busca o nome do arquivo para remover do disco (se existir)
$res = $conn->query("SELECT arquivo FROM documentos WHERE id = $id");
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    if (!empty($row['arquivo'])) {
        $caminho = __DIR__ . "/uploads/" . $row['arquivo'];
        if (file_exists($caminho)) {
            @unlink($caminho); // suprime warnings se falhar
        }
    }

    // Exclui o registro
    $conn->query("DELETE FROM documentos WHERE id = $id");
}

// Redireciona de volta à lista da pasta
header("Location: documentos_pasta.php?pasta_id=" . $pasta_id);
exit();
