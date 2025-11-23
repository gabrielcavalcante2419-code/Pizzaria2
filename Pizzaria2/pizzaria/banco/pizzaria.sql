-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 18/06/2025 às 08:37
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
-- Banco de dados: `pizzaria`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `bebidas`
--

CREATE TABLE `bebidas` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(6,2) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `bebidas`
--

INSERT INTO `bebidas` (`id`, `nome`, `descricao`, `preco`, `imagem`) VALUES
(3, 'Coca Cola ', 'coca cola normal', 9.00, '../frontend/uploads/coca_cola__6851baa572d07.png'),
(8, 'Suco de Laranja', 'Suco de laranja da fruta', 6.00, '../frontend/uploads/suco_de_laranja_6851babaeb1db.png');

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens_pedido`
--

CREATE TABLE `itens_pedido` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) DEFAULT NULL,
  `nome_item` varchar(255) DEFAULT NULL,
  `preco_unitario` decimal(10,2) DEFAULT NULL,
  `quantidade` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `itens_pedido`
--

INSERT INTO `itens_pedido` (`id`, `pedido_id`, `nome_item`, `preco_unitario`, `quantidade`, `subtotal`) VALUES
(1, 1, 'Suco de Laranja', 6.00, 2, 12.00),
(2, 2, 'Muçarela - P', 20.00, 8, 160.00),
(3, 2, 'Portuguesa  - P', 20.00, 5, 100.00),
(4, 3, 'Calabresa - P', 20.00, 3, 60.00),
(5, 3, 'Calabresa - M', 25.00, 2, 50.00),
(6, 3, 'Muçarela - G', 32.00, 3, 96.00),
(7, 3, 'Portuguesa  - G', 35.00, 3, 105.00),
(8, 4, 'Calabresa - P', 20.00, 2, 40.00),
(9, 4, 'Suco de Laranja', 6.00, 3, 18.00),
(10, 4, 'Coca Cola', 9.00, 3, 27.00),
(11, 5, 'Calabresa - P', 20.00, 4, 80.00),
(12, 6, 'Calabresa - P', 20.00, 3, 60.00),
(13, 6, 'Muçarela - P', 20.00, 2, 40.00),
(14, 6, 'Portuguesa  - P', 20.00, 3, 60.00),
(15, 7, 'Portuguesa  - P', 20.00, 1, 20.00),
(16, 7, 'Calabresa - P', 20.00, 9, 180.00),
(17, 8, 'Calabresa - P', 20.00, 3, 60.00),
(18, 9, 'Chocolate com Morango - P', 20.00, 9, 180.00),
(19, 9, 'Banana - P', 20.00, 11, 220.00),
(20, 9, 'Prestigo - P', 20.00, 13, 260.00),
(21, 9, 'Romeu e Julienta - P', 20.00, 7, 140.00),
(22, 9, 'Brigadeiro - P', 45.00, 8, 360.00),
(23, 10, 'Coca Cola', 9.00, 20, 180.00),
(37, 12, 'Muçarela - P', 20.00, 21, 420.00),
(38, 13, 'Calabresa - P', 20.00, 7, 140.00),
(39, 14, 'Portuguesa  - P', 20.00, 10, 200.00),
(40, 15, 'Calabresa - P', 20.00, 5, 100.00),
(41, 15, 'Muçarela - P', 20.00, 4, 80.00),
(42, 16, 'Muçarela - P', 20.00, 6, 120.00),
(43, 17, 'Muçarela - P', 20.00, 6, 120.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `acao` text NOT NULL,
  `data_hora` datetime DEFAULT current_timestamp(),
  `ip` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `logs`
--

INSERT INTO `logs` (`id`, `usuario_id`, `acao`, `data_hora`, `ip`) VALUES
(77, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-05-28 22:48:47', '::1'),
(78, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-05-29 00:07:31', '::1'),
(79, 11, 'Login 2FA - Pergunta exibida: cep', '2025-05-29 00:10:15', '::1'),
(80, 11, 'Excluiu o usuário ID ', '2025-05-29 15:43:53', '::1'),
(81, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-05-29 16:18:04', '::1'),
(82, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-03 23:24:00', '::1'),
(83, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-03 23:34:34', '::1'),
(84, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-03 23:37:58', '::1'),
(85, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-03 23:41:05', '::1'),
(86, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-03 23:59:54', '::1'),
(87, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-04 00:00:04', '::1'),
(88, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-04 00:03:53', '::1'),
(89, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-04 02:00:49', '::1'),
(90, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-04 02:01:17', '::1'),
(91, NULL, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-04 14:12:46', '::1'),
(92, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-04 14:13:26', '::1'),
(93, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-04 14:13:45', '::1'),
(94, NULL, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-04 14:37:18', '::1'),
(95, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-04 14:41:01', '::1'),
(96, 11, 'Saída', '2025-06-04 14:44:25', NULL),
(97, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-04 14:44:33', '::1'),
(98, 11, 'Saída', '2025-06-04 18:12:14', NULL),
(99, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-04 18:12:47', '::1'),
(100, 11, 'Saída', '2025-06-05 22:20:50', NULL),
(101, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-05 22:25:10', '::1'),
(102, NULL, 'Saída', '2025-06-05 22:25:19', NULL),
(103, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-05 22:25:25', '::1'),
(104, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-05 22:25:41', '::1'),
(105, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-05 22:25:42', '::1'),
(106, 11, 'Saída', '2025-06-06 02:46:32', NULL),
(107, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-06 02:53:03', '::1'),
(108, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-06 02:53:07', '::1'),
(109, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-06 04:49:39', '::1'),
(110, 11, 'Saída', '2025-06-06 16:50:00', NULL),
(111, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-06 17:03:19', '::1'),
(112, 11, 'Excluiu o usuário ID ', '2025-06-06 17:03:32', '::1'),
(113, 11, 'Excluiu o usuário ID ', '2025-06-06 17:03:34', '::1'),
(114, 11, 'Excluiu o usuário ID ', '2025-06-06 17:03:36', '::1'),
(115, 11, 'Excluiu o usuário ID ', '2025-06-06 17:03:38', '::1'),
(116, 11, 'Excluiu o usuário ID ', '2025-06-06 17:03:42', '::1'),
(117, 11, 'Excluiu o usuário ID ', '2025-06-06 17:03:43', '::1'),
(118, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-06 17:03:58', '::1'),
(119, 11, 'Saída', '2025-06-06 17:04:18', NULL),
(120, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-06 17:05:05', '::1'),
(121, 11, 'Excluiu o usuário ID ', '2025-06-06 17:08:48', '::1'),
(122, 11, 'Excluiu o usuário ID ', '2025-06-06 17:13:48', '::1'),
(123, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-06 17:14:33', '::1'),
(124, 11, 'Saída', '2025-06-07 16:31:02', NULL),
(125, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-07 16:31:18', '::1'),
(126, NULL, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-07 16:59:04', '::1'),
(127, 11, 'Saída', '2025-06-07 17:00:38', NULL),
(128, NULL, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-07 17:00:44', '::1'),
(129, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-07 17:01:14', '::1'),
(130, NULL, 'Saída', '2025-06-07 17:19:27', NULL),
(131, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-07 17:19:46', '::1'),
(132, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-11 12:12:40', '::1'),
(133, 11, 'Saída', '2025-06-15 18:07:22', NULL),
(134, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-15 18:16:51', '::1'),
(135, NULL, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-15 18:17:02', '::1'),
(136, NULL, 'Saída', '2025-06-15 18:18:42', NULL),
(137, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-15 18:19:20', '::1'),
(138, NULL, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-15 18:19:20', '::1'),
(139, NULL, 'Login 2FA - Pergunta exibida: cep', '2025-06-15 18:20:20', '::1'),
(140, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-15 18:26:17', '::1'),
(141, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-16 09:01:42', '::1'),
(142, 11, 'Excluiu o usuário ID ', '2025-06-16 09:11:23', '::1'),
(143, 11, 'Excluiu o usuário ID ', '2025-06-16 09:11:26', '::1'),
(144, 11, 'Excluiu o usuário ID ', '2025-06-16 09:11:28', '::1'),
(145, 11, 'Excluiu o usuário ID ', '2025-06-16 09:11:29', '::1'),
(146, 11, 'Excluiu o usuário ID ', '2025-06-16 09:11:32', '::1'),
(147, 11, 'Excluiu o usuário ID ', '2025-06-16 09:11:34', '::1'),
(148, 11, 'Saída', '2025-06-16 09:13:20', NULL),
(149, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-16 09:17:26', '::1'),
(150, 11, 'Saída', '2025-06-16 13:57:01', NULL),
(151, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-16 13:57:12', '::1'),
(152, 11, 'Saída', '2025-06-16 13:57:29', NULL),
(153, 53, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-16 14:04:17', '::1'),
(154, 53, 'Saída', '2025-06-16 14:20:01', NULL),
(155, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-16 14:23:12', '::1'),
(156, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-16 14:29:10', '::1'),
(157, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-16 14:29:17', '::1'),
(158, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-16 14:30:02', '::1'),
(159, 11, 'Saída', '2025-06-16 14:35:03', NULL),
(160, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-16 14:35:06', '::1'),
(161, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-16 14:44:15', '::1'),
(162, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-16 14:44:41', '::1'),
(163, 53, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-16 15:15:52', '::1'),
(164, 53, 'Saída', '2025-06-16 15:16:12', NULL),
(165, 53, 'Login 2FA - Pergunta exibida: cep', '2025-06-16 15:16:19', '::1'),
(166, 53, 'Saída', '2025-06-16 15:19:46', NULL),
(167, 53, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-16 15:19:52', '::1'),
(168, 53, 'Saída', '2025-06-16 15:20:22', NULL),
(169, 53, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-16 15:20:28', '::1'),
(170, 53, 'Saída', '2025-06-16 15:26:44', NULL),
(171, 11, 'Saída', '2025-06-17 00:21:20', NULL),
(172, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 00:35:18', '::1'),
(173, 11, 'Saída', '2025-06-17 00:49:56', NULL),
(174, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-17 00:50:03', '::1'),
(175, 11, 'Saída', '2025-06-17 00:52:51', NULL),
(176, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 00:54:48', '::1'),
(177, 11, 'Saída', '2025-06-17 00:54:54', NULL),
(178, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-17 00:56:09', '::1'),
(179, 11, 'Saída', '2025-06-17 00:56:52', NULL),
(180, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-17 00:57:57', '::1'),
(181, 11, 'Saída', '2025-06-17 01:00:25', NULL),
(182, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 01:00:35', '::1'),
(183, 11, 'Saída', '2025-06-17 01:00:50', NULL),
(184, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 01:02:19', '::1'),
(185, 11, 'Saída', '2025-06-17 01:03:20', NULL),
(186, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 01:04:58', '::1'),
(187, 53, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 01:06:21', '::1'),
(188, 53, 'Saída', '2025-06-17 01:07:58', NULL),
(189, 53, 'Login 2FA - Pergunta exibida: cep', '2025-06-17 01:08:04', '::1'),
(190, 11, 'Saída', '2025-06-17 01:08:58', NULL),
(191, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-17 01:09:18', '::1'),
(192, 11, 'Saída', '2025-06-17 01:09:52', NULL),
(193, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 01:09:54', '::1'),
(194, 11, 'Saída', '2025-06-17 01:15:01', NULL),
(195, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 01:15:03', '::1'),
(196, 11, 'Saída', '2025-06-17 13:09:47', NULL),
(197, 55, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 13:20:57', '::1'),
(198, 55, 'Saída', '2025-06-17 13:30:15', NULL),
(199, 55, 'Login 2FA - Pergunta exibida: cep', '2025-06-17 13:30:25', '::1'),
(200, 53, 'Saída', '2025-06-17 14:12:32', NULL),
(201, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-17 14:12:37', '::1'),
(202, 55, 'Saída', '2025-06-17 14:28:24', NULL),
(203, 55, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 14:28:30', '::1'),
(204, 55, 'Saída', '2025-06-17 14:29:22', NULL),
(205, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-17 14:38:12', '::1'),
(206, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 14:50:59', '::1'),
(207, 11, 'Saída', '2025-06-17 16:00:38', NULL),
(208, 53, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 16:00:44', '::1'),
(209, 53, 'Saída', '2025-06-17 16:00:56', NULL),
(210, 55, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 16:01:04', '::1'),
(211, 11, 'Saída', '2025-06-17 16:17:20', NULL),
(212, 11, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 16:17:34', '::1'),
(213, 55, 'Saída', '2025-06-17 16:21:18', NULL),
(214, 53, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 16:21:31', '::1'),
(215, 53, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-17 16:22:17', '::1'),
(216, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 18:15:51', '::1'),
(217, 11, 'Saída', '2025-06-17 20:00:24', NULL),
(218, 11, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 20:00:51', '::1'),
(219, 53, 'Saída', '2025-06-17 23:32:30', NULL),
(220, 53, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 23:32:42', '::1'),
(221, 53, 'Saída', '2025-06-17 23:33:08', NULL),
(222, 55, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 23:33:16', '::1'),
(223, 55, 'Saída', '2025-06-17 23:34:48', NULL),
(224, 53, 'Login 2FA - Pergunta exibida: data_nascimento', '2025-06-17 23:34:54', '::1'),
(225, 53, 'Saída', '2025-06-18 01:22:46', NULL),
(226, 53, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-18 01:22:52', '::1'),
(227, 53, 'Saída', '2025-06-18 01:23:01', NULL),
(228, 11, 'Login 2FA - Pergunta exibida: cep', '2025-06-18 01:23:07', '::1'),
(229, 11, 'Saída', '2025-06-18 01:23:26', NULL),
(230, 53, 'Login 2FA - Pergunta exibida: nome_mae', '2025-06-18 01:23:31', '::1'),
(231, 53, 'Saída', '2025-06-18 02:11:58', NULL),
(232, 53, 'Login 2FA - Pergunta exibida: cep', '2025-06-18 02:12:15', '::1'),
(233, 53, 'Saída', '2025-06-18 02:16:49', NULL),
(234, 53, 'Login 2FA - Pergunta exibida: cep', '2025-06-18 02:17:02', '::1'),
(235, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:20:01', '::1'),
(236, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:20:03', '::1'),
(237, 11, 'Fechou a aba ou saiu da página', '2025-06-18 02:20:05', '::1'),
(238, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:20:37', '::1'),
(239, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:20:56', '::1'),
(240, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:21:10', '::1'),
(241, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:21:13', '::1'),
(242, 11, 'Fechou a aba ou saiu da página', '2025-06-18 02:21:30', '::1'),
(243, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:21:41', '::1'),
(244, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:21:41', '::1'),
(245, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:21:42', '::1'),
(246, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:21:53', '::1'),
(247, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:22:26', '::1'),
(248, 53, 'Fechou a aba ou saiu da página', '2025-06-18 02:22:50', '::1'),
(249, 11, 'Fechou a aba ou saiu da página', '2025-06-18 02:59:41', '::1'),
(250, 11, 'Fechou a aba ou saiu da página', '2025-06-18 03:14:59', '::1'),
(251, 11, 'Fechou a aba ou saiu da página', '2025-06-18 03:16:36', '::1'),
(252, 11, 'Fechou a aba ou saiu da página', '2025-06-18 03:32:03', '::1');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `metodo_pagamento` varchar(50) DEFAULT NULL,
  `data_pedido` datetime DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `total`, `metodo_pagamento`, `data_pedido`, `status`) VALUES
(1, 11, 17.00, 'pix', '2025-06-17 16:46:59', 'Pedido Recebido'),
(2, 11, 265.00, 'pix', '2025-06-17 16:48:05', 'Pedido Recebido'),
(3, 11, 316.00, 'pix', '2025-06-17 16:48:43', 'Pedido Recebido'),
(4, 11, 90.00, 'pix', '2025-06-17 17:11:07', 'Pedido Recebido'),
(5, 11, 85.00, 'pix', '2025-06-17 17:15:14', 'Pedido Recebido'),
(6, 11, 165.00, 'pix', '2025-06-17 17:25:47', 'Pedido Recebido'),
(7, 55, 205.00, 'pix', '2025-06-17 18:58:00', 'Pedido Recebido'),
(8, 11, 65.00, 'pix', '2025-06-17 20:01:11', 'Pedido Recebido'),
(9, 11, 1165.00, 'pix', '2025-06-17 20:12:56', 'Pedido Recebido'),
(10, 11, 185.00, 'pix', '2025-06-17 20:18:47', 'Pedido Recebido'),
(12, 11, 425.00, 'pix', '2025-06-18 00:12:27', 'Pedido Recebido'),
(13, 11, 145.00, 'pix', '2025-06-18 00:13:11', 'Pedido Recebido'),
(14, 53, 205.00, 'pix', '2025-06-18 00:13:47', 'Pedido Recebido'),
(15, 11, 185.00, 'pix', '2025-06-18 01:34:45', 'Pedido Recebido'),
(16, 11, 125.00, 'pix', '2025-06-18 01:35:01', 'Pedido Recebido'),
(17, 53, 125.00, 'pix', '2025-06-18 01:36:18', 'Pedido Recebido');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sabores`
--

