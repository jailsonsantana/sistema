<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "organizacao_docs"; // Coloque o nome correto do seu banco

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
