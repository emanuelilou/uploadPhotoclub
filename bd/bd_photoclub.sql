-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29/11/2025 às 15:51
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `photoclub`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tabdisciplinas`
--

CREATE TABLE `tabdisciplinas` (
  `ID_Discp` int(11) NOT NULL,
  `Discp_nome` varchar(50) DEFAULT NULL,
  `Ementa` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Despejando dados para a tabela `tabdisciplinas`
--

INSERT INTO `tabdisciplinas` (`ID_Discp`, `Discp_nome`, `Ementa`) VALUES
(10, 'Adobe Photoshop', 'Objetivos:\r\n- Introduzir ferramentas e recursos essenciais do Photoshop.\r\n- Desenvolver habilidades de edição, manipulação e criação de imagens digitais.\r\n- Capacitar o estudante a aplicar técnicas de pós-produção em fotografia e design gráfico.\r\nConteúdo:\r\n- Interface e organização de arquivos\r\n- Ferramentas básicas de seleção, corte e transformação\r\n- Ajustes de cor, luz e contraste\r\n- Camadas, máscaras e filtros\r\n- Retoque fotográfico e manipulação criativa\r\n- Produção de peças gráficas e preparação para impressão/web\r\nMetodologia:\r\nAulas demonstrativas, exercícios práticos, análise de projetos e desenvolvimento de portfólio.\r\nAvaliação:\r\nExercícios práticos, participação e projeto final (peça gráfica ou ensaio fotográfico editado).'),
(40, 'Fotografia', 'Objetivos:\n- Introduzir fundamentos técnicos e estéticos da fotografia.\n- Desenvolver percepção visual e narrativa fotográfica.\n- Capacitar para produção e análise crítica de imagens.\nConteúdo:\n- História e evolução da fotografia\n- Equipamentos e técnicas de exposição\n- Composição e linguagem visual\n- Prática em diferentes gêneros (retrato, paisagem, documental)\n- Introdução à edição digital e ética fotográfica'),
(50, 'Composição', 'Objetivos:\r\n- Desenvolver o olhar crítico e criativo na construção da imagem fotográfica.\r\n- Explorar princípios de composição para fortalecer narrativa visual e impacto estético.\r\n- Capacitar o estudante a aplicar técnicas de enquadramento e organização visual em diferentes contextos.\r\nConteúdo:\r\n- Fundamentos da composição: regra dos terços, linhas, formas e equilíbrio\r\n- Uso da luz e da cor na construção da imagem\r\n- Perspectiva, profundidade e planos fotográficos\r\n- Ritmo, simetria, contraste e minimalismo\r\n- Composição aplicada em retrato, paisagem e fotografia documental\r\nMetodologia:\r\nAulas teóricas, análise de imagens, exercícios práticos em campo e produção de portfólio.\r\nAvaliação:\r\nExercícios práticos, participação em debates e projeto final (ensaio fotográfico com foco em composição).');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tabmembros`
--

CREATE TABLE `tabmembros` (
  `ID_membro` int(11) NOT NULL,
  `Membro_nome` varchar(50) NOT NULL,
  `Membro_idade` int(11) DEFAULT NULL,
  `Membro_telefone` varchar(15) DEFAULT NULL,
  `Membro_email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Despejando dados para a tabela `tabmembros`
--

INSERT INTO `tabmembros` (`ID_membro`, `Membro_nome`, `Membro_idade`, `Membro_telefone`, `Membro_email`) VALUES
(1, 'Silvana', 26, '123456789', 'silvana_al@gmail.com'),
(2, 'Rogerio', 17, '135791357', 'rog_gor@gmail.com'),
(3, 'Carla', 35, '7823640982', 'carlaklir@gmail.com'),
(4, 'Fernando', 22, '873829104', 'fer_nando@gmail.com');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tabturmas`
--

CREATE TABLE `tabturmas` (
  `ID_Turma` int(11) NOT NULL,
  `ID_Discp` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tabdisciplinas`
--
ALTER TABLE `tabdisciplinas`
  ADD PRIMARY KEY (`ID_Discp`);

--
-- Índices de tabela `tabmembros`
--
ALTER TABLE `tabmembros`
  ADD PRIMARY KEY (`ID_membro`);

--
-- Índices de tabela `tabturmas`
--
ALTER TABLE `tabturmas`
  ADD PRIMARY KEY (`ID_Turma`),
  ADD KEY `ID_Discp` (`ID_Discp`);

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tabturmas`
--
ALTER TABLE `tabturmas`
  ADD CONSTRAINT `tabturmas_ibfk_1` FOREIGN KEY (`ID_Discp`) REFERENCES `tabdisciplinas` (`ID_Discp`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