CREATE TABLE `sabores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `preco_p` decimal(10,2) NOT NULL DEFAULT 0.00,
  `preco_m` decimal(10,2) NOT NULL DEFAULT 0.00,
  `preco_g` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tipo_sabor` enum('salgada','doce') NOT NULL DEFAULT 'salgada',
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `sabores`
--

INSERT INTO `sabores` (`id`, `nome`, `descricao`, `preco`, `preco_p`, `preco_m`, `preco_g`, `tipo_sabor`, `imagem`) VALUES
(34, 'Frango com catupiry', 'Pizza de Frango com catupiry', 0.00, 20.00, 25.00, 35.00, 'salgada', '../frontend/uploads/frango_com_catupiry_6851b9c753427.png'),
(38, 'Margherita', 'Pizza de marguerita', 0.00, 20.00, 25.00, 35.00, 'salgada', '../frontend/uploads/margherita_6851ba6f62740.png'),
(39, 'Calabresa', 'Pizza calabresa', 0.00, 20.00, 25.00, 30.00, 'salgada', '../frontend/uploads/calabresa_6851ba755f1da.png'),
(40, 'Muçarela', 'Pizza de muçarela', 0.00, 20.00, 26.00, 32.00, 'salgada', '../frontend/uploads/mu__arela_6851ba7a7b90a.png'),
(42, 'Brigadeiro', 'Pizza Brigadeiro', 0.00, 45.00, 65.00, 87.00, 'doce', '../frontend/uploads/brigadeiro_6851ba803edda.png'),
(46, 'Portuguesa ', 'Pizza de portuguesa', 0.00, 20.00, 25.00, 35.00, 'salgada', '../frontend/uploads/portuguesa__6851ba869c276.png'),
(47, 'Chocolate com Morango', 'Pizza de Chocolate com Morango', 0.00, 20.00, 25.00, 35.00, 'doce', '../frontend/uploads/chocolate_com_morango_6851ba8b4a661.png'),
(48, 'Banana', 'Pizza de Banana', 0.00, 20.00, 25.00, 30.00, 'doce', '../frontend/uploads/banana_6851ba9213abe.png'),
(49, 'Prestigo', 'Pizza de Prestigio', 0.00, 20.00, 25.00, 30.00, 'doce', '../frontend/uploads/prestigo_6851ba9b0f922.png'),
(50, 'Romeu e Julienta', 'Pizza de Romeu e Julienta', 0.00, 20.00, 25.00, 30.00, 'doce', '../frontend/uploads/romeu_e_julienta_6851baa1362c1.png'),
(54, 'Muçarela', 'Pizza de Muçarela', 0.00, 1.00, 1.00, 1.00, 'salgada', '../frontend/uploads/_u__arela.png');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `nome_mae` varchar(100) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `login` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `cargo` enum('admin_master','admin','gerente','funcionario','usuario') NOT NULL DEFAULT 'usuario',
  `complemento` varchar(100) DEFAULT NULL,
  `cep` varchar(20) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `uf` varchar(2) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `data_nascimento`, `nome_mae`, `cpf`, `email`, `telefone`, `endereco`, `login`, `senha`, `cargo`, `complemento`, `cep`, `bairro`, `cidade`, `uf`, `foto`) VALUES
