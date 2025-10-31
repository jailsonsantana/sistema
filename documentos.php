<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Criar pasta uploads se não existir
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

// Inserir documento
if (isset($_POST['salvar'])) {
    $titulo = $_POST['titulo'];
    $periodo = $_POST['periodo_referencia'];
    $pasta_id = $_POST['pasta_id'] ?? 0;
    $arquivo_nome = '';

    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === UPLOAD_ERR_OK) {
        $arquivo_tmp = $_FILES['arquivo']['tmp_name'];
        $arquivo_nome = basename($_FILES['arquivo']['name']);
        move_uploaded_file($arquivo_tmp, "uploads/$arquivo_nome");
    }

    $stmt = $conn->prepare("INSERT INTO documentos (titulo, periodo_referencia, pasta_id, arquivo) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $titulo, $periodo, $pasta_id, $arquivo_nome);
    $stmt->execute();
    $stmt->close();
}

// Excluir documento
if (isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    $res_file = $conn->query("SELECT arquivo FROM documentos WHERE id=$id");
    if ($res_file && $row_file = $res_file->fetch_assoc()) {
        if (!empty($row_file['arquivo']) && file_exists("uploads/".$row_file['arquivo'])) {
            unlink("uploads/".$row_file['arquivo']);
        }
    }
    $conn->query("DELETE FROM documentos WHERE id=$id");
}

// Filtros
$pesquisa = $_GET['pesquisa'] ?? '';
$filtro_pasta = $_GET['filtro_pasta'] ?? '';
$filtro_armario = $_GET['filtro_armario'] ?? '';
$filtro_predio = $_GET['filtro_predio'] ?? '';
$filtro_periodo = $_GET['filtro_periodo'] ?? '';

// Limite por página
$limite_opcoes = [10, 20, 30, 40, 50];
$limite = (isset($_GET['limite']) && in_array((int)$_GET['limite'], $limite_opcoes)) ? (int)$_GET['limite'] : 10;

// Paginação
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina - 1) * $limite;

// Monta query de filtros
$where = "WHERE documentos.titulo LIKE '%$pesquisa%'";
if ($filtro_pasta) $where .= " AND pastas.id = $filtro_pasta";
if ($filtro_armario) $where .= " AND armarios.id = $filtro_armario";
if ($filtro_predio) $where .= " AND predios.id = $filtro_predio";
if ($filtro_periodo) $where .= " AND documentos.periodo_referencia LIKE '%$filtro_periodo%'";

