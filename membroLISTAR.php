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
                <li class="active"><a href="index.php">Menu principal</a></li>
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
                $conn = new mysqli($hostname, $username, $password, $database);
                if ($conn->connect_error) {
                    die("<strong>Falha de conexão: </strong>" . $conn->connect_error);
                }

                // Select corrigido com LEFT JOIN
                $sql = "SELECT membros.ID_Membro,
                               membros.Nome,
                               membros.CPF,
                               membros.Telefone,
                               membros.Email,
                               membros.Data_Nasc,
                               turmas.Nome AS NomeTurma
                        FROM membros
                        LEFT JOIN turmas
                        ON membros.ID_Turma = turmas.ID_Turma
                        ORDER BY membros.Nome";

                $result = $conn->query($sql);
                echo "<div class='w3-responsive w3-card-4'>";

                if ($result && $result->num_rows > 0) {
                    echo "<table class='w3-table-all'>";
                    echo "<tr>
                            <th width='7%'>Código</th>
                            <th width='14%'>Nome</th>
                            <th width='14%'>CPF</th>
                            <th width='18%'>Telefone</th>
                            <th width='15%'>Email</th>
                            <th width='10%'>Nascimento</th>
                            <th width='15%'>Turma</th>
                            <th width='8%'>Idade</th>
                            <th width='7%'></th>
                            <th width='7%'></th>
                          </tr>";

                    while ($row = $result->fetch_assoc()) {
                        // Formata data de nascimento
                        $dataNasc = $row['Data_Nasc'];
                        $nova_data = "";
                        $idade = "";
                        if (!empty($dataNasc)) {
                            list($ano, $mes, $dia) = explode('-', $dataNasc);
                            $nova_data = $dia . '/' . $mes . '/' . $ano;

                            $hoje = mktime(0, 0, 0, date('m'), date('d'), date('Y'));
                            $nascimento = mktime(0, 0, 0, $mes, $dia, $ano);
                            $idade = floor((((($hoje - $nascimento) / 60) / 60) / 24) / 365.25);
                        }

                        $cod = $row["ID_Membro"];
                        echo "<tr>";
                        echo "<td>" . $cod . "</td>";
                        echo "<td>" . $row["Nome"] . "</td>";
                        echo "<td>" . $row["CPF"] . "</td>";
                        echo "<td>" . $row["Telefone"] . "</td>";
                        echo "<td>" . $row["Email"] . "</td>";
                        echo "<td>" . $nova_data . "</td>"; // Nascimento
                        echo "<td>" . ($row["NomeTurma"] ?? "Sem turma") . "</td>"; // Turma
                        echo "<td>" . $idade . "</td>";
                        echo "<td><a href='membroATUALIZAR.php?id=$cod'><i class='fa fa-pencil'></i> Atualizar</a></td>";
                        echo "<td><a href='membroEXCLUIR.php?id=$cod'><i class='fa fa-trash'></i> Excluir</a></td>";
                        echo "</tr>";
                    }

                    echo "</table>";
                    echo "</div>";
                } else {
                    echo "<p style='text-align:center'>Nenhum membro encontrado.</p>";
                }

                $conn->close();
                ?>
            </div>
        </div>
    </div>
</body>
</html>