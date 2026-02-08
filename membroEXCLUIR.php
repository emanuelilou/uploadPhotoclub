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
	<br><br>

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

				$id = $_GET['id'] ?? 0;

				// Busca o membro
				$sql = "SELECT membros.ID_Membro, 
                               membros.Nome, 
                               membros.CPF, 
                               membros.Telefone, 
                               membros.Email, 
                               membros.Data_nasc, 
                               turmas.ID_Turma, 
                               turmas.Nome AS NomeTurma
                        FROM membros
                        LEFT JOIN turmas ON membros.ID_Turma = turmas.ID_Turma
                        WHERE membros.ID_Membro = $id";

				echo "<div class='w3-responsive w3-card-4'>";
				if ($result = $mysqli->query($sql)) {
					if ($result->num_rows == 1) {
						$row = $result->fetch_assoc();
						$dataN = explode('-', $row["Data_nasc"]);
						$nova_data = $row["Data_nasc"] ? $dataN[2] . '/' . $dataN[1] . '/' . $dataN[0] : "";
				?>
						<div class="w3-container w3-theme">
							<h2>Confirma exclusão do Membro [<?php echo $row['ID_Membro']; ?>]?</h2>
						</div>
						<form class="w3-container" action="membroEXCLUIR_exe.php" method="post">
							<input type="hidden" id="Id" name="Id" value="<?php echo $row['ID_Membro']; ?>">
							<p><b>Nome:</b> <?php echo $row['Nome']; ?></p>
							<p><b>CPF:</b> <?php echo $row['CPF']; ?></p>
							<p><b>Telefone:</b> <?php echo $row['Telefone']; ?></p>
							<p><b>Email:</b> <?php echo $row['Email']; ?></p>
							<p><b>Data de Nascimento:</b> <?php echo $nova_data; ?></p>
							<p><b>Turma:</b> <?php echo $row['NomeTurma'] ?? "Sem turma"; ?></p>

							<p style="text-align:center">
								<input type="submit" value="Confirmar Exclusão" class="w3-btn w3-red">
								<input type="button" value="Cancelar" class="w3-btn w3-theme" onclick="window.location.href='membroLISTAR.php'">
							</p>
						</form>
				<?php
					} else {
						echo "<div class='w3-container w3-theme'><h2>Membro inexistente</h2></div>";
					}
				} else {
					echo "<p style='text-align:center'>Erro executando SELECT: " . $mysqli->error . "</p>";
				}
				echo "</div>";
				$mysqli->close();
				?>
			</div>
		</div>
	</div>
</body>
</html>