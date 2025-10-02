<?php
include("conexao.php");

// Inserir prédio
if (isset($_POST['salvar'])) {
    $nome = $_POST['nome'];
    $conn->query("INSERT INTO predios (nome) VALUES ('$nome')");
}

// Excluir prédio
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM predios WHERE id=$id");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Prédios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3>🏢 Gerenciar Prédios</h3>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-md-8">
                        <input type="text" name="nome" class="form-control" placeholder="Nome do prédio" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="salvar" class="btn btn-success w-100">Adicionar</button>
                    </div>
                </form>
                <hr>
                <h5>Lista de Prédios</h5>
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM predios");
                        while ($row = $res->fetch_assoc()) {
                            echo "<tr>
                                    <td>".$row['id']."</td>
                                    <td>".$row['nome']."</td>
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
