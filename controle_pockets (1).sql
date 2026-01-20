-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 20/01/2026 às 21:38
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
  `status_atual` varchar(20) DEFAULT 'EM_USO',
  `obs_acesso` varchar(20) DEFAULT 'ENTRADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `historico_custodia`
--

INSERT INTO `historico_custodia` (`id`, `data_hora`, `usuario_nome`, `pocket_id`, `patrimonio`, `hash_assinatura`, `inicio_almoco`, `fim_almoco`, `data_saida`, `status_atual`, `obs_acesso`) VALUES
(36, '2026-01-20 16:35:29', 'Rodrigo Santos Melo', 4, 'PAT-778899', 'c0c4b707d242f317dc18d2448b2c7be2fcc0ede6271e4e63a486e306b8873f26', '2026-01-20 16:35:37', '2026-01-20 16:35:39', '2026-01-20 16:35:43', 'FINALIZADO', 'ENTRADA'),
(37, '2026-01-20 16:35:58', 'Everson Zoio', 4, 'PAT-778899', 'ed71f9f9a1366bc46a7e0bf73120147503f8e71ff36d716995764f6b04cffe03', '2026-01-20 16:36:07', '2026-01-20 16:36:10', '2026-01-20 16:36:12', 'FINALIZADO', 'REACESSO'),
(38, '2026-01-20 16:36:21', 'Gustavo Bergson', 14, 'PAT-3270', '5c32244633c1b4a90e4b3e427414e73ee4d785fdd5b66ddfbcc92df55087b318', '2026-01-20 16:36:24', '2026-01-20 16:36:27', '2026-01-20 16:36:31', 'FINALIZADO', 'ENTRADA'),
(39, '2026-01-20 16:36:47', 'Gabriel Estrela', 8, 'PAT-778899', '47ed2e03f7e770e58e6fb2de9a62199c30ac35780b8b8ba2ebd0ae428926c569', '2026-01-20 16:36:49', '2026-01-20 16:36:50', '2026-01-20 16:36:52', 'FINALIZADO', 'ENTRADA'),
(40, '2026-01-20 16:37:29', 'Jose Soares', 12, 'PAT-3257', 'f3c6d6e5ba3e560586ba37a5afccdd10df9b047a2f6f60fded508cc2b8913bac', '2026-01-20 16:37:31', '2026-01-20 16:37:34', '2026-01-20 16:37:38', 'FINALIZADO', 'ENTRADA'),
(41, '2026-01-20 16:44:25', 'Leandro Albuquerque', 9, 'PAT-3239', '72283957acf6d7e6bdb710056414b5fd70da5f28d2f988d8a4589d97bd6a2b6c', '2026-01-20 16:44:27', '2026-01-20 16:44:28', '2026-01-20 16:44:31', 'FINALIZADO', 'ENTRADA'),
(42, '2026-01-20 16:46:28', 'Everson Zoio', 13, 'PAT-3258', 'e7613fa2782932de3a5547e736024fe0e236a064e4e18924ad3e5fd3b17f21f1', '2026-01-20 16:46:47', '2026-01-20 16:50:02', '2026-01-20 16:50:28', 'FINALIZADO', 'ENTRADA');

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
(121, 35, 'Gustavo Bergson', 'INICIO_ALMOCO', '2026-01-20 16:31:26', 4),
(122, 36, 'Rodrigo Santos Melo', 'LOGIN_ENTRADA', '2026-01-20 16:35:29', 4),
(123, 36, 'Rodrigo Santos Melo', 'INICIO_ALMOCO', '2026-01-20 16:35:37', 4),
(124, 36, 'Rodrigo Santos Melo', 'FIM_ALMOCO', '2026-01-20 16:35:39', 4),
(125, 36, 'Rodrigo Santos Melo', 'FINALIZAR_SAIDA', '2026-01-20 16:35:43', 4),
(126, 37, 'Everson Zoio', 'LOGIN_REACESSO', '2026-01-20 16:35:58', 4),
(127, 37, 'Everson Zoio', 'INICIO_ALMOCO', '2026-01-20 16:36:07', 4),
(128, 37, 'Everson Zoio', 'FIM_ALMOCO', '2026-01-20 16:36:10', 4),
(129, 37, 'Everson Zoio', 'FINALIZAR_SAIDA', '2026-01-20 16:36:12', 4),
(130, 38, 'Gustavo Bergson', 'LOGIN_ENTRADA', '2026-01-20 16:36:21', 14),
(131, 38, 'Gustavo Bergson', 'INICIO_ALMOCO', '2026-01-20 16:36:24', 14),
(132, 38, 'Gustavo Bergson', 'FIM_ALMOCO', '2026-01-20 16:36:27', 14),
(133, 38, 'Gustavo Bergson', 'FINALIZAR_SAIDA', '2026-01-20 16:36:31', 14),
(134, 39, 'Gabriel Estrela', 'LOGIN_ENTRADA', '2026-01-20 16:36:47', 8),
(135, 39, 'Gabriel Estrela', 'INICIO_ALMOCO', '2026-01-20 16:36:49', 8),
(136, 39, 'Gabriel Estrela', 'FIM_ALMOCO', '2026-01-20 16:36:50', 8),
(137, 39, 'Gabriel Estrela', 'FINALIZAR_SAIDA', '2026-01-20 16:36:52', 8),
(138, 40, 'Jose Soares', 'LOGIN_ENTRADA', '2026-01-20 16:37:29', 12),
(139, 40, 'Jose Soares', 'INICIO_ALMOCO', '2026-01-20 16:37:31', 12),
(140, 40, 'Jose Soares', 'FIM_ALMOCO', '2026-01-20 16:37:34', 12),
(141, 40, 'Jose Soares', 'FINALIZAR_SAIDA', '2026-01-20 16:37:38', 12),
(142, 41, 'Leandro Albuquerque', 'LOGIN_ENTRADA', '2026-01-20 16:44:25', 9),
(143, 41, 'Leandro Albuquerque', 'INICIO_ALMOCO', '2026-01-20 16:44:27', 9),
(144, 41, 'Leandro Albuquerque', 'FIM_ALMOCO', '2026-01-20 16:44:28', 9),
(145, 41, 'Leandro Albuquerque', 'FINALIZAR_SAIDA', '2026-01-20 16:44:31', 9),
(146, 42, 'Everson Zoio', 'LOGIN_ENTRADA', '2026-01-20 16:46:28', 13),
(147, 42, 'Everson Zoio', 'INICIO_ALMOCO', '2026-01-20 16:46:47', 13),
(148, 42, 'Everson Zoio', 'FIM_ALMOCO', '2026-01-20 16:50:02', 13),
(149, 42, 'Everson Zoio', 'FINALIZAR_SAIDA', '2026-01-20 16:50:28', 13);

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
(1, 'Administrador', 'adm', '1234', 'adm'),
(5, 'Rodrigo Santos Melo', 'rodrigo', '$2y$10$xmAru1t5fCblPLe64gdyB.6qVJW5yQHRLuNeO2zR6wbzSE4txsUlK', 'user'),
(6, 'Gustavo Bergson', 'gustavo', '$2y$10$F1te2aLmyE4R2a/iy3VlUeH40nPaGBxjr8jvAkY1ccc2O9p1bo/jG', 'user'),
(7, 'Gabriel Estrela', 'gabriel', '$2y$10$FiOF6O0PsjdPAUx7bd3Nn.nuUWfOwQFWoJK3z0V.YfrYtwjdx.APK', 'user'),
(8, 'Jose Soares', 'Jose', '$2y$10$.S4fXMa1IfAyaFAziBKdRuOTHfTN8ouDiPwrk4r3TklxmjEY3nYQe', 'user'),
(9, 'Everson Zoio', 'everson', '$2y$10$RNtEk6yLlwwdg47F4Sk7detm6ihwIhQ8h5HeNYZoVgHhCfMbZzaxu', 'user'),
(10, 'Leandro Albuquerque', 'Leandro', '$2y$10$YuIKfTMLGb5xwfwCHWAZ2e21pz2W0oHtOPx7OrAhDuUjDk7pzhvCu', 'user');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de tabela `logs_eventos`
--
ALTER TABLE `logs_eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
