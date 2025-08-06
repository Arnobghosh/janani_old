-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 02, 2025 at 12:12 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `single_dealer`
--

-- --------------------------------------------------------

--
-- Table structure for table `areas`
--

CREATE TABLE `areas` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `areas`
--

INSERT INTO `areas` (`id`, `branch_id`, `user_id`, `name`, `note`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Sirajganj to Dhaka', NULL, 1, '2025-07-17 15:10:56', '2025-07-17 15:10:56');

-- --------------------------------------------------------

--
-- Table structure for table `banks`
--

CREATE TABLE `banks` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `bank_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_balance` decimal(40,2) NOT NULL,
  `type` enum('Cash','Bank','Mobile Bank','Others') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banks`
--

INSERT INTO `banks` (`id`, `branch_id`, `user_id`, `bank_name`, `branch_name`, `account_name`, `account_number`, `bank_balance`, `type`, `remarks`, `opening_date`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Cash Account', NULL, NULL, 'Cash Account', 4933.68, 'Cash', NULL, '2025-07-17 00:00:00', '2025-07-17 21:13:04', '2025-08-02 15:24:22'),
(2, 1, 2, 'Brac Bank Ltd', 'Sirajganj', 'IT Plan BD', '6103104591384002', 55564.36, 'Bank', NULL, '2025-07-24 00:00:00', '2025-07-24 11:33:30', '2025-08-02 15:24:22'),
(3, 1, 2, 'Brac Bank Ltd', 'Sirajganj', 'IT Plan BD', '6103104591384001', 51000.00, 'Bank', NULL, '2025-07-31 00:00:00', '2025-07-31 13:05:31', '2025-08-02 17:50:47'),
(4, 1, 2, 'Bkash', NULL, NULL, '01611916191', 11012.00, 'Mobile Bank', NULL, '2025-07-31 00:00:00', '2025-07-31 13:09:43', '2025-07-31 15:45:40');

-- --------------------------------------------------------

--
-- Table structure for table `bank_transactions`
--

CREATE TABLE `bank_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `bank_id` int NOT NULL,
  `tranaction_note` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `debit` decimal(40,2) NOT NULL,
  `credit` decimal(40,2) NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '0 = Opening 1 = Purhcase 2 = Payment 3 = Sale 4 = Collection 5 = Expense',
  `transaction_date` date NOT NULL,
  `on_transaction_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `transactionable_id` bigint UNSIGNED DEFAULT NULL,
  `transactionable_type` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_transactions`
--

INSERT INTO `bank_transactions` (`id`, `branch_id`, `user_id`, `bank_id`, `tranaction_note`, `purpose`, `debit`, `credit`, `remarks`, `type`, `transaction_date`, `on_transaction_date`, `created_at`, `updated_at`, `transactionable_id`, `transactionable_type`, `deleted_at`) VALUES
(1, 1, 2, 1, NULL, 'Sale Collection', 627.00, 0.00, NULL, 22, '2025-07-20', '2025-07-20 10:54:06', '2025-07-20 10:54:06', '2025-07-27 12:57:09', 1, 'App\\Models\\Sale', '2025-07-27 06:57:09'),
(2, 1, 2, 1, '', 'Local Sale', 0.00, 464.00, NULL, 33, '2025-07-22', '2025-07-22 14:30:22', '2025-07-22 14:30:22', '2025-07-29 12:47:47', 1, 'App\\Models\\LocalSale', '2025-07-29 06:47:47'),
(3, 1, 2, 1, '', 'Local Sale', 4194.00, 0.00, NULL, 3, '2025-07-23', '2025-07-23 23:00:16', '2025-07-23 23:00:16', '2025-07-29 12:47:41', 2, 'App\\Models\\LocalSale', '2025-07-29 06:47:41'),
(4, 1, 2, 1, '', 'Purchase Payment', 274.68, 0.00, NULL, 33, '2025-07-23', '2025-07-23 23:25:02', '2025-07-23 23:25:02', '2025-07-23 23:25:02', 3, 'App\\Models\\DamageReturn', NULL),
(5, 1, 2, 1, NULL, 'Customer Collection', 73.00, 0.00, NULL, 55, '2025-07-23', '2025-07-23 23:27:25', '2025-07-23 23:27:25', '2025-07-28 13:20:21', 2, 'App\\Models\\Collection', '2025-07-28 07:20:21'),
(6, 1, 2, 1, '', 'Purchase Payment', 0.00, 250.00, NULL, 33, '2025-07-23', '2025-07-23 23:37:16', '2025-07-23 23:37:16', '2025-07-23 23:37:16', 1, 'App\\Models\\Purchase', NULL),
(7, 1, 2, 1, NULL, 'Supplier Payment', 0.00, 2500.00, NULL, 5, '2025-07-23', '2025-07-23 23:38:11', '2025-07-23 23:38:11', '2025-07-29 12:53:02', 3, 'App\\Models\\Payment', '2025-07-29 06:53:02'),
(8, 1, 2, 1, '', 'Purchase Payment', 0.00, 250.00, NULL, 33, '2025-07-23', '2025-07-23 23:38:59', '2025-07-23 23:38:59', '2025-07-23 23:38:59', 3, 'App\\Models\\Purchase', NULL),
(9, 1, 2, 1, '', 'Purchase Payment', 0.00, 1520.00, NULL, 33, '2025-07-23', '2025-07-23 23:44:16', '2025-07-23 23:44:16', '2025-07-26 13:33:50', 4, 'App\\Models\\Purchase', '2025-07-26 07:33:50'),
(10, 1, 2, 1, NULL, 'Salary Payment', 0.00, 491.00, NULL, 99, '2025-07-23', '2025-07-23 23:46:43', '2025-07-23 23:46:43', '2025-07-23 23:46:43', 1, 'App\\Models\\Salary', NULL),
(11, 1, 2, 1, NULL, 'Invest Receive From : Siam Uddin 01710450614', 2500.00, 0.00, NULL, 5, '2025-07-23', '2025-07-23 23:47:42', '2025-07-23 23:47:42', '2025-07-23 23:47:42', 1, 'App\\Models\\InvestHistory', NULL),
(12, 1, 2, 1, NULL, 'Invest Return From : Siam Uddin 01710450614', 0.00, 700.00, NULL, 5, '2025-07-23', '2025-07-23 23:48:21', '2025-07-23 23:48:21', '2025-07-23 23:48:21', 2, 'App\\Models\\InvestHistory', NULL),
(13, 1, 2, 2, NULL, 'Opening Balnace', 50000.00, 0.00, NULL, 0, '2025-07-24', '2025-07-24 11:33:30', '2025-07-24 11:33:30', '2025-07-24 11:33:30', NULL, NULL, NULL),
(14, 1, 2, 2, NULL, 'Purchase Return Adjust', 177.84, 0.00, NULL, 66, '2025-07-24', '2025-07-24 12:26:18', '2025-07-24 12:26:18', '2025-07-24 12:26:18', 6, 'App\\Models\\PurchaseReturn', NULL),
(15, 1, 2, 2, NULL, 'Purchase Return Adjust', 452.52, 0.00, NULL, 66, '2025-07-24', '2025-07-24 12:37:05', '2025-07-24 12:37:05', '2025-07-24 12:37:05', 7, 'App\\Models\\PurchaseReturn', NULL),
(16, 1, 2, 1, '', 'Purchase Payment', 7.00, 0.00, NULL, 33, '2025-07-24', '2025-07-24 17:17:30', '2025-07-24 17:17:30', '2025-07-24 17:17:30', 4, 'App\\Models\\DamageReturn', NULL),
(17, 1, 2, 1, '', 'Purchase Payment', 6.92, 0.00, NULL, 33, '2025-07-24', '2025-07-24 17:22:30', '2025-07-24 17:22:30', '2025-07-29 12:49:49', 5, 'App\\Models\\DamageReturn', '2025-07-29 06:49:49'),
(18, 1, 2, 2, NULL, 'Customer Collection', 630.00, 0.00, NULL, 55, '2025-07-24', '2025-07-24 17:29:44', '2025-07-24 17:29:44', '2025-07-28 13:15:25', 3, 'App\\Models\\Collection', '2025-07-28 07:15:25'),
(19, 1, 2, 2, NULL, 'Expense', 0.00, 1260.00, NULL, 6, '2025-07-24', '2025-07-24 17:31:31', '2025-07-24 17:31:31', '2025-07-24 17:31:31', 1, 'App\\Models\\Expense', NULL),
(20, 1, 2, 1, '', 'Purchase Payment', 0.00, 2500.00, NULL, 33, '2025-07-26', '2025-07-26 15:31:55', '2025-07-26 15:31:55', '2025-07-29 12:52:47', 6, 'App\\Models\\Purchase', '2025-07-29 06:52:47'),
(21, 1, 2, 2, NULL, 'Sale Collection', 1000.00, 0.00, NULL, 22, '2025-07-27', '2025-07-27 15:34:54', '2025-07-27 15:34:54', '2025-07-27 15:57:34', 6, 'App\\Models\\Sale', '2025-07-27 09:57:34'),
(22, 1, 2, 2, NULL, 'Sale Collection', 1000.00, 0.00, NULL, 22, '2025-07-27', '2025-07-27 16:19:47', '2025-07-27 16:19:47', '2025-07-27 16:25:41', 8, 'App\\Models\\Sale', '2025-07-27 10:25:41'),
(23, 1, 2, 2, NULL, 'Sale Collection', 1787.00, 0.00, NULL, 22, '2025-07-27', '2025-07-27 16:40:14', '2025-07-27 16:40:14', '2025-07-27 16:41:28', 9, 'App\\Models\\Sale', '2025-07-27 10:41:28'),
(24, 1, 2, 2, '', 'Local Sale', 1000.00, 0.00, NULL, 3, '2025-07-27', '2025-07-27 16:54:55', '2025-07-27 16:54:55', '2025-07-27 17:08:00', 3, 'App\\Models\\LocalSale', '2025-07-27 11:08:00'),
(25, 1, 2, 1, '', 'Local Sale', 1000.00, 0.00, NULL, 3, '2025-07-27', '2025-07-27 16:54:55', '2025-07-27 16:54:55', '2025-07-27 17:08:00', 3, 'App\\Models\\LocalSale', '2025-07-27 11:08:00'),
(26, 1, 2, 1, '', 'Local Sale', 1000.00, 0.00, NULL, 3, '2025-07-27', '2025-07-27 17:13:38', '2025-07-27 17:13:38', '2025-07-27 17:14:41', 4, 'App\\Models\\LocalSale', '2025-07-27 11:14:41'),
(27, 1, 2, 2, '', 'Local Sale', 1030.00, 0.00, NULL, 3, '2025-07-27', '2025-07-27 17:13:38', '2025-07-27 17:13:38', '2025-07-27 17:14:41', 4, 'App\\Models\\LocalSale', '2025-07-27 11:14:41'),
(28, 1, 2, 1, '', 'Purchase Payment', 0.00, 1000.00, NULL, 33, '2025-07-27', '2025-07-27 17:27:35', '2025-07-27 17:27:35', '2025-07-27 17:32:26', 8, 'App\\Models\\Purchase', '2025-07-27 11:32:26'),
(29, 1, 2, 2, '', 'Purchase Payment', 0.00, 1500.00, NULL, 33, '2025-07-27', '2025-07-27 17:27:35', '2025-07-27 17:27:35', '2025-07-27 17:32:26', 8, 'App\\Models\\Purchase', '2025-07-27 11:32:26'),
(30, 1, 2, 1, 'ghfgd dfgh dfg ', 'Purchase Payment', 0.00, 1000.00, NULL, 33, '2025-07-27', '2025-07-27 17:41:00', '2025-07-27 17:41:00', '2025-07-27 17:46:34', 9, 'App\\Models\\Purchase', '2025-07-27 11:46:34'),
(31, 1, 2, 2, 'DC-123', 'Purchase Payment', 0.00, 1500.00, NULL, 33, '2025-07-27', '2025-07-27 17:41:00', '2025-07-27 17:41:00', '2025-07-27 17:46:34', 9, 'App\\Models\\Purchase', '2025-07-27 11:46:34'),
(32, 1, 2, 1, '', 'Purchase Payment', 85.76, 0.00, NULL, 33, '2025-07-28', '2025-07-28 12:59:08', '2025-07-28 12:59:08', '2025-07-28 13:08:02', 6, 'App\\Models\\DamageReturn', '2025-07-28 07:08:02'),
(33, 1, 2, 2, '', 'Purchase Payment', 100.00, 0.00, NULL, 33, '2025-07-28', '2025-07-28 12:59:08', '2025-07-28 12:59:08', '2025-07-28 13:08:02', 6, 'App\\Models\\DamageReturn', '2025-07-28 07:08:02'),
(34, 1, 2, 2, NULL, 'Staff Collection', 1000.00, 0.00, NULL, 55, '2025-07-28', '2025-07-28 13:16:30', '2025-07-28 13:16:30', '2025-07-28 13:16:55', 1, 'App\\Models\\StaffCollection', '2025-07-28 07:16:55'),
(35, 1, 2, 2, NULL, 'Staff Collection', 1000.00, 0.00, NULL, 55, '2025-07-28', '2025-07-28 13:20:43', '2025-07-28 13:20:43', '2025-07-28 13:21:12', 2, 'App\\Models\\StaffCollection', '2025-07-28 07:21:12'),
(36, 1, 2, 2, NULL, 'Staff Collection', 1000.00, 0.00, NULL, 55, '2025-07-28', '2025-07-28 13:21:49', '2025-07-28 13:21:49', '2025-07-28 13:35:40', 3, 'App\\Models\\StaffCollection', '2025-07-28 07:35:40'),
(37, 1, 2, 2, NULL, 'Customer Collection', 100.00, 0.00, NULL, 55, '2025-07-28', '2025-07-28 13:44:39', '2025-07-28 13:44:39', '2025-07-28 13:45:14', 4, 'App\\Models\\Collection', '2025-07-28 07:45:14'),
(38, 1, 2, 2, NULL, 'Staff Collection', 1000.00, 0.00, NULL, 55, '2025-07-28', '2025-07-28 13:46:17', '2025-07-28 13:46:17', '2025-07-28 13:53:55', 4, 'App\\Models\\StaffCollection', '2025-07-28 07:53:55'),
(39, 1, 2, 2, NULL, 'Supplier Payment', 0.00, 25.00, NULL, 5, '2025-07-28', '2025-07-28 14:01:03', '2025-07-28 14:01:03', '2025-07-28 14:02:13', 6, 'App\\Models\\Payment', '2025-07-28 08:02:13'),
(40, 1, 2, 2, NULL, 'Expense', 0.00, 370.00, NULL, 6, '2025-07-28', '2025-07-28 15:46:28', '2025-07-28 15:46:28', '2025-07-28 16:43:07', 6, 'App\\Models\\Expense', '2025-07-28 10:43:07'),
(41, 1, 2, 2, NULL, 'Invest Receive From : Siam Uddin 01710450614', 1000.00, 0.00, NULL, 5, '2025-07-28', '2025-07-28 16:55:56', '2025-07-28 16:55:56', '2025-07-28 16:56:47', 3, 'App\\Models\\InvestHistory', '2025-07-28 10:56:47'),
(42, 1, 2, 2, NULL, 'Invest Receive From : Siam Uddin 01710450614', 1000.00, 0.00, NULL, 5, '2025-07-28', '2025-07-28 16:57:46', '2025-07-28 16:57:46', '2025-07-28 16:57:55', 4, 'App\\Models\\InvestHistory', '2025-07-28 10:57:55'),
(43, 1, 2, 2, NULL, 'Invest Return From : Siam Uddin 01710450614', 0.00, 1370.00, NULL, 5, '2025-07-28', '2025-07-28 16:58:59', '2025-07-28 16:58:59', '2025-07-28 16:59:43', 5, 'App\\Models\\InvestHistory', '2025-07-28 10:59:43'),
(44, 1, 2, 2, NULL, 'Invest Return From : Siam Uddin 01710450614', 0.00, 1500.00, NULL, 5, '2025-07-28', '2025-07-28 17:06:20', '2025-07-28 17:06:20', '2025-07-28 17:06:57', 6, 'App\\Models\\InvestHistory', '2025-07-28 11:06:57'),
(45, 1, 2, 2, NULL, 'Borrow Send By : Brac Bank Ltd 6103104591384002', 0.00, 1000.00, NULL, 6, '2025-07-28', '2025-07-28 17:14:13', '2025-07-28 17:14:13', '2025-07-28 17:14:13', 3, 'App\\Models\\BorrowHistory', NULL),
(46, 1, 2, 2, NULL, 'Borrow Send By : Brac Bank Ltd 6103104591384002', 0.00, 1000.00, NULL, 6, '2025-07-28', '2025-07-28 17:15:46', '2025-07-28 17:15:46', '2025-07-28 17:54:14', 4, 'App\\Models\\BorrowHistory', '2025-07-28 11:54:14'),
(47, 1, 2, 2, NULL, 'Borrow Receive By : Brac Bank Ltd 6103104591384002', 1000.00, 0.00, NULL, 22, '2025-07-28', '2025-07-28 17:57:27', '2025-07-28 17:57:27', '2025-07-28 17:59:04', 5, 'App\\Models\\BorrowHistory', '2025-07-28 11:59:04'),
(48, 1, 2, 2, NULL, 'Commission Collectoin : Brac Bank Ltd 6103104591384002', 25.00, 0.00, NULL, 44, '2025-07-28', '2025-07-28 18:05:33', '2025-07-28 18:05:33', '2025-07-28 18:06:26', 2, 'App\\Models\\Commission', '2025-07-28 12:06:26'),
(49, 1, 2, 2, NULL, 'Purchase Return Adjust', 1620.00, 0.00, NULL, 66, '2025-07-29', '2025-07-29 11:57:20', '2025-07-29 11:57:20', '2025-07-29 11:58:55', 10, 'App\\Models\\PurchaseReturn', '2025-07-29 05:58:55'),
(50, 1, 2, 2, NULL, 'Staff Collection', 1000.00, 0.00, NULL, 55, '2025-07-29', '2025-07-29 12:52:18', '2025-07-29 12:52:18', '2025-07-29 12:52:24', 5, 'App\\Models\\StaffCollection', '2025-07-29 06:52:24'),
(51, 1, 2, 2, NULL, 'Sale Collection', 2463.00, 0.00, NULL, 22, '2025-07-30', '2025-07-30 17:14:14', '2025-07-30 17:14:14', '2025-07-30 17:14:14', 11, 'App\\Models\\Sale', NULL),
(52, 1, 2, 2, NULL, 'Sale Collection', 2443.00, 0.00, NULL, 22, '2025-07-30', '2025-07-30 17:58:00', '2025-07-30 17:58:00', '2025-07-30 17:58:00', 11, 'App\\Models\\Sale', NULL),
(53, 1, 2, 2, NULL, 'Sale Collection', 1658.00, 0.00, NULL, 22, '2025-07-30', '2025-07-30 18:02:01', '2025-07-30 18:02:01', '2025-07-30 18:02:01', 12, 'App\\Models\\Sale', NULL),
(54, 1, 2, 3, NULL, 'Opening Balnace', 50000.00, 0.00, NULL, 0, '2025-07-31', '2025-07-31 13:05:31', '2025-07-31 13:05:31', '2025-07-31 13:05:31', NULL, NULL, NULL),
(55, 1, 2, 4, NULL, 'Opening Balnace', 10000.00, 0.00, NULL, 0, '2025-07-31', '2025-07-31 13:09:43', '2025-07-31 13:09:43', '2025-07-31 13:09:43', NULL, NULL, NULL),
(56, 1, 2, 3, NULL, 'Balance Send To : Bkash 01611916191', 0.00, 1000.00, NULL, 11, '2025-07-31', '2025-07-31 15:14:14', '2025-07-31 15:14:14', '2025-07-31 15:14:14', NULL, NULL, NULL),
(57, 1, 2, 4, NULL, 'Balance Receive By : Brac Bank Ltd 6103104591384001', 1000.00, 0.00, NULL, 10, '2025-07-31', '2025-07-31 15:14:14', '2025-07-31 15:14:14', '2025-07-31 15:18:52', NULL, NULL, '2025-07-31 09:18:52'),
(59, 0, 2, 4, NULL, 'Sale Collection', 1012.00, 0.00, NULL, 22, '2025-07-31', '2025-07-31 15:45:40', '2025-07-31 15:45:40', '2025-07-31 15:45:40', 13, 'App\\Models\\Sale', NULL),
(60, 1, 2, 1, NULL, 'Balance Send To : Brac Bank Ltd 6103104591384002', 0.00, 1000.00, NULL, 11, '2025-08-02', '2025-08-02 15:24:22', '2025-08-02 15:24:22', '2025-08-02 15:24:22', NULL, NULL, NULL),
(61, 1, 2, 2, NULL, 'Balance Receive By : Cash Account Cash Account', 1000.00, 0.00, NULL, 10, '2025-08-02', '2025-08-02 15:24:22', '2025-08-02 15:24:22', '2025-08-02 15:24:22', NULL, NULL, NULL),
(62, 2, 2, 3, NULL, 'Commission Collectoin : Brac Bank Ltd 6103104591384001', 1000.00, 0.00, NULL, 44, '2025-08-02', '2025-08-02 15:54:01', '2025-08-02 15:54:01', '2025-08-02 15:54:01', 5, 'App\\Models\\Commission', NULL),
(63, 2, 2, 3, NULL, 'Borrow Send By : Brac Bank Ltd 6103104591384001', 0.00, 2000.00, NULL, 6, '2025-08-02', '2025-08-02 17:10:05', '2025-08-02 17:10:05', '2025-08-02 17:10:05', 7, 'App\\Models\\BorrowHistory', NULL),
(64, 2, 2, 3, NULL, 'Borrow Receive By : Brac Bank Ltd 6103104591384001', 2000.00, 0.00, NULL, 22, '2025-08-02', '2025-08-02 17:26:32', '2025-08-02 17:26:32', '2025-08-02 17:26:32', 8, 'App\\Models\\BorrowHistory', NULL),
(65, 1, 2, 3, NULL, 'Borrow Receive By : Brac Bank Ltd 6103104591384001', 1000.00, 0.00, NULL, 22, '2025-08-02', '2025-08-02 17:50:47', '2025-08-02 17:50:47', '2025-08-02 17:50:47', 9, 'App\\Models\\BorrowHistory', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `borrows`
--

CREATE TABLE `borrows` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `balance` decimal(10,2) NOT NULL,
  `status` enum('Active','In Active') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `borrows`
--

INSERT INTO `borrows` (`id`, `branch_id`, `user_id`, `name`, `contact_number`, `address`, `balance`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 0, 'Borrow Person', '01700000000', 'Dhaka', 50000.00, 'Active', '2025-07-28 17:12:35', '2025-07-28 17:59:04', NULL),
(2, 1, 0, 'Abc Borrower', '01700000001', 'Sirajganj', 101000.00, 'Active', '2025-07-28 17:13:13', '2025-07-28 17:54:14', NULL),
(3, 1, 0, 'New Borrow', '01759000000', 'Dhaka', 4000.00, 'Active', '2025-08-02 16:33:53', '2025-08-02 17:50:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `borrow_histories`
--

CREATE TABLE `borrow_histories` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `borrow_id` int NOT NULL,
  `to_lend` decimal(10,2) NOT NULL,
  `back_amount` decimal(10,2) NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('Previous Amount','To Lend','Take Back') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_date` datetime NOT NULL,
  `cashbook_id` bigint NOT NULL,
  `bank_id` int NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `borrow_histories`
--

INSERT INTO `borrow_histories` (`id`, `branch_id`, `user_id`, `borrow_id`, `to_lend`, `back_amount`, `remarks`, `type`, `transaction_date`, `cashbook_id`, `bank_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, 50000.00, 0.00, NULL, 'Previous Amount', '2025-07-28 17:12:35', 0, 0, '2025-07-28 17:12:35', '2025-07-28 17:12:35', NULL),
(2, 1, 2, 2, 100000.00, 0.00, NULL, 'Previous Amount', '2025-07-28 17:13:13', 0, 0, '2025-07-28 17:13:13', '2025-07-28 17:13:13', NULL),
(3, 1, 2, 2, 1000.00, 0.00, NULL, 'To Lend', '2025-07-28 00:00:00', 0, 2, '2025-07-28 17:14:13', '2025-07-28 17:14:13', NULL),
(5, 1, 2, 1, 0.00, 1000.00, NULL, 'Take Back', '2025-07-28 17:57:27', 0, 2, '2025-07-28 17:57:27', '2025-07-28 17:59:04', '2025-07-28 11:59:04'),
(6, 1, 2, 3, 5000.00, 0.00, 'Done', 'Previous Amount', '2025-08-02 16:33:54', 0, 0, '2025-08-02 16:33:54', '2025-08-02 16:33:54', NULL),
(7, 2, 2, 3, 2000.00, 0.00, NULL, 'To Lend', '2025-08-02 17:10:05', 0, 3, '2025-08-02 17:10:05', '2025-08-02 17:10:05', NULL),
(8, 2, 2, 3, 0.00, 2000.00, NULL, 'Take Back', '2025-08-02 17:26:32', 0, 3, '2025-08-02 17:26:32', '2025-08-02 17:26:32', NULL),
(9, 1, 2, 3, 0.00, 1000.00, NULL, 'Take Back', '2025-08-02 17:50:47', 0, 3, '2025-08-02 17:50:47', '2025-08-02 17:50:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Active','In Active') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `user_id`, `name`, `address`, `contact_number`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'New Branch', 'Sirajganj', '01700000000', 'Active', '2025-07-31 12:52:22', '2025-07-31 12:53:45'),
(2, 2, 'Sirajganj Branch', 'Sirajganj', '01788000000', 'Active', '2025-08-02 15:53:33', '2025-08-02 15:53:33');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `brand_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `campaign_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `campaign_slug` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `discount_type` enum('percentage','flat') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_amount` decimal(40,2) NOT NULL DEFAULT '0.00',
  `free_delivery` tinyint NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `branch_id`, `user_id`, `campaign_name`, `campaign_slug`, `img`, `start_date`, `end_date`, `discount_type`, `discount_amount`, `free_delivery`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 'Campaign Test', 'campaign-test', NULL, '2025-07-28 11:58:00', '2025-08-30 11:58:00', 'percentage', 0.00, 0, 1, '2025-07-27 23:59:09', '2025-07-27 23:59:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `campaign_products`
--

CREATE TABLE `campaign_products` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `campaign_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `serial` mediumint DEFAULT NULL,
  `discount_amount_type` enum('flat','percentage') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_percetange` decimal(10,2) DEFAULT NULL,
  `discount_amount` decimal(15,2) DEFAULT '0.00',
  `discount_type` enum('amount','free') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_qty` int DEFAULT NULL,
  `free_qty` int DEFAULT NULL,
  `start_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `end_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaign_products`
--

INSERT INTO `campaign_products` (`id`, `branch_id`, `user_id`, `campaign_id`, `product_id`, `serial`, `discount_amount_type`, `discount_percetange`, `discount_amount`, `discount_type`, `discount_qty`, `free_qty`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, 1, 1, 'flat', 5.38, 5.00, 'amount', 5, 0, '2025-07-28 11:00:58', '2025-08-30 11:00:58', 1, '2025-07-27 23:59:25', '2025-07-27 23:59:25', NULL),
(2, 1, 2, 1, 2, 2, NULL, 10.76, 10.00, 'amount', 10, 0, '2025-07-28 11:00:58', '2025-08-30 11:00:58', 1, '2025-07-27 23:59:46', '2025-07-27 23:59:46', NULL),
(3, 1, 2, 1, 1, 3, NULL, 0.00, 0.00, 'free', 20, 2, '2025-07-28 11:00:58', '2025-08-30 11:00:58', 1, '2025-07-28 01:05:58', '2025-07-28 01:05:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `category_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `branch_id`, `category_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Beverage', 1, '2025-07-17 21:08:31', '2025-07-17 21:08:31');

-- --------------------------------------------------------

--
-- Table structure for table `claims`
--

CREATE TABLE `claims` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `manufacturer_id` bigint NOT NULL,
  `claim_number` int NOT NULL,
  `claim_details` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `claim_amount` decimal(40,2) NOT NULL,
  `adjusted_amount` decimal(10,2) DEFAULT NULL,
  `adjusted_date` date NOT NULL,
  `status` tinyint NOT NULL,
  `invoice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` date NOT NULL,
  `updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `claims`
--

INSERT INTO `claims` (`id`, `branch_id`, `user_id`, `manufacturer_id`, `claim_number`, `claim_details`, `claim_amount`, `adjusted_amount`, `adjusted_date`, `status`, `invoice`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 1, 'Amare Taka Back dite hobe', 1800.00, 1800.00, '2025-07-23', 1, NULL, NULL, '2025-07-23', '2025-07-23');

-- --------------------------------------------------------

--
-- Table structure for table `collections`
--

CREATE TABLE `collections` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `memo_no` bigint NOT NULL,
  `manual_memo` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_id` int NOT NULL,
  `bank_id` int DEFAULT NULL,
  `bank_transaction_id` bigint DEFAULT NULL,
  `collection_amount` decimal(40,2) NOT NULL,
  `rebate_amount` decimal(40,2) NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '0 = Cash 1 = Bank',
  `cashbook_id` bigint NOT NULL,
  `collection_date` date NOT NULL,
  `on_collection_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collections`
--

INSERT INTO `collections` (`id`, `branch_id`, `user_id`, `memo_no`, `manual_memo`, `customer_id`, `bank_id`, `bank_transaction_id`, `collection_amount`, `rebate_amount`, `remarks`, `type`, `cashbook_id`, `collection_date`, `on_collection_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, NULL, 1, NULL, NULL, 464.00, 0.00, '0', 0, 0, '2025-07-22', '2025-07-22 14:30:22', '2025-07-22 14:30:22', '2025-07-29 12:52:03', '2025-07-29 06:52:03'),
(2, 1, 2, 2, NULL, 1, NULL, NULL, 73.00, 0.00, NULL, 0, 0, '2025-07-23', '2025-07-23 23:27:25', '2025-07-23 23:27:25', '2025-07-28 13:20:21', '2025-07-28 07:20:21'),
(4, 1, 2, 2, NULL, 3, NULL, NULL, 100.00, 0.00, NULL, 0, 0, '2025-07-28', '2025-07-28 13:44:39', '2025-07-28 13:44:39', '2025-07-28 13:45:14', '2025-07-28 07:45:14');