// Conta total
$total_res = $conn->query("SELECT COUNT(*) as total FROM documentos
                           JOIN pastas ON documentos.pasta_id = pastas.id
                           JOIN armarios ON pastas.armario_id = armarios.id
                           JOIN predios ON armarios.predio_id = predios.id
                           $where");
$total_row = $total_res->fetch_assoc();
$total_registros = $total_row['total'];
$total_paginas = $limite > 0 ? ceil($total_registros / $limite) : 1;

// Consulta principal
$query = "SELECT documentos.id, documentos.titulo, documentos.periodo_referencia, documentos.arquivo,
                 pastas.nome AS pasta, armarios.nome AS armario, predios.nome AS predio
          FROM documentos
          JOIN pastas ON documentos.pasta_id = pastas.id
          JOIN armarios ON pastas.armario_id = armarios.id
          JOIN predios ON armarios.predio_id = predios.id
          $where
          ORDER BY documentos.id DESC
          ".($limite > 0 ? "LIMIT $offset, $limite" : "");
$res = $conn->query($query);

$usuario_nome = $_SESSION['usuario_nome'] ?? 'Usuário';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Documentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .acoes-btns a { margin-right: 0.25rem; }
        .form-inline-group { display: flex; align-items: center; gap: 0.5rem; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Olá, <?= htmlspecialchars($usuario_nome) ?></h5>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary">Sair</a>
    </div>

    <!-- Adicionar Documento -->
    <div class="card mb-4 shadow-sm p-3">
        <h5>Adicionar Documento</h5>
        <form method="post" enctype="multipart/form-data" class="row g-3 align-items-end">
            <div class="col-md-3">
                <input type="text" name="titulo" class="form-control" placeholder="Título do documento" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="periodo_referencia" class="form-control" placeholder="Período de referência" required>
            </div>
            <div class="col-md-4">
                <select name="pasta_id" class="form-control" required>
                    <option value="">Selecione a Pasta</option>
                    <?php
                    $res_pastas = $conn->query("SELECT pastas.id, pastas.nome AS pasta_nome, armarios.nome AS armario_nome, predios.nome AS predio_nome
                                                FROM pastas
                                                JOIN armarios ON pastas.armario_id = armarios.id
                                                JOIN predios ON armarios.predio_id = predios.id");
                    while ($row = $res_pastas->fetch_assoc()) {
                        echo "<option value='{$row['id']}'>{$row['pasta_nome']} ({$row['armario_nome']} / {$row['predio_nome']})</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
    <input type="file" name="arquivo" class="form-control flex-grow-1">
    <button type="submit" name="salvar" class="btn btn-success">Adicionar</button>
</div>

        </form>
    </div>

    <!-- Filtros -->
    <div class="card mb-4 shadow-sm p-3">
        <h5>Filtrar Documentos</h5>
        <form method="get" class="row g-3 align-items-end">
            <div class="col-md-2">
                <input type="text" name="pesquisa" value="<?= htmlspecialchars($pesquisa) ?>" class="form-control" placeholder="Pesquisar por nome">
            </div>
            <div class="col-md-2">
                <input type="text" name="filtro_periodo" value="<?= htmlspecialchars($filtro_periodo) ?>" class="form-control" placeholder="Período">
            </div>
            <div class="col-md-2">
                <select name="filtro_pasta" class="form-control">
                    <option value="">Todas as Pastas</option>
                    <?php
                    $res_filtro = $conn->query("SELECT id, nome FROM pastas");
                    while ($row = $res_filtro->fetch_assoc()) {
                        $selected = ($filtro_pasta == $row['id']) ? 'selected' : '';
                        echo "<option value='".$row['id']."' $selected>".$row['nome']."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="filtro_armario" class="form-control">
                    <option value="">Todos os Armários</option>
                    <?php
                    $res_armarios = $conn->query("SELECT id, nome FROM armarios");
                    while ($row = $res_armarios->fetch_assoc()) {
                        $selected = ($filtro_armario == $row['id']) ? 'selected' : '';
                        echo "<option value='".$row['id']."' $selected>".$row['nome']."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="filtro_predio" class="form-control">
                    <option value="">Todos os Prédios</option>
                    <?php
                    $res_predios = $conn->query("SELECT id, nome FROM predios");
                    while ($row = $res_predios->fetch_assoc()) {
                        $selected = ($filtro_predio == $row['id']) ? 'selected' : '';
                        echo "<option value='".$row['id']."' $selected>".$row['nome']."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="documentos.php" class="btn btn-secondary mt-1">Limpar</a>
            </div>
        </form>
    </div>

    <!-- Lista de Documentos -->
    <div class="card shadow-sm p-3 mb-4">
        <h5 class="mb-3">Lista de Documentos</h5>
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Documento</th>
                    <th>Período</th>
                    <th>Pasta</th>
                    <th>Armário</th>
                    <th>Prédio</th>
                    <th class="text-center">Arquivo</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['titulo']) ?></td>
                        <td><?= htmlspecialchars($row['periodo_referencia']) ?></td>
                        <td><?= htmlspecialchars($row['pasta']) ?></td>
                        <td><?= htmlspecialchars($row['armario']) ?></td>
                        <td><?= htmlspecialchars($row['predio']) ?></td>
                        <td class="text-center">
                            <?php if (!empty($row['arquivo'])): ?>
                                <a href="uploads/<?= htmlspecialchars($row['arquivo']) ?>" target="_blank" class="btn btn-info btn-sm" title="Ver Documento">👁️</a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled style="opacity:0.6;" title="Sem arquivo">👁️</button>
                            <?php endif; ?>
                        </td>
                        <td class="text-center acoes-btns">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="editar_documento.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Editar">✏️</a>
                                <a href="?excluir=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir este documento?');" title="Excluir">🗑️</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Limite e Paginação Inferior -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <!-- Limite -->
            <form method="get" class="d-flex align-items-center mb-0">
                <label class="me-2 mb-0">Exibir:</label>
                <select name="limite" class="form-select me-2" style="width:auto;" onchange="this.form.submit()">
                    <?php foreach ($limite_opcoes as $op): ?>
                        <option value="<?= $op ?>" <?= $limite==$op?'selected':'' ?>><?= $op ?></option>
                    <?php endforeach; ?>
                </select>
                <?php foreach ($_GET as $key=>$val) if(!in_array($key,['limite','pagina'])) echo "<input type='hidden' name='".htmlspecialchars($key)."' value='".htmlspecialchars($val)."'>"; ?>
            </form>

            <!-- Paginação -->
            <nav>
                <ul class="pagination mb-0">
                    <?php
                    $start = max(1, $pagina-5);
                    $end = min($total_paginas, $start+9);
                    if ($start > 1) echo '<li class="page-item"><a class="page-link" href="?'.http_build_query(array_merge($_GET,['pagina'=>1])).'">«</a></li>';
                    for ($i=$start; $i<=$end; $i++):
                    ?>
                        <li class="page-item <?= ($pagina==$i)?'active':'' ?>">
                            <a class="page-link" href="?<?php $params=$_GET;$params['pagina']=$i;echo http_build_query($params); ?>"><?= $i ?></a>
                        </li>
                    <?php endfor;
                    if ($end < $total_paginas) echo '<li class="page-item"><a class="page-link" href="?'.http_build_query(array_merge($_GET,['pagina'=>$total_paginas])).'">»</a></li>';
                    ?>
                </ul>
            </nav>
        </div>

    </div>

    <a href="index.php" class="btn btn-secondary mt-3">⬅ Voltar</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
