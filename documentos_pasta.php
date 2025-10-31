<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Verifica se a pasta é válida
if (!isset($_GET['pasta_id'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Pasta inválida!</div>";
    exit();
}

$pasta_id = intval($_GET['pasta_id']);

// Busca informações da pasta
$pasta_res = $conn->query("SELECT pastas.nome AS pasta_nome, armarios.nome AS armario_nome, predios.nome AS predio_nome
                           FROM pastas
                           JOIN armarios ON pastas.armario_id = armarios.id
                           JOIN predios ON armarios.predio_id = predios.id
                           WHERE pastas.id = $pasta_id");

if (!$pasta_res || $pasta_res->num_rows == 0) {
    echo "<div class='alert alert-danger text-center mt-5'>Pasta não encontrada!</div>";
    exit();
}

$pasta_info = $pasta_res->fetch_assoc();

// Inserção de novo documento
if (isset($_POST['salvar'])) {
    $titulo = $_POST['titulo'];
    $periodo = $_POST['periodo_referencia'];
    $arquivo_nome = "";

    // Upload opcional
    if (!empty($_FILES['arquivo']['name'])) {
        $arquivo_nome = time() . "_" . basename($_FILES['arquivo']['name']);
        $caminho = "uploads/" . $arquivo_nome;
        move_uploaded_file($_FILES['arquivo']['tmp_name'], $caminho);
    }

    $stmt = $conn->prepare("INSERT INTO documentos (titulo, periodo_referencia, arquivo, pasta_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $titulo, $periodo, $arquivo_nome, $pasta_id);
    $stmt->execute();
    $stmt->close();

    header("Location: documentos_pasta.php?pasta_id=$pasta_id");
    exit();
}

// Pesquisa
$pesquisa = isset($_GET['pesquisa']) ? $_GET['pesquisa'] : '';

// Limite de registros por página
$limite_opcoes = [10, 20, 30, 40, 50];
$limite = isset($_GET['limite']) && in_array((int)$_GET['limite'], $limite_opcoes) ? (int)$_GET['limite'] : 10;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina - 1) * $limite;

// Consulta principal
$where = "WHERE documentos.pasta_id = $pasta_id AND documentos.titulo LIKE '%$pesquisa%'";
$total_res = $conn->query("SELECT COUNT(*) as total FROM documentos $where");
$total_row = $total_res->fetch_assoc();
$total_registros = $total_row['total'];
$total_paginas = $limite > 0 ? ceil($total_registros / $limite) : 1;

$query = "SELECT * FROM documentos $where ORDER BY id DESC " . ($limite > 0 ? "LIMIT $offset, $limite" : "");
$res = $conn->query($query);

$usuario_nome = isset($_SESSION['usuario_nome']) ? $_SESSION['usuario_nome'] : 'Usuário';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Documentos da Pasta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 8px; border: none; box-shadow: 0 0 8px rgba(0,0,0,0.06); }
        .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body>
<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>📁 Documentos da Pasta: <strong><?= htmlspecialchars($pasta_info['pasta_nome']) ?></strong></h4>
        <!-- Botão voltar removido da parte superior -->
    </div>

    <!-- Formulário de Inserção de Documento -->
    <div class="card mb-4 shadow-sm p-3">
        <h5>Adicionar Documento</h5>
        <form method="post" enctype="multipart/form-data" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" placeholder="Título do documento" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Período</label>
                <input type="text" name="periodo_referencia" class="form-control" placeholder="Período de referência">
            </div>
            <div class="col-md-3">
                <label class="form-label">Arquivo (opcional)</label>
                <input type="file" name="arquivo" class="form-control">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" name="salvar" class="btn btn-success">Adicionar</button>
            </div>
        </form>
    </div>

    <!-- Formulário de Pesquisa -->
    <div class="card mb-4 shadow-sm p-3">
        <form method="get" class="row g-3 align-items-end">
            <input type="hidden" name="pasta_id" value="<?= $pasta_id ?>">
            <div class="col-md-10">
                <label class="form-label">Pesquisar</label>
                <input type="text" name="pesquisa" class="form-control" placeholder="Pesquisar documento..." value="<?= htmlspecialchars($pesquisa) ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">🔍 Pesquisar</button>
            </div>
        </form>
    </div>

    <!-- Tabela de Documentos -->
    <div class="card shadow-sm p-3 mb-4">
        <h5 class="mb-3">Lista de Documentos</h5>
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Período</th>
                    <th class="text-center">Arquivo</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && $res->num_rows > 0): ?>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['titulo']) ?></td>
                            <td><?= htmlspecialchars($row['periodo_referencia']) ?></td>
                            <td class="text-center">
                                <?php if (!empty($row['arquivo'])): ?>
                                    <a href="uploads/<?= htmlspecialchars($row['arquivo']) ?>" target="_blank" class="btn btn-info btn-sm" title="Abrir Documento">👁️</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled style="opacity:0.6;" title="Sem arquivo">👁️</button>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="editar_documento.php?id=<?= $row['id'] ?>&pasta_id=<?= $pasta_id ?>" 
                                       class="btn btn-warning btn-sm" 
                                       title="Editar">✏️</a>
                                    <a href="excluir_documento.php?id=<?= $row['id'] ?>&pasta_id=<?= $pasta_id ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Deseja excluir este documento?');" 
                                       title="Excluir">🗑️</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">Nenhum documento encontrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Paginação -->
        <?php if ($total_paginas > 1): ?>
            <nav class="mt-3">
                <ul class="pagination justify-content-center mb-0">
                    <?php
                    $max_links = 10;
                    $start = max(1, $pagina - floor($max_links / 2));
                    $end = min($total_paginas, $start + $max_links - 1);
                    if ($start > 1) echo '<li class="page-item"><a class="page-link" href="?pasta_id='.$pasta_id.'&pagina=1&limite='.$limite.'&pesquisa='.urlencode($pesquisa).'">&laquo;</a></li>';
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                        <li class="page-item <?= ($pagina == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?pasta_id=<?= $pasta_id ?>&pagina=<?= $i ?>&limite=<?= $limite ?>&pesquisa=<?= urlencode($pesquisa) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; 
                    if ($end < $total_paginas) echo '<li class="page-item"><a class="page-link" href="?pasta_id='.$pasta_id.'&pagina='.$total_paginas.'&limite='.$limite.'&pesquisa='.urlencode($pesquisa).'">&raquo;</a></li>';
                    ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <!-- Botão voltar padrão -->
    <a href="pastas.php" class="btn btn-secondary mt-3">⬅ Voltar</a>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