-- --------------------------------------------------------

--
-- Table structure for table `commissions`
--

CREATE TABLE `commissions` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `supplier_id` int NOT NULL,
  `commission_amount` decimal(40,2) NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` tinyint NOT NULL,
  `transaction_date` datetime NOT NULL,
  `bank_transaction_id` bigint DEFAULT NULL,
  `cashbook_id` bigint DEFAULT NULL,
  `ledger_id` bigint DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `commissions`
--

INSERT INTO `commissions` (`id`, `branch_id`, `user_id`, `supplier_id`, `commission_amount`, `remarks`, `type`, `transaction_date`, `bank_transaction_id`, `cashbook_id`, `ledger_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 2, 210.00, NULL, 1, '2025-07-24 17:29:27', NULL, NULL, NULL, '2025-07-24 17:29:27', '2025-07-24 17:29:27', NULL),
(2, 1, 2, 2, 25.00, NULL, 2, '2025-07-28 18:05:33', NULL, NULL, NULL, '2025-07-28 18:05:33', '2025-07-28 18:06:26', '2025-07-28 12:06:26'),
(3, 1, 2, 2, 100.00, NULL, 1, '2025-07-28 18:07:16', NULL, NULL, NULL, '2025-07-28 18:07:16', '2025-07-28 18:07:49', '2025-07-28 12:07:49'),
(4, 1, 2, 2, 157.56, NULL, 1, '2025-08-02 15:52:33', NULL, NULL, NULL, '2025-08-02 15:52:33', '2025-08-02 15:52:33', NULL),
(5, 2, 2, 2, 1000.00, NULL, 2, '2025-08-02 15:54:01', NULL, NULL, NULL, '2025-08-02 15:54:01', '2025-08-02 15:54:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `company_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `branch_id`, `company_name`, `contact_number`, `address`, `logo`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Akij food and beverage ltd (line B)', NULL, NULL, NULL, 1, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(2, 1, 'Group', NULL, NULL, NULL, 1, '2025-07-26 11:34:08', '2025-07-26 11:34:08');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `area_id` bigint UNSIGNED NOT NULL,
  `staff_id` bigint UNSIGNED DEFAULT NULL,
  `full_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due_amount` decimal(40,2) DEFAULT NULL,
  `note` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `branch_id`, `user_id`, `area_id`, `staff_id`, `full_name`, `mobile`, `address`, `due_amount`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 14, 'Md Siam Uddin', '01710450614', NULL, -970.72, NULL, '2025-07-22 14:29:14', '2025-07-29 12:52:03'),
(3, 1, 2, 1, 14, 'Hop Aguilar', 'Optio amet eos in', 'Ullamco dolores sapi', 240.00, NULL, '2025-07-27 15:28:01', '2025-07-28 13:45:14');

-- --------------------------------------------------------

--
-- Table structure for table `customer_ledgers`
--

CREATE TABLE `customer_ledgers` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `sale_id` bigint DEFAULT NULL,
  `local_sale_id` bigint UNSIGNED DEFAULT NULL,
  `collection_id` bigint NOT NULL DEFAULT '0',
  `sale_return_id` bigint NOT NULL DEFAULT '0',
  `cash_adjust_id` bigint NOT NULL DEFAULT '0',
  `purpose` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `debit` decimal(40,2) NOT NULL,
  `credit` decimal(40,2) NOT NULL,
  `discount` decimal(40,2) DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '0 = Opening 1 = Sale 2 = Collection 3 = Sale Return 4 = Due Adjust',
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `on_transaction_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_ledgers`
--

INSERT INTO `customer_ledgers` (`id`, `branch_id`, `user_id`, `customer_id`, `sale_id`, `local_sale_id`, `collection_id`, `sale_return_id`, `cash_adjust_id`, `purpose`, `debit`, `credit`, `discount`, `type`, `remarks`, `transaction_date`, `on_transaction_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, NULL, NULL, 0, 0, 0, 'Opening Due', 0.00, 0.00, NULL, 0, NULL, '2025-07-22', '2025-07-22 14:29:14', '2025-07-22 14:29:14', '2025-07-22 14:29:14', NULL),
(2, 1, 2, 1, NULL, NULL, 1, 0, 0, 'Collection', 0.00, 464.00, 0.00, 1, '0', '2025-07-22', '2025-07-22 14:30:22', '2025-07-22 14:30:22', '2025-07-29 12:52:03', '2025-07-29 06:52:03'),
(3, 1, 2, 1, 4, NULL, 0, 0, 0, 'Daily Sale', 1037.00, 0.00, NULL, 1, NULL, '2025-07-23', '2025-07-23 22:23:30', '2025-07-23 22:23:30', '2025-07-23 22:23:30', NULL),
(4, 1, 2, 1, NULL, 2, 0, 0, 0, 'Retail Sale', 4693.68, 4194.00, 500.00, 1, NULL, '2025-07-23', '2025-07-23 23:00:16', '2025-07-23 23:00:16', '2025-07-29 12:47:41', '2025-07-29 06:47:41'),
(5, 1, 2, 1, NULL, NULL, 2, 0, 0, '', 0.00, 73.00, NULL, 0, NULL, '2025-07-23', '2025-07-23 23:27:25', '2025-07-23 23:27:25', '2025-07-28 13:20:21', '2025-07-28 07:20:21'),
(6, 1, 2, 1, NULL, NULL, 3, 0, 0, '', 0.00, 630.00, NULL, 0, NULL, '2025-07-24', '2025-07-24 17:29:44', '2025-07-24 17:29:44', '2025-07-28 13:15:25', '2025-07-28 07:15:25'),
(8, 1, 2, 3, NULL, NULL, 0, 0, 0, 'Opening Due', 140.00, 0.00, NULL, 0, NULL, '2025-01-16', '2025-01-16 15:28:01', '2025-07-27 15:28:01', '2025-07-27 15:28:01', NULL),
(9, 1, 2, 1, 6, NULL, 0, 0, 0, 'Daily Sale', 160.00, 0.00, NULL, 1, 'Done', '2025-07-27', '2025-07-27 15:34:54', '2025-07-27 15:34:54', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(10, 1, 2, 3, 6, NULL, 0, 0, 0, 'Daily Sale', 100.00, 0.00, NULL, 1, 'Done', '2025-07-27', '2025-07-27 15:34:54', '2025-07-27 15:34:54', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(11, 1, 2, 1, 8, NULL, 0, 0, 0, 'Daily Sale', 40.00, 0.00, NULL, 1, 'sale test Final', '2025-07-27', '2025-07-27 16:19:47', '2025-07-27 16:19:47', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(12, 1, 2, 3, 8, NULL, 0, 0, 0, 'Daily Sale', 100.00, 0.00, NULL, 1, 'sale test Final', '2025-07-27', '2025-07-27 16:19:47', '2025-07-27 16:19:47', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(13, 1, 2, 1, NULL, 3, 0, 0, 0, 'Retail Sale', 2388.04, 2000.00, 8.04, 1, NULL, '2025-07-27', '2025-07-27 16:54:55', '2025-07-27 16:54:55', '2025-07-27 17:08:00', '2025-07-27 11:08:00'),
(14, 1, 2, 3, NULL, 4, 0, 0, 0, 'Retail Sale', 2137.16, 2030.00, 7.16, 1, 'dsfa sgsdfgh sdf', '2025-07-27', '2025-07-27 17:13:38', '2025-07-27 17:13:38', '2025-07-27 17:14:41', '2025-07-27 11:14:41'),
(15, 1, 2, 3, NULL, NULL, 4, 0, 0, '', 0.00, 100.00, NULL, 0, NULL, '2025-07-28', '2025-07-28 13:44:39', '2025-07-28 13:44:39', '2025-07-28 13:45:14', '2025-07-28 07:45:14');

-- --------------------------------------------------------

--
-- Table structure for table `damages`
--

CREATE TABLE `damages` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` int NOT NULL,
  `company_id` int NOT NULL,
  `sale_id` bigint UNSIGNED DEFAULT NULL,
  `purchase_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `box_size` int NOT NULL DEFAULT '0',
  `single_quantity` int NOT NULL DEFAULT '0',
  `box_quantity` int NOT NULL DEFAULT '0',
  `total_quantity` int NOT NULL DEFAULT '0',
  `total_price` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `damage_date` date NOT NULL,
  `type` enum('Sale','Manual') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `damages`
--

INSERT INTO `damages` (`id`, `branch_id`, `user_id`, `product_id`, `company_id`, `sale_id`, `purchase_price`, `box_size`, `single_quantity`, `box_quantity`, `total_quantity`, `total_price`, `damage_date`, `type`, `note`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 2, 1, NULL, 92.92, 48, 2, 0, 2, 185.8400, '2025-07-17', 'Sale', NULL, '2025-07-17 16:23:04', '2025-07-17 16:23:04', NULL),
(2, 1, 2, 3, 1, NULL, 8.24, 48, 1, 0, 1, 8.2400, '2025-07-17', 'Sale', NULL, '2025-07-17 16:23:04', '2025-07-17 16:23:04', NULL),
(3, 1, 2, 1, 1, NULL, 92.92, 6, 1, 0, 1, 92.9200, '2025-07-17', 'Sale', NULL, '2025-07-17 17:33:19', '2025-07-17 17:33:19', NULL),
(4, 1, 2, 2, 1, NULL, 92.92, 6, 2, 0, 2, 185.8400, '2025-07-17', 'Sale', NULL, '2025-07-17 17:33:19', '2025-07-17 17:33:19', NULL),
(5, 1, 2, 1, 1, NULL, 92.92, 6, 1, 0, 1, 92.9200, '2025-07-20', 'Sale', NULL, '2025-07-20 04:54:06', '2025-07-28 05:34:35', '2025-07-28 05:34:35'),
(6, 1, 2, 3, 1, NULL, 8.24, 48, 2, 0, 2, 16.4800, '2025-07-20', 'Sale', NULL, '2025-07-20 04:54:06', '2025-07-28 05:34:50', '2025-07-28 05:34:50'),
(7, 1, 2, 2, 1, NULL, 92.92, 6, 2, 0, 2, 185.8400, '2025-07-26', 'Sale', NULL, '2025-07-23 16:23:30', '2025-07-28 04:49:41', '2025-07-28 04:49:41'),
(8, 1, 2, 3, 1, NULL, 8.24, 48, 2, 0, 2, 16.4800, '2025-07-26', 'Sale', NULL, '2025-07-23 16:23:30', '2025-07-23 16:23:30', NULL),
(9, 1, 2, 1, 1, 6, 92.92, 6, 5, 0, 5, 464.6000, '2025-07-27', 'Sale', 'Done', '2025-07-27 09:34:54', '2025-07-27 09:57:34', '2025-07-27 09:57:34'),
(10, 1, 2, 3, 1, 6, 8.24, 48, 2, 0, 2, 16.4800, '2025-07-27', 'Sale', 'Done', '2025-07-27 09:34:54', '2025-07-27 09:57:34', '2025-07-27 09:57:34'),
(11, 1, 2, 2, 1, 8, 92.92, 6, 2, 0, 2, 185.8400, '2025-07-27', 'Sale', 'sale test Final', '2025-07-27 10:19:47', '2025-07-27 10:25:41', '2025-07-27 10:25:41'),
(12, 1, 2, 4, 1, 8, 17.12, 24, 2, 0, 2, 34.2400, '2025-07-27', 'Sale', 'sale test Final', '2025-07-27 10:19:47', '2025-07-27 10:25:41', '2025-07-27 10:25:41'),
(13, 1, 2, 2, 1, 9, 92.92, 6, 2, 0, 2, 185.8400, '2025-07-27', 'Sale', 'Test', '2025-07-27 10:40:14', '2025-07-27 10:41:28', '2025-07-27 10:41:28'),
(14, 1, 2, 4, 1, 9, 17.12, 24, 2, 0, 2, 34.2400, '2025-07-27', 'Sale', 'Test', '2025-07-27 10:40:14', '2025-07-27 10:41:28', '2025-07-27 10:41:28'),
(15, 1, 2, 1, 1, NULL, 88.92, 6, 5, 0, 5, 444.6000, '2025-07-28', 'Manual', NULL, '2025-07-28 09:30:40', '2025-07-29 06:49:37', '2025-07-29 06:49:37'),
(17, 1, 2, 33, 2, 13, 22.00, 24, 2, 0, 2, 44.0000, '2025-07-31', 'Sale', NULL, '2025-07-31 09:45:40', '2025-07-31 09:45:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `damage_returns`
--

CREATE TABLE `damage_returns` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `company_id` int NOT NULL,
  `cashbook_id` bigint DEFAULT NULL,
  `supplier_id` int NOT NULL,
  `invoice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_qty` int NOT NULL,
  `total_price` decimal(8,2) NOT NULL DEFAULT '0.00',
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sale_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `damage_returns`
--

INSERT INTO `damage_returns` (`id`, `branch_id`, `user_id`, `company_id`, `cashbook_id`, `supplier_id`, `invoice`, `total_qty`, `total_price`, `note`, `sale_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 1, 2, 1, NULL, 1, 'DAMAGE-1753291394', 7, 460.44, NULL, '2025-07-23', '2025-07-23 17:24:11', '2025-07-23 17:24:11', NULL),
(3, 1, 2, 1, NULL, 1, 'DAMAGE-1753291454', 4, 274.68, NULL, '2025-07-23', '2025-07-23 17:25:02', '2025-07-23 17:25:02', NULL),
(4, 1, 2, 1, NULL, 2, 'DAMAGE-1753355769', 1, 7.92, NULL, '2025-07-24', '2025-07-24 11:17:30', '2025-07-24 11:17:30', NULL),
(5, 1, 2, 1, NULL, 2, 'DAMAGE-1753355853', 1, 7.92, NULL, '2025-07-24', '2025-07-24 11:22:30', '2025-07-29 06:49:49', '2025-07-29 06:49:49'),
(6, 1, 2, 1, NULL, 2, 'DAMAGE-1753683898', 3, 185.76, NULL, '2025-07-28', '2025-07-28 06:59:08', '2025-07-28 07:08:02', '2025-07-28 07:08:02'),
(7, 1, 2, 1, NULL, 2, 'DAMAGE-1753685951', 3, 185.76, NULL, '2025-07-28', '2025-07-28 07:12:31', '2025-07-28 07:14:20', '2025-07-28 07:14:20');

-- --------------------------------------------------------

--
-- Table structure for table `damage_return_products`
--

CREATE TABLE `damage_return_products` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `damage_return_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `qty` int NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `damage_return_products`
--

INSERT INTO `damage_return_products` (`id`, `branch_id`, `damage_return_id`, `product_id`, `qty`, `price`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 1, 2, 1, 2, 88.92, '2025-07-23 17:24:11', '2025-07-23 17:24:11', NULL),
(3, 1, 2, 2, 3, 88.92, '2025-07-23 17:24:11', '2025-07-23 17:24:11', NULL),
(4, 1, 2, 3, 2, 7.92, '2025-07-23 17:24:11', '2025-07-23 17:24:11', NULL),
(5, 1, 3, 2, 3, 88.92, '2025-07-23 17:25:02', '2025-07-23 17:25:02', NULL),
(6, 1, 3, 3, 1, 7.92, '2025-07-23 17:25:02', '2025-07-23 17:25:02', NULL),
(7, 1, 4, 3, 1, 7.92, '2025-07-24 11:17:30', '2025-07-24 11:17:30', NULL),
(8, 1, 5, 3, 1, 7.92, '2025-07-24 11:22:30', '2025-07-29 06:49:49', '2025-07-29 06:49:49'),
(11, 1, 7, 1, 2, 88.92, '2025-07-28 07:12:31', '2025-07-28 07:14:20', '2025-07-28 07:14:20'),
(12, 1, 7, 3, 1, 7.92, '2025-07-28 07:12:31', '2025-07-28 07:14:20', '2025-07-28 07:14:20');

-- --------------------------------------------------------

--
-- Table structure for table `damage_stocks`
--

CREATE TABLE `damage_stocks` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` int NOT NULL,
  `company_id` int NOT NULL,
  `purchase_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `available_quantity` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `damage_stocks`
--

INSERT INTO `damage_stocks` (`id`, `branch_id`, `user_id`, `product_id`, `company_id`, `purchase_price`, `available_quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 1, 89.09, 3, '2025-07-17 15:16:32', '2025-07-29 06:49:37'),
(3, 1, 2, 3, 1, 7.92, 2, '2025-07-17 15:16:32', '2025-07-29 06:49:49'),
(4, 1, 2, 4, 1, 16.15, 0, '2025-07-17 18:19:20', '2025-07-30 11:14:14'),
(11, 1, 2, 2, 1, 92.92, 0, '2025-07-30 11:14:14', '2025-07-30 11:14:14'),
(12, 1, 2, 6, 1, 17.12, 0, '2025-07-30 11:14:14', '2025-07-30 11:14:14'),
(14, 1, 2, 33, 2, 22.00, 2, '2025-07-31 09:45:40', '2025-07-31 09:45:40');

-- --------------------------------------------------------

--
-- Table structure for table `degrees`
--

CREATE TABLE `degrees` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `degrees`
--

INSERT INTO `degrees` (`id`, `branch_id`, `user_id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'CTO', 1, '2025-07-17 15:09:58', '2025-07-17 15:09:58');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `category_id` int NOT NULL,
  `sale_id` bigint UNSIGNED DEFAULT NULL,
  `bank_id` int DEFAULT NULL,
  `expense_amount` decimal(40,2) NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` tinyint NOT NULL,
  `cashbook_id` int NOT NULL,
  `expense_date` date NOT NULL,
  `on_expense_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `branch_id`, `user_id`, `category_id`, `sale_id`, `bank_id`, `expense_amount`, `remarks`, `type`, `cashbook_id`, `expense_date`, `on_expense_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 2, NULL, 2, 1260.00, NULL, 0, 0, '2025-07-24', '2025-07-24 17:31:31', '2025-07-24 17:31:31', '2025-07-24 17:31:31', NULL),
