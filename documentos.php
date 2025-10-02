<?php
include("conexao.php");

// Inserir documento
if (isset($_POST['salvar'])) {
    $titulo = $_POST['titulo'];
    $pasta_id = $_POST['pasta_id'];
    $conn->query("INSERT INTO documentos (titulo, pasta_id) VALUES ('$titulo','$pasta_id')");
}

// Excluir documento
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM documentos WHERE id=$id");
}

// Variáveis de filtro
$pesquisa = isset($_GET['pesquisa']) ? $_GET['pesquisa'] : '';
$filtro_pasta = isset($_GET['filtro_pasta']) ? $_GET['filtro_pasta'] : '';
$filtro_armario = isset($_GET['filtro_armario']) ? $_GET['filtro_armario'] : '';
$filtro_predio = isset($_GET['filtro_predio']) ? $_GET['filtro_predio'] : '';

// Montar query com filtros
$where = "WHERE documentos.titulo LIKE '%$pesquisa%'";

if ($filtro_pasta) {
    $where .= " AND pastas.id = $filtro_pasta";
}
if ($filtro_armario) {
    $where .= " AND armarios.id = $filtro_armario";
}
if ($filtro_predio) {
    $where .= " AND predios.id = $filtro_predio";
}

$query = "SELECT documentos.id, documentos.titulo, pastas.nome AS pasta, 
                 armarios.nome AS armario, predios.nome AS predio
          FROM documentos
          JOIN pastas ON documentos.pasta_id = pastas.id
          JOIN armarios ON pastas.armario_id = armarios.id
          JOIN predios ON armarios.predio_id = predios.id
          $where";
$res = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Documentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>📑 Gerenciar Documentos</h3>
        </div>
        <div class="card-body">

            <!-- Formulário de Inserção -->
            <form method="post" class="row g-3 mb-3">
                <div class="col-md-5">
                    <input type="text" name="titulo" class="form-control" placeholder="Nome do documento" required>
                </div>
                <div class="col-md-5">
                    <select name="pasta_id" class="form-control" required>
                        <option value="">Selecione a Pasta</option>
                        <?php
                        $res_pastas = $conn->query("SELECT pastas.id, pastas.nome AS pasta_nome, armarios.nome AS armario_nome, predios.nome AS predio_nome
                                                    FROM pastas
                                                    JOIN armarios ON pastas.armario_id = armarios.id
                                                    JOIN predios ON armarios.predio_id = predios.id");
                        while ($row = $res_pastas->fetch_assoc()) {
                            $caminho = $row['pasta_nome'] . " / " . $row['armario_nome'] . " / " . $row['predio_nome'];
                            echo "<option value='".$row['id']."'>".$caminho."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="salvar" class="btn btn-success w-100">Adicionar</button>
                </div>
            </form>

            <!-- Formulário de Filtro -->
            <form method="get" class="row g-3 mb-3">
                <div class="col-md-3">
                    <input type="text" name="pesquisa" value="<?= htmlspecialchars($pesquisa) ?>" class="form-control" placeholder="Pesquisar por nome">
                </div>
                <div class="col-md-3">
                    <select name="filtro_pasta" class="form-control">
                        <option value="">Todas as Pastas</option>
                        <?php
                        // Filtro de pastas simplificado: apenas os nomes das pastas
                        $res_filtro = $conn->query("SELECT id, nome FROM pastas ORDER BY nome");
                        while ($row = $res_filtro->fetch_assoc()) {
                            $selected = ($filtro_pasta == $row['id']) ? 'selected' : '';
                            echo "<option value='".$row['id']."' $selected>".$row['nome']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="filtro_armario" class="form-control">
                        <option value="">Todos os Armários</option>
                        <?php
                        $res_armarios = $conn->query("SELECT armarios.id, armarios.nome AS armario_nome, predios.nome AS predio_nome FROM armarios JOIN predios ON armarios.predio_id = predios.id");
                        while ($row = $res_armarios->fetch_assoc()) {
                            $selected = ($filtro_armario == $row['id']) ? 'selected' : '';
                            echo "<option value='".$row['id']."' $selected>".$row['armario_nome']." (".$row['predio_nome'].")</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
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
                <div class="col-md-12 mt-2">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="documentos.php" class="btn btn-secondary">Limpar</a>
                </div>
            </form>

            <!-- Tabela de Documentos -->
            <h5>Lista de Documentos</h5>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Documento</th>
                        <th>Pasta</th>
                        <th>Armário</th>
                        <th>Prédio</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = $res->fetch_assoc()) {
                        echo "<tr>
                                <td>".$row['id']."</td>
                                <td>".$row['titulo']."</td>
                                <td>".$row['pasta']."</td>
                                <td>".$row['armario']."</td>
                                <td>".$row['predio']."</td>
                                <td>
                                    <a href='?excluir=".$row['id']."' class='btn btn-danger btn-sm'>Excluir</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>

            <a href="index.php" class="btn btn-secondary mt-3">⬅ Voltar</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
