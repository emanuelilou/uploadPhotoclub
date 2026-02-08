<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Photoclub</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
    <link rel="icon" type="image/jpg" href="figuras/icon.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
	<?php require 'conexao.php'; ?>
	<nav class="navbar">
        <a href="#" class="logo">PHOTOCLUB</a>
        <div class="nav-links">
            <ul>
                <li class="active"><a href="index.html">Menu principal</a></li>
                <li><a href="dashboard.php">Voltar</a></li>
			</ul>
        </div>
    </nav>

	<div class="w3-main w3-container" style="margin-left:270px;margin-top:130px;">
		<div class="w3-panel w3-padding-large w3-card-4 w3-light-grey">
			<div class="w3-code cssHigh notranslate">

				<?php
				date_default_timezone_set("America/Sao_Paulo");
				$data = date("d/m/Y H:i:s", time());
				echo "<p class='w3-small'>Acesso em: $data</p>";

				// Conexão
				$mysqli = new mysqli($hostname, $username, $password, $database);
				if ($mysqli->connect_error) {
					die("<strong>Falha de conexão: </strong>" . $mysqli->connect_error);
				}

				// Se o formulário foi enviado
				if ($_SERVER["REQUEST_METHOD"] == "POST") {
					$nome     = $_POST['nome'] ?? '';
					$cpf      = $_POST['cpf'] ?? '';
					$telefone = $_POST['telefone'] ?? '';
					$email    = $_POST['email'] ?? '';

					// Prepared statement para segurança
					$stmt = $mysqli->prepare("INSERT INTO membros (Nome, CPF, Telefone, Email) VALUES (?, ?, ?, ?)");
					$stmt->bind_param("ssss", $nome, $cpf, $telefone, $email);

					if ($stmt->execute()) {
						echo "<p style='color:green'>Membro cadastrado com sucesso!</p>";
						// Redireciona para a lista
						header("Location: membroLISTAR.php");
						exit;
					} else {
						echo "<p style='color:red'>Erro ao cadastrar: " . $mysqli->error . "</p>";
					}
					$stmt->close();
				}
				?>

				<div class="w3-responsive w3-card-4">
					<div class="w3-container w3-theme">
						<h2>Informe os dados do novo membro</h2>
					</div>
					<form class="w3-container" action="" method="post" enctype="multipart/form-data">
						<table class='w3-table-all'>
							<tr>
								<td style="width:50%;">
									<p>
										<label class="w3-text-IE"><b>Nome</b>*</label>
										<input class="w3-input w3-border w3-light-grey" name="nome" type="text" required>
									</p>
									<p>
										<label class="w3-text-IE"><b>CPF</b>*</label>
										<input class="w3-input w3-border w3-light-grey" name="cpf" type="text" maxlength="15" placeholder="000.000.000-00" required>
									</p>
									<p>
										<label class="w3-text-IE"><b>Telefone</b></label>
										<input class="w3-input w3-border w3-light-grey" name="telefone" type="tel" placeholder="(xx) xxxxx-xxxx" required>
									</p>
									<p>
										<label class="w3-text-IE"><b>Email</b></label>
										<input class="w3-input w3-border w3-light-grey" name="email" type="email" placeholder="seuemail@exemplo.com" required>
									</p>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="text-align:center">
									<p>
										<input type="submit" value="Adicionar" class="w3-btn w3-theme">
										<input type="button" value="Cancelar" class="w3-btn w3-theme" onclick="window.location.href='membroLISTAR.php'">
									</p>
								</td>
							</tr>
						</table>
					</form>
					<br>
				</div>
			</div>
		</div>
	</div>
</body>
</html>