-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 20/01/2026 às 18:39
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
-- Banco de dados: `controle_pockets`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipamentos`
--

CREATE TABLE `equipamentos` (
  `id_pocket` int(11) NOT NULL,
  `numero_patrimonio` varchar(50) DEFAULT NULL,
  `status` enum('disponivel','em_uso') DEFAULT 'disponivel'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `equipamentos`
--

INSERT INTO `equipamentos` (`id_pocket`, `numero_patrimonio`, `status`) VALUES
(1, 'PAT-312312', 'disponivel');

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico_custodia`
--

CREATE TABLE `historico_custodia` (
  `id` int(11) NOT NULL,
  `data_hora` datetime DEFAULT current_timestamp(),
  `usuario_nome` varchar(100) DEFAULT NULL,
  `pocket_id` int(11) DEFAULT NULL,
  `patrimonio` varchar(50) DEFAULT NULL,
  `hash_assinatura` varchar(64) DEFAULT NULL,
  `inicio_almoco` datetime DEFAULT NULL,
  `fim_almoco` datetime DEFAULT NULL,
  `data_saida` datetime DEFAULT NULL,
  `status_atual` varchar(20) DEFAULT 'EM_USO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `historico_custodia`
--

INSERT INTO `historico_custodia` (`id`, `data_hora`, `usuario_nome`, `pocket_id`, `patrimonio`, `hash_assinatura`, `inicio_almoco`, `fim_almoco`, `data_saida`, `status_atual`) VALUES
(10, '2026-01-20 13:29:55', 'Administrador', 12, 'PAT-3257', '1204f787427ddf284bea46c1cb37e95059ea4b8541c7f72118a143d5c39fad71', '2026-01-20 13:33:21', '2026-01-20 13:34:01', '2026-01-20 13:34:07', 'DISPONIVEL'),
(11, '2026-01-20 13:36:20', 'Administrador', 12, 'PAT-3257', 'df66618529dc4480b5af01abf78663bfe928b2ebd982419fe41cb016e594bd1f', '2026-01-20 13:37:10', '2026-01-20 13:37:30', '2026-01-20 13:37:43', 'DISPONIVEL'),
(12, '2026-01-20 13:39:58', 'Administrador', 12, 'PAT-3257', 'd32bf9814ab312a1a236deb0430cd5e34b066c3b182c3385b370aea8d15fd18d', '2026-01-20 13:40:25', '2026-01-20 13:40:31', '2026-01-20 13:40:56', 'DISPONIVEL'),
(13, '2026-01-20 14:12:14', 'Administrador', 13, 'NÃO CADASTRADO', '50c4d93acade8e2660b0513fdf77da596da7481db6adef6780a8ae0d58da49fd', '2026-01-20 14:12:29', '2026-01-20 14:12:40', '2026-01-20 14:12:56', 'DISPONIVEL'),
(14, '2026-01-20 14:16:43', 'Administrador', 13, 'NÃO CADASTRADO', '0c1df6bd1b9f84c25c756080c04f507808efb7a74e565c17cfa96151604458d3', '2026-01-20 14:17:15', '2026-01-20 14:17:46', '2026-01-20 14:18:09', 'DISPONIVEL'),
(15, '2026-01-20 14:24:56', 'Administrador', 13, 'NÃO CADASTRADO', '707081657aff9da005b124787314ea6509dff03f52885b502db18cd27154164e', '2026-01-20 14:25:04', '2026-01-20 14:28:03', '2026-01-20 14:28:10', 'DISPONIVEL'),
(16, '2026-01-20 14:28:42', 'Administrador', 13, 'NÃO CADASTRADO', 'ad1b2ea96b7c15a6fb5cab29c4827f1ae2cb77bc0d4ded2c13315f82aaae8c0a', '2026-01-20 14:29:01', '2026-01-20 14:29:11', '2026-01-20 14:29:29', 'DISPONIVEL'),
(17, '2026-01-20 14:30:11', 'Administrador', 13, 'NÃO CADASTRADO', '3cc15f03413786be8b3e819fce191e2f12244c8a518298e7f9743f726dcf486a', '2026-01-20 14:30:24', '2026-01-20 14:30:33', '2026-01-20 14:30:58', 'DISPONIVEL'),
(18, '2026-01-20 14:31:36', 'Administrador', 13, 'NÃO CADASTRADO', '9c2096e4f04d70715b6d27838e2ea54ba81813b1928b5fe20e9af70384b6ca8b', '2026-01-20 14:31:46', '2026-01-20 14:31:57', '2026-01-20 14:32:10', 'DISPONIVEL'),
(19, '2026-01-20 14:35:58', 'Administrador', 12, 'PAT-3257', '5a0abcf8ea2c0452ff1518090282d4575e020523405eda2217610a66e38224cf', '2026-01-20 14:36:04', '2026-01-20 14:38:12', '2026-01-20 14:38:17', 'DISPONIVEL');

-- --------------------------------------------------------

--
-- Estrutura para tabela `logs_eventos`
--

CREATE TABLE `logs_eventos` (
  `id` int(11) NOT NULL,
  `registro_id` int(11) DEFAULT NULL,
  `usuario_nome` varchar(100) DEFAULT NULL,
  `evento` varchar(100) DEFAULT NULL,
  `data_hora` datetime DEFAULT current_timestamp(),
  `pocket_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `logs_eventos`
--

INSERT INTO `logs_eventos` (`id`, `registro_id`, `usuario_nome`, `evento`, `data_hora`, `pocket_id`) VALUES
(24, 10, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 13:29:55', 12),
(25, 10, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 13:33:21', 12),
(26, 10, 'Administrador', 'FIM_ALMOCO', '2026-01-20 13:34:01', 12),
(27, 10, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 13:34:07', 12),
(28, 11, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 13:36:20', 12),
(29, 11, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 13:37:10', 12),
(30, 11, 'Administrador', 'FIM_ALMOCO', '2026-01-20 13:37:30', 12),
(31, 11, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 13:37:43', 12),
(32, 12, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 13:39:58', 12),
(33, 12, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 13:40:25', 12),
(34, 12, 'Administrador', 'FIM_ALMOCO', '2026-01-20 13:40:31', 12),
(35, 12, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 13:40:56', 12),
(36, 13, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 14:12:14', 13),
(37, 13, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 14:12:29', 13),
(38, 13, 'Administrador', 'FIM_ALMOCO', '2026-01-20 14:12:40', 13),
(39, 13, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 14:12:56', 13),
(40, 14, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 14:16:43', 13),
(41, 14, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 14:17:15', 13),
(42, 14, 'Administrador', 'FIM_ALMOCO', '2026-01-20 14:17:46', 13),
(43, 14, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 14:18:09', 13),
(44, 15, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 14:24:56', 13),
(45, 15, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 14:25:04', 13),
(46, 15, 'Administrador', 'FIM_ALMOCO', '2026-01-20 14:28:03', 13),
(47, 15, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 14:28:10', 13),
(48, 16, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 14:28:42', 13),
(49, 16, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 14:29:01', 13),
(50, 16, 'Administrador', 'FIM_ALMOCO', '2026-01-20 14:29:11', 13),
(51, 16, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 14:29:29', 13),
(52, 17, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 14:30:11', 13),
(53, 17, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 14:30:24', 13),
(54, 17, 'Administrador', 'FIM_ALMOCO', '2026-01-20 14:30:33', 13),
(55, 17, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 14:30:58', 13),
(56, 18, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 14:31:36', 13),
(57, 18, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 14:31:46', 13),
(58, 18, 'Administrador', 'FIM_ALMOCO', '2026-01-20 14:31:57', 13),
(59, 18, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 14:32:10', 13),
(60, 19, 'Administrador', 'LOGIN_RETIRADA_EQUIPAMENTO', '2026-01-20 14:35:58', 12),
(61, 19, 'Administrador', 'INICIO_ALMOCO', '2026-01-20 14:36:04', 12),
(62, 19, 'Administrador', 'FIM_ALMOCO', '2026-01-20 14:38:12', 12),
(63, 19, 'Administrador', 'FINALIZAR_SAIDA', '2026-01-20 14:38:17', 12);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome_completo` varchar(100) DEFAULT NULL,
  `login` varchar(50) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `nivel` enum('user','adm') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome_completo`, `login`, `senha`, `nivel`) VALUES
(1, 'Administrador', 'adm', '1234', 'adm');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `equipamentos`
--
ALTER TABLE `equipamentos`
  ADD PRIMARY KEY (`id_pocket`);

--
-- Índices de tabela `historico_custodia`
--
ALTER TABLE `historico_custodia`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `logs_eventos`
--
ALTER TABLE `logs_eventos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `historico_custodia`
--
ALTER TABLE `historico_custodia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de tabela `logs_eventos`
--
ALTER TABLE `logs_eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