(11, 'igor alves teixeira', '2004-12-02', 'adriana alves', '15330403707', 'igor.ialvesteixeira@gmail.com', '21965037356', 'rua alberto delfino 91', 'IAT23', '$2y$10$SB4Vd5ziFLljTk22fVlPDOQLMr4PECsNpseQj7cxVX46GuETLYb.m', 'admin_master', '204', '21920-220', 'Jardim Carioca', 'Rio de Janeiro', 'RJ', 'foto_adm_11_1750181289.png'),
(53, 'junin', '2003-12-02', 'adriana alves', '12345678910', 'igor.ialvesteixeira2@gmail.com', '21965038762', 'Rua Alberto Delfino', 'IAT22', '$2y$10$DSAM4/fJNsDF/zASeh5Qie8kYlqNjQbl7TxWGPW0g9YWpu6UBCAI6', 'gerente', '204', '21920220', 'Jardim Carioca', 'Rio de Janeiro', 'RJ', NULL),
(55, 'Felipe freiats', '1996-09-13', 'jurema da silva', '11111111111', 'igor.ialves@gmail.com', '21965038762', 'Rua Alberto Delfino', 'IAT21', '$2y$10$pAJ4Zx2QlNGM1xrOwDLv4eEV5K7LxQ.VeLPMCpq30McsN75doi.DS', 'funcionario', '303', '21920220', 'Jardim Carioca', 'Rio de Janeiro', 'RJ', 'foto_adm_55_1750181076.png'),
(56, 'Felipe freiats', '1996-09-13', 'jurema da silva', '11111111112', 'igor.ialves2@gmail.com', '21965038762', 'Rua Alberto Delfino', 'IAT20', '$2y$10$eDpTXztVyUqpUoujELctB.vliLwTlXxyd3P1urnNufnu2gh5fTxoG', 'usuario', '303', '21920220', 'Jardim Carioca', 'Rio de Janeiro', 'RJ', NULL),
(59, 'Felipe freiats', '1996-09-13', 'jurema da silva', '11111111113', 'igor.ialves3@gmail.com', '21965038762', 'Rua Alberto Delfino', 'IAT19', '$2y$10$FA34Pg60K4hKmfXRCIbs4esW7N4AQRF9.3EXk8q6H36pWaIA6OS9a', 'usuario', '303', '21920220', 'Jardim Carioca', 'Rio de Janeiro', 'RJ', NULL),
(60, 'Felipe freiats', '1996-09-13', 'jurema da silva', '11111111115', 'igor.ialves4@gmail.com', '21965038762', 'Rua Alberto Delfino', 'IAT18', '$2y$10$cTipkj45/seefSPcJ8K24.JFoo9t7LPN.D.0ao9WNk6hd1jYLYD1K', 'usuario', '303', '21920220', 'Jardim Carioca', 'Rio de Janeiro', 'RJ', NULL),
(62, 'Felipe freiats', '1996-09-13', 'jurema da silva', '11111111116', 'igor.ialves5@gmail.com', '21965038762', 'Rua Alberto Delfino', 'IAT17', '$2y$10$gvY.fO5TJgj8b0T2/GdGme4Ie4EwplcTYMF/6lwdOkjfF/ta9X/9S', 'usuario', '303', '21920220', 'Jardim Carioca', 'Rio de Janeiro', 'RJ', NULL),
(63, 'Felipe freiats', '1996-09-13', 'jurema da silva', '11111111117', 'igor.ialves8@gmail.com', '21965038762', 'Rua Alberto Delfino', 'IAT16', '$2y$10$Md1cchaZwmN/CV0pojyW2O96rVzOoYbhB4Q2S9r2GH.eqSRn3zZZu', 'usuario', '303', '21920220', 'Jardim Carioca', 'Rio de Janeiro', 'RJ', NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `itens_pedido_ibfk_1` (`pedido_id`);

--
-- Índices de tabela `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `sabores`
--
ALTER TABLE `sabores`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cpf` (`cpf`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de tabela `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=253;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `sabores`
--
ALTER TABLE `sabores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD CONSTRAINT `itens_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `fk_usuario_log` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
