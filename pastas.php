<?php
session_start();
include("conexao.php");

// Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Inserir pasta
if (isset($_POST['salvar'])) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $armario_id = $_POST['armario_id'];
    $conn->query("INSERT INTO pastas (nome, descricao, armario_id) VALUES ('$nome','$descricao','$armario_id')");
}

// Excluir pasta
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM pastas WHERE id=$id");
}

// Nome do usuário logado
$usuario_nome = isset($_SESSION['usuario_nome']) ? $_SESSION['usuario_nome'] : 'Usuário';

// Pesquisa e Paginação
$pesquisa = isset($_GET['pesquisa']) ? $_GET['pesquisa'] : '';
$limite_opcoes = [10, 20, 30, 40, 50];
$limite = isset($_GET['limite']) && in_array((int)$_GET['limite'], $limite_opcoes) ? (int)$_GET['limite'] : 10;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina - 1) * $limite;

// Query com filtros
$where = "WHERE pastas.nome LIKE '%$pesquisa%'";
$total_res = $conn->query("SELECT COUNT(*) as total FROM pastas $where");
$total_row = $total_res->fetch_assoc();
$total_registros = $total_row['total'];
$total_paginas = $limite > 0 ? ceil($total_registros / $limite) : 1;

// Consulta principal
$query = "SELECT pastas.id, pastas.nome, pastas.descricao, armarios.nome AS armario
          FROM pastas
          JOIN armarios ON pastas.armario_id = armarios.id
          $where
          ORDER BY pastas.id DESC
          LIMIT $offset, $limite";
$res = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pastas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .acoes-btns {
            display: flex;
            gap: 0.25rem;
            flex-wrap: nowrap;
            justify-content: center;
        }
        td, th { vertical-align: middle; }
        .text-full { white-space: normal; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Olá, <?= htmlspecialchars($usuario_nome) ?></h5>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary">Sair</a>
    </div>

    <!-- Formulário de Inserção -->
    <div class="card mb-4 shadow-sm p-3">
        <h5>Adicionar Pasta</h5>
        <form method="post" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="nome" class="form-control" placeholder="Nome da pasta" required>
            </div>
            <div class="col-md-5">
                <input type="text" name="descricao" class="form-control" placeholder="Descrição">
            </div>
            <div class="col-md-3">
                <select name="armario_id" class="form-control" required>
                    <option value="">Selecione o Armário</option>
                    <?php
                    $res_armarios = $conn->query("SELECT id, nome FROM armarios");
                    while ($row = $res_armarios->fetch_assoc()) {
                        echo "<option value='".$row['id']."'>".$row['nome']."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" name="salvar" class="btn btn-success w-100">Adicionar</button>
            </div>
        </form>
    </div>

    <!-- Pesquisa -->
    <div class="card mb-4 shadow-sm p-3">
        <form method="get" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="pesquisa" class="form-control" placeholder="Pesquisar pasta..." value="<?= htmlspecialchars($pesquisa) ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">🔍 Pesquisar</button>
            </div>
        </form>
    </div>

    <!-- Tabela de Pastas -->
    <div class="card shadow-sm p-3 mb-4">
        <h5 class="mb-3">Lista de Pastas</h5>
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Armário</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && $res->num_rows > 0): ?>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td class="text-full"><?= htmlspecialchars($row['nome']) ?></td>
                            <td class="text-full"><?= htmlspecialchars($row['descricao']) ?></td>
                            <td><?= htmlspecialchars($row['armario']) ?></td>
                            <td class="acoes-btns">
                                <a href="documentos_pasta.php?pasta_id=<?= $row['id'] ?>" class="btn btn-info btn-sm" title="Abrir Pasta">&#128194;</a>
                                <a href="editar_pasta.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Editar">&#9998;</a>
                                <a href="?excluir=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir esta pasta?');" title="Excluir">&#128465;</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">Nenhuma pasta encontrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Limite e Paginação -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <form method="get" class="d-flex align-items-center mb-0">
                <label class="me-2 mb-0">Exibir:</label>
                <select name="limite" class="form-select me-2" style="width:auto;" onchange="this.form.submit()">
                    <?php foreach ($limite_opcoes as $op): ?>
                        <option value="<?= $op ?>" <?= $limite==$op?'selected':'' ?>><?= $op ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" name="pesquisa" value="<?= htmlspecialchars($pesquisa) ?>">
            </form>

            <nav>
                <ul class="pagination mb-0">
                    <?php
                    $start = max(1, $pagina-5);
                    $end = min($total_paginas, $start+9);
                    if ($start > 1)
                        echo '<li class="page-item"><a class="page-link" href="?pagina='.($start-1).'&limite='.$limite.'&pesquisa='.urlencode($pesquisa).'">«</a></li>';
                    for ($i=$start; $i<=$end; $i++):
                    ?>
                        <li class="page-item <?= ($pagina==$i)?'active':'' ?>">
                            <a class="page-link" href="?pagina=<?= $i ?>&limite=<?= $limite ?>&pesquisa=<?= urlencode($pesquisa) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor;
                    if ($end < $total_paginas)
                        echo '<li class="page-item"><a class="page-link" href="?pagina='.($end+1).'&limite='.$limite.'&pesquisa='.urlencode($pesquisa).'">»</a></li>';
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
