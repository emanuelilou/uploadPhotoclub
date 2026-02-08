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
                <li><a href="about.html">Sobre nós</a></li>
                <li><a href="contact_POST.html">Se inscreva</a></li>
                <li><a href="contato.html">Contato</a></li>
                <li><a href="galeria.html">Galeria</a></li>
            </ul>
        </div>
    </nav>


	<!-- Conteúdo Principal: deslocado para direita em 270 pixels quando a sidebar é visível -->
	<div class="w3-main w3-container" style="margin-left:270px;margin-top:130px;">
		<div class="w3-panel w3-padding-large w3-card-4 w3-light-grey">
			<p class="w3-large">
			<div class="w3-code cssHigh notranslate">
				<!-- Acesso em:-->
				<?php

				date_default_timezone_set("America/Sao_Paulo");
				$data = date("d/m/Y H:i:s", time());
				echo "<p class='w3-small' > ";
				echo "Acesso em: ";
				echo $data;
				echo "</p> "
				?>

				<!-- Acesso ao BD-->
				<?php
				$id = $_GET['id']; //

				// Cria conexão
				$mysqli = new mysqli($hostname, $username, $password, $database);

				// Verifica conexão 
				if ($mysqli->connect_error) {
					die("<strong> Falha de conexão: </strong>" . $mysqli->connect_error);
				}

				// Faz Select na Base de Dados
				$sql = "SELECT ID_Membro, Nome, CPF, Telefone, Email, Data_nasc, ID_Turma FROM membros WHERE ID_Membro = $id";

				//Inicio DIV form
				echo "<div class='w3-responsive w3-card-4'>";
				if ($result = $mysqli->query($sql)) {   // Consulta ao BD ok
					if ($result->num_rows == 1) {          // Retorna 1 registro que será atualizado  
						$row = $result->fetch_assoc();

						$turma         = $row['ID_Turma'];
						$id_membro     = $row['ID_Membro'];
						$nome          = $row['Nome'];
						$CPF           = $row['CPF'];
						$telefone      = $row['Telefone'];
						$email         = $row['Email'];
						$dataNasc      = $row['Data_nasc'];

						$sqlG = "SELECT ID_Turma, Nome FROM turmas";
						$result = $mysqli->query($sqlG);
						$optionsEspec = array();

						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) {
								array_push($optionsEspec, "\t\t\t<option value='" . $row["ID_Turma"] . "'>" . $row["Nome"] . "</option>\n");
							}
						} else {
							echo "Erro executando SELECT: " . $mysqli->connect_error;
						}

				?>
						<div class="w3-container w3-theme">
							<h2>Altere os dados do Membro. = [<?php echo $id_membro; ?>]</h2>
						</div>
						<form class="w3-container" action="membroATUALIZAR_exe.php" method="post" enctype="multipart/form-data">
							<table class='w3-table-all'>
								<tr>
									<td style="width:50%;">
										<p>
											<input type="hidden" id="Id" name="Id" value="<?php echo $id_membro; ?>">
										<p>
										<label class="w3-text-IE"><b>Nome</b></label>
										<input class="w3-input w3-border w3-light-grey " name="Nome" type="text" value="<?php echo $nome; ?>" required>
										</p>
										<p>
										<label class="w3-text-IE"><b>CPF</b>*</label>
										<input class="w3-input w3-border w3-light-grey " name="CPF" id="CPF" type="text" maxlength="15" placeholder="CPF 000.000.00-00" title="Digite o CPF no formato 000.000.000-00" value="<?php echo $CPF; ?>">
										</p>
										<p>
										<label class="w3-text-IE"><b>Telefone</b></label>
										<input class="w3-input w3-border w3-light-grey " name="telefone" type="tel" placeholder="(xx) xxxxx-xxxx" title="Digite o telefone no formato (xx) xxxxx-xxxx" value="<?php echo $telefone; ?>" required>
										</p>										
										<p>
										<label class="w3-text-IE"><b>Email</b></label>
										<input class="w3-input w3-border w3-light-grey " name="email" type="email" placeholder="seuemail@exemplo.com" title="Digite um endereço de email válido" value="<?php echo $email; ?>" required>
										</p>										
										<p>
										<label class="w3-text-IE"><b>Data de Nascimento</b></label>
										<input class="w3-input w3-border w3-light-grey " name="Data_nasc" type="date" placeholder="dd/mm/aaaa" title="dd/mm/aaaa" title="Formato: dd/mm/aaaa" value="<?php echo $dataNasc; ?>">
										</p>

										<p><label class="w3-text-IE"><b>Turma</b>*</label>
											<select name="Turma" id="Turma" class="w3-input w3-border w3-light-grey " required>
											<?php
											foreach ($optionsEspec as $key => $value) {
												echo $value;
											}
											?>
											</select>
										</p>

									</td>
								</tr>
								<tr>
									<td colspan="2" style="text-align:center">
									<p>
										<input type="submit" value="Alterar" class="w3-btn w3-red">
										<input type="button" value="Cancelar" class="w3-btn w3-theme" onclick="window.location.href='membroLISTAR.php'">
									</p>
									</td>
								</tr>
							</table>
							<br>
						</form>
					<?php
					} else { ?>
						<div class="w3-container w3-theme">
							<h2>Membro inexistente</h2>
						</div>
						<br>
				<?php
					}
				} else {					
					echo "<p style='text-align:center'>Erro executando UPDATE: " . $mysqli->connect_error . "</p>";
				}
				echo "</div>"; //Fim form
				$mysqli->close(); //Encerra conexao com o BD
				?>
			</div>
			</p>
		</div>
	</div>
</body>

</html>