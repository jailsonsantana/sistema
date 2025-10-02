<?php
session_start();
include("conexao.php");

if(isset($_POST['entrar'])) {
    $cpf = trim($_POST['cpf']);
    $senha = $_POST['senha'];

    // Buscar usuário por CPF
    $stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE cpf = ?");
    $stmt->bind_param("s", $cpf);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0) {
        $usuario = $res->fetch_assoc();
        // Comparação direta com senha em texto puro
        if($senha === $usuario['senha']) {
            // Login ok
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            header("Location: index.php");
            exit();
        } else {
            $erro = "CPF ou senha incorretos.";
        }
    } else {
        $erro = "CPF ou senha incorretos.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow">
        <div class="card-header bg-primary text-white text-center"><h4>Login</h4></div>
        <div class="card-body">
          <?php if(isset($erro)) echo "<div class='alert alert-danger'>".htmlspecialchars($erro)."</div>"; ?>
          <form method="post">
            <div class="mb-3">
              <input type="text" name="cpf" class="form-control" placeholder="CPF" required>
            </div>
            <div class="mb-3">
              <input type="password" name="senha" class="form-control" placeholder="Senha" required>
            </div>
            <button type="submit" name="entrar" class="btn btn-primary w-100">Entrar</button>
          </form>
        </div>
        <div class="card-footer text-center">
          Não possui conta? <a href="register.php">Cadastre-se</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
