<?php
require 'conexao.php';

$mysqli = new mysqli($hostname, $username, $password, $database);
if ($mysqli->connect_error) {
    die("Falha de conexão: " . $mysqli->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) $_POST['Id'];

    $stmt = $mysqli->prepare("DELETE FROM membros WHERE ID_Membro = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: membroLISTAR.php");
        exit;
    } else {
        echo "Erro ao excluir: " . $mysqli->error;
    }

    $stmt->close();
}

$mysqli->close();
?>