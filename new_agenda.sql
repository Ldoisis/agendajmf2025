-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 25/09/2025 às 13:08
-- Versão do servidor: 8.0.43-0ubuntu0.22.04.1
-- Versão do PHP: 8.1.2-1ubuntu2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `new_agenda`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_contatos`
--

CREATE TABLE `tb_contatos` (
  `id_contatos` int NOT NULL,
  `nome_contatos` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fone_contatos` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email_contatos` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `foto_contatos` varchar(254) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `id_user` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_contatos`
--

INSERT INTO `tb_contatos` (`id_contatos`, `nome_contatos`, `fone_contatos`, `email_contatos`, `foto_contatos`, `id_user`) VALUES
(37, 'Lorin Alves', '8533360000', 'lorin@gmail.com', 'avatar_padrao.png', 24),
(38, 'lorin', '8533481599', 'lorincom777@gmail.com', 'avatar_padrao.png', 24),
(39, 'eduardo vasquez', '8533481599', 'edu@bol.com.br', 'avatar_padrao.png', 23),
(40, 'izabela', '8533360000', 'isa@hotmail.com', '68c3059974d48.jpg', 23),
(41, 'lorin', '8540028922', 'alves@gmail.com', 'avatar-padrao.png', 22),
(42, 'lorin', '8540028922', 'lorin_alves@gmail.com', '68c95f3250b73.png', 22),
(43, 'Leandro', '85991446499', 'leandro@yahoo.com.br', '68cc324a80a1a.jpg', 22),
(44, 'José Alves', '889456998', 'ze@gmail.com', '68cc32d16a530.jpg', 22),
(45, 'Maria de Fátima', '85996321458', 'maria@outlook.com', '68cc32f5ca93e.jpg', 22),
(46, 'Gabriel', '889456998', 'gabriel@gmail.com', '68cc338a2aab5.jpg', 22),
(47, 'Joana Dark', '88994526312', 'jk@gmail.com', '68cc33e729250.jpg', 22);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int NOT NULL,
  `foto_user` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nome_user` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email_user` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `senha_user` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `foto_user`, `nome_user`, `email_user`, `senha_user`) VALUES
(18, 'avatar-padrao.png', 'lorin', 'alvedeeffd@g', '$2y$10$8o3gvVOoW1I3zAVey94pM.hcywoDPIUdTWxzeBZKzih4OPEZ/zzu.'),
(19, '68a74acf88517.png', 'lorin', 'alvedeeffd@g', '$2y$10$5GRFWEyrJb.rkyHoKrau/uyWfPfUZzoZ4Sth//PD7b4yPwOZnzo9C'),
(20, 'avatar-padrao.png', 'loro', 'lorincom777@gmail.com', '$2y$10$BPIvwhVSfdsDwUDUVAtnnuJ6tApCAahn9uMdGDdpAIw3OSih.JWp6'),
(21, 'avatar-padrao.png', 'lorin', 'alves77@gmail.com', '$2y$10$VnSXEeJrydYelimWjx7vYO7U6a4UKwCUo63OedEVZ5vgyA/sQY.1.'),
(22, 'avatar-padrao.png', 'Lorin', 'alves@gmail.com', '$2y$10$WNQ2SiZd8VRs9vKXojItcOx2pPKVpbHSjNrFWHRJVuJkVJA.A3lei'),
(23, '6672e8f568322.jpg', 'Leandro', 'leandro@gmail.com', '$2y$10$PS3z.6jh/ZcjCdEt8l5vpe7w3F0ktael/b3Fm6lSyKNoRvd4Y7X3e'),
(24, '68c2f78601135.jpg', 'Janderson Badin', 'badin@gmail.com', '$2y$10$lxZeHGb8K2b7g1xbsjpl5e2ez/Cd82vTc33546RrSTiY2Wz2XCH9G');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tb_contatos`
--
ALTER TABLE `tb_contatos`
  ADD PRIMARY KEY (`id_contatos`),
  ADD KEY `fk_id_usuario` (`id_user`);

--
-- Índices de tabela `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_contatos`
--
ALTER TABLE `tb_contatos`
  MODIFY `id_contatos` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de tabela `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tb_contatos`
--
ALTER TABLE `tb_contatos`
  ADD CONSTRAINT `fk_id_usuario` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