(2, 1, 2, 1, 6, NULL, 400.00, 'Done', 0, 0, '2025-07-27', '2025-07-27 15:34:54', '2025-07-27 15:34:54', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(3, 1, 2, 2, 6, NULL, 100.00, 'Done', 0, 0, '2025-07-27', '2025-07-27 15:34:54', '2025-07-27 15:34:54', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(4, 1, 2, 1, 8, NULL, 450.00, 'sale test Final', 0, 0, '2025-07-27', '2025-07-27 16:19:47', '2025-07-27 16:19:47', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(5, 1, 2, 2, 8, NULL, 100.00, 'sale test Final', 0, 0, '2025-07-27', '2025-07-27 16:19:47', '2025-07-27 16:19:47', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(6, 1, 2, 2, NULL, 2, 370.00, NULL, 0, 0, '2025-07-28', '2025-07-28 15:46:28', '2025-07-28 15:46:28', '2025-07-28 16:43:07', '2025-07-28 10:43:07');

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `category_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `branch_id`, `user_id`, `category_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Rent', 1, '2025-07-24 17:30:47', '2025-07-24 17:30:47'),
(2, 1, 2, 'Auto Driver', 1, '2025-07-24 17:30:59', '2025-07-24 17:30:59');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `investors`
--

CREATE TABLE `investors` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `investor_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_invest` decimal(40,2) NOT NULL,
  `current_balance` decimal(40,2) NOT NULL,
  `opening_date` date NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `investors`
--

INSERT INTO `investors` (`id`, `branch_id`, `user_id`, `investor_name`, `mobile`, `address`, `previous_invest`, `current_balance`, `opening_date`, `created_at`, `updated_at`) VALUES
(1, 1, 0, 'Siam Uddin', '01710450614', NULL, 0.00, 2000.00, '2025-07-23', '2025-07-23 23:47:25', '2025-07-28 17:06:57');

-- --------------------------------------------------------

--
-- Table structure for table `investor_ledgers`
--

CREATE TABLE `investor_ledgers` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `investor_id` bigint NOT NULL,
  `invest_id` bigint NOT NULL,
  `purpose` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `debit` decimal(40,2) NOT NULL,
  `credit` decimal(40,2) NOT NULL,
  `profit_amount` decimal(40,2) NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '0 = Opening Invest 1 = Receive 2 = Return',
  `invest_date` date NOT NULL,
  `on_invest_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `investor_ledgers`
--

INSERT INTO `investor_ledgers` (`id`, `branch_id`, `user_id`, `investor_id`, `invest_id`, `purpose`, `debit`, `credit`, `profit_amount`, `remarks`, `type`, `invest_date`, `on_invest_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, 0, 'Opening Invest', 0.00, 0.00, 0.00, NULL, 0, '2025-07-23', '2025-07-23 23:47:25', '2025-07-23 23:47:25', '2025-07-23 23:47:25', NULL),
(2, 1, 2, 1, 1, 'Receive', 0.00, 2500.00, 0.00, NULL, 1, '2025-07-23', '2025-07-23 23:47:42', '2025-07-23 23:47:42', '2025-07-23 23:47:42', NULL),
(3, 1, 2, 1, 2, 'Return', 500.00, 0.00, 200.00, NULL, 2, '2025-07-23', '2025-07-23 23:48:21', '2025-07-23 23:48:21', '2025-07-23 23:48:21', NULL),
(4, 1, 2, 1, 3, 'Receive', 0.00, 1000.00, 0.00, NULL, 1, '2025-07-28', '2025-07-28 16:55:56', '2025-07-28 16:55:56', '2025-07-28 16:56:47', '2025-07-28 10:56:47'),
(5, 1, 2, 1, 4, 'Receive', 0.00, 1000.00, 0.00, NULL, 1, '2025-07-28', '2025-07-28 16:57:46', '2025-07-28 16:57:46', '2025-07-28 16:57:55', '2025-07-28 10:57:55'),
(6, 1, 2, 1, 5, 'Return', 1000.00, 0.00, 370.00, NULL, 2, '2025-07-28', '2025-07-28 16:58:59', '2025-07-28 16:58:59', '2025-07-28 16:59:43', '2025-07-28 10:59:43'),
(7, 1, 2, 1, 6, 'Return', 1000.00, 0.00, 500.00, NULL, 2, '2025-07-28', '2025-07-28 17:06:20', '2025-07-28 17:06:20', '2025-07-28 17:06:57', '2025-07-28 11:06:57');

-- --------------------------------------------------------

--
-- Table structure for table `invest_histories`
--

CREATE TABLE `invest_histories` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `investor_id` bigint NOT NULL,
  `transaction_id` bigint NOT NULL,
  `receive_amount` decimal(40,2) NOT NULL,
  `return_amount` decimal(40,2) NOT NULL,
  `profit_amount` decimal(40,2) DEFAULT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '1 = Receive 2 = Return',
  `cashbook_id` bigint NOT NULL,
  `invest_date` date NOT NULL,
  `on_invest_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invest_histories`
--

INSERT INTO `invest_histories` (`id`, `branch_id`, `user_id`, `investor_id`, `transaction_id`, `receive_amount`, `return_amount`, `profit_amount`, `remarks`, `type`, `cashbook_id`, `invest_date`, `on_invest_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, 0, 2500.00, 0.00, NULL, NULL, 1, 0, '2025-07-23', '2025-07-23 23:47:42', '2025-07-23 23:47:42', '2025-07-23 23:47:42', NULL),
(2, 1, 2, 1, 0, 0.00, 500.00, 200.00, NULL, 2, 0, '2025-07-23', '2025-07-23 23:48:21', '2025-07-23 23:48:21', '2025-07-23 23:48:21', NULL),
(4, 1, 2, 1, 0, 1000.00, 0.00, NULL, NULL, 1, 0, '2025-07-28', '2025-07-28 16:57:46', '2025-07-28 16:57:46', '2025-07-28 16:57:55', '2025-07-28 10:57:55'),
(5, 1, 2, 1, 0, 0.00, 1000.00, 370.00, NULL, 2, 0, '2025-07-28', '2025-07-28 16:58:59', '2025-07-28 16:58:59', '2025-07-28 16:59:43', '2025-07-28 10:59:43'),
(6, 1, 2, 1, 0, 0.00, 1000.00, 500.00, NULL, 2, 0, '2025-07-28', '2025-07-28 17:06:20', '2025-07-28 17:06:20', '2025-07-28 17:06:57', '2025-07-28 11:06:57');

-- --------------------------------------------------------

--
-- Table structure for table `local_sales`
--

CREATE TABLE `local_sales` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `customer_id` bigint DEFAULT NULL,
  `invoice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_invoice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_purchase_price` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `single_quantity` int NOT NULL DEFAULT '0',
  `box_quantity` int NOT NULL DEFAULT '0',
  `total_quantity` int NOT NULL DEFAULT '0',
  `collection_amount` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `total_discount` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `total_amount` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `total_free_quantity` int NOT NULL DEFAULT '0',
  `campaign_dis` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `sales_type` tinyint DEFAULT NULL,
  `sale_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `local_sales`
--

INSERT INTO `local_sales` (`id`, `branch_id`, `user_id`, `customer_id`, `invoice`, `manual_invoice`, `total_purchase_price`, `single_quantity`, `box_quantity`, `total_quantity`, `collection_amount`, `total_discount`, `total_amount`, `total_free_quantity`, `campaign_dis`, `sales_type`, `sale_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, 'LOCALSALE-1753172957', NULL, 444.6000, 5, 0, 5, 464.0000, 0.0000, 464.6000, 0, 0.0000, 1, '2025-07-22', '2025-07-22 08:30:22', '2025-07-29 06:47:47', '2025-07-29 06:47:47'),
(2, 1, 2, 1, 'LOCALSALE-1753289581', NULL, 4494.9600, 30, 4, 138, 4194.0000, 500.0000, 4693.6800, 0, 0.0000, 1, '2025-07-23', '2025-07-23 17:00:16', '2025-07-29 06:47:41', '2025-07-29 06:47:41'),
(3, 1, 2, 1, 'LOCALSALE-1753612954', NULL, 2287.0800, 8, 4, 74, 2000.0000, 8.0400, 2388.0400, 4, 0.0000, 1, '2025-07-27', '2025-07-27 10:54:55', '2025-07-27 11:08:00', NULL),
(4, 1, 2, 3, 'LOCALSALE-1753614572', NULL, 2045.1600, 5, 3, 23, 2030.0000, 7.1600, 2137.1600, 2, 0.0000, 1, '2025-07-27', '2025-07-27 11:13:38', '2025-07-27 11:14:41', '2025-07-27 11:14:41');

-- --------------------------------------------------------

--
-- Table structure for table `local_sale_products`
--

CREATE TABLE `local_sale_products` (
  `id` bigint UNSIGNED NOT NULL,
  `local_sale_id` bigint UNSIGNED NOT NULL,
  `product_id` int NOT NULL,
  `purchase_price` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `sale_price` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `single_quantity` double(8,2) NOT NULL DEFAULT '0.00',
  `box_quantity` double(8,2) NOT NULL DEFAULT '0.00',
  `total_quantity` double(8,2) NOT NULL DEFAULT '0.00',
  `campaign_dis` decimal(15,4) NOT NULL DEFAULT '0.0000',
  `free_quantity` double(8,2) NOT NULL DEFAULT '0.00',
  `sale_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `local_sale_products`
--

INSERT INTO `local_sale_products` (`id`, `local_sale_id`, `product_id`, `purchase_price`, `sale_price`, `single_quantity`, `box_quantity`, `total_quantity`, `campaign_dis`, `free_quantity`, `sale_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 92.9200, 464.6000, 5.00, 0.00, 5.00, 0.0000, 0.00, '2025-07-22', '2025-07-22 08:30:22', '2025-07-29 06:47:47', '2025-07-29 06:47:47'),
(2, 2, 1, 89.0176, 92.9200, 10.00, 0.00, 10.00, 0.0000, 0.00, '2025-07-23', '2025-07-23 17:00:16', '2025-07-29 06:47:41', '2025-07-29 06:47:41'),
(3, 2, 2, 88.9200, 92.9200, 20.00, 2.00, 32.00, 0.0000, 0.00, '2025-07-23', '2025-07-23 17:00:16', '2025-07-29 06:47:41', '2025-07-29 06:47:41'),
(4, 2, 3, 7.9200, 8.2400, 0.00, 2.00, 96.00, 0.0000, 0.00, '2025-07-23', '2025-07-23 17:00:16', '2025-07-29 06:47:41', '2025-07-29 06:47:41'),
(8, 4, 1, 89.9118, 92.9200, 3.00, 1.00, 9.00, 0.0000, 1.00, '2025-07-27', '2025-07-27 11:13:38', '2025-07-27 11:14:41', '2025-07-27 11:14:41'),
(9, 4, 2, 89.1056, 92.9200, 2.00, 2.00, 14.00, 0.0000, 1.00, '2025-07-27', '2025-07-27 11:13:38', '2025-07-27 11:14:41', '2025-07-27 11:14:41');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `months`
--

CREATE TABLE `months` (
  `id` bigint UNSIGNED NOT NULL,
  `month_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `month_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `months`
--

INSERT INTO `months` (`id`, `month_name`, `month_number`, `created_at`, `updated_at`) VALUES
(1, 'January', '01', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(2, 'February', '02', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(3, 'March', '03', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(4, 'April', '04', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(5, 'May', '05', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(6, 'June', '06', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(7, 'July', '07', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(8, 'August', '08', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(9, 'September', '09', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(10, 'October', '10', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(11, 'November', '11', '2024-05-18 09:40:32', '2024-05-18 09:40:32'),
(12, 'December', '12', '2024-05-18 09:40:32', '2024-05-18 09:40:32');

-- --------------------------------------------------------

--
-- Table structure for table `opening_stocks`
--

CREATE TABLE `opening_stocks` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `invoice` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `manual_invoice` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` int NOT NULL,
  `color_id` int DEFAULT NULL,
  `purchase_price` decimal(20,4) NOT NULL,
  `box_quantity` decimal(10,2) DEFAULT NULL,
  `quantity` decimal(40,2) NOT NULL,
  `total_purhcase_price` decimal(20,4) NOT NULL,
  `remarks` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `stock_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `opening_stocks`
--

INSERT INTO `opening_stocks` (`id`, `branch_id`, `user_id`, `invoice`, `manual_invoice`, `product_id`, `color_id`, `purchase_price`, `box_quantity`, `quantity`, `total_purhcase_price`, `remarks`, `stock_date`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'OPSTOCK-1752764911', NULL, 1, NULL, 88.9231, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(2, 1, 2, 'OPSTOCK-1752764911', NULL, 2, NULL, 88.9231, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(3, 1, 2, 'OPSTOCK-1752764911', NULL, 3, NULL, 7.9216, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(4, 1, 2, 'OPSTOCK-1752764911', NULL, 4, NULL, 16.1538, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(5, 1, 2, 'OPSTOCK-1752764911', NULL, 5, NULL, 16.1538, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(6, 1, 2, 'OPSTOCK-1752764911', NULL, 6, NULL, 16.1538, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(7, 1, 2, 'OPSTOCK-1752764911', NULL, 7, NULL, 24.2000, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(8, 1, 2, 'OPSTOCK-1752764911', NULL, 8, NULL, 17.5926, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(9, 1, 2, 'OPSTOCK-1752764911', NULL, 9, NULL, 34.7692, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(10, 1, 2, 'OPSTOCK-1752764911', NULL, 10, NULL, 66.0000, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(11, 1, 2, 'OPSTOCK-1752764912', NULL, 11, NULL, 7.5000, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(12, 1, 2, 'OPSTOCK-1752764912', NULL, 12, NULL, 9.1852, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(13, 1, 2, 'OPSTOCK-1752764912', NULL, 13, NULL, 17.0000, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(14, 1, 2, 'OPSTOCK-1752764912', NULL, 14, NULL, 18.5714, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(15, 1, 2, 'OPSTOCK-1752764912', NULL, 15, NULL, 24.9231, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(16, 1, 2, 'OPSTOCK-1752764912', NULL, 16, NULL, 60.0000, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(17, 1, 2, 'OPSTOCK-1752764912', NULL, 17, NULL, 51.6923, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(18, 1, 2, 'OPSTOCK-1752764912', NULL, 18, NULL, 71.1111, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(19, 1, 2, 'OPSTOCK-1752764912', NULL, 19, NULL, 71.1111, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(20, 1, 2, 'OPSTOCK-1752764912', NULL, 20, NULL, 3.8356, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(21, 1, 2, 'OPSTOCK-1752764912', NULL, 21, NULL, 3.9375, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(22, 1, 2, 'OPSTOCK-1752764912', NULL, 22, NULL, 45.9615, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(23, 1, 2, 'OPSTOCK-1752764912', NULL, 23, NULL, 19.2200, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(24, 1, 2, 'OPSTOCK-1752764912', NULL, 24, NULL, 31.6800, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(25, 1, 2, 'OPSTOCK-1752764912', NULL, 25, NULL, 54.7308, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(26, 1, 2, 'OPSTOCK-1752764912', NULL, 26, NULL, 132.0769, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(27, 1, 2, 'OPSTOCK-1752764912', NULL, 27, NULL, 256.6154, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(28, 1, 2, 'OPSTOCK-1752764912', NULL, 28, NULL, 48.0000, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(29, 1, 2, 'OPSTOCK-1752764912', NULL, 29, NULL, 43.5385, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(30, 1, 2, 'OPSTOCK-1752764912', NULL, 30, NULL, 7.4038, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(31, 1, 2, 'OPSTOCK-1752764912', NULL, 31, NULL, 47.1154, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(32, 1, 2, 'OPSTOCK-1752764912', NULL, 32, NULL, 47.1154, 0.00, 0.00, 0.0000, 'Product Imported', '2025-07-17 00:00:00', '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(33, 1, 2, 'OPSTOCK-1752764940', NULL, 1, NULL, 88.9200, 50.00, 0.00, 26676.0000, NULL, '2025-07-17 00:00:00', '2025-07-17 21:09:00', '2025-07-17 21:09:00'),
(34, 1, 2, 'OPSTOCK-1752764940', NULL, 2, NULL, 88.9200, 50.00, 0.00, 26676.0000, NULL, '2025-07-17 00:00:00', '2025-07-17 21:09:00', '2025-07-17 21:09:00'),
(35, 1, 2, 'OPSTOCK-1752764940', NULL, 3, NULL, 7.9200, 50.00, 0.00, 19008.0000, NULL, '2025-07-17 00:00:00', '2025-07-17 21:09:00', '2025-07-17 21:09:00'),
(36, 1, 2, 'OPSTOCK-1752764940', NULL, 4, NULL, 16.1500, 50.00, 0.00, 19380.0000, NULL, '2025-07-17 00:00:00', '2025-07-17 21:09:00', '2025-07-17 21:09:00'),
(37, 1, 2, 'OPSTOCK-1753114576', NULL, 1, NULL, 88.9200, 0.00, 10.00, 889.2000, NULL, '2025-07-21 00:00:00', '2025-07-21 22:16:16', '2025-07-21 22:16:16'),
(38, 1, 2, 'OPSTOCK-1753114576', NULL, 2, NULL, 88.9200, 0.00, 5.00, 444.6000, NULL, '2025-07-21 00:00:00', '2025-07-21 22:16:16', '2025-07-21 22:16:16'),
(39, 1, 2, 'OPSTOCK-1753114596', NULL, 1, NULL, 88.9200, 0.00, 10.00, 889.2000, NULL, '2025-07-21 00:00:00', '2025-07-21 22:16:36', '2025-07-21 22:16:36'),
(40, 1, 2, 'OPSTOCK-1753114626', NULL, 1, NULL, 88.9200, 0.00, 7.00, 622.4400, NULL, '2025-07-21 00:00:00', '2025-07-21 22:17:06', '2025-07-21 22:17:06'),
(41, 1, 2, 'OPSTOCK-1753114626', NULL, 5, NULL, 16.1500, 0.00, 40.00, 646.0000, NULL, '2025-07-21 00:00:00', '2025-07-21 22:17:06', '2025-07-21 22:17:06'),
(43, 1, 2, 'OPSTOCK-1753357332', NULL, 5, NULL, 16.1500, 10.00, 0.00, 3876.0000, NULL, '2025-07-24 17:42:12', '2025-07-24 17:42:12', '2025-07-24 17:42:12'),
(44, 1, 2, 'OPSTOCK-1753954980', NULL, 33, NULL, 18.0000, 20.00, 0.00, 8640.0000, NULL, '2025-07-31 15:43:00', '2025-07-31 15:43:00', '2025-07-31 15:43:00');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `payment_no` int NOT NULL,
  `manual_number` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_id` int NOT NULL,
  `bank_id` int DEFAULT NULL,
  `purchase_id` bigint UNSIGNED DEFAULT NULL,
  `payment_amount` decimal(40,2) NOT NULL,
  `type` tinyint NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_date` date NOT NULL,
  `on_payment_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `branch_id`, `user_id`, `payment_no`, `manual_number`, `supplier_id`, `bank_id`, `purchase_id`, `payment_amount`, `type`, `remarks`, `payment_date`, `on_payment_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 1, 2, 0, NULL, 1, NULL, 2, 0.00, 0, NULL, '2025-07-23', '2025-07-23 23:37:38', '2025-07-23 23:37:38', '2025-07-23 23:37:38', NULL),
(3, 1, 2, 1, NULL, 1, 1, NULL, 2500.00, 0, NULL, '2025-07-23', '2025-07-23 23:38:11', '2025-07-23 23:38:11', '2025-07-29 12:53:02', '2025-07-29 06:53:02'),
(6, 1, 2, 2, '123', 2, 2, NULL, 25.00, 0, NULL, '2025-07-28', '2025-07-28 14:01:03', '2025-07-28 14:01:03', '2025-07-28 14:02:13', '2025-07-28 08:02:13');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permission_categories`
--

CREATE TABLE `permission_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Active','Inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `local` timestamp NULL DEFAULT NULL,
  `online` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pettycashes`
--

CREATE TABLE `pettycashes` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `cashbook_id` int NOT NULL,
  `pettycash_balance` decimal(40,2) NOT NULL,
  `opening_date` date NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_code` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weight` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int NOT NULL,
  `category_id` int NOT NULL,
  `brand_id` int NOT NULL,
  `unit_id` int NOT NULL,
  `warranty_id` int DEFAULT NULL,
  `purchase_price` decimal(40,2) DEFAULT NULL,
  `sale_price` decimal(40,2) DEFAULT NULL,
  `retail_price` decimal(20,2) DEFAULT NULL,
  `box_size` decimal(10,2) NOT NULL,
  `status` tinyint NOT NULL,
  `serial_status` tinyint NOT NULL,
  `image` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `branch_id`, `user_id`, `product_name`, `product_code`, `weight`, `company_id`, `category_id`, `brand_id`, `unit_id`, `warranty_id`, `purchase_price`, `sale_price`, `retail_price`, `box_size`, `status`, `serial_status`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'মোজো ২ লিটার', '1111', NULL, 1, 1, 0, 1, NULL, 88.92, 92.92, 0.00, 6.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(2, 1, 2, 'ক্লেমন ২ লিটার', '1112', NULL, 1, 1, 0, 1, NULL, 88.92, 92.92, 0.00, 6.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(3, 1, 2, 'চিজ পপস্ চিপস্', '1113', NULL, 1, 1, 0, 1, NULL, 7.92, 8.24, 0.00, 48.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(4, 1, 2, 'লেমু ২৫০ মিলি', '1114', NULL, 1, 1, 0, 1, NULL, 16.15, 17.12, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(5, 1, 2, 'ক্লিয়ার আপ ২৫০মিলি', '1115', NULL, 1, 1, 0, 1, NULL, 16.15, 17.12, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(6, 1, 2, 'আফি অরেঞ্জ ২৫০ মিলি', '1116', NULL, 1, 1, 0, 1, NULL, 16.15, 17.12, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(7, 1, 2, 'স্পিড ২৫০ মিলি', '1117', NULL, 1, 1, 0, 1, NULL, 24.20, 25.40, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(8, 1, 2, 'আফি ২৫০মিলি', '1118', NULL, 1, 1, 0, 1, NULL, 17.59, 18.70, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(9, 1, 2, 'আফি ৫০০মিলি', '1119', NULL, 1, 1, 0, 1, NULL, 34.77, 36.92, 0.00, 12.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(10, 1, 2, 'আফি ১০০০ মিলি', '1110', NULL, 1, 1, 0, 1, NULL, 66.00, 70.00, 0.00, 6.00, 1, 0, NULL, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(11, 1, 2, 'স্পা ৩৩০ মিলি', '1111', NULL, 1, 1, 0, 1, NULL, 7.50, 8.08, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(12, 1, 2, 'স্পা ৫০০ মিলি', '1112', NULL, 1, 1, 0, 1, NULL, 9.19, 9.81, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(13, 1, 2, 'স্পা ১০০০ লিটার', '1113', NULL, 1, 1, 0, 1, NULL, 17.00, 18.23, 0.00, 12.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(14, 1, 2, 'স্পা ১৫০০ লিটার', '1114', NULL, 1, 1, 0, 1, NULL, 18.57, 19.86, 0.00, 6.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(15, 1, 2, 'স্পা ২২৫০ লিটার', '1115', NULL, 1, 1, 0, 1, NULL, 24.92, 26.17, 0.00, 6.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(16, 1, 2, 'স্পা ৫০০০ লিটার', '1116', NULL, 1, 1, 0, 1, NULL, 60.00, 65.00, 0.00, 2.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(17, 1, 2, 'ওয়াইল্ড ব্রু ২৫০ মিলি', '1117', NULL, 1, 1, 0, 1, NULL, 51.69, 55.38, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(18, 1, 2, 'ওয়াইল্ড ব্রু ৩৩০ মিলি', '1118', NULL, 1, 1, 0, 1, NULL, 71.11, 75.56, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(19, 1, 2, 'ওয়াইল্ড ব্রু আপেল ৩৩০ মিলি', '1119', NULL, 1, 1, 0, 1, NULL, 71.11, 75.56, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(20, 1, 2, 'আফি আচার', '1120', NULL, 1, 1, 0, 1, NULL, 3.84, 4.08, 0.00, 12.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(21, 1, 2, 'আফি ডালভাজা ছোট', '1121', NULL, 1, 1, 0, 1, NULL, 3.94, 4.17, 0.00, 48.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(22, 1, 2, 'ক্লেমন মোহিত কেন', '1122', NULL, 1, 1, 0, 1, NULL, 45.96, 48.65, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(23, 1, 2, 'আফি মাস্টার্ড অয়েল ৫০', '1123', NULL, 1, 1, 0, 1, NULL, 19.22, 22.00, 0.00, 48.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(24, 1, 2, 'আফি মাস্টার্ড অয়েল ১০০', '1124', NULL, 1, 1, 0, 1, NULL, 31.68, 33.60, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(25, 1, 2, 'আফি মাস্টার্ড অয়েল ২০০', '1125', NULL, 1, 1, 0, 1, NULL, 54.73, 58.15, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(26, 1, 2, 'আফি মাস্টার্ড অয়েল ৫০০', '1126', NULL, 1, 1, 0, 1, NULL, 132.08, 136.15, 0.00, 12.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(27, 1, 2, 'আফি মাস্টার্ড অয়েল ১০০০', '1127', NULL, 1, 1, 0, 1, NULL, 256.62, 272.31, 0.00, 6.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(28, 1, 2, 'AFI  মিষ্টি টোস্ট', '1128', NULL, 1, 1, 0, 1, NULL, 48.00, 50.77, 0.00, 6.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(29, 1, 2, 'AFI PLAN TOAST', '1129', NULL, 1, 1, 0, 1, NULL, 43.54, 46.15, 0.00, 6.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(30, 1, 2, 'AFI CHANACHUR 22g', '1130', NULL, 1, 1, 0, 1, NULL, 7.40, 7.84, 0.00, 96.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(31, 1, 2, 'SPEED CANE ADA', '1131', NULL, 1, 1, 0, 1, NULL, 47.12, 49.62, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(32, 1, 2, 'SPPED CANE APPLE', '1132', NULL, 1, 1, 0, 1, NULL, 47.12, 49.62, 0.00, 24.00, 1, 0, NULL, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(33, 1, 2, '250ml Cola', '1133', NULL, 2, 1, 0, 1, NULL, 18.00, 22.00, 25.00, 24.00, 1, 0, NULL, '2025-07-31 15:42:22', '2025-07-31 15:42:22');

-- --------------------------------------------------------

--
-- Table structure for table `product_ledgers`
--

CREATE TABLE `product_ledgers` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` int NOT NULL,
  `in` float NOT NULL,
  `out` float NOT NULL,
  `purpose` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `on_transaction_date` datetime NOT NULL,
  `transactionable_id` bigint NOT NULL,
  `transactionable_type` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_ledgers`
--

INSERT INTO `product_ledgers` (`id`, `branch_id`, `user_id`, `product_id`, `in`, `out`, `purpose`, `transaction_date`, `on_transaction_date`, `transactionable_id`, `transactionable_type`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 1, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(2, 1, 2, 2, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 2, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(3, 1, 2, 3, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 3, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(4, 1, 2, 4, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 4, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(5, 1, 2, 5, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 5, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(6, 1, 2, 6, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 6, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(7, 1, 2, 7, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 7, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(8, 1, 2, 8, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 8, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(9, 1, 2, 9, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 9, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(10, 1, 2, 10, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:31', 10, 'App\\Models\\OpeningStock', '2025-07-17 15:08:31', '2025-08-02 07:24:21'),
(11, 1, 2, 11, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 11, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(12, 1, 2, 12, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 12, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(13, 1, 2, 13, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 13, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(14, 1, 2, 14, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 14, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(15, 1, 2, 15, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 15, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(16, 1, 2, 16, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 16, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(17, 1, 2, 17, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 17, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(18, 1, 2, 18, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 18, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(19, 1, 2, 19, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 19, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(20, 1, 2, 20, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 20, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(21, 1, 2, 21, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 21, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(22, 1, 2, 22, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 22, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(23, 1, 2, 23, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 23, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(24, 1, 2, 24, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 24, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(25, 1, 2, 25, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 25, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(26, 1, 2, 26, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 26, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(27, 1, 2, 27, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 27, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(28, 1, 2, 28, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 28, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(29, 1, 2, 29, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 29, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(30, 1, 2, 30, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 30, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(31, 1, 2, 31, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 31, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(32, 1, 2, 32, 0, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:08:32', 32, 'App\\Models\\OpeningStock', '2025-07-17 15:08:32', '2025-08-02 07:24:21'),
(33, 1, 2, 1, 300, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:09:00', 33, 'App\\Models\\OpeningStock', '2025-07-17 15:09:00', '2025-08-02 07:24:21'),
(34, 1, 2, 2, 300, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:09:00', 34, 'App\\Models\\OpeningStock', '2025-07-17 15:09:00', '2025-08-02 07:24:21'),
(35, 1, 2, 3, 2400, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:09:00', 35, 'App\\Models\\OpeningStock', '2025-07-17 15:09:00', '2025-08-02 07:24:21'),
(36, 1, 2, 4, 1200, 0, 'Opening Stock', '2025-07-17', '2025-07-17 21:09:00', 36, 'App\\Models\\OpeningStock', '2025-07-17 15:09:00', '2025-08-02 07:24:21'),
(37, 1, 2, 1, 0, 5, 'Sale', '2025-07-17', '2025-07-17 21:11:23', 1, 'App\\Models\\SaleProduct', '2025-07-17 15:11:23', '2025-08-02 07:24:21'),
(38, 1, 2, 2, 0, 3, 'Sale', '2025-07-17', '2025-07-17 21:11:23', 2, 'App\\Models\\SaleProduct', '2025-07-17 15:11:23', '2025-08-02 07:24:21'),
(39, 1, 2, 3, 0, 4, 'Sale', '2025-07-17', '2025-07-17 21:11:23', 3, 'App\\Models\\SaleProduct', '2025-07-17 15:11:23', '2025-08-02 07:24:21'),
(40, 1, 2, 1, 2, 0, 'Sale', '2025-07-17', '2025-07-17 21:16:32', 1, 'App\\Models\\SaleProduct', '2025-07-17 15:16:32', '2025-08-02 07:24:21'),
(41, 1, 2, 2, 1, 0, 'Sale', '2025-07-17', '2025-07-17 21:16:32', 2, 'App\\Models\\SaleProduct', '2025-07-17 15:16:32', '2025-08-02 07:24:21'),
(42, 1, 2, 3, 1, 0, 'Sale', '2025-07-17', '2025-07-17 21:16:32', 3, 'App\\Models\\SaleProduct', '2025-07-17 15:16:32', '2025-08-02 07:24:21'),
(43, 1, 2, 1, 0, 2, 'Sale', '2025-07-17', '2025-07-17 22:19:01', 4, 'App\\Models\\SaleProduct', '2025-07-17 16:19:01', '2025-08-02 07:24:21'),
(44, 1, 2, 2, 0, 2, 'Sale', '2025-07-17', '2025-07-17 22:19:01', 5, 'App\\Models\\SaleProduct', '2025-07-17 16:19:01', '2025-08-02 07:24:21'),
(45, 1, 2, 3, 0, 5, 'Sale', '2025-07-17', '2025-07-17 22:19:01', 6, 'App\\Models\\SaleProduct', '2025-07-17 16:19:01', '2025-08-02 07:24:21'),
(46, 1, 2, 1, 0, 10, 'Sale', '2025-07-17', '2025-07-17 22:25:06', 7, 'App\\Models\\SaleProduct', '2025-07-17 16:25:06', '2025-08-02 07:24:21'),
(47, 1, 2, 2, 0, 20, 'Sale', '2025-07-17', '2025-07-17 22:25:06', 8, 'App\\Models\\SaleProduct', '2025-07-17 16:25:06', '2025-08-02 07:24:21'),
(48, 1, 2, 3, 0, 50, 'Sale', '2025-07-17', '2025-07-17 22:25:06', 9, 'App\\Models\\SaleProduct', '2025-07-17 16:25:06', '2025-08-02 07:24:21'),
(49, 1, 2, 1, 5, 0, 'Sale', '2025-07-17', '2025-07-17 22:26:07', 7, 'App\\Models\\SaleProduct', '2025-07-17 16:26:07', '2025-08-02 07:24:21'),
(50, 1, 2, 2, 8, 0, 'Sale', '2025-07-17', '2025-07-17 22:26:07', 8, 'App\\Models\\SaleProduct', '2025-07-17 16:26:07', '2025-08-02 07:24:21'),
(51, 1, 2, 3, 2, 0, 'Sale', '2025-07-17', '2025-07-17 22:26:07', 9, 'App\\Models\\SaleProduct', '2025-07-17 16:26:07', '2025-08-02 07:24:21'),
(52, 1, 2, 1, 0, 10, 'Sale', '2025-07-17', '2025-07-17 23:05:38', 10, 'App\\Models\\SaleProduct', '2025-07-17 17:05:38', '2025-08-02 07:24:21'),
(53, 1, 2, 2, 0, 5, 'Sale', '2025-07-17', '2025-07-17 23:05:38', 11, 'App\\Models\\SaleProduct', '2025-07-17 17:05:38', '2025-08-02 07:24:21'),
(54, 1, 2, 3, 0, 2, 'Sale', '2025-07-17', '2025-07-17 23:05:38', 12, 'App\\Models\\SaleProduct', '2025-07-17 17:05:38', '2025-08-02 07:24:21'),
(55, 1, 2, 1, 2, 0, 'Sale', '2025-07-17', '2025-07-17 23:12:59', 10, 'App\\Models\\SaleProduct', '2025-07-17 17:12:59', '2025-08-02 07:24:21'),
(56, 1, 2, 2, 2, 0, 'Sale', '2025-07-17', '2025-07-17 23:12:59', 11, 'App\\Models\\SaleProduct', '2025-07-17 17:12:59', '2025-08-02 07:24:21'),
(57, 1, 2, 3, 1, 0, 'Sale', '2025-07-17', '2025-07-17 23:12:59', 12, 'App\\Models\\SaleProduct', '2025-07-17 17:12:59', '2025-08-02 07:24:21'),
(58, 1, 2, 1, 0, 10, 'Sale', '2025-07-17', '2025-07-17 23:14:36', 1, 'App\\Models\\SaleProduct', '2025-07-17 17:14:36', '2025-08-02 07:24:21'),
(59, 1, 2, 2, 0, 5, 'Sale', '2025-07-17', '2025-07-17 23:14:36', 2, 'App\\Models\\SaleProduct', '2025-07-17 17:14:36', '2025-08-02 07:24:21'),
(60, 1, 2, 3, 0, 10, 'Sale', '2025-07-17', '2025-07-17 23:14:36', 3, 'App\\Models\\SaleProduct', '2025-07-17 17:14:36', '2025-08-02 07:24:21'),
(61, 1, 2, 1, 2, 0, 'Sale', '2025-07-17', '2025-07-17 23:17:30', 1, 'App\\Models\\SaleProduct', '2025-07-17 17:17:30', '2025-08-02 07:24:21'),
(62, 1, 2, 2, 1, 0, 'Sale', '2025-07-17', '2025-07-17 23:17:30', 2, 'App\\Models\\SaleProduct', '2025-07-17 17:17:30', '2025-08-02 07:24:21'),
(63, 1, 2, 3, 2, 0, 'Sale', '2025-07-17', '2025-07-17 23:17:30', 3, 'App\\Models\\SaleProduct', '2025-07-17 17:17:30', '2025-08-02 07:24:21'),
(64, 1, 2, 1, 0, 12, 'Sale', '2025-07-17', '2025-07-17 23:18:46', 4, 'App\\Models\\SaleProduct', '2025-07-17 17:18:46', '2025-08-02 07:24:21'),
(65, 1, 2, 2, 0, 8, 'Sale', '2025-07-17', '2025-07-17 23:18:46', 5, 'App\\Models\\SaleProduct', '2025-07-17 17:18:46', '2025-08-02 07:24:21'),
(66, 1, 2, 1, 2, 0, 'Sale', '2025-07-17', '2025-07-17 23:33:19', 4, 'App\\Models\\SaleProduct', '2025-07-17 17:33:19', '2025-08-02 07:24:21'),
(67, 1, 2, 2, 2, 0, 'Sale', '2025-07-17', '2025-07-17 23:33:19', 5, 'App\\Models\\SaleProduct', '2025-07-17 17:33:19', '2025-08-02 07:24:21'),
(68, 1, 2, 1, 0, 20, 'Sale', '2025-07-18', '2025-07-18 00:18:35', 1, 'App\\Models\\SaleProduct', '2025-07-17 18:18:35', '2025-08-02 07:24:21'),
(69, 1, 2, 2, 0, 10, 'Sale', '2025-07-18', '2025-07-18 00:18:35', 2, 'App\\Models\\SaleProduct', '2025-07-17 18:18:35', '2025-08-02 07:24:21'),
(70, 1, 2, 4, 0, 5, 'Sale', '2025-07-18', '2025-07-18 00:18:35', 3, 'App\\Models\\SaleProduct', '2025-07-17 18:18:35', '2025-08-02 07:24:21'),
(71, 1, 2, 1, 5, 0, 'Sale', '2025-07-18', '2025-07-18 00:19:20', 1, 'App\\Models\\SaleProduct', '2025-07-17 18:19:20', '2025-08-02 07:24:21'),
(72, 1, 2, 2, 2, 0, 'Sale', '2025-07-18', '2025-07-18 00:19:20', 2, 'App\\Models\\SaleProduct', '2025-07-17 18:19:20', '2025-08-02 07:24:21'),
(73, 1, 2, 4, 2, 0, 'Sale', '2025-07-18', '2025-07-18 00:19:20', 3, 'App\\Models\\SaleProduct', '2025-07-17 18:19:20', '2025-08-02 07:24:21'),
(74, 1, 2, 1, 0, 20, 'Sale', '2025-07-18', '2025-07-18 00:22:20', 4, 'App\\Models\\SaleProduct', '2025-07-17 18:22:20', '2025-08-02 07:24:21'),
(75, 1, 2, 2, 0, 15, 'Sale', '2025-07-18', '2025-07-18 00:22:20', 5, 'App\\Models\\SaleProduct', '2025-07-17 18:22:20', '2025-08-02 07:24:21'),
(76, 1, 2, 3, 0, 5, 'Sale', '2025-07-18', '2025-07-18 00:22:20', 6, 'App\\Models\\SaleProduct', '2025-07-17 18:22:20', '2025-08-02 07:24:21'),
(77, 1, 2, 1, 2, 0, 'Sale', '2025-07-18', '2025-07-18 00:24:16', 4, 'App\\Models\\SaleProduct', '2025-07-17 18:24:16', '2025-08-02 07:24:21'),
(78, 1, 2, 2, 1, 0, 'Sale', '2025-07-18', '2025-07-18 00:24:16', 5, 'App\\Models\\SaleProduct', '2025-07-17 18:24:16', '2025-08-02 07:24:21'),
(79, 1, 2, 3, 1, 0, 'Sale', '2025-07-18', '2025-07-18 00:24:16', 6, 'App\\Models\\SaleProduct', '2025-07-17 18:24:16', '2025-08-02 07:24:21'),
(80, 1, 2, 1, 0, 10, 'Sale', '2025-07-18', '2025-07-18 00:27:23', 1, 'App\\Models\\SaleProduct', '2025-07-17 18:27:23', '2025-08-02 07:24:21'),
(81, 1, 2, 2, 0, 20, 'Sale', '2025-07-18', '2025-07-18 00:27:23', 2, 'App\\Models\\SaleProduct', '2025-07-17 18:27:23', '2025-08-02 07:24:21'),
(82, 1, 2, 3, 0, 50, 'Sale', '2025-07-18', '2025-07-18 00:27:24', 3, 'App\\Models\\SaleProduct', '2025-07-17 18:27:24', '2025-08-02 07:24:21'),
(83, 1, 2, 1, 2, 0, 'Sale', '2025-07-18', '2025-07-18 00:28:22', 1, 'App\\Models\\SaleProduct', '2025-07-17 18:28:22', '2025-08-02 07:24:21'),
(84, 1, 2, 2, 2, 0, 'Sale', '2025-07-18', '2025-07-18 00:28:22', 2, 'App\\Models\\SaleProduct', '2025-07-17 18:28:22', '2025-08-02 07:24:21'),
(85, 1, 2, 3, 2, 0, 'Sale', '2025-07-18', '2025-07-18 00:28:22', 3, 'App\\Models\\SaleProduct', '2025-07-17 18:28:22', '2025-08-02 07:24:21'),
(86, 1, 2, 1, 0, 20, 'Sale', '2025-07-18', '2025-07-18 00:29:42', 4, 'App\\Models\\SaleProduct', '2025-07-17 18:29:42', '2025-08-02 07:24:21'),
(87, 1, 2, 2, 0, 25, 'Sale', '2025-07-18', '2025-07-18 00:29:42', 5, 'App\\Models\\SaleProduct', '2025-07-17 18:29:42', '2025-08-02 07:24:21'),
(88, 1, 2, 3, 0, 20, 'Sale', '2025-07-18', '2025-07-18 00:29:42', 6, 'App\\Models\\SaleProduct', '2025-07-17 18:29:42', '2025-08-02 07:24:21'),
(89, 1, 2, 4, 0, 12, 'Sale', '2025-07-18', '2025-07-18 00:29:42', 7, 'App\\Models\\SaleProduct', '2025-07-17 18:29:42', '2025-08-02 07:24:21'),
(90, 1, 2, 1, 0, 10, 'Sale', '2025-07-20', '2025-07-20 10:50:24', 1, 'App\\Models\\SaleProduct', '2025-07-20 04:50:24', '2025-08-02 07:24:21'),
(91, 1, 2, 2, 0, 12, 'Sale', '2025-07-20', '2025-07-20 10:50:24', 2, 'App\\Models\\SaleProduct', '2025-07-20 04:50:24', '2025-08-02 07:24:21'),
(92, 1, 2, 3, 0, 15, 'Sale', '2025-07-20', '2025-07-20 10:50:24', 3, 'App\\Models\\SaleProduct', '2025-07-20 04:50:24', '2025-08-02 07:24:21'),
(93, 1, 2, 4, 0, 2, 'Sale', '2025-07-20', '2025-07-20 10:50:53', 4, 'App\\Models\\SaleProduct', '2025-07-20 04:50:53', '2025-08-02 07:24:21'),
(94, 1, 2, 1, 2, 0, 'Sale', '2025-07-20', '2025-07-20 10:54:06', 1, 'App\\Models\\SaleProduct', '2025-07-20 04:54:06', '2025-08-02 07:24:21'),
(95, 1, 2, 2, 3, 0, 'Sale', '2025-07-20', '2025-07-20 10:54:06', 2, 'App\\Models\\SaleProduct', '2025-07-20 04:54:06', '2025-08-02 07:24:21'),
(96, 1, 2, 1, 0, 12, 'Sale', '2025-07-20', '2025-07-20 11:20:54', 5, 'App\\Models\\SaleProduct', '2025-07-20 05:20:54', '2025-08-02 07:24:21'),
(97, 1, 2, 3, 0, 10, 'Sale', '2025-07-20', '2025-07-20 11:20:54', 6, 'App\\Models\\SaleProduct', '2025-07-20 05:20:54', '2025-08-02 07:24:21'),
(98, 1, 2, 1, 10, 0, 'Opening Stock', '2025-07-21', '2025-07-21 22:16:16', 37, 'App\\Models\\OpeningStock', '2025-07-21 16:16:16', '2025-08-02 07:24:21'),
(99, 1, 2, 2, 5, 0, 'Opening Stock', '2025-07-21', '2025-07-21 22:16:16', 38, 'App\\Models\\OpeningStock', '2025-07-21 16:16:16', '2025-08-02 07:24:21'),
(100, 1, 2, 1, 10, 0, 'Opening Stock', '2025-07-21', '2025-07-21 22:16:36', 39, 'App\\Models\\OpeningStock', '2025-07-21 16:16:36', '2025-08-02 07:24:21'),
(101, 1, 2, 1, 7, 0, 'Opening Stock', '2025-07-21', '2025-07-21 22:17:06', 40, 'App\\Models\\OpeningStock', '2025-07-21 16:17:06', '2025-08-02 07:24:21'),
(102, 1, 2, 5, 40, 0, 'Opening Stock', '2025-07-21', '2025-07-21 22:17:06', 41, 'App\\Models\\OpeningStock', '2025-07-21 16:17:06', '2025-08-02 07:24:21'),
(103, 1, 2, 1, 0, 10, 'Sale', '2025-07-22', '2025-07-22 14:28:23', 7, 'App\\Models\\SaleProduct', '2025-07-22 08:28:23', '2025-08-02 07:24:21'),
(104, 1, 2, 1, 0, 5, 'Local Sale', '2025-07-22', '2025-07-22 14:30:22', 1, 'App\\Models\\LocalSaleProduct', '2025-07-22 08:30:22', '2025-08-02 07:24:21'),
(105, 1, 2, 1, 0, 6, 'Sale', '2025-07-23', '2025-07-23 22:19:32', 8, 'App\\Models\\SaleProduct', '2025-07-23 16:19:32', '2025-08-02 07:24:21'),
(106, 1, 2, 2, 0, 10, 'Sale', '2025-07-23', '2025-07-23 22:19:32', 9, 'App\\Models\\SaleProduct', '2025-07-23 16:19:32', '2025-08-02 07:24:21'),
(107, 1, 2, 3, 0, 99, 'Sale', '2025-07-23', '2025-07-23 22:19:32', 10, 'App\\Models\\SaleProduct', '2025-07-23 16:19:32', '2025-08-02 07:24:21'),
(108, 1, 2, 1, 1, 0, 'Sale', '2025-07-23', '2025-07-23 22:23:30', 8, 'App\\Models\\SaleProduct', '2025-07-23 16:23:30', '2025-08-02 07:24:21'),
(109, 1, 2, 2, 10, 0, 'Sale', '2025-07-23', '2025-07-23 22:23:30', 9, 'App\\Models\\SaleProduct', '2025-07-23 16:23:30', '2025-08-02 07:24:21'),
(110, 1, 2, 3, 5, 0, 'Sale', '2025-07-23', '2025-07-23 22:23:30', 10, 'App\\Models\\SaleProduct', '2025-07-23 16:23:30', '2025-08-02 07:24:21'),
(111, 1, 2, 1, 0, 10, 'Retail Sale', '2025-07-23', '2025-07-23 23:00:16', 2, 'App\\Models\\LocalSaleProduct', '2025-07-23 17:00:16', '2025-08-02 07:24:21'),
(112, 1, 2, 2, 0, 32, 'Retail Sale', '2025-07-23', '2025-07-23 23:00:16', 3, 'App\\Models\\LocalSaleProduct', '2025-07-23 17:00:16', '2025-08-02 07:24:21'),
(113, 1, 2, 3, 0, 96, 'Retail Sale', '2025-07-23', '2025-07-23 23:00:16', 4, 'App\\Models\\LocalSaleProduct', '2025-07-23 17:00:16', '2025-08-02 07:24:21'),
(114, 1, 2, 1, 20, 0, 'Purchase', '2025-07-23', '2025-07-23 23:37:16', 1, 'App\\Models\\PurchaseProduct', '2025-07-23 17:37:16', '2025-08-02 07:24:21'),
(115, 1, 2, 1, 6, 0, 'Purchase', '2025-07-23', '2025-07-23 23:37:38', 2, 'App\\Models\\PurchaseProduct', '2025-07-23 17:37:38', '2025-08-02 07:24:21'),
(116, 1, 2, 1, 10, 0, 'Purchase', '2025-07-23', '2025-07-23 23:38:59', 3, 'App\\Models\\PurchaseProduct', '2025-07-23 17:38:59', '2025-08-02 07:24:21'),
(117, 1, 2, 1, 20, 0, 'Purchase', '2025-07-23', '2025-07-23 23:44:16', 4, 'App\\Models\\PurchaseProduct', '2025-07-23 17:44:16', '2025-08-02 07:24:21'),
(118, 1, 2, 1, 0, 6, 'Sale', '2025-07-24', '2025-07-24 10:51:57', 11, 'App\\Models\\SaleProduct', '2025-07-24 04:51:57', '2025-08-02 07:24:21'),
(119, 1, 2, 1, 17, 0, 'Purchase', '2025-07-24', '2025-07-24 12:31:27', 5, 'App\\Models\\PurchaseProduct', '2025-07-24 06:31:27', '2025-08-02 07:24:21'),
(120, 1, 2, 2, 19, 0, 'Purchase', '2025-07-24', '2025-07-24 12:31:27', 6, 'App\\Models\\PurchaseProduct', '2025-07-24 06:31:27', '2025-08-02 07:24:21'),
(121, 1, 2, 3, 50, 0, 'Purchase', '2025-07-24', '2025-07-24 12:31:27', 7, 'App\\Models\\PurchaseProduct', '2025-07-24 06:31:27', '2025-08-02 07:24:21'),
(122, 1, 2, 1, 12, 0, 'Opening Stock', '2025-07-24', '2025-07-24 17:42:12', 42, 'App\\Models\\OpeningStock', '2025-07-24 11:42:12', '2025-08-02 07:24:21'),
(123, 1, 2, 5, 240, 0, 'Opening Stock', '2025-07-24', '2025-07-24 17:42:12', 43, 'App\\Models\\OpeningStock', '2025-07-24 11:42:12', '2025-08-02 07:24:21'),
(124, 1, 2, 1, 0, 6, 'Sale', '2025-07-24', '2025-07-24 17:59:29', 11, 'App\\Models\\SaleProduct', '2025-07-24 11:59:29', '2025-08-02 07:24:21'),
(126, 1, 2, 1, 0, 20, 'Purchase Delete', '2025-07-23', '2025-07-23 13:33:50', 4, 'App\\Models\\PurchaseProduct', '2025-07-26 07:33:50', '2025-08-02 07:24:21'),
(127, 1, 2, 25, 50, 0, 'Purchase', '2025-07-26', '2025-07-26 15:31:55', 8, 'App\\Models\\PurchaseProduct', '2025-07-26 09:31:55', '2025-08-02 07:24:21'),
(128, 1, 2, 25, 30, 0, 'Purchase', '2025-07-26', '2025-07-26 16:16:24', 9, 'App\\Models\\PurchaseProduct', '2025-07-26 10:16:24', '2025-08-02 07:24:21'),
(129, 1, 2, 1, 4, 0, 'Purchase', '2025-07-26', '2025-07-26 16:16:24', 10, 'App\\Models\\PurchaseProduct', '2025-07-26 10:16:24', '2025-08-02 07:24:21'),
(130, 1, 2, 25, 0, 30, 'Purchase Delete', '2025-07-26', '2025-07-26 16:17:51', 9, 'App\\Models\\PurchaseProduct', '2025-07-26 10:17:51', '2025-08-02 07:24:21'),
(131, 1, 2, 1, 0, 4, 'Purchase Delete', '2025-07-26', '2025-07-26 16:17:51', 10, 'App\\Models\\PurchaseProduct', '2025-07-26 10:17:51', '2025-08-02 07:24:21'),
(136, 1, 2, 1, 8, 0, 'Sale Delete', '2025-07-27', '2025-07-27 12:57:09', 1, 'App\\Models\\SaleProduct', '2025-07-27 06:57:09', '2025-08-02 07:24:21'),
(137, 1, 2, 2, 9, 0, 'Sale Delete', '2025-07-27', '2025-07-27 12:57:09', 2, 'App\\Models\\SaleProduct', '2025-07-27 06:57:09', '2025-08-02 07:24:21'),
(138, 1, 2, 3, 15, 0, 'Sale Delete', '2025-07-27', '2025-07-27 12:57:09', 3, 'App\\Models\\SaleProduct', '2025-07-27 06:57:09', '2025-08-02 07:24:21'),
(139, 1, 2, 4, 2, 0, 'Sale Delete', '2025-07-27', '2025-07-27 12:57:09', 4, 'App\\Models\\SaleProduct', '2025-07-27 06:57:09', '2025-08-02 07:24:21'),
(140, 1, 2, 1, 0, 14, 'Sale', '2025-07-27', '2025-07-27 15:20:40', 12, 'App\\Models\\SaleProduct', '2025-07-27 09:20:40', '2025-08-02 07:24:21'),
(141, 1, 2, 2, 0, 19, 'Sale', '2025-07-27', '2025-07-27 15:20:40', 13, 'App\\Models\\SaleProduct', '2025-07-27 09:20:40', '2025-08-02 07:24:21'),
(142, 1, 2, 3, 0, 50, 'Sale', '2025-07-27', '2025-07-27 15:20:40', 14, 'App\\Models\\SaleProduct', '2025-07-27 09:20:40', '2025-08-02 07:24:21'),
(143, 1, 2, 4, 0, 50, 'Sale', '2025-07-27', '2025-07-27 15:20:40', 15, 'App\\Models\\SaleProduct', '2025-07-27 09:20:40', '2025-08-02 07:24:21'),
(144, 1, 2, 1, 5, 0, 'Sale', '2025-07-27', '2025-07-27 15:34:54', 12, 'App\\Models\\SaleProduct', '2025-07-27 09:34:54', '2025-08-02 07:24:21'),
(145, 1, 2, 2, 10, 0, 'Sale', '2025-07-27', '2025-07-27 15:34:54', 13, 'App\\Models\\SaleProduct', '2025-07-27 09:34:54', '2025-08-02 07:24:21'),
(146, 1, 2, 3, 10, 0, 'Sale', '2025-07-27', '2025-07-27 15:34:54', 14, 'App\\Models\\SaleProduct', '2025-07-27 09:34:54', '2025-08-02 07:24:21'),
(147, 1, 2, 4, 16, 0, 'Sale', '2025-07-27', '2025-07-27 15:34:54', 15, 'App\\Models\\SaleProduct', '2025-07-27 09:34:54', '2025-08-02 07:24:21'),
(148, 1, 2, 1, 9, 0, 'Sale Delete', '2025-07-27', '2025-07-27 15:57:34', 12, 'App\\Models\\SaleProduct', '2025-07-27 09:57:34', '2025-08-02 07:24:21'),
(149, 1, 2, 2, 10, 0, 'Sale Delete', '2025-07-27', '2025-07-27 15:57:34', 13, 'App\\Models\\SaleProduct', '2025-07-27 09:57:34', '2025-08-02 07:24:21'),
(150, 1, 2, 3, 40, 0, 'Sale Delete', '2025-07-27', '2025-07-27 15:57:34', 14, 'App\\Models\\SaleProduct', '2025-07-27 09:57:34', '2025-08-02 07:24:21'),
(151, 1, 2, 4, 35, 0, 'Sale Delete', '2025-07-27', '2025-07-27 15:57:34', 15, 'App\\Models\\SaleProduct', '2025-07-27 09:57:34', '2025-08-02 07:24:21'),
(152, 1, 2, 1, 0, 14, 'Sale', '2025-07-27', '2025-07-27 16:11:25', 16, 'App\\Models\\SaleProduct', '2025-07-27 10:11:25', '2025-08-02 07:24:21'),
(153, 1, 2, 2, 0, 15, 'Sale', '2025-07-27', '2025-07-27 16:11:25', 17, 'App\\Models\\SaleProduct', '2025-07-27 10:11:25', '2025-08-02 07:24:21'),
(154, 1, 2, 3, 0, 55, 'Sale', '2025-07-27', '2025-07-27 16:11:25', 18, 'App\\Models\\SaleProduct', '2025-07-27 10:11:25', '2025-08-02 07:24:21'),
(155, 1, 2, 4, 0, 36, 'Sale', '2025-07-27', '2025-07-27 16:11:25', 19, 'App\\Models\\SaleProduct', '2025-07-27 10:11:25', '2025-08-02 07:24:21'),
(156, 1, 2, 1, 14, 0, 'Sale Delete', '2025-07-27', '2025-07-27 16:12:46', 16, 'App\\Models\\SaleProduct', '2025-07-27 10:12:46', '2025-08-02 07:24:21'),
(157, 1, 2, 2, 15, 0, 'Sale Delete', '2025-07-27', '2025-07-27 16:12:46', 17, 'App\\Models\\SaleProduct', '2025-07-27 10:12:46', '2025-08-02 07:24:21'),
(158, 1, 2, 3, 55, 0, 'Sale Delete', '2025-07-27', '2025-07-27 16:12:46', 18, 'App\\Models\\SaleProduct', '2025-07-27 10:12:46', '2025-08-02 07:24:21'),
(159, 1, 2, 4, 36, 0, 'Sale Delete', '2025-07-27', '2025-07-27 16:12:46', 19, 'App\\Models\\SaleProduct', '2025-07-27 10:12:46', '2025-08-02 07:24:21'),
(160, 1, 2, 1, 0, 14, 'Sale', '2025-07-27', '2025-07-27 16:14:19', 20, 'App\\Models\\SaleProduct', '2025-07-27 10:14:19', '2025-08-02 07:24:21'),
(161, 1, 2, 2, 0, 15, 'Sale', '2025-07-27', '2025-07-27 16:14:19', 21, 'App\\Models\\SaleProduct', '2025-07-27 10:14:19', '2025-08-02 07:24:21'),
(162, 1, 2, 3, 0, 55, 'Sale', '2025-07-27', '2025-07-27 16:14:19', 22, 'App\\Models\\SaleProduct', '2025-07-27 10:14:19', '2025-08-02 07:24:21'),
(163, 1, 2, 4, 0, 36, 'Sale', '2025-07-27', '2025-07-27 16:14:19', 23, 'App\\Models\\SaleProduct', '2025-07-27 10:14:19', '2025-08-02 07:24:21'),
(164, 1, 2, 1, 4, 0, 'Daily Sale Return', '2025-07-27', '2025-07-27 16:19:47', 20, 'App\\Models\\SaleProduct', '2025-07-27 10:19:47', '2025-08-02 07:24:21'),
(165, 1, 2, 2, 7, 0, 'Daily Sale Return', '2025-07-27', '2025-07-27 16:19:47', 21, 'App\\Models\\SaleProduct', '2025-07-27 10:19:47', '2025-08-02 07:24:21'),
(166, 1, 2, 3, 25, 0, 'Daily Sale Return', '2025-07-27', '2025-07-27 16:19:47', 22, 'App\\Models\\SaleProduct', '2025-07-27 10:19:47', '2025-08-02 07:24:21'),
(167, 1, 2, 4, 26, 0, 'Daily Sale Return', '2025-07-27', '2025-07-27 16:19:47', 23, 'App\\Models\\SaleProduct', '2025-07-27 10:19:47', '2025-08-02 07:24:21'),
(168, 1, 2, 1, 0, 14, 'Sale', '2025-07-27', '2025-07-27 16:36:27', 24, 'App\\Models\\SaleProduct', '2025-07-27 10:36:27', '2025-08-02 07:24:21'),
(169, 1, 2, 2, 0, 15, 'Sale', '2025-07-27', '2025-07-27 16:36:27', 25, 'App\\Models\\SaleProduct', '2025-07-27 10:36:27', '2025-08-02 07:24:21'),
(170, 1, 2, 3, 0, 55, 'Sale', '2025-07-27', '2025-07-27 16:36:27', 26, 'App\\Models\\SaleProduct', '2025-07-27 10:36:27', '2025-08-02 07:24:21'),
(171, 1, 2, 4, 0, 36, 'Sale', '2025-07-27', '2025-07-27 16:36:27', 27, 'App\\Models\\SaleProduct', '2025-07-27 10:36:27', '2025-08-02 07:24:21'),
(172, 1, 2, 1, 4, 0, 'Daily Sale Return', '2025-07-27', '2025-07-27 16:40:14', 24, 'App\\Models\\SaleProduct', '2025-07-27 10:40:14', '2025-08-02 07:24:21'),
(173, 1, 2, 2, 7, 0, 'Daily Sale Return', '2025-07-27', '2025-07-27 16:40:14', 25, 'App\\Models\\SaleProduct', '2025-07-27 10:40:14', '2025-08-02 07:24:21'),
(174, 1, 2, 3, 25, 0, 'Daily Sale Return', '2025-07-27', '2025-07-27 16:40:14', 26, 'App\\Models\\SaleProduct', '2025-07-27 10:40:14', '2025-08-02 07:24:21'),
(175, 1, 2, 4, 26, 0, 'Daily Sale Return', '2025-07-27', '2025-07-27 16:40:14', 27, 'App\\Models\\SaleProduct', '2025-07-27 10:40:14', '2025-08-02 07:24:21'),
(176, 1, 2, 1, 10, 0, 'Sale Delete', '2025-07-27', '2025-07-27 16:41:28', 24, 'App\\Models\\SaleProduct', '2025-07-27 10:41:28', '2025-08-02 07:24:21'),
(177, 1, 2, 2, 8, 0, 'Sale Delete', '2025-07-27', '2025-07-27 16:41:28', 25, 'App\\Models\\SaleProduct', '2025-07-27 10:41:28', '2025-08-02 07:24:21'),
(178, 1, 2, 3, 30, 0, 'Sale Delete', '2025-07-27', '2025-07-27 16:41:28', 26, 'App\\Models\\SaleProduct', '2025-07-27 10:41:28', '2025-08-02 07:24:21'),
(179, 1, 2, 4, 10, 0, 'Sale Delete', '2025-07-27', '2025-07-27 16:41:28', 27, 'App\\Models\\SaleProduct', '2025-07-27 10:41:28', '2025-08-02 07:24:21'),
(180, 1, 2, 1, 0, 8, 'Retail Sale', '2025-07-27', '2025-07-27 16:54:55', 5, 'App\\Models\\LocalSaleProduct', '2025-07-27 10:54:55', '2025-08-02 07:24:21'),
(181, 1, 2, 2, 0, 15, 'Retail Sale', '2025-07-27', '2025-07-27 16:54:55', 6, 'App\\Models\\LocalSaleProduct', '2025-07-27 10:54:55', '2025-08-02 07:24:21'),
(182, 1, 2, 3, 0, 55, 'Retail Sale', '2025-07-27', '2025-07-27 16:54:55', 7, 'App\\Models\\LocalSaleProduct', '2025-07-27 10:54:55', '2025-08-02 07:24:21'),
(183, 1, 2, 1, 10, 0, 'Sale Delete', '2025-07-27', '2025-07-27 17:01:57', 7, 'App\\Models\\SaleProduct', '2025-07-27 11:01:57', '2025-08-02 07:24:21'),
(187, 1, 2, 1, 8, 0, 'Local Sale Delete', '2025-07-27', '2025-07-27 17:08:00', 5, 'App\\Models\\LocalSaleProduct', '2025-07-27 11:08:00', '2025-08-02 07:24:21'),
(188, 1, 2, 2, 15, 0, 'Local Sale Delete', '2025-07-27', '2025-07-27 17:08:00', 6, 'App\\Models\\LocalSaleProduct', '2025-07-27 11:08:00', '2025-08-02 07:24:21'),
(189, 1, 2, 3, 55, 0, 'Local Sale Delete', '2025-07-27', '2025-07-27 17:08:00', 7, 'App\\Models\\LocalSaleProduct', '2025-07-27 11:08:00', '2025-08-02 07:24:21'),
(190, 1, 2, 1, 0, 10, 'Retail Sale', '2025-07-27', '2025-07-27 17:13:38', 8, 'App\\Models\\LocalSaleProduct', '2025-07-27 11:13:38', '2025-08-02 07:24:21'),
(191, 1, 2, 2, 0, 15, 'Retail Sale', '2025-07-27', '2025-07-27 17:13:38', 9, 'App\\Models\\LocalSaleProduct', '2025-07-27 11:13:38', '2025-08-02 07:24:21'),
(192, 1, 2, 1, 10, 0, 'Local Sale Delete', '2025-07-27', '2025-07-27 17:14:41', 8, 'App\\Models\\LocalSaleProduct', '2025-07-27 11:14:41', '2025-08-02 07:24:21'),
(193, 1, 2, 2, 15, 0, 'Local Sale Delete', '2025-07-27', '2025-07-27 17:14:41', 9, 'App\\Models\\LocalSaleProduct', '2025-07-27 11:14:41', '2025-08-02 07:24:21'),
(194, 1, 2, 32, 26, 0, 'Purchase', '2025-07-27', '2025-07-27 17:27:35', 11, 'App\\Models\\PurchaseProduct', '2025-07-27 11:27:35', '2025-08-02 07:24:21'),
(195, 1, 2, 31, 50, 0, 'Purchase', '2025-07-27', '2025-07-27 17:27:35', 12, 'App\\Models\\PurchaseProduct', '2025-07-27 11:27:35', '2025-08-02 07:24:21'),
(196, 1, 2, 30, 100, 0, 'Purchase', '2025-07-27', '2025-07-27 17:27:35', 13, 'App\\Models\\PurchaseProduct', '2025-07-27 11:27:35', '2025-08-02 07:24:21'),
(197, 1, 2, 32, 0, 26, 'Purchase Delete', '2025-07-27', '2025-07-27 17:32:26', 11, 'App\\Models\\PurchaseProduct', '2025-07-27 11:32:26', '2025-08-02 07:24:21'),
(198, 1, 2, 31, 0, 50, 'Purchase Delete', '2025-07-27', '2025-07-27 17:32:26', 12, 'App\\Models\\PurchaseProduct', '2025-07-27 11:32:26', '2025-08-02 07:24:21'),
(199, 1, 2, 30, 0, 100, 'Purchase Delete', '2025-07-27', '2025-07-27 17:32:26', 13, 'App\\Models\\PurchaseProduct', '2025-07-27 11:32:26', '2025-08-02 07:24:21'),
(200, 1, 2, 1, 20, 0, 'Purchase', '2025-07-27', '2025-07-27 17:41:00', 14, 'App\\Models\\PurchaseProduct', '2025-07-27 11:41:00', '2025-08-02 07:24:21'),
(201, 1, 2, 2, 28, 0, 'Purchase', '2025-07-27', '2025-07-27 17:41:00', 15, 'App\\Models\\PurchaseProduct', '2025-07-27 11:41:00', '2025-08-02 07:24:21'),
(202, 1, 2, 3, 106, 0, 'Purchase', '2025-07-27', '2025-07-27 17:41:00', 16, 'App\\Models\\PurchaseProduct', '2025-07-27 11:41:00', '2025-08-02 07:24:21'),
(203, 1, 2, 4, 15, 0, 'Purchase', '2025-07-27', '2025-07-27 17:41:00', 17, 'App\\Models\\PurchaseProduct', '2025-07-27 11:41:00', '2025-08-02 07:24:21'),
(204, 1, 2, 1, 0, 20, 'Purchase Delete', '2025-07-27', '2025-07-27 17:46:34', 14, 'App\\Models\\PurchaseProduct', '2025-07-27 11:46:34', '2025-08-02 07:24:21'),
(205, 1, 2, 2, 0, 28, 'Purchase Delete', '2025-07-27', '2025-07-27 17:46:34', 15, 'App\\Models\\PurchaseProduct', '2025-07-27 11:46:34', '2025-08-02 07:24:21'),
(206, 1, 2, 3, 0, 106, 'Purchase Delete', '2025-07-27', '2025-07-27 17:46:34', 16, 'App\\Models\\PurchaseProduct', '2025-07-27 11:46:34', '2025-08-02 07:24:21'),
(207, 1, 2, 4, 0, 15, 'Purchase Delete', '2025-07-27', '2025-07-27 17:46:34', 17, 'App\\Models\\PurchaseProduct', '2025-07-27 11:46:34', '2025-08-02 07:24:21'),
(208, 1, 2, 1, 0, 5, 'Create Damage', '2025-07-28', '2025-07-28 15:30:40', 15, 'App\\Models\\Damage', '2025-07-28 09:30:40', '2025-08-02 07:24:21'),
(209, 1, 2, 1, 10, 0, 'Local Sale Delete', '2025-07-29', '2025-07-29 12:47:41', 2, 'App\\Models\\LocalSaleProduct', '2025-07-29 06:47:41', '2025-08-02 07:24:21'),
(210, 1, 2, 2, 32, 0, 'Local Sale Delete', '2025-07-29', '2025-07-29 12:47:41', 3, 'App\\Models\\LocalSaleProduct', '2025-07-29 06:47:41', '2025-08-02 07:24:21'),
(211, 1, 2, 3, 96, 0, 'Local Sale Delete', '2025-07-29', '2025-07-29 12:47:41', 4, 'App\\Models\\LocalSaleProduct', '2025-07-29 06:47:41', '2025-08-02 07:24:21'),
(212, 1, 2, 1, 5, 0, 'Local Sale Delete', '2025-07-29', '2025-07-29 12:47:47', 1, 'App\\Models\\LocalSaleProduct', '2025-07-29 06:47:47', '2025-08-02 07:24:21'),
(213, 1, 2, 1, 0, 12, 'Opening Stock Delete', '2025-07-29', '2025-07-29 12:52:41', 42, 'App\\Models\\OpeningStock', '2025-07-29 06:52:41', '2025-08-02 07:24:21'),
(214, 1, 2, 25, 0, 50, 'Purchase Delete', '2025-07-29', '2025-07-29 12:52:47', 8, 'App\\Models\\PurchaseProduct', '2025-07-29 06:52:47', '2025-08-02 07:24:21'),
(215, 1, 2, 1, 0, 15, 'Sale', '2025-07-30', '2025-07-30 16:29:08', 28, 'App\\Models\\SaleProduct', '2025-07-30 10:29:08', '2025-08-02 07:24:21'),
(216, 1, 2, 2, 0, 16, 'Sale', '2025-07-30', '2025-07-30 16:29:08', 29, 'App\\Models\\SaleProduct', '2025-07-30 10:29:08', '2025-08-02 07:24:21'),
(217, 1, 2, 6, 0, 2, 'Sale', '2025-07-30', '2025-07-30 16:29:08', 30, 'App\\Models\\SaleProduct', '2025-07-30 10:29:08', '2025-08-02 07:24:21'),
(218, 1, 2, 4, 5, 0, 'Daily Sale Return', '2025-07-30', '2025-07-30 17:14:14', 31, 'App\\Models\\SaleProduct', '2025-07-30 11:14:14', '2025-08-02 07:24:21'),
(219, 1, 2, 4, 5, 0, 'Daily Sale Return', '2025-07-30', '2025-07-30 17:58:00', 31, 'App\\Models\\SaleProduct', '2025-07-30 11:58:00', '2025-08-02 07:24:21'),
(220, 1, 2, 1, 0, 7, 'Sale', '2025-07-30', '2025-07-30 18:00:03', 32, 'App\\Models\\SaleProduct', '2025-07-30 12:00:03', '2025-08-02 07:24:21'),
(221, 1, 2, 2, 0, 13, 'Sale', '2025-07-30', '2025-07-30 18:00:03', 33, 'App\\Models\\SaleProduct', '2025-07-30 12:00:03', '2025-08-02 07:24:21'),
(222, 1, 2, 1, 1, 0, 'Daily Sale Return', '2025-07-30', '2025-07-30 18:02:01', 32, 'App\\Models\\SaleProduct', '2025-07-30 12:02:01', '2025-08-02 07:24:21'),
(223, 1, 2, 2, 1, 0, 'Daily Sale Return', '2025-07-30', '2025-07-30 18:02:01', 33, 'App\\Models\\SaleProduct', '2025-07-30 12:02:01', '2025-08-02 07:24:21'),
(224, 1, 2, 33, 480, 0, 'Opening Stock', '2025-07-31', '2025-07-31 15:43:00', 44, 'App\\Models\\OpeningStock', '2025-07-31 09:43:00', '2025-08-02 07:24:21'),
(225, 1, 2, 33, 0, 48, 'Sale', '2025-07-31', '2025-07-31 15:43:39', 34, 'App\\Models\\SaleProduct', '2025-07-31 09:43:39', '2025-08-02 07:24:21'),
(226, 1, 2, 1, 6, 0, 'Purchase', '2025-07-31', '2025-07-31 16:01:02', 18, 'App\\Models\\PurchaseProduct', '2025-07-31 10:01:02', '2025-08-02 07:24:21'),
(227, 1, 2, 2, 1, 0, 'Purchase', '2025-07-31', '2025-07-31 16:01:03', 19, 'App\\Models\\PurchaseProduct', '2025-07-31 10:01:03', '2025-08-02 07:24:21'),
(228, 1, 2, 3, 2, 0, 'Purchase', '2025-07-31', '2025-07-31 16:01:03', 20, 'App\\Models\\PurchaseProduct', '2025-07-31 10:01:03', '2025-08-02 07:24:21'),
(229, 1, 2, 1, 6, 0, 'Purchase', '2025-07-31', '2025-07-31 16:49:13', 21, 'App\\Models\\PurchaseProduct', '2025-07-31 10:49:13', '2025-08-02 07:24:21'),
(230, 1, 2, 2, 2, 0, 'Purchase', '2025-07-31', '2025-07-31 16:49:13', 22, 'App\\Models\\PurchaseProduct', '2025-07-31 10:49:13', '2025-08-02 07:24:21');

-- --------------------------------------------------------

--
-- Table structure for table `product_serials`
--

CREATE TABLE `product_serials` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `opening_stock_id` int DEFAULT NULL,
  `purchase_id` bigint DEFAULT NULL,
  `sale_id` bigint DEFAULT NULL,
  `product_id` int NOT NULL,
  `color_id` int DEFAULT NULL,
  `purchase_price` decimal(40,2) NOT NULL,
  `serial` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL COMMENT '0 = Active 1 = Sale 2= Damage',
  `sale_date` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `random_number` int NOT NULL,
  `invoice` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `manual_invoice` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_id` int NOT NULL,
  `payable_amount` decimal(20,4) NOT NULL,
  `total_quantity` float NOT NULL,
  `total_box_quantity` float NOT NULL,
  `total_free_quantity` float DEFAULT NULL,
  `discount_amount` decimal(20,4) NOT NULL,
  `shipping_cost` decimal(20,4) DEFAULT NULL,
  `payment_amount` decimal(20,4) NOT NULL,
  `document_file` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_date` date NOT NULL,
  `on_purhcase_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `branch_id`, `user_id`, `random_number`, `invoice`, `manual_invoice`, `supplier_id`, `payable_amount`, `total_quantity`, `total_box_quantity`, `total_free_quantity`, `discount_amount`, `shipping_cost`, `payment_amount`, `document_file`, `remarks`, `purchase_date`, `on_purhcase_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1753292236, 'PURCAHSE-1753292199', NULL, 1, 1778.4000, 20, 0, 0, 20.0000, 250.0000, 250.0000, NULL, NULL, '2025-07-23', '2025-07-23 23:37:16', '2025-07-23 23:37:16', '2025-07-23 23:37:16', NULL),
(2, 1, 2, 1753292258, 'PURCAHSE-1753292240', NULL, 1, 533.5200, 0, 1, 0, 0.0000, 0.0000, 0.0000, NULL, NULL, '2025-07-23', '2025-07-23 23:37:38', '2025-07-23 23:37:38', '2025-07-23 23:37:38', NULL),
(3, 1, 2, 1753292339, 'PURCAHSE-1753292323', NULL, 1, 889.2000, 10, 0, 0, 0.0000, 0.0000, 250.0000, NULL, NULL, '2025-07-23', '2025-07-23 23:38:59', '2025-07-23 23:38:59', '2025-07-23 23:38:59', NULL),
(4, 1, 2, 1753292656, 'PURCAHSE-1753292485', NULL, 1, 1778.4000, 20, 0, 0, 0.0000, 0.0000, 1520.0000, NULL, NULL, '2025-07-23', '2025-07-23 23:44:16', '2025-07-23 23:44:16', '2025-07-26 13:33:50', '2025-07-26 07:33:50'),
(5, 1, 2, 1753338687, 'PURCAHSE-1753338658', NULL, 2, 3597.1200, 14, 5, 0, 0.0000, 0.0000, 0.0000, NULL, NULL, '2025-07-24', '2025-07-24 12:31:27', '2025-07-24 12:31:27', '2025-07-26 12:36:17', '2025-07-26 06:36:17'),
(6, 1, 2, 1753522315, 'PURCAHSE-1753522132', NULL, 2, 2750.0000, 2, 2, 0, 50.0000, 100.0000, 2500.0000, NULL, 'Notes', '2025-07-26', '2025-07-26 15:31:55', '2025-07-26 15:31:55', '2025-07-29 12:52:47', '2025-07-29 06:52:47'),
(7, 1, 2, 1753524984, 'PURCAHSE-1753524916', NULL, 2, 2095.6800, 9, 1, 1, 0.0000, 0.0000, 0.0000, NULL, NULL, '2025-07-26', '2025-07-26 16:16:24', '2025-07-26 16:16:24', '2025-07-26 16:17:51', '2025-07-26 10:17:51'),
(8, 1, 2, 1753615655, 'PURCAHSE-1753615496', NULL, 1, 4226.8800, 6, 4, 2, 6.8800, 0.0000, 2500.0000, NULL, 'For Test', '2025-07-27', '2025-07-27 17:27:35', '2025-07-27 17:27:35', '2025-07-27 17:32:26', '2025-07-27 11:32:26'),
(9, 1, 2, 1753616460, 'PURCAHSE-1753616073', NULL, 2, 4450.3989, 26, 9, 5, 100.0000, 150.0000, 2500.0000, NULL, 'hhhhhh', '2025-07-27', '2025-07-27 17:40:59', '2025-07-27 17:41:00', '2025-07-27 17:46:34', '2025-07-27 11:46:34'),
(10, 1, 2, 1753956062, 'PURCAHSE-1753956014', NULL, 2, 622.4400, 1, 1, 2, 0.0000, 0.0000, 0.0000, NULL, NULL, '2025-07-31', '2025-07-31 16:01:02', '2025-07-31 16:01:02', '2025-07-31 16:01:02', NULL),
(11, 1, 2, 1753958953, 'PURCAHSE-1753958931', NULL, 1, 622.4400, 1, 1, 1, 0.0000, 0.0000, 0.0000, NULL, NULL, '2025-07-31', '2025-07-31 16:49:13', '2025-07-31 16:49:13', '2025-07-31 16:49:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_products`
--

CREATE TABLE `purchase_products` (
  `id` bigint NOT NULL,
  `user_id` int NOT NULL,
  `purchase_id` bigint NOT NULL,
  `supplier_id` int NOT NULL,
  `product_id` int NOT NULL,
  `color_id` int NOT NULL,
  `purchase_price` decimal(20,4) NOT NULL,
  `unit_discount` decimal(20,4) NOT NULL,
  `quantity` float NOT NULL,
  `box_quantity` float NOT NULL,
  `free_qty` float(20,4) DEFAULT NULL,
  `total_price` decimal(20,4) NOT NULL,
  `serial` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_products`
--

INSERT INTO `purchase_products` (`id`, `user_id`, `purchase_id`, `supplier_id`, `product_id`, `color_id`, `purchase_price`, `unit_discount`, `quantity`, `box_quantity`, `free_qty`, `total_price`, `serial`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 1, 1, 1, 0, 88.9200, 1.0000, 20, 0, 0.0000, 1778.4000, NULL, '2025-07-23 23:37:16', '2025-07-23 23:37:16', NULL),
(2, 2, 2, 1, 1, 0, 88.9200, 0.0000, 0, 1, 0.0000, 533.5200, NULL, '2025-07-23 23:37:38', '2025-07-23 23:37:38', NULL),
(3, 2, 3, 1, 1, 0, 88.9200, 0.0000, 10, 0, 0.0000, 889.2000, NULL, '2025-07-23 23:38:59', '2025-07-23 23:38:59', NULL),
(4, 2, 4, 1, 1, 0, 88.9200, 0.0000, 20, 0, 0.0000, 1778.4000, NULL, '2025-07-23 23:44:16', '2025-07-26 13:33:50', '2025-07-26 07:33:50'),
(5, 2, 5, 2, 1, 0, 88.9200, 0.0000, 5, 2, 0.0000, 8980.9200, NULL, '2025-07-24 12:31:27', '2025-07-26 12:36:17', NULL),
(6, 2, 5, 2, 2, 0, 88.9200, 0.0000, 7, 2, 0.0000, 1689.4800, NULL, '2025-07-24 12:31:27', '2025-07-26 12:36:17', NULL),
(7, 2, 5, 2, 3, 0, 7.9200, 0.0000, 2, 1, 0.0000, 63.3600, NULL, '2025-07-24 12:31:27', '2025-07-26 12:36:17', NULL),
(8, 2, 6, 2, 25, 0, 55.0000, 1.0000, 2, 2, 0.0000, 2750.0000, NULL, '2025-07-26 15:31:55', '2025-07-29 12:52:47', '2025-07-29 06:52:47'),
(9, 2, 7, 2, 25, 0, 60.0000, 0.0000, 5, 1, 1.0000, 1740.0000, NULL, '2025-07-26 16:16:24', '2025-07-26 16:17:51', '2025-07-26 10:17:51'),
(10, 2, 7, 2, 1, 0, 88.9200, 0.0000, 4, 0, 0.0000, 355.6800, NULL, '2025-07-26 16:16:24', '2025-07-26 16:17:51', '2025-07-26 10:17:51'),
(11, 2, 8, 1, 32, 0, 47.1200, 0.0767, 1, 1, 1.0000, 1178.0000, NULL, '2025-07-27 17:27:35', '2025-07-27 17:32:26', '2025-07-27 11:32:26'),
(12, 2, 8, 1, 31, 0, 47.1200, 0.0767, 1, 2, 1.0000, 2308.8800, NULL, '2025-07-27 17:27:35', '2025-07-27 17:32:26', '2025-07-27 11:32:26'),
(13, 2, 8, 1, 30, 0, 7.4000, 0.0120, 4, 1, 0.0000, 740.0000, NULL, '2025-07-27 17:27:35', '2025-07-27 17:32:26', '2025-07-27 11:32:26'),
(14, 2, 9, 2, 1, 0, 78.4854, 1.7636, 1, 3, 1.0000, 1491.2226, NULL, '2025-07-27 17:41:00', '2025-07-27 17:46:34', '2025-07-27 11:46:34'),
(15, 2, 9, 2, 2, 0, 82.9288, 1.8634, 0, 4, 4.0000, 1990.2912, NULL, '2025-07-27 17:41:00', '2025-07-27 17:46:34', '2025-07-27 11:46:34'),
(16, 2, 9, 2, 3, 0, 6.9246, 0.1556, 10, 2, 0.0000, 734.0076, NULL, '2025-07-27 17:41:00', '2025-07-27 17:46:34', '2025-07-27 11:46:34'),
(17, 2, 9, 2, 4, 0, 15.6585, 0.3518, 15, 0, 0.0000, 234.8775, NULL, '2025-07-27 17:41:00', '2025-07-27 17:46:34', '2025-07-27 11:46:34'),
(18, 2, 10, 2, 1, 0, 88.9200, 0.0000, 0, 1, 0.0000, 533.5200, NULL, '2025-07-31 16:01:02', '2025-07-31 16:01:02', NULL),
(19, 2, 10, 2, 2, 0, 88.9200, 0.0000, 1, 0, 0.0000, 88.9200, NULL, '2025-07-31 16:01:03', '2025-07-31 16:01:03', NULL),
(20, 2, 10, 2, 3, 0, 7.9200, 0.0000, 0, 0, 2.0000, 0.0000, NULL, '2025-07-31 16:01:03', '2025-07-31 16:01:03', NULL),
(21, 2, 11, 1, 1, 0, 88.9200, 0.0000, 0, 1, 0.0000, 533.5200, NULL, '2025-07-31 16:49:13', '2025-07-31 16:49:13', NULL),
(22, 2, 11, 1, 2, 0, 88.9200, 0.0000, 1, 0, 1.0000, 88.9200, NULL, '2025-07-31 16:49:13', '2025-07-31 16:49:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_returns`
--

CREATE TABLE `purchase_returns` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `purchase_id` bigint NOT NULL,
  `deleted_id` int NOT NULL,
  `random_number` int NOT NULL,
  `supplier_id` int NOT NULL,
  `payable_amount` decimal(40,2) NOT NULL,
  `total_quantity` decimal(40,2) NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '0 = Cash Return \r\nelse bank_id',
  `cashbook_id` bigint DEFAULT NULL,
  `purchase_date` date NOT NULL,
  `on_purhcase_date` datetime NOT NULL,
  `deleted_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_returns`
--

INSERT INTO `purchase_returns` (`id`, `branch_id`, `user_id`, `purchase_id`, `deleted_id`, `random_number`, `supplier_id`, `payable_amount`, `total_quantity`, `remarks`, `type`, `cashbook_id`, `purchase_date`, `on_purhcase_date`, `deleted_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(5, 1, 0, 4, 2, 1753292656, 1, 889.20, 10.00, NULL, 0, NULL, '2025-07-23', '2025-07-23 23:44:16', '2025-07-24 12:15:37', '2025-07-24 12:15:37', '2025-07-24 12:15:37', NULL),
(6, 1, 0, 4, 2, 1753292656, 1, 177.84, 2.00, 'Damage', 2, NULL, '2025-07-23', '2025-07-23 23:44:16', '2025-07-24 12:26:18', '2025-07-24 12:26:18', '2025-07-24 12:26:18', NULL),
(7, 1, 2, 5, 2, 1753338687, 2, 452.52, 6.00, 'Purchase Return', 2, NULL, '2025-07-24', '2025-07-24 12:31:27', '2025-07-24 12:37:05', '2025-07-24 12:37:05', '2025-07-24 12:37:05', NULL),
(8, 1, 2, 5, 2, 1753338687, 2, 411.12, 11.00, NULL, 0, NULL, '2025-07-24', '2025-07-24 12:31:27', '2025-07-24 13:00:00', '2025-07-24 13:00:00', '2025-07-29 12:52:55', '2025-07-29 12:52:55'),
(9, 1, 2, 6, 2, 1753522315, 2, 1080.00, 20.00, 'Damage Product', 0, NULL, '2025-07-26', '2025-07-26 15:31:55', '2025-07-29 11:25:21', '2025-07-29 11:25:21', '2025-07-29 11:53:18', '2025-07-29 11:53:18'),
(10, 1, 2, 6, 2, 1753522315, 2, 1620.00, 30.00, 'Damage', 2, NULL, '2025-07-26', '2025-07-26 15:31:55', '2025-07-29 11:57:20', '2025-07-29 11:57:20', '2025-07-29 11:58:55', '2025-07-29 11:58:55');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_return_products`
--

CREATE TABLE `purchase_return_products` (
  `id` bigint NOT NULL,
  `purchase_delete_id` bigint NOT NULL,
  `purchase_product_id` bigint NOT NULL,
  `supplier_id` int NOT NULL,
  `product_id` int NOT NULL,
  `color_id` int NOT NULL,
  `purchase_price` decimal(40,2) NOT NULL,
  `unit_discount` decimal(40,2) NOT NULL,
  `quantity` decimal(40,2) NOT NULL,
  `total_price` decimal(40,2) NOT NULL,
  `serial` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_return_products`
--

INSERT INTO `purchase_return_products` (`id`, `purchase_delete_id`, `purchase_product_id`, `supplier_id`, `product_id`, `color_id`, `purchase_price`, `unit_discount`, `quantity`, `total_price`, `serial`, `created_at`, `updated_at`, `deleted_at`) VALUES
(5, 5, 4, 1, 1, 0, 88.92, 0.00, 10.00, 889.20, NULL, '2025-07-24 12:15:37', '2025-07-24 12:15:37', NULL),
(6, 6, 4, 1, 1, 0, 88.92, 0.00, 2.00, 177.84, NULL, '2025-07-24 12:26:18', '2025-07-24 12:26:18', NULL),
(7, 7, 5, 2, 1, 0, 88.92, 0.00, 2.00, 177.84, NULL, '2025-07-24 12:37:05', '2025-07-24 12:37:05', NULL),
(8, 7, 6, 2, 2, 0, 88.92, 0.00, 3.00, 266.76, NULL, '2025-07-24 12:37:05', '2025-07-24 12:37:05', NULL),
(9, 7, 7, 2, 3, 0, 7.92, 0.00, 1.00, 7.92, NULL, '2025-07-24 12:37:05', '2025-07-24 12:37:05', NULL),
(10, 8, 5, 2, 1, 0, 88.92, 0.00, 3.00, 266.76, NULL, '2025-07-24 13:00:00', '2025-07-29 12:52:55', '2025-07-29 06:52:55'),
(11, 8, 6, 2, 2, 0, 88.92, 0.00, 1.00, 88.92, NULL, '2025-07-24 13:00:00', '2025-07-29 12:52:55', '2025-07-29 06:52:55'),
(12, 8, 7, 2, 3, 0, 7.92, 0.00, 7.00, 55.44, NULL, '2025-07-24 13:00:00', '2025-07-29 12:52:55', '2025-07-29 06:52:55'),
(13, 9, 8, 2, 25, 0, 54.00, 0.00, 20.00, 1080.00, NULL, '2025-07-29 11:25:21', '2025-07-29 11:53:18', '2025-07-29 05:53:18'),
(14, 10, 8, 2, 25, 0, 54.00, 0.00, 30.00, 1620.00, NULL, '2025-07-29 11:57:20', '2025-07-29 11:58:55', '2025-07-29 05:58:55');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salaries`
--

CREATE TABLE `salaries` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `staff_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `month` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(40,2) NOT NULL,
  `salary_date` date NOT NULL,
  `fine_amount` decimal(40,2) DEFAULT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salaries`
--

INSERT INTO `salaries` (`id`, `branch_id`, `staff_id`, `user_id`, `month`, `year`, `amount`, `salary_date`, `fine_amount`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 14, 2, '07', '2025', 491.00, '2025-07-23', 0.00, NULL, '2025-07-23 17:46:43', '2025-07-23 17:46:43');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `invoice` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `manual_invoice` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `staff_id` bigint UNSIGNED NOT NULL,
  `area_id` bigint UNSIGNED NOT NULL,
  `total_sale_cost` decimal(20,4) NOT NULL,
  `total_amount` decimal(20,4) NOT NULL,
  `total_discount` decimal(20,4) DEFAULT NULL,
  `discount_percentage` decimal(10,2) DEFAULT NULL,
  `total_quantity` float NOT NULL,
  `total_box_quantity` float DEFAULT NULL,
  `total_free_quantity` float DEFAULT NULL,
  `total_sale_quantity` float NOT NULL,
  `campaign_discount` decimal(20,4) DEFAULT NULL,
  `total_return_amount` decimal(20,4) DEFAULT NULL,
  `total_return_quantity` float DEFAULT NULL,
  `total_return_free_quantity` float DEFAULT NULL,
  `total_damage_amount` decimal(20,4) DEFAULT NULL,
  `total_damage_quantity` float DEFAULT NULL,
  `collection_amount` decimal(20,4) DEFAULT NULL,
  `total_staff_due` decimal(20,4) DEFAULT NULL,
  `total_customer_due` decimal(20,4) DEFAULT NULL,
  `total_expense` decimal(20,4) DEFAULT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint DEFAULT '0' COMMENT '0 = Pending 1 = Done',
  `sale_date` date NOT NULL,
  `on_sale_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `branch_id`, `user_id`, `invoice`, `manual_invoice`, `staff_id`, `area_id`, `total_sale_cost`, `total_amount`, `total_discount`, `discount_percentage`, `total_quantity`, `total_box_quantity`, `total_free_quantity`, `total_sale_quantity`, `campaign_discount`, `total_return_amount`, `total_return_quantity`, `total_return_free_quantity`, `total_damage_amount`, `total_damage_quantity`, `collection_amount`, `total_staff_due`, `total_customer_due`, `total_expense`, `remarks`, `status`, `sale_date`, `on_sale_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 'INV-1752987246', 'INV-1752987024', 14, 1, 1553.3400, 1627.0000, NULL, 0.00, 39, 0, 0, 34, NULL, 464.6000, 5, 0, 109.4000, 3, 627.0000, 1000.0000, 0.0000, 0.0000, NULL, 1, '2025-07-20', '2025-07-20 10:54:06', '2025-07-20 10:50:24', '2025-07-27 12:57:09', '2025-07-27 06:57:09'),
(2, 1, 2, 'INV-1753954526', 'INV-1752988854', 14, 1, 1146.2400, 1198.0000, NULL, 0.00, 22, 0, 0, 22, 0.0000, 0.0000, 0, 0, 0.0000, 0, 1198.0000, 0.0000, 0.0000, 0.0000, NULL, 1, '2025-07-20', '2025-07-20 15:35:26', '2025-07-20 11:20:54', '2025-07-31 15:35:26', NULL),
(3, 1, 2, 'INV-1753172903', 'INV-1753172885', 14, 1, 889.2000, 929.2000, 0.0000, NULL, 10, 0, 0, 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-07-22', '2025-07-22 14:28:23', '2025-07-22 14:28:23', '2025-07-27 17:01:57', '2025-07-27 11:01:57'),
(4, 1, 2, 'INV-1753287810', 'INV-1753287572', 14, 1, 1189.5680, 1037.0000, NULL, 0.00, 13, 3, 0, 99, NULL, 1063.3200, 16, 0, 202.3200, 4, NULL, 0.0000, 1037.0000, 0.0000, NULL, 1, '2025-07-23', '2025-07-23 22:23:30', '2025-07-23 22:19:32', '2025-07-23 22:23:30', NULL),
(5, 1, 2, 'INV-1753332717', 'INV-1753332691', 14, 1, 988.7031, 1022.1200, 0.0000, NULL, 5, 1, 1, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-07-24', '2025-07-24 17:59:29', '2025-07-24 10:51:57', '2025-07-24 17:59:29', NULL),
(6, 1, 2, 'INV-1753608894', 'INV-1753608040', 14, 1, 2388.4246, 2011.0000, 1.0000, 0.05, 10, 7, 3, 91, NULL, 1640.0800, 39, 2, 481.0800, 7, 1000.0000, 250.0000, 260.0000, 500.0000, 'Done', 1, '2025-07-27', '2025-07-27 15:34:54', '2025-07-27 15:20:40', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(7, 1, 2, 'INV-1753611085', 'INV-1753610935', 15, 1, 3418.1649, 3561.8800, 0.0000, NULL, 20, 6, 4, 116, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Test', 0, '2025-07-27', '2025-07-27 16:11:25', '2025-07-27 16:11:25', '2025-07-27 16:12:46', '2025-07-27 10:12:46'),
(8, 1, 2, 'INV-1753611587', 'INV-1753611259', 15, 1, 1914.5279, 1770.0000, 10.0000, 0.56, 20, 6, 4, 56, NULL, 1572.0800, 60, 2, 220.0800, 4, 1000.0000, 70.0000, 140.0000, 550.0000, 'sale test Final', 1, '2025-07-27', '2025-07-27 16:19:47', '2025-07-27 16:14:19', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(9, 1, 2, 'INV-1753612814', 'INV-1753612587', 15, 1, 1929.8293, 1787.0000, NULL, 0.00, 20, 6, 4, 57, NULL, 1554.9600, 59, 3, 220.0800, 4, 1787.0000, 0.0000, 0.0000, 0.0000, 'Test', 1, '2025-07-27', '2025-07-27 16:40:14', '2025-07-27 16:36:27', '2025-07-27 16:41:28', '2025-07-27 10:41:28'),
(11, 1, 2, 'INV-1753876680', 'INV-1753874054', 14, 1, 2333.9092, 2463.0000, NULL, 0.00, 5, 4, 4, 19, 20.0000, 80.7500, 5, 0, 0.0000, 0, 2443.0000, 0.0000, 0.0000, 0.0000, 'Sale', 1, '2025-07-30', '2025-07-30 17:58:00', '2025-07-30 16:29:08', '2025-07-30 17:58:00', NULL),
(12, 1, 2, 'INV-1753876921', 'INV-1753876803', 16, 1, 1586.6514, 1673.0000, NULL, 0.00, 2, 3, 0, 18, 15.0000, 185.8400, 2, 0, 0.0000, 0, 1658.0000, 0.0000, 0.0000, 0.0000, NULL, 1, '2025-07-30', '2025-07-30 18:02:01', '2025-07-30 18:00:03', '2025-07-30 18:02:01', NULL),
(13, 1, 2, 'INV-1753955140', 'INV-1753955019', 16, 1, 864.0000, 1012.0000, NULL, 0.00, 0, 2, 0, 48, 0.0000, 0.0000, 0, 0, 44.0000, 2, 1012.0000, 0.0000, 0.0000, 0.0000, NULL, 1, '2025-07-31', '2025-07-31 15:45:40', '2025-07-31 15:43:39', '2025-07-31 15:45:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sale_products`
--

CREATE TABLE `sale_products` (
  `id` bigint NOT NULL,
  `sale_id` bigint NOT NULL,
  `product_id` int NOT NULL,
  `company_id` int DEFAULT NULL,
  `purchase_price` decimal(20,4) NOT NULL,
  `sale_price` decimal(20,4) NOT NULL,
  `unit_discount` decimal(20,4) DEFAULT NULL,
  `campaign_discount` decimal(20,4) DEFAULT NULL,
  `single_quantity` float DEFAULT NULL,
  `box_quantity` float DEFAULT NULL,
  `free_quantity` float DEFAULT NULL,
  `total_quantity` float NOT NULL,
  `damage_quantity` float DEFAULT NULL,
  `damage_rate` decimal(20,4) DEFAULT NULL,
  `damage_value` decimal(20,4) DEFAULT NULL,
  `return_quantity` float DEFAULT NULL,
  `return_amount` decimal(20,4) DEFAULT NULL,
  `return_free_quantity` float DEFAULT NULL,
  `sale_date` date NOT NULL,
  `on_sale_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_products`
--

INSERT INTO `sale_products` (`id`, `sale_id`, `product_id`, `company_id`, `purchase_price`, `sale_price`, `unit_discount`, `campaign_discount`, `single_quantity`, `box_quantity`, `free_quantity`, `total_quantity`, `damage_quantity`, `damage_rate`, `damage_value`, `return_quantity`, `return_amount`, `return_free_quantity`, `sale_date`, `on_sale_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, 88.9200, 92.9200, NULL, NULL, 10, 0, 0, 10, 1, 92.9200, 92.9200, 2, 185.8400, 0, '2025-07-20', '2025-07-20 10:50:24', '2025-07-20 10:50:24', '2025-07-27 12:57:09', '2025-07-27 06:57:09'),
(2, 1, 2, 1, 88.9200, 92.9200, NULL, NULL, 12, 0, 0, 12, 0, 92.9200, 0.0000, 3, 278.7600, 0, '2025-07-20', '2025-07-20 10:50:24', '2025-07-20 10:50:24', '2025-07-27 12:57:09', '2025-07-27 06:57:09'),
(3, 1, 3, 1, 7.9200, 8.2400, NULL, NULL, 15, 0, 0, 15, 2, 8.2400, 16.4800, 0, 0.0000, 0, '2025-07-20', '2025-07-20 10:50:24', '2025-07-20 10:50:24', '2025-07-27 12:57:09', '2025-07-27 06:57:09'),
(4, 1, 4, 1, 16.1500, 16.1500, NULL, NULL, 2, 0, 0, 2, 0, 16.1500, 0.0000, 0, 0.0000, 0, '2025-07-20', '2025-07-20 10:50:53', '2025-07-20 10:50:53', '2025-07-27 12:57:09', '2025-07-27 06:57:09'),
(5, 2, 1, 1, 88.9200, 92.9200, NULL, 0.0000, 12, 0, 0, 12, 0, 92.9200, 0.0000, 0, 0.0000, 0, '2025-07-20', '2025-07-20 11:20:54', '2025-07-20 11:20:54', '2025-07-31 15:35:26', NULL),
(6, 2, 3, 1, 7.9200, 8.2400, NULL, 0.0000, 10, 0, 0, 10, 0, 8.2400, 0.0000, 0, 0.0000, 0, '2025-07-20', '2025-07-20 11:20:54', '2025-07-20 11:20:54', '2025-07-31 15:35:26', NULL),
(7, 3, 1, 1, 88.9200, 92.9200, NULL, NULL, 10, 0, 0, 10, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-22', '2025-07-22 14:28:23', '2025-07-22 14:28:23', '2025-07-27 17:01:57', '2025-07-27 11:01:57'),
(8, 4, 1, 1, 89.0176, 92.9200, NULL, NULL, 0, 1, 0, 6, 0, 92.9200, 0.0000, 1, 92.9200, 0, '2025-07-23', '2025-07-23 22:19:32', '2025-07-23 22:19:32', '2025-07-23 22:23:30', NULL),
(9, 4, 2, 1, 88.9200, 92.9200, NULL, NULL, 10, 0, 0, 10, 2, 92.9200, 185.8400, 10, 929.2000, 0, '2025-07-23', '2025-07-23 22:19:32', '2025-07-23 22:19:32', '2025-07-23 22:23:30', NULL),
(10, 4, 3, 1, 7.9200, 8.2400, NULL, NULL, 3, 2, 0, 99, 2, 8.2400, 16.4800, 5, 41.2000, 0, '2025-07-23', '2025-07-23 22:19:32', '2025-07-23 22:19:32', '2025-07-23 22:23:30', NULL),
(11, 5, 1, 1, 89.9303, 92.9200, NULL, NULL, 5, 1, 1, 11, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-24', '2025-07-24 10:51:57', '2025-07-24 10:51:57', '2025-07-24 17:59:29', NULL),
(12, 6, 1, 1, 89.9542, 92.9200, NULL, NULL, 2, 2, 0, 14, 5, 92.9200, 464.6000, 5, 464.6000, 0, '2025-07-27', '2025-07-27 15:20:40', '2025-07-27 15:20:40', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(13, 6, 2, 1, 89.1056, 92.9200, NULL, NULL, 5, 2, 2, 17, 0, 92.9200, 0.0000, 9, 836.2800, 1, '2025-07-27', '2025-07-27 15:20:40', '2025-07-27 15:20:40', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(14, 6, 3, 1, 7.9223, 8.2400, NULL, NULL, 2, 1, 0, 50, 2, 8.2400, 16.4800, 10, 82.4000, 0, '2025-07-27', '2025-07-27 15:20:40', '2025-07-27 15:20:40', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(15, 6, 4, 1, 16.1500, 17.1200, NULL, NULL, 1, 2, 1, 49, 0, 17.1200, 0.0000, 15, 256.8000, 1, '2025-07-27', '2025-07-27 15:20:40', '2025-07-27 15:20:40', '2025-07-27 15:57:34', '2025-07-27 09:57:34'),
(16, 7, 1, 1, 89.9542, 92.9200, NULL, NULL, 1, 2, 1, 13, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27', '2025-07-27 16:11:25', '2025-07-27 16:11:25', '2025-07-27 16:12:46', '2025-07-27 10:12:46'),
(17, 7, 2, 1, 89.1056, 92.9200, NULL, NULL, 2, 2, 1, 14, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27', '2025-07-27 16:11:25', '2025-07-27 16:11:25', '2025-07-27 16:12:46', '2025-07-27 10:12:46'),
(18, 7, 3, 1, 7.9223, 8.2400, NULL, NULL, 5, 1, 2, 53, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27', '2025-07-27 16:11:25', '2025-07-27 16:11:25', '2025-07-27 16:12:46', '2025-07-27 10:12:46'),
(19, 7, 4, 1, 16.1500, 17.1200, NULL, NULL, 12, 1, 0, 36, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27', '2025-07-27 16:11:25', '2025-07-27 16:11:25', '2025-07-27 16:12:46', '2025-07-27 10:12:46'),
(20, 8, 1, 1, 89.9542, 92.9200, NULL, NULL, 1, 2, 1, 13, 0, 92.9200, 0.0000, 3, 278.7600, 1, '2025-07-27', '2025-07-27 16:14:19', '2025-07-27 16:14:19', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(21, 8, 2, 1, 89.1056, 92.9200, NULL, NULL, 2, 2, 1, 14, 2, 92.9200, 185.8400, 7, 650.4400, 0, '2025-07-27', '2025-07-27 16:14:19', '2025-07-27 16:14:19', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(22, 8, 3, 1, 7.9223, 8.2400, NULL, NULL, 5, 1, 2, 53, 0, 8.2400, 0.0000, 24, 197.7600, 1, '2025-07-27', '2025-07-27 16:14:19', '2025-07-27 16:14:19', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(23, 8, 4, 1, 16.1500, 17.1200, NULL, NULL, 12, 1, 0, 36, 2, 17.1200, 34.2400, 26, 445.1200, 0, '2025-07-27', '2025-07-27 16:14:19', '2025-07-27 16:14:19', '2025-07-27 16:25:41', '2025-07-27 10:25:41'),
(24, 9, 1, 1, 89.9542, 92.9200, NULL, NULL, 1, 2, 1, 13, 0, 92.9200, 0.0000, 4, 371.6800, 0, '2025-07-27', '2025-07-27 16:36:27', '2025-07-27 16:36:27', '2025-07-27 16:41:28', '2025-07-27 10:41:28'),
(25, 9, 2, 1, 89.1056, 92.9200, NULL, NULL, 2, 2, 1, 14, 2, 92.9200, 185.8400, 6, 557.5200, 1, '2025-07-27', '2025-07-27 16:36:27', '2025-07-27 16:36:27', '2025-07-27 16:41:28', '2025-07-27 10:41:28'),
(26, 9, 3, 1, 7.9223, 8.2400, NULL, NULL, 5, 1, 2, 53, 0, 8.2400, 0.0000, 24, 197.7600, 1, '2025-07-27', '2025-07-27 16:36:27', '2025-07-27 16:36:27', '2025-07-27 16:41:28', '2025-07-27 10:41:28'),
(27, 9, 4, 1, 16.1500, 17.1200, NULL, NULL, 12, 1, 0, 36, 2, 17.1200, 34.2400, 25, 428.0000, 1, '2025-07-27', '2025-07-27 16:36:27', '2025-07-27 16:36:27', '2025-07-27 16:41:28', '2025-07-27 10:41:28'),
(28, 11, 1, 1, 88.4639, 92.9200, NULL, 10.0000, 2, 2, 1, 14, 0, 92.9200, 0.0000, 0, 0.0000, 0, '2025-07-30', '2025-07-30 16:29:08', '2025-07-30 16:29:08', '2025-07-30 17:58:00', NULL),
(29, 11, 2, 1, 87.9890, 92.9200, NULL, 10.0000, 1, 2, 3, 13, 0, 92.9200, 0.0000, 0, 0.0000, 0, '2025-07-30', '2025-07-30 16:29:08', '2025-07-30 16:29:08', '2025-07-30 17:58:00', NULL),
(30, 11, 6, 1, 16.1538, 17.1200, NULL, 0.0000, 2, 0, 0, 2, 0, 17.1200, 0.0000, 0, 0.0000, 0, '2025-07-30', '2025-07-30 16:29:08', '2025-07-30 16:29:08', '2025-07-30 17:58:00', NULL),
(31, 11, 4, 1, 16.1500, 16.1500, NULL, 0.0000, 0, 0, 0, 0, 0, 16.1500, 0.0000, 5, 80.7500, 0, '2025-07-30', '2025-07-30 17:14:14', '2025-07-30 17:14:14', '2025-07-30 17:58:00', NULL),
(32, 12, 1, 1, 88.4639, 92.9200, NULL, 5.0000, 1, 1, 0, 7, 0, 92.9200, 0.0000, 1, 92.9200, 0, '2025-07-30', '2025-07-30 18:00:03', '2025-07-30 18:00:03', '2025-07-30 18:02:01', NULL),
(33, 12, 2, 1, 87.9890, 92.9200, NULL, 10.0000, 1, 2, 0, 13, 0, 92.9200, 0.0000, 1, 92.9200, 0, '2025-07-30', '2025-07-30 18:00:03', '2025-07-30 18:00:03', '2025-07-30 18:02:01', NULL),
(34, 13, 33, 2, 18.0000, 22.0000, NULL, 0.0000, 0, 2, 0, 48, 2, 22.0000, 44.0000, 0, 0.0000, 0, '2025-07-31', '2025-07-31 15:43:39', '2025-07-31 15:43:39', '2025-07-31 15:45:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sale_returns`
--

CREATE TABLE `sale_returns` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `sale_id` bigint NOT NULL,
  `invoice` bigint DEFAULT NULL,
  `customer_id` int NOT NULL,
  `total_sale_cost` decimal(40,2) NOT NULL,
  `total_amount` decimal(40,2) NOT NULL,
  `total_discount` decimal(40,2) DEFAULT NULL,
  `total_quantity` decimal(40,2) NOT NULL,
  `return_amount` decimal(40,2) DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '1= Cash Return  2= Due Adjust',
  `reason` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cashbook_id` bigint NOT NULL,
  `bank_transaction_id` bigint NOT NULL DEFAULT '0',
  `ledger_id` bigint NOT NULL,
  `return_date` date NOT NULL,
  `on_return_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sale_return_products`
--

CREATE TABLE `sale_return_products` (
  `id` bigint NOT NULL,
  `sale_id` bigint NOT NULL,
  `sale_product_id` bigint NOT NULL,
  `sale_return_id` bigint NOT NULL,
  `customer_id` int NOT NULL,
  `product_id` int NOT NULL,
  `color_id` int NOT NULL DEFAULT '0',
  `purchase_price` decimal(40,2) NOT NULL,
  `sale_price` decimal(40,2) NOT NULL,
  `unit_discount` decimal(40,2) DEFAULT NULL,
  `quantity` decimal(40,2) NOT NULL,
  `serial` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `return_date` date NOT NULL,
  `on_return_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int NOT NULL,
  `company_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `facebook_link` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `web_address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `low_stock` smallint NOT NULL DEFAULT '0',
  `created_at` date NOT NULL,
  `updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `company_name`, `mobile`, `email`, `address`, `facebook_link`, `web_address`, `logo`, `low_stock`, `created_at`, `updated_at`) VALUES
(1, 'Sunnah Medical Hall', '01830801799-01308444842', 'adbulkaiums124@gmail.com', 'Dollai Nobabpur Bazar, Chandina, Cumilla', NULL, NULL, 'mukit-telecom-1710776460.png', 10, '2024-03-17', '2025-07-24');

-- --------------------------------------------------------

--
-- Table structure for table `staff_collections`
--

CREATE TABLE `staff_collections` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `memo_no` bigint NOT NULL,
  `manual_memo` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `staff_id` int NOT NULL,
  `collection_amount` decimal(40,2) NOT NULL,
  `rebate_amount` decimal(40,2) NOT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collection_date` date NOT NULL,
  `on_collection_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_collections`
--

INSERT INTO `staff_collections` (`id`, `branch_id`, `user_id`, `memo_no`, `manual_memo`, `staff_id`, `collection_amount`, `rebate_amount`, `remarks`, `collection_date`, `on_collection_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 1, 2, 1, NULL, 15, 1000.00, 0.00, NULL, '2025-07-28', '2025-07-28 13:21:49', '2025-07-28 13:21:49', '2025-07-28 13:35:40', '2025-07-28 07:35:40'),
(4, 1, 2, 1, NULL, 14, 1000.00, 0.00, NULL, '2025-07-28', '2025-07-28 13:46:17', '2025-07-28 13:46:17', '2025-07-28 13:53:55', '2025-07-28 07:53:55'),
(5, 1, 2, 1, NULL, 14, 1000.00, 0.00, NULL, '2025-07-29', '2025-07-29 12:52:18', '2025-07-29 12:52:18', '2025-07-29 12:52:24', '2025-07-29 06:52:24');

-- --------------------------------------------------------

--
-- Table structure for table `staff_ledgers`
--

CREATE TABLE `staff_ledgers` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `staff_id` bigint UNSIGNED NOT NULL,
  `sale_id` bigint DEFAULT NULL,
  `collection_id` bigint DEFAULT NULL,
  `debit` decimal(40,2) NOT NULL,
  `credit` decimal(40,2) NOT NULL,
  `discount` decimal(40,2) DEFAULT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `on_transaction_date` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `type` tinyint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_ledgers`
--

INSERT INTO `staff_ledgers` (`id`, `branch_id`, `user_id`, `staff_id`, `sale_id`, `collection_id`, `debit`, `credit`, `discount`, `remarks`, `transaction_date`, `on_transaction_date`, `created_at`, `updated_at`, `deleted_at`, `type`) VALUES
(1, 1, 2, 14, 1, NULL, 1000.00, 0.00, NULL, NULL, '2025-07-20', '2025-07-20 10:54:06', '2025-07-20 10:54:06', '2025-07-27 12:57:09', '2025-07-27 06:57:09', NULL),
(2, 1, 2, 15, NULL, NULL, 74.00, 0.00, NULL, 'Porro aperiam quo in', '2025-07-24', '2025-07-24 13:32:59', '2025-07-24 13:32:59', '2025-07-24 13:32:59', NULL, NULL),
(3, 1, 2, 16, NULL, NULL, 32.00, 0.00, NULL, 'Ipsa debitis aut su', '2025-07-27', '2025-07-27 15:26:44', '2025-07-27 15:26:44', '2025-07-27 15:26:44', NULL, NULL),
(4, 1, 2, 14, 6, NULL, 100.00, 0.00, NULL, 'Done', '2025-07-27', '2025-07-27 15:34:54', '2025-07-27 15:34:54', '2025-07-27 15:57:34', '2025-07-27 09:57:34', NULL),
(5, 1, 2, 16, 6, NULL, 150.00, 0.00, NULL, 'Done', '2025-07-27', '2025-07-27 15:34:54', '2025-07-27 15:34:54', '2025-07-27 15:57:34', '2025-07-27 09:57:34', NULL),
(6, 1, 2, 15, 8, NULL, 20.00, 0.00, NULL, 'sale test Final', '2025-07-27', '2025-07-27 16:19:47', '2025-07-27 16:19:47', '2025-07-27 16:25:41', '2025-07-27 10:25:41', NULL),
(7, 1, 2, 16, 8, NULL, 50.00, 0.00, NULL, 'sale test Final', '2025-07-27', '2025-07-27 16:19:47', '2025-07-27 16:19:47', '2025-07-27 16:25:41', '2025-07-27 10:25:41', NULL),
(8, 1, 2, 14, NULL, 1, 0.00, 1000.00, NULL, NULL, '2025-07-28', '2025-07-28 13:16:30', '2025-07-28 13:16:30', '2025-07-28 13:16:55', '2025-07-28 07:16:55', NULL),
(9, 1, 2, 15, NULL, 2, 0.00, 1000.00, NULL, NULL, '2025-07-28', '2025-07-28 13:20:43', '2025-07-28 13:20:43', '2025-07-28 13:21:12', '2025-07-28 07:21:12', NULL),
(10, 1, 2, 15, NULL, 3, 0.00, 1000.00, NULL, NULL, '2025-07-28', '2025-07-28 13:21:49', '2025-07-28 13:21:49', '2025-07-28 13:35:40', '2025-07-28 07:35:40', NULL),
(11, 1, 2, 14, NULL, 4, 0.00, 1000.00, NULL, NULL, '2025-07-28', '2025-07-28 13:46:17', '2025-07-28 13:46:17', '2025-07-28 13:53:55', '2025-07-28 07:53:55', NULL),
(12, 1, 2, 14, NULL, 5, 0.00, 1000.00, NULL, NULL, '2025-07-29', '2025-07-29 12:52:18', '2025-07-29 12:52:18', '2025-07-29 12:52:24', '2025-07-29 06:52:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff_salaries`
--

CREATE TABLE `staff_salaries` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `staff_id` bigint UNSIGNED NOT NULL,
  `month` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `salary_amount` decimal(40,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_salaries`
--

INSERT INTO `staff_salaries` (`id`, `branch_id`, `user_id`, `staff_id`, `month`, `year`, `salary_amount`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 14, '07', '2025', 2500.00, '2025-07-17 15:10:36', '2025-07-17 15:10:36'),
(2, 1, 2, 15, '12', '1970', 20000.00, '2025-07-24 07:32:59', '2025-07-24 07:32:59'),
(3, 1, 2, 16, '10', '1983', 18.00, '2025-07-27 09:26:44', '2025-07-27 09:26:44');

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

CREATE TABLE `stocks` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `product_id` int NOT NULL,
  `purchase_price` decimal(20,4) NOT NULL,
  `sale_price` decimal(20,4) DEFAULT NULL,
  `available_stock` float NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stocks`
--

INSERT INTO `stocks` (`id`, `branch_id`, `product_id`, `purchase_price`, `sale_price`, `available_stock`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 88.4871, 92.9231, 236, '2025-07-17 21:08:31', '2025-07-31 16:49:13'),
(2, 1, 2, 88.0027, 92.9231, 203, '2025-07-17 21:08:31', '2025-07-31 16:49:13'),
(3, 1, 3, 7.8387, 8.2353, 2210, '2025-07-17 21:08:31', '2025-07-31 16:01:03'),
(4, 1, 4, 16.1401, 17.1154, 1196, '2025-07-17 21:08:31', '2025-07-30 17:58:00'),
(5, 1, 5, 16.1500, 17.1154, 280, '2025-07-17 21:08:31', '2025-07-24 17:42:12'),
(6, 1, 6, 16.1538, 17.1154, 3, '2025-07-17 21:08:31', '2025-07-30 16:29:08'),
(7, 1, 7, 24.2000, 25.4000, 0, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(8, 1, 8, 17.5926, 18.7037, 0, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(9, 1, 9, 34.7692, 36.9231, 0, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(10, 1, 10, 66.0000, 70.0000, 0, '2025-07-17 21:08:31', '2025-07-17 21:08:31'),
(11, 1, 11, 7.5000, 8.0769, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(12, 1, 12, 9.1852, 9.8148, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(13, 1, 13, 17.0000, 18.2308, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(14, 1, 14, 18.5714, 19.8571, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(15, 1, 15, 24.9231, 26.1670, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(16, 1, 16, 60.0000, 65.0000, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(17, 1, 17, 51.6923, 55.3846, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(18, 1, 18, 71.1111, 75.5556, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(19, 1, 19, 71.1111, 75.5556, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(20, 1, 20, 3.8356, 4.0753, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(21, 1, 21, 3.9375, 4.1667, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(22, 1, 22, 45.9615, 48.6538, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(23, 1, 23, 19.2200, 22.0000, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(24, 1, 24, 31.6800, 33.6000, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(25, 1, 25, 56.3182, 58.1538, 0, '2025-07-17 21:08:32', '2025-07-29 12:52:47'),
(26, 1, 26, 132.0769, 136.1538, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(27, 1, 27, 256.6154, 272.3077, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(28, 1, 28, 48.0000, 50.7692, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(29, 1, 29, 43.5385, 46.1538, 0, '2025-07-17 21:08:32', '2025-07-17 21:08:32'),
(30, 1, 30, 7.3940, 7.8365, 0, '2025-07-17 21:08:32', '2025-07-27 17:32:26'),
(31, 1, 31, 47.0817, 49.6154, 0, '2025-07-17 21:08:32', '2025-07-27 17:32:26'),
(32, 1, 32, 47.0817, 49.6154, 0, '2025-07-17 21:08:32', '2025-07-27 17:32:26'),
(33, 1, 33, 18.0000, 22.0000, 432, '2025-07-31 15:43:00', '2025-07-31 15:43:39');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `supplier_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_due` decimal(40,2) NOT NULL,
  `due_amount` decimal(40,2) NOT NULL,
  `logo` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `closing_date` date NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `user_id`, `supplier_name`, `contact_number`, `address`, `previous_due`, `due_amount`, `logo`, `remarks`, `closing_date`, `created_at`, `updated_at`) VALUES
(1, 2, 'Main Supplier', '01710450614', NULL, 0.00, -5796.08, NULL, NULL, '2025-07-23', '2025-07-23 23:12:15', '2025-07-31 16:49:13'),
(2, 2, 'Abc Supplier', '01700000000', 'Dhaka', 0.00, 4000.00, NULL, NULL, '2025-07-24', '2025-07-24 12:30:53', '2025-08-02 15:52:33');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_ledgers`
--

CREATE TABLE `supplier_ledgers` (
  `id` bigint NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `supplier_id` int NOT NULL,
  `debit` decimal(40,2) NOT NULL,
  `credit` decimal(40,2) NOT NULL,
  `discount` decimal(40,2) DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '0 = Opening 1 = Purhcase 2 = Payment 3 = Return 4 = Cash Adjsut',
  `remarks` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `on_transaction_date` datetime NOT NULL,
  `transactionable_id` bigint UNSIGNED NOT NULL,
  `transactionable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_ledgers`
--

INSERT INTO `supplier_ledgers` (`id`, `branch_id`, `user_id`, `supplier_id`, `debit`, `credit`, `discount`, `type`, `remarks`, `purpose`, `transaction_date`, `on_transaction_date`, `transactionable_id`, `transactionable_type`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, 0.00, 0.00, NULL, 0, NULL, 'Previous Due', '2025-07-23', '2025-07-23 23:12:15', 0, '', '2025-07-23 23:12:15', '2025-07-23 23:12:15', NULL),
(2, 1, 2, 1, 6000.00, 0.00, NULL, 2, NULL, 'Claim : Main Supplier', '2025-07-23', '2025-07-23 23:13:32', 1, 'App\\Models\\Claim', '2025-07-23 23:13:32', '2025-07-23 23:13:32', NULL),
(3, 1, 2, 1, 200.00, 0.00, NULL, 2, NULL, 'Claim : Main Supplier', '2025-07-23', '2025-07-23 23:13:45', 1, 'App\\Models\\Claim', '2025-07-23 23:13:45', '2025-07-23 23:13:45', NULL),
(4, 1, 2, 1, 1800.00, 0.00, NULL, 2, NULL, 'Claim : Main Supplier', '2025-07-23', '2025-07-23 23:14:05', 1, 'App\\Models\\Claim', '2025-07-23 23:14:05', '2025-07-23 23:14:05', NULL),
(5, 1, 2, 1, 460.44, 0.00, 0.00, 22, NULL, 'Damage Return', '2025-07-23', '2025-07-23 23:24:11', 2, 'App\\Models\\DamageReturn', '2025-07-23 23:24:11', '2025-07-23 23:24:11', NULL),
(6, 1, 2, 1, 274.68, 274.68, 0.00, 1, NULL, 'Damage Return', '2025-07-23', '2025-07-23 23:25:02', 3, 'App\\Models\\DamageReturn', '2025-07-23 23:25:02', '2025-07-23 23:25:02', NULL),
(7, 1, 2, 1, 250.00, 2028.40, 20.00, 1, NULL, 'Purchase Invoice ', '2025-07-23', '2025-07-23 23:37:16', 1, 'App\\Models\\Purchase', '2025-07-23 23:37:16', '2025-07-23 23:37:16', NULL),
(8, 1, 2, 1, 0.00, 533.52, 0.00, 1, NULL, 'Purchase Invoice ', '2025-07-23', '2025-07-23 23:37:38', 2, 'App\\Models\\Purchase', '2025-07-23 23:37:38', '2025-07-23 23:37:38', NULL),
(9, 1, 2, 1, 2500.00, 0.00, NULL, 2, NULL, 'Supplier Payment By : Cash Account Cash Account', '2025-07-23', '2025-07-23 23:38:11', 3, 'App\\Models\\Payment', '2025-07-23 23:38:11', '2025-07-29 12:53:02', '2025-07-29 06:53:02'),
(10, 1, 2, 1, 250.00, 889.20, 0.00, 1, NULL, 'Purchase Invoice ', '2025-07-23', '2025-07-23 23:38:59', 3, 'App\\Models\\Purchase', '2025-07-23 23:38:59', '2025-07-23 23:38:59', NULL),
(12, 1, 2, 1, 889.20, 0.00, NULL, 3, NULL, 'Purchase Return', '2025-07-24', '2025-07-24 12:15:37', 5, 'App\\Models\\PurchaseReturn', '2025-07-24 12:15:37', '2025-07-24 12:15:37', NULL),
(13, 1, 2, 1, 177.84, 177.84, NULL, 4, 'Damage', 'Purchase Return', '2025-07-24', '2025-07-24 12:26:18', 6, 'App\\Models\\PurchaseReturn', '2025-07-24 12:26:18', '2025-07-24 12:26:18', NULL),
(14, 1, 2, 2, 0.00, 0.00, NULL, 0, NULL, 'Previous Due', '2025-07-24', '2025-07-24 12:30:53', 0, '', '2025-07-24 12:30:53', '2025-07-24 12:30:53', NULL),
(15, 1, 2, 2, 0.00, 3597.12, 0.00, 1, NULL, 'Purchase Invoice', '2025-07-24', '2025-07-24 12:31:27', 5, 'App\\Models\\Purchase', '2025-07-24 12:31:27', '2025-07-24 12:31:27', NULL),
(16, 1, 2, 2, 452.52, 452.52, NULL, 4, 'Purchase Return', 'Purchase Return', '2025-07-24', '2025-07-24 12:37:05', 7, 'App\\Models\\PurchaseReturn', '2025-07-24 12:37:05', '2025-07-24 12:37:05', NULL),
(17, 1, 2, 2, 411.12, 0.00, NULL, 3, NULL, 'Purchase Return', '2025-07-24', '2025-07-24 13:00:00', 8, 'App\\Models\\PurchaseReturn', '2025-07-24 13:00:00', '2025-07-29 12:52:55', '2025-07-29 06:52:55'),
(18, 1, 2, 2, 7.00, 7.00, 0.00, 1, NULL, 'Damage Return', '2025-07-24', '2025-07-24 17:17:30', 4, 'App\\Models\\DamageReturn', '2025-07-24 17:17:30', '2025-07-24 17:17:30', NULL),
(19, 1, 2, 2, 6.92, 7.92, 0.00, 1, NULL, 'Damage Return', '2025-07-24', '2025-07-24 17:22:30', 5, 'App\\Models\\DamageReturn', '2025-07-24 17:22:30', '2025-07-29 12:49:49', '2025-07-29 06:49:49'),
(20, 1, 2, 2, 210.00, 0.00, NULL, 4, NULL, 'Commission Receive', '2025-07-24', '2025-07-24 17:29:27', 1, 'App\\Models\\Commission', '2025-07-24 17:29:27', '2025-07-24 17:29:27', NULL),
(21, 1, 2, 2, 2500.00, 2850.00, 50.00, 1, 'Notes', 'Purchase Invoice', '2025-07-26', '2025-07-26 15:31:55', 6, 'App\\Models\\Purchase', '2025-07-26 15:31:55', '2025-07-29 12:52:47', '2025-07-29 06:52:47'),
(22, 1, 2, 2, 0.00, 2095.68, 0.00, 1, NULL, 'Purchase Invoice', '2025-07-26', '2025-07-26 16:16:24', 7, 'App\\Models\\Purchase', '2025-07-26 16:16:24', '2025-07-26 16:17:51', '2025-07-26 10:17:51'),
(23, 1, 2, 1, 2500.00, 4226.88, 6.88, 1, 'For Test', 'Purchase Invoice', '2025-07-27', '2025-07-27 17:27:35', 8, 'App\\Models\\Purchase', '2025-07-27 17:27:35', '2025-07-27 17:32:26', '2025-07-27 11:32:26'),
(24, 1, 2, 2, 2500.00, 4600.40, 100.00, 1, 'hhhhhh', 'Purchase Invoice', '2025-07-27', '2025-07-27 17:40:59', 9, 'App\\Models\\Purchase', '2025-07-27 17:41:00', '2025-07-27 17:46:34', '2025-07-27 11:46:34'),
(25, 1, 2, 2, 185.76, 185.76, 0.00, 1, NULL, 'Damage Return', '2025-07-28', '2025-07-28 12:59:08', 6, 'App\\Models\\DamageReturn', '2025-07-28 12:59:08', '2025-07-28 13:08:02', '2025-07-28 07:08:02'),
(26, 1, 2, 2, 185.76, 0.00, 0.00, 22, NULL, 'Damage Return', '2025-07-28', '2025-07-28 13:12:31', 7, 'App\\Models\\DamageReturn', '2025-07-28 13:12:31', '2025-07-28 13:14:20', '2025-07-28 07:14:20'),
(27, 1, 2, 2, 25.00, 0.00, NULL, 2, NULL, 'Supplier Payment By : Brac Bank Ltd 6103104591384002', '2025-07-28', '2025-07-28 14:01:03', 6, 'App\\Models\\Payment', '2025-07-28 14:01:03', '2025-07-28 14:02:13', '2025-07-28 08:02:13'),
(28, 1, 2, 2, 25.00, 25.00, NULL, 4, NULL, 'Commission Receive', '2025-07-28', '2025-07-28 18:05:33', 2, 'App\\Models\\Commission', '2025-07-28 18:05:33', '2025-07-28 18:06:26', '2025-07-28 12:06:26'),
(29, 1, 2, 2, 100.00, 0.00, NULL, 4, NULL, 'Commission Receive', '2025-07-28', '2025-07-28 18:07:16', 3, 'App\\Models\\Commission', '2025-07-28 18:07:16', '2025-07-28 18:07:49', '2025-07-28 12:07:49'),
(30, 1, 2, 2, 1080.00, 0.00, NULL, 3, 'Damage Product', 'Purchase Return', '2025-07-29', '2025-07-29 11:25:21', 9, 'App\\Models\\PurchaseReturn', '2025-07-29 11:25:21', '2025-07-29 11:53:18', '2025-07-29 05:53:18'),
(31, 1, 2, 2, 1620.00, 1620.00, NULL, 4, 'Damage', 'Purchase Return', '2025-07-29', '2025-07-29 11:57:20', 10, 'App\\Models\\PurchaseReturn', '2025-07-29 11:57:20', '2025-07-29 11:58:55', '2025-07-29 05:58:55'),
(32, 1, 2, 2, 0.00, 622.44, 0.00, 1, NULL, 'Purchase Invoice', '2025-07-31', '2025-07-31 16:01:02', 10, 'App\\Models\\Purchase', '2025-07-31 16:01:03', '2025-07-31 16:01:03', NULL),
(33, 1, 2, 1, 0.00, 622.44, 0.00, 1, NULL, 'Purchase Invoice ', '2025-07-31', '2025-07-31 16:49:13', 11, 'App\\Models\\Purchase', '2025-07-31 16:49:13', '2025-07-31 16:49:13', NULL),
(34, 1, 2, 2, 157.56, 0.00, NULL, 4, NULL, 'Commission Receive', '2025-08-02', '2025-08-02 15:52:33', 4, 'App\\Models\\Commission', '2025-08-02 15:52:33', '2025-08-02 15:52:33', NULL),
(35, 2, 2, 2, 1000.00, 1000.00, NULL, 4, NULL, 'Commission Receive', '2025-08-02', '2025-08-02 15:54:01', 5, 'App\\Models\\Commission', '2025-08-02 15:54:01', '2025-08-02 15:54:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `unit_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `branch_id`, `user_id`, `unit_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Piece', 1, '2025-07-17 21:08:31', '2025-07-17 21:08:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `number` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `father_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `present_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `permanent_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL,
  `join_date` date DEFAULT NULL,
  `salary_amount` decimal(15,2) NOT NULL,
  `degree_id` bigint UNSIGNED DEFAULT NULL,
  `nid_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nid` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_nid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `balance` decimal(20,4) NOT NULL DEFAULT '0.0000'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `branch_id`, `name`, `email`, `number`, `email_verified_at`, `password`, `type`, `remember_token`, `created_at`, `updated_at`, `deleted_at`, `father_name`, `mother_name`, `present_address`, `permanent_address`, `status`, `join_date`, `salary_amount`, `degree_id`, `nid_file`, `nid`, `note`, `img`, `contact_name`, `contact_number`, `contact_nid`, `balance`) VALUES
(2, 1, 'Admin', 'admin@gmail.com', '', NULL, '$2y$10$lxh0Dfx/T0DmOxRGemMbqO7d.Rc8W2uOo6araZsX2UkN0GiVPA2TS', 'admin', 'GtFLjIPYHDnmx15p6BUkxiRdnDg4LyFEFQB7U9NdrnfBlqiuzQatvXnhNRsC', '2023-09-23 00:08:01', '2024-09-27 14:24:27', NULL, '', '', '', '', 0, NULL, 0.00, NULL, '', '', '', '', '', '', '', 0.0000),
(14, 1, 'Md Siam Uddin', 'staff@gmail.com', '01710450614', NULL, '', 'user', NULL, '2025-07-17 15:10:36', '2025-07-29 06:52:24', NULL, NULL, NULL, 'staff', NULL, 1, '2025-07-17', 2500.00, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, 8501.0000),
(15, 1, 'Rowan Maddox', 'bunefyj@mailinator.com', '57', NULL, '', 'user', NULL, '2025-07-24 07:32:59', '2025-07-28 07:35:40', NULL, 'Eve Hancock', 'Latifah Arnold', 'Quo sunt qui volupt', 'Dolore labore cumque', 1, '1970-12-11', 20000.00, 1, '1753342379_nid.jpg', '993', 'Porro aperiam quo in', NULL, 'Preston Vargas', '843', '877', 74.0000),
(16, 1, 'Hiram Strickland', 'jyfujelyf@mailinator.com', '874', NULL, '', 'user', NULL, '2025-07-27 09:26:44', '2025-07-27 10:25:41', NULL, 'Stephanie Raymond', 'Moses Harding', 'Sapiente aliquid qua', 'Esse sunt est est', 1, '1983-10-09', 18.00, 1, '1753608404_nid.jpg', '86', 'Ipsa debitis aut su', NULL, 'Lucius Luna', '346', '293', 32.0000);

-- --------------------------------------------------------

--
-- Table structure for table `user_has_permissions`
--

CREATE TABLE `user_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_has_roles`
--

CREATE TABLE `user_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `areas_name_unique` (`name`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `foreign_areas_branch_id` (`branch_id`);

--
-- Indexes for table `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_banks_user_id` (`user_id`),
  ADD KEY `foreign_banks_branch_id` (`branch_id`);

--
-- Indexes for table `bank_transactions`
--
ALTER TABLE `bank_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foregin_key_bank_transactions_bank_id` (`bank_id`),
  ADD KEY `foregin_key_bank_transactions_user_id` (`user_id`),
  ADD KEY `foregin_key_bank_transactions_branch_id` (`branch_id`);

--
-- Indexes for table `borrows`
--
ALTER TABLE `borrows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_borrows_branch_id` (`branch_id`);

--
-- Indexes for table `borrow_histories`
--
ALTER TABLE `borrow_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_borrow_histories_branch_id` (`branch_id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_user_id_foreign` (`user_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_brands_branch_id` (`branch_id`);

--
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_campaigns_branch_id` (`branch_id`);

--
-- Indexes for table `campaign_products`
--
ALTER TABLE `campaign_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_campaign_products_branch_id` (`branch_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_categories_branch_id` (`branch_id`);

--
-- Indexes for table `claims`
--
ALTER TABLE `claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_claims_branch_id` (`branch_id`);

--
-- Indexes for table `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_collections_branch_id` (`branch_id`);

--
-- Indexes for table `commissions`
--
ALTER TABLE `commissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_commissions_branch_id` (`branch_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_companies_branch_id` (`branch_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customers_area_id_foreign` (`area_id`),
  ADD KEY `customers_user_id_foreign` (`user_id`),
  ADD KEY `foreign_customers_branch_id` (`branch_id`);

--
-- Indexes for table `customer_ledgers`
--
ALTER TABLE `customer_ledgers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_customer_ledgers_branch_id` (`branch_id`);

--
-- Indexes for table `damages`
--
ALTER TABLE `damages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `damages_user_id_foreign` (`user_id`),
  ADD KEY `damages_company_id_foreign` (`company_id`),
  ADD KEY `damage_product_foreign` (`product_id`),
  ADD KEY `foreign_damages_branch_id` (`branch_id`);

--
-- Indexes for table `damage_returns`
--
ALTER TABLE `damage_returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `damage_return_products`
--
ALTER TABLE `damage_return_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `damage_return_products_damage_return_id_foreign` (`damage_return_id`),
  ADD KEY `foreign_damage_return_products_branch_id` (`branch_id`);

--
-- Indexes for table `damage_stocks`
--
ALTER TABLE `damage_stocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `damage_stocks_user_id_foreign` (`user_id`),
  ADD KEY `damage_stock_company` (`company_id`),
  ADD KEY `damage_stock_product_foreign` (`product_id`);

--
-- Indexes for table `degrees`
--
ALTER TABLE `degrees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `degrees_user_id_foreign` (`user_id`),
  ADD KEY `foreign_degrees_branch_id` (`branch_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_expenses_bank_id` (`bank_id`),
  ADD KEY `foreign_expenses_branch_id` (`branch_id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_expense_categories_branch_id` (`branch_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `investors`
--
ALTER TABLE `investors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_investors_branch_id` (`branch_id`);

--
-- Indexes for table `investor_ledgers`
--
ALTER TABLE `investor_ledgers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_investor_ledgers_branch_id` (`branch_id`);

--
-- Indexes for table `invest_histories`
--
ALTER TABLE `invest_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_invest_histories_branch_id` (`branch_id`);

--
-- Indexes for table `local_sales`
--
ALTER TABLE `local_sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `local_sales_user_id_foreign` (`user_id`),
  ADD KEY `foreign_local_sales_branch_id` (`branch_id`);

--
-- Indexes for table `local_sale_products`
--
ALTER TABLE `local_sale_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `local_sale_products_local_sale_id_foreign` (`local_sale_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `months`
--
ALTER TABLE `months`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `opening_stocks`
--
ALTER TABLE `opening_stocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `color_id` (`color_id`),
  ADD KEY `foreign_opening_stocks_branch_id` (`branch_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foregin_key_payments_bank_id` (`bank_id`),
  ADD KEY `foregin_key_payments_purchase_id` (`purchase_id`),
  ADD KEY `foregin_key_payments_supplier_id` (`supplier_id`),
  ADD KEY `foregin_key_payments_user_id` (`user_id`),
  ADD KEY `foreign_payments_branch_id` (`branch_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permission_categories`
--
ALTER TABLE `permission_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `pettycashes`
--
ALTER TABLE `pettycashes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_products_category_id` (`category_id`),
  ADD KEY `foreign_products_company_id` (`company_id`),
  ADD KEY `foreign_products_branch_id` (`branch_id`);

--
-- Indexes for table `product_ledgers`
--
ALTER TABLE `product_ledgers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactionable_index` (`transactionable_id`,`transactionable_type`),
  ADD KEY `product_ledger_product_id_foreign` (`product_id`),
  ADD KEY `product_ledger_user_id_foreign` (`user_id`),
  ADD KEY `foreign_product_ledgers_branch_id` (`branch_id`);

--
-- Indexes for table `product_serials`
--
ALTER TABLE `product_serials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_product_serials_branch_id` (`branch_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_purchases_branch_id` (`branch_id`);

--
-- Indexes for table `purchase_products`
--
ALTER TABLE `purchase_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_purchase_products_product_id` (`product_id`);

--
-- Indexes for table `purchase_returns`
--
ALTER TABLE `purchase_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_purchase_returns_branch_id` (`branch_id`);

--
-- Indexes for table `purchase_return_products`
--
ALTER TABLE `purchase_return_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `salaries`
--
ALTER TABLE `salaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salaries_staff_id_foreign` (`staff_id`),
  ADD KEY `salaries_user_id_foreign` (`user_id`),
  ADD KEY `foreign_salaries_branch_id` (`branch_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_sales_area_id` (`area_id`),
  ADD KEY `foreign_sales_staff_id` (`staff_id`),
  ADD KEY `foreign_sales_user_id` (`user_id`),
  ADD KEY `foreign_sales_branch_id` (`branch_id`);

--
-- Indexes for table `sale_products`
--
ALTER TABLE `sale_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_sale_products_company_id` (`company_id`),
  ADD KEY `foreign_sale_products_product_id` (`product_id`),
  ADD KEY `foreign_sale_products_sale_id` (`sale_id`);

--
-- Indexes for table `sale_returns`
--
ALTER TABLE `sale_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_sale_returns_branch_id` (`branch_id`);

--
-- Indexes for table `sale_return_products`
--
ALTER TABLE `sale_return_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_collections`
--
ALTER TABLE `staff_collections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_staff_collections_branch_id` (`branch_id`);

--
-- Indexes for table `staff_ledgers`
--
ALTER TABLE `staff_ledgers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_staff_ledgers_staff_id` (`staff_id`),
  ADD KEY `foreign_staff_ledgers_sale_id` (`sale_id`),
  ADD KEY `foreign_staff_ledgers_user_id` (`user_id`),
  ADD KEY `foreign_staff_ledgers_collection_id` (`collection_id`),
  ADD KEY `foreign_staff_ledgers_branch_id` (`branch_id`);

--
-- Indexes for table `staff_salaries`
--
ALTER TABLE `staff_salaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_salaries_user_id_foreign` (`user_id`),
  ADD KEY `staff_salaries_staff_id_foreign` (`staff_id`),
  ADD KEY `foreign_staff_salaries_branch_id` (`branch_id`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `foreign_stocks_branch_id` (`branch_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_ledgers`
--
ALTER TABLE `supplier_ledgers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_supplier_ledgers_branch_id` (`branch_id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `foreign_units_branch_id` (`branch_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_foreign_degree_id` (`degree_id`),
  ADD KEY `foreign_users_branch_id` (`branch_id`);

--
-- Indexes for table `user_has_permissions`
--
ALTER TABLE `user_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`user_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`user_id`,`model_type`);

--
-- Indexes for table `user_has_roles`
--
ALTER TABLE `user_has_roles`
  ADD PRIMARY KEY (`role_id`,`user_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`user_id`,`model_type`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `areas`
--
ALTER TABLE `areas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `banks`
--
ALTER TABLE `banks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bank_transactions`
--
ALTER TABLE `bank_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `borrows`
--
ALTER TABLE `borrows`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `borrow_histories`
--
ALTER TABLE `borrow_histories`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `claims`
--
ALTER TABLE `claims`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `collections`
--
ALTER TABLE `collections`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `commissions`
--
ALTER TABLE `commissions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customer_ledgers`
--
ALTER TABLE `customer_ledgers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `damages`
--
ALTER TABLE `damages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `damage_returns`
--
ALTER TABLE `damage_returns`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `damage_return_products`
--
ALTER TABLE `damage_return_products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `damage_stocks`
--
ALTER TABLE `damage_stocks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `degrees`
--
ALTER TABLE `degrees`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `investors`
--
ALTER TABLE `investors`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `investor_ledgers`
--
ALTER TABLE `investor_ledgers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `invest_histories`
--
ALTER TABLE `invest_histories`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `local_sales`
--
ALTER TABLE `local_sales`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `local_sale_products`
--
ALTER TABLE `local_sale_products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `months`
--
ALTER TABLE `months`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `opening_stocks`
--
ALTER TABLE `opening_stocks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permission_categories`
--
ALTER TABLE `permission_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pettycashes`
--
ALTER TABLE `pettycashes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `product_ledgers`
--
ALTER TABLE `product_ledgers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=231;

--
-- AUTO_INCREMENT for table `product_serials`
--
ALTER TABLE `product_serials`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `purchase_products`
--
ALTER TABLE `purchase_products`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `purchase_returns`
--
ALTER TABLE `purchase_returns`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `purchase_return_products`
--
ALTER TABLE `purchase_return_products`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salaries`
--
ALTER TABLE `salaries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `sale_products`
--
ALTER TABLE `sale_products`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `sale_returns`
--
ALTER TABLE `sale_returns`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sale_return_products`
--
ALTER TABLE `sale_return_products`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff_collections`
--
ALTER TABLE `staff_collections`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staff_ledgers`
--
ALTER TABLE `staff_ledgers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `staff_salaries`
--
ALTER TABLE `staff_salaries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `supplier_ledgers`
--
ALTER TABLE `supplier_ledgers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `areas`
--
ALTER TABLE `areas`
  ADD CONSTRAINT `foreign_areas_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `banks`
--
ALTER TABLE `banks`
  ADD CONSTRAINT `foreign_banks_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `foreign_banks_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `bank_transactions`
--
ALTER TABLE `bank_transactions`
  ADD CONSTRAINT `foregin_key_bank_transactions_bank_id` FOREIGN KEY (`bank_id`) REFERENCES `banks` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `foregin_key_bank_transactions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `borrows`
--
ALTER TABLE `borrows`
  ADD CONSTRAINT `foreign_borrows_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `borrow_histories`
--
ALTER TABLE `borrow_histories`
  ADD CONSTRAINT `foreign_borrow_histories_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `branches`
--
ALTER TABLE `branches`
  ADD CONSTRAINT `branch_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `brands`
--
ALTER TABLE `brands`
  ADD CONSTRAINT `foreign_brands_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD CONSTRAINT `foreign_campaigns_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `campaign_products`
--
ALTER TABLE `campaign_products`
  ADD CONSTRAINT `foreign_campaign_products_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `foreign_categories_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `claims`
--
ALTER TABLE `claims`
  ADD CONSTRAINT `foreign_claims_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `collections`
--
ALTER TABLE `collections`
  ADD CONSTRAINT `foreign_collections_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `commissions`
--
ALTER TABLE `commissions`
  ADD CONSTRAINT `foreign_commissions_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `foreign_companies_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_area_id_foreign` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `foreign_customers_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `customer_ledgers`
--
ALTER TABLE `customer_ledgers`
  ADD CONSTRAINT `foreign_customer_ledgers_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `damages`
--
ALTER TABLE `damages`
  ADD CONSTRAINT `damage_product_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `damages_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `damages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `foreign_damages_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `damage_return_products`
--
ALTER TABLE `damage_return_products`
  ADD CONSTRAINT `damage_return_products_damage_return_id_foreign` FOREIGN KEY (`damage_return_id`) REFERENCES `damage_returns` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `foreign_damage_return_products_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `damage_stocks`
--
ALTER TABLE `damage_stocks`
  ADD CONSTRAINT `damage_stock_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `damage_stock_product_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `damage_stocks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `degrees`
--
ALTER TABLE `degrees`
  ADD CONSTRAINT `degrees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `foreign_degrees_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `foreign_expenses_bank_id` FOREIGN KEY (`bank_id`) REFERENCES `banks` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `foreign_expenses_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD CONSTRAINT `foreign_expense_categories_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `investors`
--
ALTER TABLE `investors`
  ADD CONSTRAINT `foreign_investors_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `investor_ledgers`
--
ALTER TABLE `investor_ledgers`
  ADD CONSTRAINT `foreign_investor_ledgers_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `invest_histories`
--
ALTER TABLE `invest_histories`
  ADD CONSTRAINT `foreign_invest_histories_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `local_sales`
--
ALTER TABLE `local_sales`
  ADD CONSTRAINT `foreign_local_sales_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `local_sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `local_sale_products`
--
ALTER TABLE `local_sale_products`
  ADD CONSTRAINT `local_sale_products_local_sale_id_foreign` FOREIGN KEY (`local_sale_id`) REFERENCES `local_sales` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `opening_stocks`
--
ALTER TABLE `opening_stocks`
  ADD CONSTRAINT `foreign_opening_stocks_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `foreign_payments_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `foreign_products_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `product_ledgers`
--
ALTER TABLE `product_ledgers`
  ADD CONSTRAINT `foreign_product_ledgers_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `product_serials`
--
ALTER TABLE `product_serials`
  ADD CONSTRAINT `foreign_product_serials_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `foreign_purchases_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `purchase_returns`
--
ALTER TABLE `purchase_returns`
  ADD CONSTRAINT `foreign_purchase_returns_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `salaries`
--
ALTER TABLE `salaries`
  ADD CONSTRAINT `foreign_salaries_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `foreign_sales_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `sale_products`
--
ALTER TABLE `sale_products`
  ADD CONSTRAINT `foreign_sale_products_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `sale_returns`
--
ALTER TABLE `sale_returns`
  ADD CONSTRAINT `foreign_sale_returns_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `staff_collections`
--
ALTER TABLE `staff_collections`
  ADD CONSTRAINT `foreign_staff_collections_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `staff_ledgers`
--
ALTER TABLE `staff_ledgers`
  ADD CONSTRAINT `foreign_staff_ledgers_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `staff_salaries`
--
ALTER TABLE `staff_salaries`
  ADD CONSTRAINT `foreign_staff_salaries_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `stocks`
--
ALTER TABLE `stocks`
  ADD CONSTRAINT `foreign_stocks_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `supplier_ledgers`
--
ALTER TABLE `supplier_ledgers`
  ADD CONSTRAINT `foreign_supplier_ledgers_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `units`
--
ALTER TABLE `units`
  ADD CONSTRAINT `foreign_units_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `foreign_users_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
