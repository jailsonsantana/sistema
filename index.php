<?php
// Inclui a verificação de login
include("auth.php"); // certifique-se que auth.php está na mesma pasta
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Documentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">

        <!-- Cabeçalho com nome do usuário e logout -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Olá, <?= htmlspecialchars($usuario_nome) ?></h5>
            <a href="logout.php" class="btn btn-sm btn-outline-secondary">Sair</a>
        </div>

        <!-- Card principal com links para gerenciamento -->
        <div class="card shadow-lg">
            <div class="card-header text-center bg-primary text-white">
                <h2>📂 Sistema de Organização de Documentos</h2>
            </div>
            <div class="card-body text-center">
                <div class="list-group">
                    <a href="predios.php" class="list-group-item list-group-item-action">🏢 Gerenciar Prédios</a>
                    <a href="armarios.php" class="list-group-item list-group-item-action">🗄️ Gerenciar Armários</a>
                    <a href="pastas.php" class="list-group-item list-group-item-action">📁 Gerenciar Pastas</a>
                    <a href="documentos.php" class="list-group-item list-group-item-action">📑 Gerenciar Documentos</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
