<?php
session_start();
require 'conexao.php'; // deve criar $conn = new mysqli(...)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if (empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos.";
    } else {
        // Prepara a query
        $sql = "SELECT ID_usuario, senha FROM usuario WHERE email = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            $erro = "Este email não pertence a nenhum usuário.";
        } else {
            $dado = $result->fetch_assoc();

            // Verifica a senha com password_verify
            if (password_verify($senha, $dado['senha'])) {
                $_SESSION['usuario'] = $dado['ID_usuario'];
                header("Location: dashboard.php");
                exit();
            } else {
                $erro = "Senha incorreta.";
            }
        }
    }
}
?>


<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <title>Faça seu login</title>
</head>
<body>
<nav class="navbar">
        <a href="#" class="logo">PHOTOCLUB</a>
        <div class="nav-links">
            <ul>
                <li class="active"><a href="index.php">Menu principal</a></li>
                <li><a href="about.html">Sobre nós</a></li>
                <li><a href="">Contato</a></li>
                <li><a href="">Galeria</a></li>
                <li><a href="cadastro.php">Cadastro</a></li>
            </ul>
        </div>
    </nav>

    <form method="POST" action="">
    <div class="container">
        <div class="login">
        <h1>Login</h1>
        <p><input value="<?php echo $_SESSION['email']; ?> " name="email" placeholder="E-mail" type="text"></p>
        <p><input name="senha" type="password"> </p>
        <p><input value="Entrar" type="submit"> </p>
        </div>
    </div>
    </form>
</body>
</html>