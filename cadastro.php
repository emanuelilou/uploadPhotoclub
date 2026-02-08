<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/jpg" href="figuras/icon.jpg">
    <link rel="stylesheet" href="css/style.css" type="text/css">

    <title>Cadastro Photoclub</title>
</head>
<body class="cadastro"> 
        <nav class="navbar">
        <a href="#" class="logo">PHOTOCLUB</a>
        <div class="nav-links">
            <ul>
                <li class="active"><a href="index.php">Menu principal</a></li>
                <li><a href="about.html">Sobre nós</a></li>
                <li><a href="">Contato</a></li>
                <li><a href="">Galeria</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="cadastro.php">Cadastro</a></li>
            </ul>
        </div>
    </nav>
    <div class="form">
<form action="cadastro.php" method="POST">
  <label for="nome">Email:</label>
  <input type="text" id="email" name="email" required>

  <label for="login">Login:</label>
  <input type="text" id="login" name="login" required>

  <label for="senha">Senha:</label>
  <input type="password" id="senha" name="senha" required>

 <button type="submit">Cadastrar</button>
</form>
</div>

<?php
session_start();
require 'conexao.php';

$conn = new mysqli($hostname, $username, $password, $database);
if ($conn->connect_error) {
    die("Falha de conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email  = trim($_POST['email'] ?? '');
    $login  = trim($_POST['login'] ?? '');
    $senha  = trim($_POST['senha'] ?? '');

    // 🔎 Validação: não permitir campos vazios
    if (empty($email) || empty($login) || empty($senha)) {
        $_SESSION['mensagem'] = "Todos os campos são obrigatórios.";
        header("Location: index.php");
        exit();
    }

    // Cria hash seguro da senha
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    // Prepara e executa o INSERT
    $sql = "INSERT INTO usuario (email, login, senha) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $email, $login, $hash);

    if ($stmt->execute()) {
        $_SESSION['mensagem'] = "Cadastro realizado com sucesso!";
    } else {
        $_SESSION['mensagem'] = "Erro ao cadastrar: " . $stmt->error;
    }

    header("Location: index.php");
    exit();
}
?>

</body>
</html>