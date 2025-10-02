<?php
session_start();
include("conexao.php");

if(isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $query = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    $query->bind_param("sss", $nome, $email, $senha);

    if($query->execute()) {
        $_SESSION['usuario_id'] = $conn->insert_id;
        $_SESSION['usuario_nome'] = $nome;
        header("Location: index.php");
        exit();
    } else {
        $erro = "Erro ao cadastrar usuário. E-mail já existe?";
    }
}
?>

<!-- Formulário similar ao login, mas com campos de cadastro -->
