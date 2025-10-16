-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 18, 2025 at 04:14 AM
-- Server version: 10.6.21-MariaDB
-- PHP Version: 8.3.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `checkers4money_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer_stripe_deposits`
--

CREATE TABLE `customer_stripe_deposits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(16,2) NOT NULL,
  `currency` varchar(3) NOT NULL,
  `customer_id` varchar(255) DEFAULT NULL,
  `charge_id` varchar(255) DEFAULT NULL,
  `payment_intent_id` varchar(255) DEFAULT NULL,
  `receipt_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(11) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_stripe_deposits`
--

INSERT INTO `customer_stripe_deposits` (`id`, `user_id`, `amount`, `currency`, `customer_id`, `charge_id`, `payment_intent_id`, `receipt_url`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 52, 1.00, 'USD', '52', '8JS50492MY675893Y', '8JS50492MY675893Y', '', 'Payment Deposit', 1, '2024-11-10 23:48:17', '2024-11-10 23:48:17'),
(2, 52, 10.00, 'USD', '52', '9C392327R2383183D', '9C392327R2383183D', '', 'Payment Deposit', 1, '2024-11-16 15:33:56', '2024-11-16 15:33:56'),
(3, 52, 5.00, 'USD', '52', '1E336827NB0931637', '1E336827NB0931637', '', 'Payment Deposit', 1, '2025-03-04 20:27:57', '2025-03-04 20:27:57');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `ans` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inquiry`
--

CREATE TABLE `inquiry` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `msg` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `match_rooms`
--

