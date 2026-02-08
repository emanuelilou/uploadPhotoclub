<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
require 'conexao.php';
$result = $mysqli->query("SELECT * FROM membros");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Photoclub</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">Photoclub</a>
    <a href="logout.php" class="btn btn-outline-light">Sair</a>
  </div>
</nav>

<div class="container mt-4">
  <h1>Gerenciamento de Membros</h1>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th><th>Nome</th><th>Email</th><th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['ID_Membro'] ?></td>
        <td><?= $row['Nome'] ?></td>
        <td><?= $row['Email'] ?></td>
        <td>
          <a href="membroATUALIZAR.php?id=<?= $row['ID_Membro'] ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="membroEXCLUIR.php?id=<?= $row['ID_Membro'] ?>" class="btn btn-sm btn-danger">Excluir</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <a href="membroINCLUIR.php" class="btn btn-success">Adicionar Membro</a>
  <a href="membroLISTAR.php" class="btn btn-success">Listar Membros</a>
</div>
</div>

<footer class="bg-dark text-light text-center py-3 mt-4">
  <small>&copy; 2025 Photoclub</small>
</footer>
</body>
</html>