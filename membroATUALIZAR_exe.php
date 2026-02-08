<?php
require 'conexao.php';

$mysqli = new mysqli($hostname, $username, $password, $database);
if ($mysqli->connect_error) {
    die("Falha de conexão: " . $mysqli->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id        = $_POST['Id'];
    $nome      = $_POST['Nome'];
    $cpf       = $_POST['CPF'];
    $telefone  = $_POST['telefone'];
    $email     = $_POST['email'];
    $dataNasc  = $_POST['Data_nasc'];
    $turma     = $_POST['Turma'];

    // Prepared statement para segurança
    $stmt = $mysqli->prepare("UPDATE membros 
                              SET Nome=?, CPF=?, Telefone=?, Email=?, Data_nasc=?, ID_Turma=? 
                              WHERE ID_Membro=?");
    $stmt->bind_param("ssssssi", $nome, $cpf, $telefone, $email, $dataNasc, $turma, $id);

    if ($stmt->execute()) {
        // Redireciona para a listagem após atualizar
        header("Location: membroLISTAR.php");
        exit;
    } else {
        echo "Erro ao atualizar: " . $mysqli->error;
    }

    $stmt->close();
}

$mysqli->close();
?>