<?php
$host = "localhost";
$user = "root"; // coloque seu usuário MySQL
$pass = "";     // coloque sua senha MySQL
$db   = "organizacao_docs"; // nome do banco já criado

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
