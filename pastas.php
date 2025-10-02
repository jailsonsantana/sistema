<?php
include("conexao.php");

// Inserir pasta
if (isset($_POST['salvar'])) {
    $nome = $_POST['nome'];
    $armario_id = $_POST['armario_id'];
    $conn->query("INSERT INTO pastas (nome, armario_id) VALUES ('$nome','$armario_id')");
}

// Excluir pasta
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM pastas WHERE id=$id");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pastas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3>📁 Gerenciar Pastas</h3>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="nome" class="form-control" placeholder="Nome da pasta" required>
                    </div>
                    <div class="col-md-5">
                        <select name="armario_id" class="form-control" required>
                            <option value="">Selecione o Armário</option>
                            <?php
                            $res = $conn->query("SELECT * FROM armarios");
                            while ($row = $res->fetch_assoc()) {
                                echo "<option value='".$row['id']."'>".$row['nome']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="salvar" class="btn btn-success w-100">Adicionar</button>
                    </div>
                </form>
                <hr>
                <h5>Lista de Pastas</h5>
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Armário</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT pastas.id, pastas.nome, armarios.nome as armario 
                                             FROM pastas JOIN armarios ON pastas.armario_id=armarios.id");
                        while ($row = $res->fetch_assoc()) {
                            echo "<tr>
                                    <td>".$row['id']."</td>
                                    <td>".$row['nome']."</td>
                                    <td>".$row['armario']."</td>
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
</body>
</html>