CREATE TABLE `match_rooms` (
  `id` bigint(20) NOT NULL,
  `user_one` int(11) NOT NULL,
  `user_two` int(11) DEFAULT NULL,
  `spectator_ids` varchar(255) DEFAULT NULL,
  `room_code` varchar(255) DEFAULT NULL,
  `code_status` tinyint(4) DEFAULT NULL COMMENT '0 = unused , 1 = used',
  `room_status` tinyint(4) DEFAULT NULL COMMENT '0 = inactive , 1 = active',
  `winner_id` int(11) DEFAULT NULL,
  `bet_amount` decimal(16,2) DEFAULT 5.00,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `match_rooms`
--

INSERT INTO `match_rooms` (`id`, `user_one`, `user_two`, `spectator_ids`, `room_code`, `code_status`, `room_status`, `winner_id`, `bet_amount`, `status`, `created_at`, `updated_at`) VALUES
(30, 52, NULL, NULL, 'n04q60yG', 0, 1, NULL, 10.00, 1, '2024-11-16 15:34:02', '2024-11-16 15:34:02');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(3, '2023_07_19_104653_create_subscriptions_table', 1),
(4, '2023_07_21_154018_create_customer_stripe_deposits_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subscription_id` varchar(255) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `customer_id` varchar(255) DEFAULT NULL,
  `amount` decimal(16,2) DEFAULT NULL,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `response` longtext DEFAULT NULL,
  `status` varchar(255) DEFAULT '1',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `subscription_id`, `payment_id`, `customer_id`, `amount`, `starts_at`, `ends_at`, `response`, `status`, `created_at`, `updated_at`) VALUES
(1, 52, 'I-KXMKNHE18UH9', NULL, 'CXZWZ3TXT85JS', 19.99, '2024-11-07 12:01:01', '2024-12-07 10:00:00', '{\"status\":\"ACTIVE\",\"status_update_time\":\"2024-11-07T12:02:55Z\",\"id\":\"I-KXMKNHE18UH9\",\"plan_id\":\"P-511534305B043580FM4WKX7I\",\"start_time\":\"2024-11-07T12:01:01Z\",\"quantity\":\"1\",\"shipping_amount\":{\"currency_code\":\"USD\",\"value\":\"0.0\"},\"subscriber\":{\"email_address\":\"amohamud50@yahoo.com\",\"payer_id\":\"CXZWZ3TXT85JS\",\"name\":{\"given_name\":\"Abdullahi\",\"surname\":\"Mohamud\"},\"shipping_address\":{\"name\":{\"full_name\":\"Abdullahi Mohamud\"},\"address\":{\"address_line_1\":\"1393 Surrey Ln\",\"admin_area_2\":\"Woodbury\",\"admin_area_1\":\"MN\",\"postal_code\":\"55125-9165\",\"country_code\":\"US\"}}},\"billing_info\":{\"outstanding_balance\":{\"currency_code\":\"USD\",\"value\":\"0.0\"},\"cycle_executions\":[{\"tenure_type\":\"REGULAR\",\"sequence\":1,\"cycles_completed\":1,\"cycles_remaining\":0,\"current_pricing_scheme_version\":1,\"total_cycles\":0}],\"last_payment\":{\"amount\":{\"currency_code\":\"USD\",\"value\":\"19.99\"},\"time\":\"2024-11-07T12:02:54Z\"},\"next_billing_time\":\"2024-12-07T10:00:00Z\",\"failed_payments_count\":0},\"create_time\":\"2024-11-07T12:02:54Z\",\"update_time\":\"2024-11-07T12:02:55Z\",\"plan_overridden\":false,\"links\":[{\"href\":\"https:\\/\\/api.paypal.com\\/v1\\/billing\\/subscriptions\\/I-KXMKNHE18UH9\\/cancel\",\"rel\":\"cancel\",\"method\":\"POST\"},{\"href\":\"https:\\/\\/api.paypal.com\\/v1\\/billing\\/subscriptions\\/I-KXMKNHE18UH9\",\"rel\":\"edit\",\"method\":\"PATCH\"},{\"href\":\"https:\\/\\/api.paypal.com\\/v1\\/billing\\/subscriptions\\/I-KXMKNHE18UH9\",\"rel\":\"self\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/api.paypal.com\\/v1\\/billing\\/subscriptions\\/I-KXMKNHE18UH9\\/suspend\",\"rel\":\"suspend\",\"method\":\"POST\"},{\"href\":\"https:\\/\\/api.paypal.com\\/v1\\/billing\\/subscriptions\\/I-KXMKNHE18UH9\\/capture\",\"rel\":\"capture\",\"method\":\"POST\"}]}', 'active', '2024-11-07 12:02:57', '2024-11-07 12:02:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` enum('1','2') NOT NULL DEFAULT '2' COMMENT '1: Admin , 2 : Users',
  `image` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `membership_status` tinyint(1) DEFAULT NULL COMMENT '0=unsubscribed,1=subscribed',
  `stripe_customer_id` varchar(255) DEFAULT NULL,
  `balance` decimal(16,2) DEFAULT 0.00,
  `status` tinyint(2) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `name`, `email`, `password`, `phone`, `role`, `image`, `bio`, `address`, `membership_status`, `stripe_customer_id`, `balance`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin', 'admin@checkers.com', '$2y$10$1FZ1CiURq0ftJpKD.fW4mOKZAnTFsHTH1AjbFjEDlMJlln3y5b6su', NULL, '1', '1730850981.jpg', 'hello this is admin', 'California, USA', NULL, NULL, 0.00, 1, '2023-05-19 23:53:45', '2024-11-05 23:56:21'),
(52, 'Bob', 'Bob', 'Bollywoodbliss@protonmail.com', '$2y$10$KN9sbLRnakh1IzUbI6UNCejDhsRVDIw9c2d9h0XqrZBQkF4/HL5ma', NULL, '2', '1730980176.png', NULL, 'Argentina', 1, NULL, 0.00, 1, '2024-11-07 11:48:17', '2025-03-18 20:12:07'),
(53, 'test', 'test', 'test@gmail.com', '$2y$10$2v4NcLASXVV/tv7ZBrw89uZHuoPtZwgupW6cyXDNq/mB1p4eqnyuK', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2024-12-19 16:54:36', '2024-12-19 16:54:36'),
(54, 'eeBaCbqfkUrzcw', 'eeBaCbqfkUrzcw', 'mdeedshgutbq@yahoo.com', '$2y$10$YEfnQhdkAQ3ensoRI1v/m.m0SRs9zhIH4zZrH1lHms.Q56/QFMRm2', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-21 15:37:24', '2025-02-21 15:37:24'),
(55, 'osTmgbiRX', 'osTmgbiRX', 'navahube4@gmail.com', '$2y$10$jUc3mR6rRF2meOrCyLhBmujIYN3.aelVf.ZDo8tYwGBU7ifpM0Bma', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-22 16:43:31', '2025-02-22 16:43:31'),
(56, 'tmVDBQkYdWftoW', 'tmVDBQkYdWftoW', 'ndiknbtqhhauti@yahoo.com', '$2y$10$toqpuynm/FRRZIugB.20yuUw/GPOAYAxR7jOtyLMvEeTtGP0ETfG2', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-23 10:19:46', '2025-02-23 10:19:46'),
(57, 'DTtBrEXDGRgY', 'DTtBrEXDGRgY', 'uvwvkudirvtnt@yahoo.com', '$2y$10$GlPLq5UH.fyuL4LbbKOfCuUDzVeXN7Me8jmiqTyJsYHS2MTtoTScu', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-24 05:12:24', '2025-02-24 05:12:24'),
(58, 'VaJuTapukavKZkP', 'VaJuTapukavKZkP', 'iugossameremirage@gmail.com', '$2y$10$Rp4Z8FS1pAiJRdOInI7azeT2F8tMlvsV10qYM78eBfw2p7ByPPh9a', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-25 05:12:15', '2025-02-25 05:12:15'),
(59, 'sAevIbNChxmNm', 'sAevIbNChxmNm', 'vxm4xnfl5rcgj@yahoo.com', '$2y$10$MpyP9r6La5MvVOf7ThTIxejXJOB0JAcPVDy8Nq9eSwa53jg2k5Jfe', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-26 06:49:28', '2025-02-26 06:49:28'),
(60, 'vcOFQznODN', 'vcOFQznODN', 'nolandjudtr12@gmail.com', '$2y$10$BnwiUaVMvFeKCuEMKtCNsO4TjYe3ktD3sEih6OXRWZEcTL64NGCBK', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-27 03:20:10', '2025-02-27 03:20:10'),
(61, 'vnnjEbbvWJgoyI', 'vnnjEbbvWJgoyI', 'cantrellkristinea30@gmail.com', '$2y$10$XOI2egzgbxtZO4nu5Ezfc.6sHpNoClHcC43eHRdQvsoz4Nc1irfJy', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-28 02:26:38', '2025-02-28 02:26:38'),
(62, 'nAnxkWBM', 'nAnxkWBM', 'kxpderderctfmh@yahoo.com', '$2y$10$a5HWcU..UbSvxfo.NmX0qexR4EsibVeEvNHkMXEsLkNY8bxDXjwRW', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-02-28 21:56:14', '2025-02-28 21:56:14'),
(63, 'ymriHKHnuNQ', 'ymriHKHnuNQ', 'knigherek@yahoo.com', '$2y$10$.uXP5tqc2dC0iJzj3OiseeGXvjz2a9dgGvmwI1YJbrqMF1d8vSc1q', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-01 14:35:03', '2025-03-01 14:35:03'),
(64, 'BXxOrJotDWDAWpq', 'BXxOrJotDWDAWpq', 'keitlinj58@gmail.com', '$2y$10$mSAadJrr2RXeOXyXiKGLfeL0bkXl8uT6KG3bEryPR8WOBYgitzxl6', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-02 08:17:30', '2025-03-02 08:17:30'),
(65, 'AcakSsKgL', 'AcakSsKgL', 'haynesnellii21@gmail.com', '$2y$10$7L.hjOo5WiGZ1MDoBXY2.OMNNzcY511hSL/jv/RqDONwDi1hB5oZW', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-03 01:05:04', '2025-03-03 01:05:04'),
(66, 'John', 'John', 'deilzjib@do-not-respond.me', '$2y$10$F6TajaR109a2nIUeTRyn2O/dd2m1hJyWkVJtST4Ll1X.KIY5advpC', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-04 09:14:09', '2025-03-04 09:14:09'),
(67, 'IQezeYcnFNG', 'IQezeYcnFNG', 'cmariloyaq@gmail.com', '$2y$10$1YXB1Hg7E47boCkDCrpaVejr5Tt0c8Kq5AZPslu9edn65Rwj539Wy', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-06 02:45:28', '2025-03-06 02:45:28'),
(68, 'CwQHMutC', 'CwQHMutC', 'morgenvillegasth80@gmail.com', '$2y$10$DQts4l1PdSEb/4G1k/huF.d5aTETgaFyQ7mXedkcXO9Is979vVEp.', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-07 09:38:27', '2025-03-07 09:38:27'),
(69, 'sHqlseWISkhbe', 'sHqlseWISkhbe', 'crypertdk69@gmail.com', '$2y$10$371p4oRFSTvR1MOVwhadou8Aa9Vhhn0WGNnpkPEResLQkbYXPqi/y', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-08 08:27:37', '2025-03-08 08:27:37'),
(70, 'hrSOCOWQKqXkWgO', 'hrSOCOWQKqXkWgO', 'bradfordmonte33@gmail.com', '$2y$10$AYAluwdL58lQyFJMUzqkqONZoJU/6oPks9IHNRBiDOf7YAdiFXjSm', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-10 16:02:49', '2025-03-10 16:02:49'),
(71, 'guvakih', 'guvakih', 'hisab23866@oziere.com', '$2y$10$yB83kCRoC8Fv890yrPSEI.zBm.I79C3wT2S1PodwURcbtj8rTLDkW', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-10 19:26:56', '2025-03-10 19:26:56'),
(72, 'Cecilnef', 'Cecilnef', 'mjohnston911@att.net', '$2y$10$Qc.Nyws6OTbFXHjhPmAnX.JYKmRncJ86FRr2YAJh7HQNzPaXjzZ8m', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-11 18:54:44', '2025-03-11 18:54:44'),
(73, 'GzxHGabWQEAG', 'GzxHGabWQEAG', 'brinnamaynard7@gmail.com', '$2y$10$RMhwrJD.OOJCd.60ajFCmu855nwSogXPhtSIer1OjtUKWj2w0K0OG', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-12 10:53:41', '2025-03-12 10:53:41'),
(74, 'yobdZeuSoeVVKkt', 'yobdZeuSoeVVKkt', 'hawkinsemorigw1991@gmail.com', '$2y$10$RKyzUGRsvvbLZe.HP5Ri4uxJduSaC7ZPsGcNG3jHiwxWA30zMek96', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-13 19:31:43', '2025-03-13 19:31:43'),
(75, 'UisYtlfVUaQVM', 'UisYtlfVUaQVM', 'tirrellav5@gmail.com', '$2y$10$Pe/XzOjAc47Hr.02eG5K2udSae7o5wbmhEZCECtfgPK/Yj5Zdlr16', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-14 18:55:24', '2025-03-14 18:55:24'),
(76, 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', 'pazapz@mailbox.in.ua', '$2y$10$R5QveA7iQaraizjdMy7ZN.UoD2Vf3w6IwSB63tjOFWPe8497DG2Wi', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-15 11:00:36', '2025-03-15 11:00:36'),
(77, 'zAtPcFJPUGCt', 'zAtPcFJPUGCt', 'beylafe47@gmail.com', '$2y$10$GVkU9x8v8ukyS/t.faqeUOzS5rR2fSA6JjrEFQ1rXaoxKz3HCEF5u', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-15 15:47:24', '2025-03-15 15:47:24'),
(78, 'jbhHvDEmgir', 'jbhHvDEmgir', 'wbeiliq41@gmail.com', '$2y$10$LlQOHmuP1.kh5o18HHH3ruCmvqvto9e32GLYC4FwfwFLNVnwsGNPi', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-16 09:18:29', '2025-03-16 09:18:29'),
(79, 'KohBJEAORo', 'KohBJEAORo', 'curtmarshv@gmail.com', '$2y$10$1ro6j.lr9QQ3Vfv4xv2QaOfXbBOTKmbQz7d4Tdg03SpOfEGeN6pt6', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-17 03:22:21', '2025-03-17 03:22:21'),
(80, 'EMHKUedDDOyHwfc', 'EMHKUedDDOyHwfc', 'svanhildsteeleo@gmail.com', '$2y$10$4ZTBmhiUk8.V2prZcvpkGeyyK15fZHY1aVhKYXegKTxFe9/mEVvXO', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-18 09:39:38', '2025-03-18 09:39:38'),
(81, 'RPHIjxLJZR', 'RPHIjxLJZR', 'koylmanjo91@gmail.com', '$2y$10$KojA7IMV6A9zvD14q29VCuunBK9E7Un7oc./3f4k5icq1f/UDe2lC', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-19 13:25:17', '2025-03-19 13:25:17'),
(82, 'MbNXMTZVEp', 'MbNXMTZVEp', 'merlinflorese1993@gmail.com', '$2y$10$ZvSXWjhMxalkb91Xwypu7OwihGG7Tm..8rWuxijyA8iE47oGoofcW', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-21 05:13:08', '2025-03-21 05:13:08'),
(83, 'ghbaqPGZWF', 'ghbaqPGZWF', 'megan_williams994113@yahoo.com', '$2y$10$v1lOQJ/myQm3CcqTtYCQY.stS68.H/Mnr1y2r0F7HQ/mBt4uZYpZS', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-22 12:28:48', '2025-03-22 12:28:48'),
(84, 'ohyx', 'ohyx', 'produce@triol.site', '$2y$10$Uj2bOnfas5HjtrL7cLDiQugh79mLKK88fFqC.Dyq6SYUbNYq0FTLW', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-23 03:17:10', '2025-03-23 03:17:10'),
(85, 'rKMKdFqEvvSh', 'rKMKdFqEvvSh', 'robinsondjessalinnx40@gmail.com', '$2y$10$Hr8vn4AgtreaIZXpV2sOIO5n5nEGpvOWMuvCI0ryC1cXAvxO2eK2C', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-23 03:35:54', '2025-03-23 03:35:54'),
(86, 'ekhhuVpgsl', 'ekhhuVpgsl', 'kemissi1985@gmail.com', '$2y$10$n75WrD6heU1kmA.Xk8fcV.9UILQ5wtPTEHMwmJhfGZsxJO6MqbfT2', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-28 08:49:54', '2025-03-28 08:49:54'),
(87, 'fqHyjIkLu', 'fqHyjIkLu', 'djennrose29@gmail.com', '$2y$10$M3v6hCcu30qagwZ2Fb9zruizXYsct9Oxgfd7/1oJFMhS2mMikn..6', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-29 11:41:52', '2025-03-29 11:41:52'),
(88, 'WJuMgsQNBW', 'WJuMgsQNBW', 'nginafx3@gmail.com', '$2y$10$/tPh9MmK6n1pa/gemd3xwOK9NVHz4.FocJiZXMv79pgmC7.nRgH6m', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-29 19:25:18', '2025-03-29 19:25:18'),
(89, 'oahlCDeGrMSd', 'oahlCDeGrMSd', 'noelmcleana1998@gmail.com', '$2y$10$dC9.RZOiPCfpT5YomAqHBOdOKexQw44jG7Cb3CxkqrhMfIn0CvOJW', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-30 10:34:14', '2025-03-30 10:34:14'),
(90, 'meGlmCjNkMDSUfO', 'meGlmCjNkMDSUfO', 'donahue_paul246451@yahoo.com', '$2y$10$qekJ1ZpYnYk4HTOGRQYAJuGK/IEa8UwDFVMLQF4GKqTxluzhTJxA6', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-03-31 03:08:34', '2025-03-31 03:08:34'),
(91, 'AMiYdJgrncXoR', 'AMiYdJgrncXoR', 'altairlucasba9@gmail.com', '$2y$10$QDWhpPMg97irmmYGUmwxd.mLC3paDOcKQzzg.6fY9ivQPcvQlhK1y', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-01 01:59:31', '2025-04-01 01:59:31'),
(92, 'hiNlopdjsOEu', 'hiNlopdjsOEu', 'webneillw@gmail.com', '$2y$10$wHmIYc9bWCqu//dGF3wMiepoiETn9RwHywAbh2UbYA93znEVUDiGm', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-02 23:15:22', '2025-04-02 23:15:22'),
(93, 'Alice', 'Alice', 'jxsihzhs@formtest.guru', '$2y$10$3UGa.5pnpEekYxKIx2sxKuf2ZiD27T0TW.rpQ2XEjT7ZqzmxZtfx2', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-06 07:48:13', '2025-04-06 07:48:13'),
(94, 'CFmZbUnO', 'CFmZbUnO', 'ashleyjones440192@yahoo.com', '$2y$10$GREw/aMpgL.XVFuhDKoTEuGgjb.R3bFA7JCHVjEpxl3/k5LUC91ee', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-06 20:32:17', '2025-04-06 20:32:17'),
(95, 'hzyouGKa', 'hzyouGKa', 'dodiburch2003@gmail.com', '$2y$10$Df41EZgx17EsLhLsxjzkVOgFuQ3s/H1KS77XdjU6u0wNiOsonrKKm', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-07 22:06:50', '2025-04-07 22:06:50'),
(96, 'osuOVXMlurBP', 'osuOVXMlurBP', 'medinageniyaxy@gmail.com', '$2y$10$YrbKh5FQL4H6erKOSrRJOusSLr8gNdmrzqrP1Plxl.ipgXTu9eK66', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-08 07:59:05', '2025-04-08 07:59:05'),
(97, 'VGfWznracJVUvR', 'VGfWznracJVUvR', 'rhollowaydx71@gmail.com', '$2y$10$EdNcgbgf72n5WBXlb6Vn2.t2iHcdeHFW3FGvLy1pTsJxJ3YSpGTB2', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-09 09:31:14', '2025-04-09 09:31:14'),
(98, 'AraHiLHZrr', 'AraHiLHZrr', 'shavarguk59@gmail.com', '$2y$10$2M8eSKTE1ltkcbI8t3MuTebke6LV/EhizeEBbdYAVDJRLznYrxogC', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-09 20:38:31', '2025-04-09 20:38:31'),
(99, 'mIwQAwpzyZTR', 'mIwQAwpzyZTR', 'misty_stokes152776@yahoo.com', '$2y$10$edv.fqveA98B/aPORcipbOfPBHsYobAgXfRgsEfbtECXEDiC.n/By', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-10 14:50:14', '2025-04-10 14:50:14'),
(100, 'NVSTUoRULXFVfD', 'NVSTUoRULXFVfD', 'bernadettwebbig35@gmail.com', '$2y$10$GFbUmxnkpNltsit.ZF0sVePDF8i7q.bgJqUeilROcgaDRJeI4kbxO', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-12 01:44:08', '2025-04-12 01:44:08'),
(101, 'Opdwodowkdwiidwok djwkqdwqofhjqwlsqj jfkmclasdkjfjewlfjkwkdjoiqw fnedkwdkowfwhi jiowjiowhfiwkj rohriowjropwjrofwjrijeiwo checkers4money.site', 'Opdwodowkdwiidwok djwkqdwqofhjqwlsqj jfkmclasdkjfjewlfjkwkdjoiqw fnedkwdkowfwhi jiowjiowhfiwkj rohriowjropwjrofwjrijeiwo checkers4money.site', 'nomin.momin+218f9@mail.ru', '$2y$10$iY8NdBHM3IK7CruZWfhL2.IeEwrwqWWuXV/IEhJj8dgOa1v0jRfCu', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-12 08:10:41', '2025-04-12 08:10:41'),
(102, 'KSDsZkrEXtvJqj', 'KSDsZkrEXtvJqj', 'yilfridme1981@gmail.com', '$2y$10$OPHxVubnrPVSey0gMt9RZu2z/7yFkyvN16Ut4rRzRgwomMbJwNwUS', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-14 07:58:06', '2025-04-14 07:58:06'),
(103, 'FebseTkDUI', 'FebseTkDUI', 'harmonifarrellye2@gmail.com', '$2y$10$OW.TJM847GI/WopKs7t97O1z/iB1ywNY/fMexe352TOtT0pkLDnXm', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-14 14:05:15', '2025-04-14 14:05:15'),
(104, 'zsUuKTvgovYZptx', 'zsUuKTvgovYZptx', 'hatticochran1981@gmail.com', '$2y$10$IPJtul/bi9A0x8AqCwb8mOw2RGS2a4QCFrtUg5dR3FUZQwCFH4cKG', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-14 19:32:48', '2025-04-14 19:32:48'),
(105, 'cIARGRftTbT', 'cIARGRftTbT', 'helenewarrenoq1@gmail.com', '$2y$10$fHT0QxwCqmQvKzGk1dq3K.v5NikHCKpVq0zENb7llrVO2PplH/e1K', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-15 00:12:46', '2025-04-15 00:12:46'),
(106, 'jqIPINOdSyjscY', 'jqIPINOdSyjscY', 'dodihuynh@gmail.com', '$2y$10$zlUuuZbs/eQ3j3w2uop9nu4pDtELowcJoBm4bvnYuSHejhbc16dl.', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-15 05:08:35', '2025-04-15 05:08:35'),
(107, 'BUJgEOVTV', 'BUJgEOVTV', 'imodjenmcconnellh1983@gmail.com', '$2y$10$lbFcpQ34IybmfV1KgyniJ.0sNXCJrffoPFDuxcPYddqMRHanF1AU6', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-15 14:37:37', '2025-04-15 14:37:37'),
(108, 'RFzwMsZFXxmvAC', 'RFzwMsZFXxmvAC', 'meidlinchambers42@gmail.com', '$2y$10$4uhfYkQ1hbec66pU5oj3u.Ygq8qaBC9IgF/hJ.qMmrgyzk7Duwr/2', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-16 12:05:35', '2025-04-16 12:05:35'),
(109, 'wELNEZsBKMApgxI', 'wELNEZsBKMApgxI', 'flintcervantesbv19@gmail.com', '$2y$10$RTPIDq7kcbtEJ5NAnIaNweWfcxHOuulaaDFtyzQSeJLR.2bUtrXDe', NULL, '2', NULL, NULL, NULL, NULL, NULL, 0.00, 1, '2025-04-17 18:35:17', '2025-04-17 18:35:17');

-- --------------------------------------------------------

--
-- Table structure for table `website`
--

CREATE TABLE `website` (
  `id` int(11) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `website`
--

INSERT INTO `website` (`id`, `location`, `email`, `phone`, `twitter`, `linkedin`, `instagram`, `created_at`, `updated_at`) VALUES
(1, '2005 Stokes Isle Apt. 896, Venaville 10010, USA', 'info@checkers4money.site', '(+68) 12003450123', 'https://twitter.com/', 'https://linkedin.com/', 'https://instagram.com/', '2023-05-20 06:35:37', '2024-10-16 01:20:04'),
(2, '2005 Stokes Isle Apt. 896, Venaville 10010, USA', 'info@checkers4money.site', '(+68) 12003450123', 'https://twitter.com/', 'https://linkedin.com/', 'https://instagram.com/', '2024-10-16 01:13:55', '2024-10-16 01:13:55'),
(3, '2005 Stokes Isle Apt. 896, Venaville 10010, USA', 'info@yourdomain.com', '(+68) 120034509', 'https://twitter.com/', 'https://linkedin.com/', 'https://instagram.com/', '2024-10-16 01:13:58', '2024-10-16 01:13:58');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawl_requests`
--

CREATE TABLE `withdrawl_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `paypal_email` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `status` enum('pending','completed','failed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `withdrawl_requests`
--

INSERT INTO `withdrawl_requests` (`id`, `user_id`, `paypal_email`, `amount`, `status`, `created_at`, `updated_at`) VALUES
(2, 52, 'amohamud50@yahoo.com', '5', 'pending', '2025-03-04 20:33:35', '2025-03-04 20:33:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer_stripe_deposits`
--
ALTER TABLE `customer_stripe_deposits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_stripe_deposits_user_id_index` (`user_id`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiry`
--
ALTER TABLE `inquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `match_rooms`
--
ALTER TABLE `match_rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_one_id` (`user_one`),
  ADD KEY `user_two_id` (`user_two`),
  ADD KEY `winner_id` (`winner_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website`
--
ALTER TABLE `website`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdrawl_requests`
--
ALTER TABLE `withdrawl_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer_stripe_deposits`
--
ALTER TABLE `customer_stripe_deposits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inquiry`
--
ALTER TABLE `inquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `match_rooms`
--
ALTER TABLE `match_rooms`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `website`
--
ALTER TABLE `website`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `withdrawl_requests`
--
ALTER TABLE `withdrawl_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer_stripe_deposits`
--
ALTER TABLE `customer_stripe_deposits`
  ADD CONSTRAINT `customer_stripe_deposits_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `match_rooms`
--
ALTER TABLE `match_rooms`
  ADD CONSTRAINT `user_one_id` FOREIGN KEY (`user_one`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  ADD CONSTRAINT `user_two_id` FOREIGN KEY (`user_two`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  ADD CONSTRAINT `winner_id` FOREIGN KEY (`winner_id`) REFERENCES `users` (`id`) ON DELETE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
