-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 06:22 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `databse_ocn`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_user_payment_address`
--

CREATE TABLE `add_user_payment_address` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `wallet_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_user_payment_address`
--

INSERT INTO `add_user_payment_address` (`id`, `user_id`, `name`, `wallet_address`, `created_at`, `updated_at`) VALUES
(1, 8, 'USDT-TRC20-TRX', 'TY9h7s4aQ2hX4N8b4C1Jv2L3pW4ZmR7sT1', '2024-07-14 08:20:01', '2024-07-14 08:20:01'),
(2, 9, 'USDT-TRC20-TRX', 'XXXXXXX878888iyuiyiuyiu', '2024-07-30 15:39:22', '2024-07-30 15:39:22'),
(3, 34, 'USDT-TRC20-TRX', 'TRjE1H8dxypKM1NZRdysbs9wo7huR4bdNz', '2024-08-04 18:58:13', '2024-08-04 18:58:13'),
(4, 3, 'USDT-TRC20-TRX', 'xcvxcvxc', '2025-06-05 17:46:09', '2025-06-05 17:46:09');

-- --------------------------------------------------------

--
-- Table structure for table `boost_boot_setting`
--

CREATE TABLE `boost_boot_setting` (
  `id` int(11) NOT NULL,
  `mining_categogy_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `total_seconds` int(11) DEFAULT NULL,
  `hours` int(11) DEFAULT NULL,
  `level_cost` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `boost_boot_setting`
--

INSERT INTO `boost_boot_setting` (`id`, `mining_categogy_id`, `name`, `total_seconds`, `hours`, `level_cost`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Level-1', 3600, 1, 0, 1, '2024-07-17 12:39:05', '2024-07-19 14:01:15'),
(2, 1, 'Level-2', 43200, 12, 1, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(3, 1, 'Level-3', 86400, 24, 2, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(4, 1, 'Level-4', 403200, 2880, 10, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(5, 2, 'Level-1', 7200, 2, 0, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(6, 2, 'Level-2', 43200, 12, 2, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(7, 2, 'Level-3', 86400, 24, 5, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(8, 2, 'Level-4', 403200, 2880, 15, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(9, 3, 'Level-1', 14400, 4, 0, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(10, 3, 'Level-2', 43200, 12, 8, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(11, 3, 'Level-3', 86400, 24, 15, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(12, 3, 'Level-4', 403200, 2880, 20, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(13, 4, 'Level-1', 21600, 6, 0, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(14, 4, 'Level-2', 43200, 12, 12, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(15, 4, 'Level-3', 86400, 24, 25, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05'),
(16, 4, 'Level-4', 403200, 2880, 30, 1, '2024-07-17 12:39:05', '2024-07-17 12:39:05');

-- --------------------------------------------------------

--
-- Table structure for table `boost_mining_setting`
--

CREATE TABLE `boost_mining_setting` (
  `id` int(11) NOT NULL,
  `mining_categogy_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `level_cost` int(11) DEFAULT NULL,
  `mining_per_seconds` int(11) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `boost_mining_setting`
--

INSERT INTO `boost_mining_setting` (`id`, `mining_categogy_id`, `name`, `level_cost`, `mining_per_seconds`, `sort`, `created_at`, `updated_at`, `status`) VALUES
(1, 1, 'Level-1', 0, 1, 1, '2024-07-16 13:33:31', '2024-07-19 13:25:01', 1),
(2, 1, 'Level-2', 2, 2, 2, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(3, 1, 'Level-3', 3, 3, 3, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(4, 1, 'Level-4', 4, 4, 4, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(5, 1, 'Level-5', 5, 5, 5, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(6, 1, 'Level-6', 6, 6, 6, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(7, 1, 'Level-7', 7, 7, 7, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(8, 1, 'Level-8', 8, 8, 8, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(9, 1, 'Level-9', 9, 9, 9, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(10, 1, 'Max', 10, 10, 10, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(11, 2, 'Level-1', 0, 2, 1, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(12, 2, 'Level-2', 2, 4, 2, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(13, 2, 'Level-3', 3, 6, 3, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(14, 2, 'Level-4', 4, 8, 4, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(15, 2, 'Level-5', 5, 10, 5, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(16, 2, 'Level-6', 6, 12, 6, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(17, 2, 'Level-7', 7, 14, 7, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(18, 2, 'Level-8', 8, 16, 8, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(19, 2, 'Level-9', 9, 18, 9, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(20, 2, 'Level-10', 10, 20, 10, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(21, 3, 'Level-1', 0, 4, 1, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(22, 3, 'Level-2', 2, 8, 2, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(23, 3, 'Level-3', 3, 12, 3, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(24, 3, 'Level-4', 4, 16, 4, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(25, 3, 'Level-5', 5, 20, 5, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(26, 3, 'Level-6', 6, 24, 6, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(27, 3, 'Level-7', 7, 28, 7, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(28, 3, 'Level-8', 8, 32, 8, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(29, 3, 'Level-9', 9, 36, 9, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(30, 3, 'Level-10', 10, 40, 10, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(31, 4, 'Level-1', 0, 6, 1, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(32, 4, 'Level-2', 2, 12, 2, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(33, 4, 'Level-3', 3, 18, 3, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(34, 4, 'Level-4', 4, 24, 4, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(35, 4, 'Level-5', 5, 30, 5, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(36, 4, 'Level-6', 6, 36, 6, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(37, 4, 'Level-7', 7, 42, 7, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(38, 4, 'Level-8', 8, 48, 8, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 1),
(39, 4, 'Level-9', 9, 54, 9, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 0),
(40, 4, 'Level-10', 10, 60, 10, '2024-07-16 13:33:31', '2024-07-16 13:33:31', 0);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `buy_token`
--

CREATE TABLE `buy_token` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `usdt_amount` double(10,2) DEFAULT NULL,
  `current_price` varchar(255) DEFAULT NULL COMMENT 'cp',
  `get_token` double(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categorys`
--

CREATE TABLE `categorys` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `percentage_amt` varchar(100) DEFAULT NULL COMMENT '%',
  `store_price` int(11) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `file` varchar(255) DEFAULT NULL,
  `bg_images` varchar(255) DEFAULT NULL,
  `store_images` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `mobile_view_class` varchar(255) DEFAULT NULL,
  `keyword` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `community`
--

CREATE TABLE `community` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `community`
--

INSERT INTO `community` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Community (English)', 'community-english', 1, '2024-05-28 14:05:53', '2024-05-28 14:05:53'),
(2, 'Community (Chinese)', 'community-chinese', 1, '2024-05-28 14:07:25', '2024-05-28 12:10:52'),
(3, 'Community (Arabic)', 'community-arabic', 1, '2024-05-28 14:07:25', '2024-05-28 12:10:52'),
(4, 'Community (Malasian)', 'community-malasian', 1, '2024-05-28 14:07:25', '2024-05-28 12:10:52'),
(5, 'Community (Hindi/Urdu)', 'community-hindi-urdu', 1, '2024-05-28 14:07:25', '2024-05-28 12:10:52');

-- --------------------------------------------------------

--
-- Table structure for table `countdown`
--

CREATE TABLE `countdown` (
  `id` int(11) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `currenttime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `countdown`
--

INSERT INTO `countdown` (`id`, `start_time`, `end_time`, `currenttime`) VALUES
(1, '2024-05-01 22:25:43', '2024-05-01 22:30:43', '2024-05-26 13:13:19');

-- --------------------------------------------------------

--
-- Table structure for table `country`
--

CREATE TABLE `country` (
  `id` int(11) NOT NULL,
  `shortname` varchar(3) NOT NULL,
  `name` varchar(150) NOT NULL,
  `phonecode` int(11) NOT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `country`
--

INSERT INTO `country` (`id`, `shortname`, `name`, `phonecode`, `status`) VALUES
(1, 'AF', 'Afghanistan', 93, 1),
(2, 'AL', 'Albania', 355, 1),
(3, 'DZ', 'Algeria', 213, 1),
(4, 'AS', 'American Samoa', 1684, 1),
(5, 'AD', 'Andorra', 376, 1),
(6, 'AO', 'Angola', 244, 1),
(7, 'AI', 'Anguilla', 1264, 1),
(8, 'AQ', 'Antarctica', 0, 1),
(9, 'AG', 'Antigua And Barbuda', 1268, 1),
(10, 'AR', 'Argentina', 54, 1),
(11, 'AM', 'Armenia', 374, 1),
(12, 'AW', 'Aruba', 297, 1),
(13, 'AU', 'Australia', 61, 1),
(14, 'AT', 'Austria', 43, 1),
(15, 'AZ', 'Azerbaijan', 994, 1),
(16, 'BS', 'Bahamas The', 1242, 1),
(17, 'BH', 'Bahrain', 973, 1),
(18, 'BD', 'Bangladesh', 880, 1),
(19, 'BB', 'Barbados', 1246, 1),
(20, 'BY', 'Belarus', 375, 1),
(21, 'BE', 'Belgium', 32, 1),
(22, 'BZ', 'Belize', 501, 1),
(23, 'BJ', 'Benin', 229, 1),
(24, 'BM', 'Bermuda', 1441, 1),
(25, 'BT', 'Bhutan', 975, 1),
(26, 'BO', 'Bolivia', 591, 1),
(27, 'BA', 'Bosnia and Herzegovina', 387, 1),
(28, 'BW', 'Botswana', 267, 1),
(29, 'BV', 'Bouvet Island', 0, 1),
(30, 'BR', 'Brazil', 55, 1),
(31, 'IO', 'British Indian Ocean Territory', 246, 1),
(32, 'BN', 'Brunei', 673, 1),
(33, 'BG', 'Bulgaria', 359, 1),
(34, 'BF', 'Burkina Faso', 226, 1),
(35, 'BI', 'Burundi', 257, 1),
(36, 'KH', 'Cambodia', 855, 1),
(37, 'CM', 'Cameroon', 237, 1),
(38, 'CA', 'Canada', 1, 1),
(39, 'CV', 'Cape Verde', 238, 1),
(40, 'KY', 'Cayman Islands', 1345, 1),
(41, 'CF', 'Central African Republic', 236, 1),
(42, 'TD', 'Chad', 235, 1),
(43, 'CL', 'Chile', 56, 1),
(44, 'CN', 'China', 86, 1),
(45, 'CX', 'Christmas Island', 61, 1),
(46, 'CC', 'Cocos (Keeling) Islands', 672, 1),
(47, 'CO', 'Colombia', 57, 1),
(48, 'KM', 'Comoros', 269, 1),
(49, 'CG', 'Republic Of The Congo', 242, 1),
(50, 'CD', 'Democratic Republic Of The Congo', 242, 1),
(51, 'CK', 'Cook Islands', 682, 1),
(52, 'CR', 'Costa Rica', 506, 1),
(53, 'CI', 'Cote D\'Ivoire (Ivory Coast)', 225, 1),
(54, 'HR', 'Croatia (Hrvatska)', 385, 1),
(55, 'CU', 'Cuba', 53, 1),
(56, 'CY', 'Cyprus', 357, 1),
(57, 'CZ', 'Czech Republic', 420, 1),
(58, 'DK', 'Denmark', 45, 1),
(59, 'DJ', 'Djibouti', 253, 1),
(60, 'DM', 'Dominica', 1767, 1),
(61, 'DO', 'Dominican Republic', 1809, 1),
(62, 'TP', 'East Timor', 670, 1),
(63, 'EC', 'Ecuador', 593, 1),
(64, 'EG', 'Egypt', 20, 1),
(65, 'SV', 'El Salvador', 503, 1),
(66, 'GQ', 'Equatorial Guinea', 240, 1),
(67, 'ER', 'Eritrea', 291, 1),
(68, 'EE', 'Estonia', 372, 1),
(69, 'ET', 'Ethiopia', 251, 1),
(70, 'XA', 'External Territories of Australia', 61, 1),
(71, 'FK', 'Falkland Islands', 500, 1),
(72, 'FO', 'Faroe Islands', 298, 1),
(73, 'FJ', 'Fiji Islands', 679, 1),
(74, 'FI', 'Finland', 358, 1),
(75, 'FR', 'France', 33, 1),
(76, 'GF', 'French Guiana', 594, 1),
(77, 'PF', 'French Polynesia', 689, 1),
(78, 'TF', 'French Southern Territories', 0, 1),
(79, 'GA', 'Gabon', 241, 1),
(80, 'GM', 'Gambia The', 220, 1),
(81, 'GE', 'Georgia', 995, 1),
(82, 'DE', 'Germany', 49, 1),
(83, 'GH', 'Ghana', 233, 1),
(84, 'GI', 'Gibraltar', 350, 1),
(85, 'GR', 'Greece', 30, 1),
(86, 'GL', 'Greenland', 299, 1),
(87, 'GD', 'Grenada', 1473, 1),
(88, 'GP', 'Guadeloupe', 590, 1),
(89, 'GU', 'Guam', 1671, 1),
(90, 'GT', 'Guatemala', 502, 1),
(91, 'XU', 'Guernsey and Alderney', 44, 1),
(92, 'GN', 'Guinea', 224, 1),
(93, 'GW', 'Guinea-Bissau', 245, 1),
(94, 'GY', 'Guyana', 592, 1),
(95, 'HT', 'Haiti', 509, 1),
(96, 'HM', 'Heard and McDonald Islands', 0, 1),
(97, 'HN', 'Honduras', 504, 1),
(98, 'HK', 'Hong Kong S.A.R.', 852, 1),
(99, 'HU', 'Hungary', 36, 1),
(100, 'IS', 'Iceland', 354, 1),
(101, 'IN', 'India', 91, 1),
(102, 'ID', 'Indonesia', 62, 1),
(103, 'IR', 'Iran', 98, 1),
(104, 'IQ', 'Iraq', 964, 1),
(105, 'IE', 'Ireland', 353, 1),
(106, 'IL', 'Israel', 972, 1),
(107, 'IT', 'Italy', 39, 1),
(108, 'JM', 'Jamaica', 1876, 1),
(109, 'JP', 'Japan', 81, 1),
(110, 'XJ', 'Jersey', 44, 1),
(111, 'JO', 'Jordan', 962, 1),
(112, 'KZ', 'Kazakhstan', 7, 1),
(113, 'KE', 'Kenya', 254, 1),
(114, 'KI', 'Kiribati', 686, 1),
(115, 'KP', 'Korea North', 850, 1),
(116, 'KR', 'Korea South', 82, 1),
(117, 'KW', 'Kuwait', 965, 1),
(118, 'KG', 'Kyrgyzstan', 996, 1),
(119, 'LA', 'Laos', 856, 1),
(120, 'LV', 'Latvia', 371, 1),
(121, 'LB', 'Lebanon', 961, 1),
(122, 'LS', 'Lesotho', 266, 1),
(123, 'LR', 'Liberia', 231, 1),
(124, 'LY', 'Libya', 218, 1),
(125, 'LI', 'Liechtenstein', 423, 1),
(126, 'LT', 'Lithuania', 370, 1),
(127, 'LU', 'Luxembourg', 352, 1),
(128, 'MO', 'Macau S.A.R.', 853, 1),
(129, 'MK', 'Macedonia', 389, 1),
(130, 'MG', 'Madagascar', 261, 1),
(131, 'MW', 'Malawi', 265, 1),
(132, 'MY', 'Malaysia', 60, 1),
(133, 'MV', 'Maldives', 960, 1),
(134, 'ML', 'Mali', 223, 1),
(135, 'MT', 'Malta', 356, 1),
(136, 'XM', 'Man (Isle of)', 44, 1),
(137, 'MH', 'Marshall Islands', 692, 1),
(138, 'MQ', 'Martinique', 596, 1),
(139, 'MR', 'Mauritania', 222, 1),
(140, 'MU', 'Mauritius', 230, 1),
(141, 'YT', 'Mayotte', 269, 1),
(142, 'MX', 'Mexico', 52, 1),
(143, 'FM', 'Micronesia', 691, 1),
(144, 'MD', 'Moldova', 373, 1),
(145, 'MC', 'Monaco', 377, 1),
(146, 'MN', 'Mongolia', 976, 1),
(147, 'MS', 'Montserrat', 1664, 1),
(148, 'MA', 'Morocco', 212, 1),
(149, 'MZ', 'Mozambique', 258, 1),
(150, 'MM', 'Myanmar', 95, 1),
(151, 'NA', 'Namibia', 264, 1),
(152, 'NR', 'Nauru', 674, 1),
(153, 'NP', 'Nepal', 977, 1),
(154, 'AN', 'Netherlands Antilles', 599, 1),
(155, 'NL', 'Netherlands The', 31, 1),
(156, 'NC', 'New Caledonia', 687, 1),
(157, 'NZ', 'New Zealand', 64, 1),
(158, 'NI', 'Nicaragua', 505, 1),
(159, 'NE', 'Niger', 227, 1),
(160, 'NG', 'Nigeria', 234, 1),
(161, 'NU', 'Niue', 683, 1),
(162, 'NF', 'Norfolk Island', 672, 1),
(163, 'MP', 'Northern Mariana Islands', 1670, 1),
(164, 'NO', 'Norway', 47, 1),
(165, 'OM', 'Oman', 968, 1),
(166, 'PK', 'Pakistan', 92, 1),
(167, 'PW', 'Palau', 680, 1),
(168, 'PS', 'Palestinian Territory Occupied', 970, 1),
(169, 'PA', 'Panama', 507, 1),
(170, 'PG', 'Papua new Guinea', 675, 1),
(171, 'PY', 'Paraguay', 595, 1),
(172, 'PE', 'Peru', 51, 1),
(173, 'PH', 'Philippines', 63, 1),
(174, 'PN', 'Pitcairn Island', 0, 1),
(175, 'PL', 'Poland', 48, 1),
(176, 'PT', 'Portugal', 351, 1),
(177, 'PR', 'Puerto Rico', 1787, 1),
(178, 'QA', 'Qatar', 974, 1),
(179, 'RE', 'Reunion', 262, 1),
(180, 'RO', 'Romania', 40, 1),
(181, 'RU', 'Russia', 70, 1),
(182, 'RW', 'Rwanda', 250, 1),
(183, 'SH', 'Saint Helena', 290, 1),
(184, 'KN', 'Saint Kitts And Nevis', 1869, 1),
(185, 'LC', 'Saint Lucia', 1758, 1),
(186, 'PM', 'Saint Pierre and Miquelon', 508, 1),
(187, 'VC', 'Saint Vincent And The Grenadines', 1784, 1),
(188, 'WS', 'Samoa', 684, 1),
(189, 'SM', 'San Marino', 378, 1),
(190, 'ST', 'Sao Tome and Principe', 239, 1),
(191, 'SA', 'Saudi Arabia', 966, 1),
(192, 'SN', 'Senegal', 221, 1),
(193, 'RS', 'Serbia', 381, 1),
(194, 'SC', 'Seychelles', 248, 1),
(195, 'SL', 'Sierra Leone', 232, 1),
(196, 'SG', 'Singapore', 65, 1),
(197, 'SK', 'Slovakia', 421, 1),
(198, 'SI', 'Slovenia', 386, 1),
(199, 'XG', 'Smaller Territories of the UK', 44, 1),
(200, 'SB', 'Solomon Islands', 677, 1),
(201, 'SO', 'Somalia', 252, 1),
(202, 'ZA', 'South Africa', 27, 1),
(203, 'GS', 'South Georgia', 0, 1),
(204, 'SS', 'South Sudan', 211, 1),
(205, 'ES', 'Spain', 34, 1),
(206, 'LK', 'Sri Lanka', 94, 1),
(207, 'SD', 'Sudan', 249, 1),
(208, 'SR', 'Suriname', 597, 1),
(209, 'SJ', 'Svalbard And Jan Mayen Islands', 47, 1),
(210, 'SZ', 'Swaziland', 268, 1),
(211, 'SE', 'Sweden', 46, 1),
(212, 'CH', 'Switzerland', 41, 1),
(213, 'SY', 'Syria', 963, 1),
(214, 'TW', 'Taiwan', 886, 1),
(215, 'TJ', 'Tajikistan', 992, 1),
(216, 'TZ', 'Tanzania', 255, 1),
(217, 'TH', 'Thailand', 66, 1),
(218, 'TG', 'Togo', 228, 1),
(219, 'TK', 'Tokelau', 690, 1),
(220, 'TO', 'Tonga', 676, 1),
(221, 'TT', 'Trinidad And Tobago', 1868, 1),
(222, 'TN', 'Tunisia', 216, 1),
(223, 'TR', 'Turkey', 90, 1),
(224, 'TM', 'Turkmenistan', 7370, 1),
(225, 'TC', 'Turks And Caicos Islands', 1649, 1),
(226, 'TV', 'Tuvalu', 688, 1),
(227, 'UG', 'Uganda', 256, 1),
(228, 'UA', 'Ukraine', 380, 1),
(229, 'AE', 'United Arab Emirates', 971, 1),
(230, 'GB', 'United Kingdom', 44, 1),
(231, 'US', 'United States', 1, 1),
(232, 'UM', 'United States Minor Outlying Islands', 1, 1),
(233, 'UY', 'Uruguay', 598, 1),
(234, 'UZ', 'Uzbekistan', 998, 1),
(235, 'VU', 'Vanuatu', 678, 1),
(236, 'VA', 'Vatican City State (Holy See)', 39, 1),
(237, 'VE', 'Venezuela', 58, 1),
(238, 'VN', 'Vietnam', 84, 1),
(239, 'VG', 'Virgin Islands (British)', 1284, 1),
(240, 'VI', 'Virgin Islands (US)', 1340, 1),
(241, 'WF', 'Wallis And Futuna Islands', 681, 1),
(242, 'EH', 'Western Sahara', 212, 1),
(243, 'YE', 'Yemen', 967, 1),
(244, 'YU', 'Yugoslavia', 38, 1),
(245, 'ZM', 'Zambia', 260, 1),
(246, 'ZW', 'Zimbabwe', 263, 1);

-- --------------------------------------------------------

--
-- Table structure for table `currency_type`
--

CREATE TABLE `currency_type` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currency_type`
--

INSERT INTO `currency_type` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'USDT-TRC20-TRX', 1, '2024-03-21 19:13:11', '2024-03-21 19:13:11'),
(2, 'USDT-ERC20', 1, '2024-03-21 19:13:11', '2024-03-21 19:13:11'),
(3, 'USDT-OMNI', 1, '2024-03-21 19:13:11', '2024-03-21 19:13:11'),
(4, 'BTC', 1, '2024-03-21 19:13:11', '2024-03-21 19:13:11'),
(5, 'LTC', 1, '2024-03-21 19:13:11', '2024-03-21 19:13:11'),
(6, 'ETH', 1, '2024-03-21 19:13:11', '2024-03-21 19:13:11'),
(7, 'TRX', 1, '2024-03-21 19:13:11', '2024-03-21 19:13:11'),
(8, 'ADA', 1, '2024-03-21 19:13:11', '2024-03-21 19:13:11');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `name` varchar(225) DEFAULT NULL,
  `addres` varchar(255) DEFAULT NULL,
  `email` varchar(225) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `entry_by` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `addres`, `email`, `phone`, `entry_by`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Bijon Ahmed', 'Dhaka', 'mdbijon@gmail.com', '5989899', NULL, 1, '2024-02-12 07:15:21', '2024-02-12 07:15:21'),
(4, 'Sumon Ahmed', 'Dhaka', 'sumon@gmail.com', '5748788', NULL, 1, '2024-02-12 07:20:35', '2024-02-12 07:20:35'),
(5, 'Robiul Islam', NULL, 'robiul@gmail.com', '2365989899', NULL, 1, '2024-02-12 07:31:40', '2024-02-12 07:31:40'),
(6, 'Mohammad Ibraheem', NULL, 'ibraheem@gmail.com', '5987999', NULL, 1, '2024-02-12 07:46:55', '2024-02-12 07:46:55');

-- --------------------------------------------------------

--
-- Table structure for table `customer_history`
--

CREATE TABLE `customer_history` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deposit`
--

CREATE TABLE `deposit` (
  `id` int(11) NOT NULL,
  `depositID` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `deposit_amount` double(10,2) DEFAULT NULL,
  `receivable_amount` double(10,2) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `to_crypto_wallet_address` varchar(255) DEFAULT NULL,
  `frm_wallet_address` varchar(255) DEFAULT NULL,
  `trxId` varchar(255) DEFAULT NULL,
  `depscription` text DEFAULT NULL,
  `wallet_address` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL COMMENT '0=Review,2=Reject,1=Approved',
  `approved_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `deposit`
--

INSERT INTO `deposit` (`id`, `depositID`, `user_id`, `deposit_amount`, `receivable_amount`, `payment_method`, `to_crypto_wallet_address`, `frm_wallet_address`, `trxId`, `depscription`, `wallet_address`, `status`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 'DEPOSIT.09a630e07af043e4cae879dd60db1cac', 1, 1001.00, 100.00, 'TRX(TRC20)', 'TKhvhGhUjkn1GzTZrpM9hwoMZhXaPt9iVt', 'Ggsfgdgdgdg', 'Ghfhfhfh', 'DEPOSIT.09a630e07af043e4cae879dd60db1cac', NULL, 1, 1, '2024-08-24 14:52:54', '2024-08-24 20:55:32'),
(2, 'DEPOSIT.54baf7f8288c87badf5f2dfb62baa1c3', 3, 1001.00, 1001.00, 'TRX(TRC20)', 'TPNPcdTMUnq9HS1ejeZzGf7BJukq3NscQV', 'TPNPcdTMUnq9HS1ejeZzGf7BJukq3Ns45F', 'TPNPcdTMUnq9HS1ejeZzGf7BJukq3NscQV', 'DEPOSIT.54baf7f8288c87badf5f2dfb62baa1c3', NULL, 1, 1, '2024-09-22 06:30:53', '2024-09-22 06:30:53'),
(3, 'DEPOSIT.18a4e1366eb78af25ed5cfc306e8f873', 4, 1001.00, NULL, 'TRX(TRC20)', 'TBhZ5ZyMbZjGpqYm8cxip9M2Nm3SjFeAgR', 'TBhZ5ZyMbZjGpqYm8cxip9M2Nm3SjFeAgR', 'TBhZ5ZyMbZjGpqYm8cxip9M2Nm3SjFeAgR', 'DEPOSIT.18a4e1366eb78af25ed5cfc306e8f873', NULL, 0, NULL, '2026-12-12 14:09:55', '2026-12-12 14:09:55');

-- --------------------------------------------------------

--
-- Table structure for table `expense_history`
--

CREATE TABLE `expense_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `business_type` varchar(255) DEFAULT NULL,
  `operation_type` varchar(255) DEFAULT NULL,
  `amount_type` varchar(255) DEFAULT NULL,
  `operation_amount` double(10,2) DEFAULT NULL,
  `charge_description` varchar(255) DEFAULT NULL,
  `operation_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `global_wallet_address`
--

CREATE TABLE `global_wallet_address` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `lock_unlock` int(11) NOT NULL COMMENT '1=lock,0=unlock',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `global_wallet_address`
--

INSERT INTO `global_wallet_address` (`id`, `name`, `status`, `lock_unlock`, `created_at`, `updated_at`) VALUES
(1, 'TJ1GEtjoXfy8kRmJvQ44ekEj8DeAVKMDqo', 1, 1, '2024-07-12 18:37:40', '2024-07-15 22:18:01'),
(2, 'TKpRQQeykiNPuTjy5vw8do1QK3G64U6VxR', 1, 1, '2024-07-12 18:37:49', '2024-07-16 17:44:30'),
(3, 'TPuP8UP5CRBG5RxGy4fSQ1xf69ft5iwDWP', 1, 1, '2024-07-12 18:37:49', '2024-08-05 00:04:36'),
(4, 'TKhvhGhUjkn1GzTZrpM9hwoMZhXaPt9iVt', 1, 1, '2024-07-12 18:37:49', '2024-08-24 20:52:40'),
(5, 'TPNPcdTMUnq9HS1ejeZzGf7BJukq3NscQV', 1, 1, '2024-07-12 18:37:49', '2024-09-22 12:30:29'),
(6, 'TBhZ5ZyMbZjGpqYm8cxip9M2Nm3SjFeAgR', 1, 1, '2024-07-12 18:37:49', '2026-12-12 08:09:06'),
(7, 'TSZHRpspB9vZyUnX2JvHVjDo8MhpiNLjz9', 1, 0, '2024-07-12 18:37:49', '2024-07-13 05:38:18'),
(8, 'TZBt8EZmyFdxnRy7nCDUuNE1LFisSTqkLh', 1, 0, '2024-07-12 18:37:49', '2024-07-13 06:16:18'),
(9, 'TNkpRg6Zy6pZAM4hbCQe8jt3XVqM6HRRU5', 1, 0, '2024-07-12 18:37:49', '2024-07-12 18:37:49'),
(10, 'TVp7PV8q3wSVKoj32DhpoMgH6Dd6SxN3jC', 1, 0, '2024-07-12 18:37:49', '2024-07-12 18:37:49'),
(11, 'TVp7PV8q3wSVKoj232DhpoMgH6Dd6SxN3jC', 1, 0, '2024-07-12 18:37:49', '2024-07-12 18:37:49'),
(12, 'TVp7PV8q3wSVKoj232DhpoMg2H6Dd6SxN3jC', 1, 0, '2024-07-12 18:37:49', '2024-07-12 18:37:49'),
(13, 'TVp7PV8q3wSVKoj23223DhpoMg2H6Dd6SxN3jC', 1, 0, '2024-07-12 18:37:49', '2024-07-12 18:37:49'),
(14, 'TVp7PV8q3wSVKoj232223DhpoMg2H6Dd6SxN3jC', 1, 0, '2024-07-12 18:37:49', '2024-07-12 18:37:49'),
(15, 'TVp7PV8q3wSVKoj232223DhpoM3g2H6Dd6SxN3jC', 1, 0, '2024-07-12 18:37:49', '2024-07-12 18:37:49'),
(16, 'TVp7PV8q3wSVKoj233DhpoM3g2H6Dd6SxN3jC', 1, 0, '2024-07-12 18:37:49', '2024-07-12 18:37:49'),
(17, 'dfsdfsfsfsadasdadasdsadasdasd', 1, 0, '2024-07-13 12:38:57', '2024-07-13 12:38:57'),
(18, '111111111###slfjldfjlsfjklskfl45', 1, 0, '2024-07-13 12:40:30', '2024-07-13 12:50:05');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `reserved_at` timestamp NULL DEFAULT NULL,
  `available_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kyc`
--

CREATE TABLE `kyc` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `cnicFrontFile` varchar(255) DEFAULT NULL,
  `cnicBackFile` varchar(255) DEFAULT NULL,
  `passportFile` varchar(255) DEFAULT NULL,
  `drivingFrontFile` varchar(255) DEFAULT NULL,
  `drivingBackFile` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 0 COMMENT '0=admin not approval\r\n1=admin approval',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kyc`
--

INSERT INTO `kyc` (`id`, `name`, `user_id`, `cnicFrontFile`, `cnicBackFile`, `passportFile`, `drivingFrontFile`, `drivingBackFile`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Passport', 3, '/backend/files/SPyPCYPQonMBSxIRaBBT.png', '/backend/files/dfkZiJapcM5xJx6dgod0.png', '/backend/files/DlJFWpYAej1jtSSRuGfd.png', NULL, NULL, 0, '2026-12-15 02:50:27', '2026-12-15 02:50:38');

-- --------------------------------------------------------

--
-- Table structure for table `loan_pay_history`
--

CREATE TABLE `loan_pay_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `referrance_name` varchar(255) DEFAULT NULL COMMENT 'table ',
  `last_id` int(11) DEFAULT NULL,
  `type` int(11) DEFAULT NULL COMMENT '1=Loan,2=Pay',
  `amount` double(10,2) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_request`
--

CREATE TABLE `loan_request` (
  `id` int(11) NOT NULL,
  `loan_id` int(11) DEFAULT NULL,
  `loan_value` float(10,2) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL COMMENT ' 	0=Review,2=Reject,1=Approved 	',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan_request`
--

INSERT INTO `loan_request` (`id`, `loan_id`, `loan_value`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1200.00, 9, 1, '2024-08-03 14:08:41', '2024-08-03 20:09:18'),
(2, 2, 800.00, 9, 1, '2024-08-03 14:08:46', '2024-08-03 20:09:13'),
(3, 3, 900.00, 9, 1, '2024-08-03 14:08:50', '2024-08-03 20:09:09'),
(4, 4, 10000.00, 9, 0, '2024-08-03 18:27:37', '2024-08-03 18:27:37'),
(5, 7, 1000.00, 9, 0, '2024-08-04 09:16:08', '2024-08-04 09:16:08'),
(6, 7, 1000.00, 3, 0, '2024-12-15 14:44:27', '2024-12-15 14:44:27'),
(7, 6, 2000.00, 3, 0, '2025-02-18 15:26:37', '2025-02-18 15:26:37'),
(8, 7, 1000.00, 4, 0, '2026-12-12 08:08:30', '2026-12-12 08:08:30'),
(9, 4, 10000.00, 3, 0, '2026-12-14 16:44:11', '2026-12-14 16:44:11'),
(10, 5, 5000.00, 3, 0, '2026-12-15 08:00:06', '2026-12-15 08:00:06');

-- --------------------------------------------------------

--
-- Table structure for table `loan_return_request`
--

CREATE TABLE `loan_return_request` (
  `id` int(11) NOT NULL,
  `loanID` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `deposit_amount` double(10,2) DEFAULT NULL,
  `receivable_amount` double(10,2) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `to_crypto_wallet_address` varchar(255) DEFAULT NULL,
  `frm_wallet_address` varchar(255) DEFAULT NULL,
  `trxId` varchar(255) DEFAULT NULL,
  `depscription` text DEFAULT NULL,
  `wallet_address` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL COMMENT '0=Review,2=Reject,1=Approved',
  `approved_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_return_request`
--

INSERT INTO `loan_return_request` (`id`, `loanID`, `user_id`, `deposit_amount`, `receivable_amount`, `payment_method`, `to_crypto_wallet_address`, `frm_wallet_address`, `trxId`, `depscription`, `wallet_address`, `status`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 'LOAN.d880067f879409df09ac50ba315707aa', 4, 1000.00, NULL, 'TRX(TRC20)', 'TBhZ5ZyMbZjGpqYm8cxip9M2Nm3SjFeAgR', 'TBhZ5ZyMbZjGpqYm8cxip9M2Nm3SjFeAgR', 'TBhZ5ZyMbZjGpqYm8cxip9M2Nm3SjFeAgR', 'LOAN.d880067f879409df09ac50ba315707aa', NULL, 0, NULL, '2026-12-12 14:09:23', '2026-12-12 14:09:23');

-- --------------------------------------------------------

--
-- Table structure for table `loan_settings`
--

CREATE TABLE `loan_settings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `thumnail_img` varchar(255) DEFAULT NULL,
  `value` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan_settings`
--

INSERT INTO `loan_settings` (`id`, `name`, `thumnail_img`, `value`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Request', '/backend/files/4d3135ZkZea12bmKZwkG.png', 100000, 1, '2024-08-01 16:44:27', '2024-08-04 00:13:53'),
(2, 'Request', '/backend/files/rlTW2ZIsv2uS8kSGwULc.png', 50000, 1, '2024-08-01 16:45:32', '2024-08-04 00:14:09'),
(3, 'Request', '/backend/files/AYFOR9MHv0vRP9yRIO6W.png', 20000, 1, '2024-08-01 16:45:32', '2024-08-04 00:14:23'),
(4, 'Request', '/backend/files/eUM7Up9pVeNly5muq5jl.png', 10000, 1, '2024-08-01 16:45:32', '2024-08-04 00:14:45'),
(5, 'Request', '/backend/files/vNumfAXQsN9hXvzwaU7q.png', 5000, 1, '2024-08-03 18:10:52', '2024-08-04 00:15:04'),
(6, 'Request', '/backend/files/qFC12VBoeMIgDjCZmICd.png', 2000, 1, '2024-08-03 18:12:12', '2024-08-04 00:15:25'),
(7, 'Request', '/backend/files/9yXcZ5B0IP6ywFo0kF1R.png', 1000, 1, '2024-08-03 18:12:32', '2024-08-04 00:15:38');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `method` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `manual_adjustment`
--

CREATE TABLE `manual_adjustment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `adjustment_type` int(11) DEFAULT NULL COMMENT '1=loan\r\n2=reward',
  `adjustment_amount` int(11) DEFAULT NULL,
  `detailed_remarks` varchar(255) DEFAULT NULL,
  `entry_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `community_slug` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `username`, `community_slug`, `message`, `created_at`, `updated_at`) VALUES
(1, 3, 'b@gmail.com', 'community-english', 'Hi', '2024-06-12 10:15:21', '2024-06-12 10:15:21'),
(2, 3, 'b@gmail.com', 'community-english', 'Boss', '2024-06-12 10:15:24', '2024-06-12 10:15:24'),
(3, 3, 'b@gmail.com', 'community-english', 'how are you', '2024-06-12 10:15:29', '2024-06-12 10:15:29'),
(4, 2, 'r@gmail.com', 'community-english', 'yes sir good', '2024-06-12 10:16:09', '2024-06-12 10:16:09'),
(5, 2, 'r@gmail.com', 'community-english', 'what about now', '2024-06-12 10:16:14', '2024-06-12 10:16:14'),
(6, 3, 'b@gmail.com', 'community-chinese', 'HI', '2024-06-12 10:16:39', '2024-06-12 10:16:39');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 2),
(3, '2019_08_19_000000_create_failed_jobs_table', 3),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 4),
(5, '2026_12_16_000000_create_mining_progress_table', 5),
(6, '2026_12_16_000001_add_reward_claim_to_mining_process_history', 6);

-- --------------------------------------------------------

--
-- Table structure for table `mininghistory`
--

CREATE TABLE `mininghistory` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `mining_date` date DEFAULT NULL,
  `mining_amount` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mining_categogy`
--

CREATE TABLE `mining_categogy` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `duration_in_hour` int(11) DEFAULT NULL,
  `minute` int(11) DEFAULT NULL,
  `second` int(11) DEFAULT NULL,
  `minining_amount_per_secnd` varchar(255) DEFAULT NULL,
  `daily_mining_amount` varchar(255) DEFAULT NULL,
  `mining_value_mention_at_hour` varchar(255) DEFAULT NULL,
  `offer_description` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `entry_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mining_categogy`
--

INSERT INTO `mining_categogy` (`id`, `name`, `slug`, `duration_in_hour`, `minute`, `second`, `minining_amount_per_secnd`, `daily_mining_amount`, `mining_value_mention_at_hour`, `offer_description`, `status`, `entry_by`, `created_at`, `updated_at`) VALUES
(1, 'Dolphin Digger', 'dolphin-digger', 4, 240, 14400, '1.00000000', '86400', '3600.00000000', 'Save $0.00 max mining $13 max mining 1 hour Live Support', 1, 1, '2024-05-25 12:33:49', '2025-02-18 20:05:06'),
(2, 'Shark Driller', 'shark-driller', 8, 480, 28800, '3.00000000', '259200', '21600.00000000', 'Save $0.00 max mining $13 max mining 1 hour Live Support', 1, 1, '2024-05-25 12:34:10', '2025-02-18 20:04:58'),
(3, 'Orca Drillmaster', 'orca-drillmaster', 12, 720, 43200, '5.00000000', '432000', '72000.00000000', 'Save $0.00 max mining $13 max mining 1 hour Live Support', 1, 1, '2024-05-25 12:34:29', '2025-02-18 20:04:51'),
(4, 'Whale Excavator', 'whale-excavator', 24, 1440, 86400, '10.00000000', '864000', '216000.00000000', 'Save $0.00 max mining $13 max mining 1 hour Live Support', 1, 1, '2024-05-25 12:34:57', '2025-02-18 20:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `mining_categogy_duration`
--

CREATE TABLE `mining_categogy_duration` (
  `id` int(11) NOT NULL,
  `mining_category_id` int(11) DEFAULT NULL,
  `packages_name` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `prices` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mining_categogy_duration`
--

INSERT INTO `mining_categogy_duration` (`id`, `mining_category_id`, `packages_name`, `duration`, `prices`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Dolphin Digger (30 Days)', '30', 10, 1, '2024-07-14 08:44:55', '2024-07-14 08:45:57'),
(2, 1, 'Dolphin Digger (60 Days)', '60', 18, 1, '2024-07-14 08:46:21', '2024-07-14 08:46:21'),
(3, 1, 'Dolphin Digger (90 Days)', '90', 25, 1, '2024-07-14 08:46:44', '2024-07-14 08:46:44'),
(4, 1, 'Dolphin Digger (120 Days)', '120', 32, 1, '2024-07-14 08:47:09', '2024-07-14 08:47:09'),
(5, 2, 'Shark Driller (30 Days)', '30', 20, 1, '2024-07-14 08:48:31', '2025-02-18 20:07:58'),
(6, 2, 'Shark Driller (60 Days)', '60', 36, 1, '2024-07-14 08:49:01', '2025-02-18 20:08:19'),
(7, 2, 'Shark Driller (90 Days)', '90', 50, 1, '2024-07-14 08:49:21', '2025-02-18 20:13:18'),
(8, 2, 'Shark Driller (120 Days)', '120', 64, 1, '2024-07-14 08:49:43', '2025-02-18 20:13:35'),
(9, 3, 'Orca Drillmaster (30 Days)', '30', 30, 1, '2024-07-14 08:50:56', '2025-02-18 20:11:38'),
(10, 3, 'Orca Drillmaster (60 Days)', '60', 54, 1, '2024-07-14 08:51:10', '2025-02-18 20:16:48'),
(11, 3, 'Orca Drillmaster (90 Days)', '90', 75, 1, '2024-07-14 08:51:25', '2025-02-18 20:16:55'),
(12, 3, 'Orca Drillmaster (120 Days)', '120', 96, 1, '2024-07-14 08:51:45', '2025-02-18 20:17:08'),
(13, 4, 'Whale Excavator (30 Days)', '30', 40, 1, '2024-07-14 08:52:35', '2025-02-18 20:17:24'),
(14, 4, 'Whale Excavator (60 Days)', '60', 72, 1, '2024-07-14 08:52:51', '2025-02-18 20:17:32'),
(15, 4, 'Whale Excavator (90 Days)', '90', 100, 1, '2024-07-14 08:53:13', '2025-02-18 20:17:40'),
(16, 4, 'Whale Excavator (120 Days)', '120', 128, 1, '2024-07-14 08:53:25', '2025-02-18 20:17:46');

-- --------------------------------------------------------

--
-- Table structure for table `mining_process_history`
--

CREATE TABLE `mining_process_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `mining_category_id` int(11) DEFAULT NULL,
  `boost_boot_setting_id` int(11) DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL COMMENT '1=active, 0=inactive',
  `claimed_at` timestamp NULL DEFAULT NULL,
  `reward_amount` decimal(30,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mining_process_history`
--

INSERT INTO `mining_process_history` (`id`, `user_id`, `start_time`, `end_time`, `duration`, `mining_category_id`, `boost_boot_setting_id`, `ip`, `status`, `claimed_at`, `reward_amount`, `created_at`, `updated_at`) VALUES
(1, 1, '2024-08-24 20:56:00', '2024-08-24 21:56:00', 1, 1, 0, '59.153.102.59', 0, NULL, NULL, '2024-08-24 14:56:00', '2024-08-25 01:22:43'),
(2, 1, '2024-08-25 01:22:43', '2024-08-25 02:22:43', 1, 1, 1, '59.153.102.59', 1, NULL, NULL, '2024-08-24 19:22:43', '2024-08-24 19:22:43'),
(3, 3, '2024-09-22 12:32:36', '2024-09-22 13:32:36', 1, 1, 0, '103.197.153.26', 0, NULL, NULL, '2024-09-22 06:32:36', '2026-12-16 14:11:34'),
(4, 3, '2024-12-15 20:42:22', '2024-12-15 21:42:22', 1, 1, 0, '103.197.153.26', 0, NULL, NULL, '2024-12-15 14:42:22', '2026-12-17 05:34:24'),
(5, 3, '2025-02-18 20:26:33', '2025-02-19 00:26:33', 4, 1, 0, '103.159.186.122', 0, NULL, NULL, '2025-02-18 14:26:33', '2026-12-17 05:34:24'),
(6, 3, '2025-02-18 20:47:51', '2025-02-19 08:47:51', 12, 1, 2, '103.159.186.122', 0, NULL, NULL, '2025-02-18 14:47:51', '2026-12-17 05:34:24'),
(7, 3, '2025-02-18 20:48:01', '2025-02-19 20:48:01', 24, 1, 3, '103.159.186.122', 0, NULL, NULL, '2025-02-18 14:48:01', '2026-12-17 05:34:24'),
(8, 3, '2025-02-18 20:52:32', '2025-02-19 04:52:32', 8, 2, 0, '103.159.186.122', 0, NULL, NULL, '2025-02-18 14:52:32', '2026-12-14 15:02:47'),
(9, 3, '2026-12-13 16:38:11', '2026-12-14 00:38:11', 8, 2, 0, '127.0.0.1', 1, NULL, NULL, '2026-12-13 16:38:11', '2026-12-13 16:38:11'),
(10, 3, '2026-12-13 16:39:28', '2026-12-13 20:39:28', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-13 16:39:28', '2026-12-17 05:34:24'),
(11, 3, '2026-12-13 16:39:30', '2026-12-13 20:39:30', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-13 16:39:30', '2026-12-17 05:34:24'),
(12, 3, '2026-12-14 10:30:48', '2026-12-14 14:30:48', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-14 10:30:48', '2026-12-17 05:34:24'),
(13, 3, '2026-12-14 11:24:47', '2026-12-14 19:24:47', 8, 2, 0, '127.0.0.1', 1, NULL, NULL, '2026-12-14 11:24:47', '2026-12-14 11:24:47'),
(14, 3, '2026-12-14 14:46:33', '2026-12-14 18:46:33', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-14 14:46:33', '2026-12-17 05:34:24'),
(15, 3, '2026-12-14 14:47:52', '2026-12-14 18:47:52', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-14 14:47:52', '2026-12-17 05:34:24'),
(16, 3, '2026-12-14 15:00:46', '2026-12-14 17:00:46', 2, 2, 5, '127.0.0.1', 1, NULL, NULL, '2026-12-14 15:00:46', '2026-12-14 15:00:46'),
(17, 3, '2026-12-14 15:01:03', '2026-12-15 03:01:03', 12, 2, 6, '127.0.0.1', 1, NULL, NULL, '2026-12-14 15:01:03', '2026-12-14 15:01:03'),
(18, 3, '2026-12-14 15:01:10', '2026-12-15 15:01:10', 24, 2, 7, '127.0.0.1', 1, NULL, NULL, '2026-12-14 15:01:10', '2026-12-14 15:01:10'),
(19, 3, '2026-12-14 15:02:47', '2027-04-13 15:02:47', 2880, 2, 8, '127.0.0.1', 1, NULL, NULL, '2026-12-14 15:02:47', '2026-12-14 15:02:47'),
(20, 3, '2026-12-15 02:49:23', '2026-12-15 06:49:23', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-15 02:49:23', '2026-12-17 05:34:24'),
(21, 3, '2026-12-15 11:50:57', '2026-12-15 15:50:57', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-15 11:50:57', '2026-12-17 05:34:24'),
(22, 3, '2026-12-15 11:51:11', '2026-12-15 15:51:11', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-15 11:51:11', '2026-12-17 05:34:24'),
(23, 3, '2026-12-15 11:51:11', '2026-12-15 15:51:11', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-15 11:51:11', '2026-12-17 05:34:24'),
(24, 3, '2026-12-15 11:51:11', '2026-12-15 15:51:11', 4, 1, 0, '127.0.0.1', 0, NULL, NULL, '2026-12-15 11:51:11', '2026-12-17 05:34:24'),
(25, 3, '2026-12-16 14:11:33', '2026-12-16 18:11:33', 4, 1, 0, '127.0.0.1', 0, '2026-12-17 05:34:24', 14400.00000000, '2026-12-16 14:11:34', '2026-12-17 05:34:24'),
(26, 1, '2026-12-16 15:07:19', '2026-12-16 16:07:19', 24, 1, 0, '127.0.0.1', 1, NULL, NULL, '2026-12-16 15:19:19', '2026-12-16 15:19:19'),
(28, 3, '2026-12-16 15:24:28', '2026-12-17 03:24:28', 12, 3, 0, '127.0.0.1', 0, '2026-12-17 05:34:37', 216000.00000000, '2026-12-16 15:24:28', '2026-12-17 05:34:37'),
(30, 3, '2026-12-16 16:15:52', '2026-12-17 16:15:52', 24, 4, 0, '127.0.0.1', 1, NULL, 864000.00000000, '2026-12-16 16:15:52', '2026-12-16 16:15:52');

-- --------------------------------------------------------

--
-- Table structure for table `mining_progress`
--

CREATE TABLE `mining_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `mining_history_id` bigint(20) UNSIGNED NOT NULL,
  `mining_category_id` bigint(20) UNSIGNED NOT NULL,
  `progress_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mining_progress`
--

INSERT INTO `mining_progress` (`id`, `user_id`, `mining_history_id`, `mining_category_id`, `progress_percent`, `created_at`, `updated_at`) VALUES
(1, 3, 25, 1, 100.00, '2026-12-16 15:17:26', '2026-12-17 05:31:44'),
(2, 3, 19, 2, 3.83, '2026-12-16 15:17:26', '2026-12-19 05:13:55'),
(4, 3, 28, 3, 100.00, '2026-12-16 15:24:48', '2026-12-17 05:31:45'),
(6, 3, 30, 4, 100.00, '2026-12-16 16:15:52', '2026-12-19 04:42:05');

-- --------------------------------------------------------

--
-- Table structure for table `mining_service_buy_history`
--

CREATE TABLE `mining_service_buy_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `purchase_by` int(11) DEFAULT NULL,
  `mining_category_id` int(11) DEFAULT NULL,
  `mining_category_duration_id` int(11) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `service_price` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mining_service_buy_history`
--

INSERT INTO `mining_service_buy_history` (`id`, `user_id`, `purchase_by`, `mining_category_id`, `mining_category_duration_id`, `duration`, `service_price`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 1, 1, '30', 10, '2024-08-24', '2024-09-24', NULL, '2024-08-24 14:55:50', '2024-08-24 14:55:50'),
(2, 3, NULL, 1, 1, '30', 10, '2024-09-22', '2024-10-22', NULL, '2024-09-22 06:31:55', '2024-09-22 06:31:55'),
(3, 3, NULL, 1, 1, '30', 10, '2024-12-15', '2025-01-15', NULL, '2024-12-15 14:42:01', '2024-12-15 14:42:01'),
(4, NULL, 3, 1, 1, '30', 10, '2024-12-24', '2025-01-24', NULL, '2024-12-24 16:24:43', '2024-12-24 16:24:43'),
(5, NULL, 3, 1, 1, '30', 10, '2025-02-11', '2025-03-11', NULL, '2025-02-11 13:56:19', '2025-02-11 13:56:19'),
(6, 3, NULL, 1, 1, '30', 10, '2025-02-18', '2025-03-18', NULL, '2025-02-18 14:25:55', '2025-02-18 14:25:55'),
(7, 3, NULL, 2, 5, '30', 20, '2025-02-18', '2025-03-18', NULL, '2025-02-18 14:52:11', '2025-02-18 14:52:11'),
(8, 3, NULL, 2, 5, '30', 20, '2026-12-13', '2027-01-13', NULL, '2026-12-13 16:25:22', '2026-12-13 16:25:22'),
(9, NULL, 3, 2, 5, '30', 20, '2026-12-13', '2027-01-13', NULL, '2026-12-13 16:33:49', '2026-12-13 16:33:49'),
(10, 3, NULL, 1, 1, '30', 10, '2026-12-13', '2027-01-13', NULL, '2026-12-13 16:38:49', '2026-12-13 16:38:49'),
(11, 3, NULL, 3, 9, '30', 30, '2026-12-16', '2027-01-16', NULL, '2026-12-16 14:13:13', '2026-12-16 14:13:13'),
(12, 3, NULL, 4, 13, '30', 40, '2026-12-16', '2027-01-16', NULL, '2026-12-16 14:40:14', '2026-12-16 14:40:14');

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `id` int(11) NOT NULL,
  `name` mediumtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`id`, `name`, `created_at`, `updated_at`) VALUES
(3, 'Cancelled Orde', '2024-06-27 15:17:28', '2024-06-27 15:17:28'),
(4, 'Great Speed Notify ', '2024-06-27 15:17:28', '2024-06-27 15:17:28'),
(5, 'Test Notification', '2024-06-27 16:10:04', '2024-06-27 16:10:04'),
(6, 'Web development', '2024-06-27 16:10:13', '2024-06-27 16:10:13'),
(7, 'Data Science', '2024-06-27 16:10:21', '2024-06-27 16:10:21');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `orderId` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `transfer_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `selling_price` double(10,2) DEFAULT NULL,
  `profit` double(10,2) DEFAULT NULL,
  `buying_price` double(10,2) DEFAULT NULL COMMENT 'cost price',
  `user_balance` double(10,2) DEFAULT NULL,
  `user_mul_balance` double(10,2) DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `product_qty` int(11) DEFAULT 1,
  `order_status` int(11) NOT NULL DEFAULT 1 COMMENT '1=To be paid\r\n                                                        2=To be confiremed\r\n                                                        3=Goods To be received\r\n                                                        4=Platform procced\r\n                                                        5=To be shipped\r\n                                                        6=Complete\r\n                                                        7=Canceled\r\n                                                        8=Returning\r\n                                                        9=Return complete\r\n                                                        10=Abnormal order',
  `status` int(11) DEFAULT 1,
  `order_type` varchar(255) DEFAULT NULL,
  `thumnail_img` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `order_inactive_time` varchar(255) DEFAULT NULL,
  `pay_confirm_time` timestamp NULL DEFAULT NULL COMMENT 'After click on payment button',
  `goods_to_be_received_time` timestamp NULL DEFAULT NULL COMMENT '+30',
  `platform_proceed_Time` timestamp NULL DEFAULT NULL COMMENT '+60',
  `to_be_shipped_time` timestamp NULL DEFAULT NULL COMMENT '+90',
  `complete_time` timestamp NULL DEFAULT NULL COMMENT '+120',
  `cancel_time` timestamp NULL DEFAULT NULL,
  `return_time` timestamp NULL DEFAULT NULL,
  `return_complete_time` timestamp NULL DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp(),
  `abnormal_order_time` timestamp NULL DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_status`
--

CREATE TABLE `order_status` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `schedule_time` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_status`
--

INSERT INTO `order_status` (`id`, `name`, `description`, `schedule_time`, `status`, `created_at`, `updated_at`) VALUES
(1, 'To be paid', 'To be paid', NULL, 1, '2023-12-04 11:15:23', '2023-12-04 05:55:06'),
(2, 'To be confiremed', 'To be confiremed', NULL, 1, '2023-12-04 11:15:23', '2023-12-04 05:55:48'),
(3, 'Goods To be received', 'Goods To be received', '30', 1, '2023-12-04 11:15:23', '2023-12-04 05:56:14'),
(4, 'Platform procced', 'Platform procced', '30', 1, '2023-12-04 11:15:23', '2023-12-04 05:56:45'),
(5, 'To be shipped', 'To be shipped', '30', 1, '2023-12-04 11:15:23', '2023-12-04 05:57:14'),
(6, 'Complete', 'Complete', '30', 1, '2023-12-04 11:15:23', '2023-12-04 05:57:42'),
(7, 'Canceled', 'Canceled', NULL, 1, '2023-12-04 11:15:23', '2023-12-04 05:58:19'),
(8, 'Returning', 'Returning', NULL, 1, '2023-12-04 11:15:23', '2023-12-04 05:58:53'),
(9, 'Return complete', 'Return complete', NULL, 1, '2023-12-04 11:15:23', '2023-12-04 05:59:17'),
(10, 'Abnormal order', 'Abnormal order', NULL, 1, '2023-12-04 11:15:23', '2023-12-04 05:59:17');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `created_at`) VALUES
(1, 'gazigiashuddin@gmail.com', 'cBk8LmFh6xfydQ2ao78Qznbj4XtNcPMSJRlNxSUePN07sEr9Vg2yCl3Ou9Y9', '2024-07-11 17:39:05'),
(2, 'gazigiashuddin@gmail.com', 'mhEUCcET2u0JHkrS9srpcahx1Uz9g7D4AcohXUW4VutHE5qiNw73Ozjifyi4', '2024-07-11 17:44:39');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description_short` text DEFAULT NULL,
  `description_full` text DEFAULT NULL,
  `question` text DEFAULT NULL,
  `answer` text DEFAULT NULL,
  `categoryId` int(11) DEFAULT NULL,
  `entry_by` int(11) DEFAULT NULL,
  `thumnail_img` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_category`
--

CREATE TABLE `post_category` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_category`
--

INSERT INTO `post_category` (`id`, `name`, `status`) VALUES
(1, 'Announcement', 1),
(2, 'Event', 1),
(3, 'FAQs', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_short` text DEFAULT NULL,
  `description_full` text DEFAULT NULL,
  `selling_price` double(10,2) DEFAULT NULL,
  `profit` double(10,2) DEFAULT NULL,
  `buying_price` double(10,2) DEFAULT NULL,
  `qty_status` int(11) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `product_tag` varchar(255) DEFAULT NULL,
  `brand` int(11) DEFAULT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `external_link` varchar(255) DEFAULT NULL,
  `sell_qty` int(11) DEFAULT NULL,
  `balance_qty` int(11) DEFAULT NULL,
  `cash_dev_status` int(11) DEFAULT NULL,
  `price` double(10,2) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `stock_qty` int(11) DEFAULT NULL,
  `stock_mini_qty` int(11) DEFAULT NULL,
  `stock_status` int(11) DEFAULT NULL,
  `manufacturer` int(11) DEFAULT NULL,
  `download_link` varchar(255) DEFAULT NULL,
  `year` varchar(255) DEFAULT NULL,
  `discount` double(10,2) DEFAULT NULL,
  `discount_status` int(11) DEFAULT NULL,
  `shipping_days` int(11) DEFAULT NULL,
  `free_shopping` int(11) DEFAULT NULL,
  `flat_rate_status` int(11) DEFAULT NULL,
  `flat_rate_price` double(10,5) DEFAULT NULL,
  `draw_details` text DEFAULT NULL,
  `vat` varchar(255) DEFAULT NULL,
  `vat_status` int(11) DEFAULT NULL,
  `tax` varchar(255) DEFAULT NULL,
  `tax_status` int(11) DEFAULT NULL,
  `thumnail_img` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `entry_by` int(11) DEFAULT NULL,
  `counter` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produc_categories`
--

CREATE TABLE `produc_categories` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `parent_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produc_img_history`
--

CREATE TABLE `produc_img_history` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `images` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rewards_centers_settings`
--

CREATE TABLE `rewards_centers_settings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `thumnail_img` varchar(255) DEFAULT NULL,
  `value` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rewards_centers_settings`
--

INSERT INTO `rewards_centers_settings` (`id`, `name`, `thumnail_img`, `value`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Loan', '/backend/files/SY9bbSDKHBHUmAlXQiJw.png', 100000, 1, '2024-08-01 01:38:34', '2024-08-04 01:02:25'),
(2, 'Cliam', '/backend/files/ExVOYf8TdmqpZk82YaLz.png', 900, 1, '2024-08-01 01:38:41', '2024-08-01 14:12:39'),
(3, 'Cliam', '/backend/files/SwjkvAaQvIYiZilAIJ45.png', 89, 1, '2024-08-01 01:38:41', '2024-08-01 14:12:22'),
(4, 'Cliam', '/backend/files/l6VRRqPRBZuyTJWdkhNz.png', 70, 1, '2024-08-01 01:38:41', '2024-08-01 14:12:13'),
(5, 'Cliam', '/backend/files/neOnOd2xWHfImGNyjNvJ.png', 60, 1, '2024-08-01 01:38:41', '2024-08-01 14:12:05'),
(6, 'Cliam', '/backend/files/bGpjwIcmtZAdRrNuEWtd.png', 560, 1, '2024-08-01 01:38:41', '2024-08-01 18:54:43'),
(7, 'Cliam', '/backend/files/YDmM41q7x20SnRV70wnd.png', 230, 1, '2024-08-01 01:38:41', '2024-08-04 01:03:15');

-- --------------------------------------------------------

--
-- Table structure for table `reward_center_request`
--

CREATE TABLE `reward_center_request` (
  `id` int(11) NOT NULL,
  `reward_center_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL COMMENT ' 	0=Review,2=Reject,1=Approved 	',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reward_center_request`
--

INSERT INTO `reward_center_request` (`id`, `reward_center_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 7, 3, 0, '2025-06-05 17:45:34', '2025-06-05 17:45:34'),
(2, 2, 3, 0, '2026-12-14 15:37:53', '2026-12-14 15:37:53'),
(3, 6, 3, 0, '2026-12-15 07:59:46', '2026-12-15 07:59:46');

-- --------------------------------------------------------

--
-- Table structure for table `rule`
--

CREATE TABLE `rule` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rule`
--

INSERT INTO `rule` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 1, '2024-04-16 10:33:46', '2024-04-16 10:33:46'),
(2, 'User', 1, '2024-04-16 10:56:15', '2024-04-16 10:56:15'),
(3, 'Admin', 1, '2024-04-16 10:56:27', '2024-04-16 10:56:27'),
(4, 'Agent', 1, '2024-04-16 10:56:39', '2024-04-16 10:56:39');

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `deposit_service_charge` int(11) DEFAULT NULL COMMENT '%',
  `convert_php_amt` float DEFAULT NULL,
  `withdraw_service_charge` int(11) DEFAULT NULL COMMENT '%',
  `withdraw_minimum_amount` int(11) DEFAULT NULL,
  `withdraw_maximum_amount` int(11) DEFAULT NULL,
  `minimum_trade_amount` int(11) DEFAULT NULL,
  `minimum_purchages_amt` int(11) DEFAULT NULL,
  `minimum_deposit_amount` int(11) DEFAULT NULL,
  `trade_fee` int(11) DEFAULT NULL COMMENT '%',
  `tel` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` mediumtext NOT NULL,
  `whatsApp` varchar(255) NOT NULL,
  `emergency` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `description` mediumtext NOT NULL,
  `copyright` varchar(255) NOT NULL,
  `status` int(11) NOT NULL,
  `admin_photo` varchar(244) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `admin_phone` varchar(255) NOT NULL,
  `meta_keywords` mediumtext DEFAULT NULL,
  `meta_description` mediumtext DEFAULT NULL,
  `pphoto` varchar(255) NOT NULL,
  `bg_color` varchar(255) DEFAULT NULL,
  `currency` varchar(150) DEFAULT NULL,
  `openinig_balance_date` date DEFAULT NULL,
  `reffer_bonus` int(11) DEFAULT NULL,
  `maximum_supply` double(10,2) DEFAULT NULL,
  `total_supply` varchar(255) DEFAULT NULL,
  `openinig_balance_comments` mediumtext DEFAULT NULL,
  `fblink` varchar(255) DEFAULT NULL,
  `twitterlink` varchar(255) DEFAULT NULL,
  `linkdinlink` varchar(255) DEFAULT NULL,
  `instragramlink` varchar(255) DEFAULT NULL,
  `store_policy` longtext DEFAULT NULL,
  `crypto_wallet_address` varchar(255) DEFAULT NULL,
  `master_pass_acc_no` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `telegram` varchar(255) DEFAULT NULL,
  `register_bonus` int(11) DEFAULT NULL,
  `mininmum_deposit_amount` double(10,2) DEFAULT NULL,
  `maximum_deposit_amount` double(10,2) DEFAULT NULL,
  `minimum_withdrawal` double(10,2) DEFAULT NULL,
  `maximum_withdrawal` double(10,2) DEFAULT NULL,
  `level_1_bonus` int(11) DEFAULT NULL,
  `level_2_bonus` int(11) DEFAULT NULL,
  `level_3_bonus` int(11) DEFAULT NULL,
  `ocn_purchage` double(10,2) DEFAULT NULL,
  `daily_max_withdraw_request` double(10,2) DEFAULT NULL,
  `withdrawal_free_amount` double(10,2) DEFAULT NULL,
  `withdrawal_free_on_percentage` double(10,2) DEFAULT NULL,
  `maximum_supply_level` varchar(255) DEFAULT NULL,
  `mimumun_transfer_amount_to_other_user` double(10,2) DEFAULT NULL,
  `maximum_transfer_amount_to_other_user` double(10,2) DEFAULT NULL,
  `transfer_fee_fixed_amount` double(10,2) DEFAULT NULL,
  `traansfer_fee_on_percentage` double(10,2) DEFAULT NULL,
  `total_supply_level` varchar(255) DEFAULT NULL,
  `liquidity_total_supply` varchar(255) DEFAULT NULL,
  `beganing_price` varchar(255) DEFAULT NULL,
  `circlation` varchar(255) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `name`, `deposit_service_charge`, `convert_php_amt`, `withdraw_service_charge`, `withdraw_minimum_amount`, `withdraw_maximum_amount`, `minimum_trade_amount`, `minimum_purchages_amt`, `minimum_deposit_amount`, `trade_fee`, `tel`, `email`, `address`, `whatsApp`, `emergency`, `photo`, `description`, `copyright`, `status`, `admin_photo`, `admin_name`, `admin_email`, `admin_phone`, `meta_keywords`, `meta_description`, `pphoto`, `bg_color`, `currency`, `openinig_balance_date`, `reffer_bonus`, `maximum_supply`, `total_supply`, `openinig_balance_comments`, `fblink`, `twitterlink`, `linkdinlink`, `instragramlink`, `store_policy`, `crypto_wallet_address`, `master_pass_acc_no`, `website`, `telegram`, `register_bonus`, `mininmum_deposit_amount`, `maximum_deposit_amount`, `minimum_withdrawal`, `maximum_withdrawal`, `level_1_bonus`, `level_2_bonus`, `level_3_bonus`, `ocn_purchage`, `daily_max_withdraw_request`, `withdrawal_free_amount`, `withdrawal_free_on_percentage`, `maximum_supply_level`, `mimumun_transfer_amount_to_other_user`, `maximum_transfer_amount_to_other_user`, `transfer_fee_fixed_amount`, `traansfer_fee_on_percentage`, `total_supply_level`, `liquidity_total_supply`, `beganing_price`, `circlation`, `update_by`, `created_at`, `updated_at`) VALUES
(1, 'OCN TRADE AI', 5, 64, 5, 20, 4000, 5, 20, 20, 6, '+44245454545', 'ocn@abcd.com', 'Addres', '00000055555', '+000000', 'pic/2tAjiUpJ0X8GziIrKJJJ.png', 'Business Description', 'Copyright © 2024 uic . All Rights Reserved', 1, 'pic/ZOdc8nsWAMY1YELkp9zH.jpg', 'admin', 'info@admin.com', '+44245454545', NULL, NULL, '', '#ffffff', '$', '2020-05-13', 5, 30000000.00, '4500000', NULL, 'https://www.fiverr.com', 'https://www.facebook.com', 'https://web.whatsapp.com/', '#', '', 'TPpMvdKfhENfJqYZsDJQLgEopMRBy15jeU', '225588996633', 'http://winup360.com', '116898999999', 5, 55.00, 5.00, 20.00, 3690.00, 3, 2, 1, NULL, 5.00, 5.00, 5.00, '30 MILLION', 5.00, 5.00, 5.00, 50.00, '4.5 MILLION', '5000', '0.0011244444', 'null', 2993, '2024-05-12 05:32:50', '2024-05-12 03:42:05');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `images` varchar(255) DEFAULT NULL,
  `redirect_url` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `country_id` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trade`
--

CREATE TABLE `trade` (
  `id` int(11) NOT NULL,
  `tradeID` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL COMMENT 'trading category_id',
  `subcategory_id` int(11) DEFAULT NULL COMMENT 'trading subcategory_id',
  `tradeAmount` decimal(10,2) DEFAULT NULL,
  `durationPercentage` int(11) DEFAULT NULL,
  `estProfit` decimal(10,2) DEFAULT NULL,
  `trading_fee` double(10,2) DEFAULT NULL,
  `net_profit` double(10,2) DEFAULT NULL,
  `return_amount` double(10,2) DEFAULT 0.00,
  `start_datetime` timestamp NULL DEFAULT NULL,
  `end_datetime` timestamp NULL DEFAULT NULL,
  `durationId` int(11) DEFAULT NULL,
  `durationDay` varchar(255) DEFAULT NULL,
  `durationHours` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `request_datetime` timestamp NULL DEFAULT current_timestamp(),
  `unique_md5` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trade`
--

INSERT INTO `trade` (`id`, `tradeID`, `user_id`, `category_id`, `subcategory_id`, `tradeAmount`, `durationPercentage`, `estProfit`, `trading_fee`, `net_profit`, `return_amount`, `start_datetime`, `end_datetime`, `durationId`, `durationDay`, `durationHours`, `status`, `created_at`, `updated_at`, `request_datetime`, `unique_md5`) VALUES
(1, 'TID000001', 9, 4, 16, 50.00, 10, 5.00, 0.25, 4.75, 54.75, '2024-07-30 20:49:49', '2024-07-30 20:51:20', 3, '7D', 168, 1, '2024-07-30 20:49:49', '2025-02-18 21:27:04', '2025-02-18 21:27:04', '1fd26d4acd2f25efe271259a6aaa53b7'),
(3, 'TID000002', 9, 4, 16, 50.00, 10, 5.00, 0.25, 4.75, 54.75, '2024-07-30 20:49:49', '2024-07-30 20:51:20', 3, '7D', 168, 1, '2024-07-30 20:49:49', '2024-08-05 01:13:58', '2024-08-05 01:13:58', '1fd26d4acd2f25efe271259a6aaa53b72'),
(4, 'TID000004', 9, 4, 16, 1000.00, 7, 70.00, 0.00, 70.00, 0.00, '2024-08-03 20:18:16', '2024-08-06 20:18:16', 2, '3D', 72, 0, '2024-08-03 14:18:16', '2024-08-05 01:13:58', '2024-08-05 01:13:58', '95439dd807efab7b9b8df6accbc9f6b5'),
(5, 'TID000005', 9, 1, 1, 20.00, 5, 1.00, 0.00, 1.00, 0.00, '2024-08-04 16:29:50', '2024-08-05 16:29:50', 1, '1D', 24, 0, '2024-08-04 10:29:50', '2024-08-05 01:13:58', '2024-08-05 01:13:58', '3cfb31394d6d416c9aa52eb986d51243'),
(6, 'TID000006', 9, 2, 7, 20.00, 5, 1.00, 0.00, 1.00, 0.00, '2024-08-04 16:57:29', '2024-08-05 16:57:29', 1, '1D', 24, 0, '2024-08-04 10:57:29', '2024-08-05 01:13:58', '2024-08-05 01:13:58', '87d3311ab9e2d8771f4ed26b2843d395'),
(7, 'TID000007', 3, 1, 1, 100.00, 5, 5.00, 0.00, 5.00, 105.00, '2024-12-15 20:46:34', '2024-12-16 20:46:34', 1, '1D', 24, 1, '2024-12-15 14:46:34', '2025-06-06 05:23:51', '2025-06-06 05:23:51', '47d85eb88b67dac9241a721a4b7daf50'),
(8, 'TID000008', 3, 1, 1, 20.00, 5, 1.00, 0.00, 1.00, 21.00, '2025-02-18 21:06:37', '2025-02-19 21:06:37', 1, '1D', 24, 1, '2025-02-18 15:06:37', '2025-06-06 05:23:51', '2025-06-06 05:23:51', 'd321ca21fc28e4cc6c62a900517f9af7'),
(9, 'TID000000', 3, 2, 6, 60.00, 15, 9.00, 0.00, 9.00, 0.00, '2025-06-05 17:24:24', '2025-06-20 17:24:24', 4, '15D', 360, 0, '2025-06-05 17:24:24', '2025-06-06 05:23:51', '2025-06-06 05:23:51', '17ef446507a73b27b87c43106e9f52fd'),
(10, 'TID000000', 3, 2, 9, 100.00, 10, 10.00, 0.00, 10.00, 0.00, '2025-06-05 21:46:49', '2025-06-12 21:46:49', 3, '7D', 168, 0, '2025-06-05 21:46:49', '2025-06-06 05:23:51', '2025-06-06 05:23:51', 'c17da8a696967e25290a9aa799a2e209'),
(18, 'TID000018', 3, 1, 2, 20.00, 20, 4.00, 0.00, 4.00, 0.00, '2026-12-15 07:57:31', '2027-01-14 07:57:31', 5, '30D', 720, 0, '2026-12-15 07:57:31', '2026-12-15 07:57:31', '2026-12-15 07:57:31', '859775a5139fe74327d469e91535634f');

--
-- Triggers `trade`
--
DELIMITER $$
CREATE TRIGGER `trade_update` BEFORE UPDATE ON `trade` FOR EACH ROW BEGIN
    
    SET @current_time = NOW();
    
    
    IF NEW.end_datetime <= @current_time THEN
        
        SET NEW.status = 1;

        
        SET NEW.return_amount = NEW.tradeAmount + NEW.net_profit;
          
    END IF;
    
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `trading_category`
--

CREATE TABLE `trading_category` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `thumnail_img` varchar(255) DEFAULT NULL,
  `banner_images` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `sl` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trading_category`
--

INSERT INTO `trading_category` (`id`, `name`, `slug`, `thumnail_img`, `banner_images`, `status`, `sl`, `created_at`, `updated_at`) VALUES
(1, 'Crypto', 'crypto', '/backend/files/yoKAPslcqTiQkMkiBRyk.png', '/backend/files/gskUbw8F5jmzDshrYqwB.png', 1, 1, '2024-07-25 16:40:29', '2024-07-25 20:50:11'),
(2, 'Currencies', 'currencies', '/backend/files/d4EXYljnzD8ORAInwHoe.png', '/backend/files/C629dEQal4JPMlUBHUYX.png', 1, NULL, '2024-07-25 16:40:29', '2024-07-25 22:13:26'),
(3, 'Stocks', 'stocks', '/backend/files/fDiGtIAi0hJVCoVcqDJN.png', '/backend/files/zMMuNgFwTwV9rP6ULBSA.png', 1, NULL, '2024-07-25 16:40:29', '2024-07-25 22:13:22'),
(4, 'Commodities', 'commodities', '/backend/files/9brQBFRK7okGdbJW0P0q.png', '/backend/files/r4AQrbj2WuBAkpmrSu5u.png', 1, NULL, '2024-07-25 16:40:29', '2024-07-25 22:13:18');

-- --------------------------------------------------------

--
-- Table structure for table `trading_duration`
--

CREATE TABLE `trading_duration` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `percentage` int(11) DEFAULT NULL COMMENT '%',
  `hours` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trading_duration`
--

INSERT INTO `trading_duration` (`id`, `name`, `percentage`, `hours`, `status`, `created_at`, `updated_at`) VALUES
(1, '1D', 5, 24, 1, '2024-07-26 15:30:49', '2024-07-26 15:30:49'),
(2, '3D', 7, 72, 1, '2024-07-26 15:30:49', '2024-07-26 15:30:49'),
(3, '7D', 10, 168, 1, '2024-07-26 15:30:49', '2024-07-26 15:30:49'),
(4, '15D', 15, 360, 1, '2024-07-26 15:30:49', '2024-07-26 15:30:49'),
(5, '30D', 20, 720, 1, '2024-07-26 15:30:49', '2024-07-26 15:30:49'),
(6, '45D', 25, 1080, 1, '2024-07-26 15:30:49', '2024-07-26 15:30:49'),
(7, '60D', 30, 1440, 1, '2024-07-26 15:30:49', '2024-07-26 15:30:49'),
(8, '90D', 35, 2160, 1, '2024-07-26 15:30:49', '2024-07-26 15:30:49');

-- --------------------------------------------------------

--
-- Table structure for table `trading_subcategory`
--

CREATE TABLE `trading_subcategory` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `thumnail_img` varchar(255) DEFAULT NULL,
  `trading_amunt` text DEFAULT NULL COMMENT 'need to daily update',
  `min_trade` int(11) DEFAULT NULL,
  `selected_graph` varchar(255) DEFAULT NULL COMMENT ' 	1=Crypto,2=Currencies,3=Stocks,4=Commodities 	',
  `trading_fee` int(11) DEFAULT NULL COMMENT '%',
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trading_subcategory`
--

INSERT INTO `trading_subcategory` (`id`, `category_id`, `name`, `slug`, `thumnail_img`, `trading_amunt`, `min_trade`, `selected_graph`, `trading_fee`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'BTC', 'btc-1', '/backend/files/enSgCCBZbGoMlNiq2C7p.png', '1000000000000', 20, '1', 5, 1, '2024-07-25 16:51:19', '2024-07-26 15:24:20'),
(2, 1, 'ETH', 'eth-1', '/backend/files/Cic9k79Sf7ppCjWA0Jy4.png', '1000000000000', 20, '1', 5, 1, '2024-07-25 16:51:19', '2024-07-26 15:24:07'),
(4, 1, 'SOL', 'sql-1', '/backend/files/agMG5prdanWkXot3gUng.png', '1000000000000', 20, '1', 5, 1, '2024-07-25 16:51:19', '2024-07-26 15:23:54'),
(5, 1, 'XRP', 'xrp-1', '/backend/files/Zjfissb682nCBmPofYft.png', '1000000000000', 20, '1', 5, 1, '2024-07-25 16:51:19', '2024-07-26 15:23:28'),
(6, 2, 'AUDUSD', 'aud-usd', '/backend/files/AVQaw6YiZHTg51Qrb6lf.png', '1000000000000', 20, '2', 5, 1, '2024-07-25 16:51:19', '2025-06-05 21:51:19'),
(7, 2, 'USDCAD', 'usd-cad ', '/backend/files/isB5he3Mc2ZQA2BdcZsD.png', '1000000000000', 20, '2', 5, 1, '2024-07-25 16:51:19', '2025-06-05 21:51:57'),
(9, 2, 'GBPUSD', 'gbp-usd', '/backend/files/may89aQvX4ho4nMKSTEH.png', '1000000000000', 20, '2', 5, 1, '2024-07-25 16:51:19', '2025-06-05 21:52:37'),
(10, 2, 'USDJPY', 'usd-jpy', '/backend/files/JND0nuWz5yQ1UkRByr2c.png', '1000000000000', 20, '2', 5, 1, '2024-07-25 16:51:19', '2025-06-05 21:53:10'),
(11, 3, 'NFLX', 'nflx', '/backend/files/od47JsSTNKubln6CLRYg.png', '1000000000000', 20, '3', 5, 1, '2024-07-25 16:51:19', '2025-06-06 05:04:27'),
(12, 3, 'AMZN', 'amzn', '/backend/files/ttB1yCm2ZmfHOvhgGBWG.png', '1000000000000', 20, '3', 5, 1, '2024-07-25 16:51:19', '2025-06-06 05:04:43'),
(14, 3, 'TASLA', 'tasla', '/backend/files/hXUf24aPOeLsEvlZAWNW.png', '1000000000000', 20, '3', 5, 1, '2024-07-25 16:51:19', '2025-06-06 05:04:57'),
(15, 3, 'GOOGL', 'google', '/backend/files/hAC5ys1ledXihAaUJXZt.png', '1000000000000', 20, '3', 5, 1, '2024-07-25 16:51:19', '2025-06-06 05:05:10'),
(16, 4, 'GOLD', 'btc-4', '/backend/files/kFF32ptmowIKL0lMClFV.png', '1000000000000', 20, '4', 5, 1, '2024-07-25 16:51:19', '2025-06-06 05:25:34'),
(17, 4, 'Silver', 'eth-4', '/backend/files/ikLpzR9ooGRjpmFr1Db5.png', '1000000000000', 20, '4', 5, 1, '2024-07-25 16:51:19', '2025-06-06 05:25:46'),
(19, 4, 'Crude Oil', 'sol-4', '/backend/files/VfzNz3s9kfjhubqTF1od.png', '1000000000000', 20, '4', 5, 1, '2024-07-25 16:51:19', '2025-06-06 05:25:58'),
(20, 4, 'oil', 'xrp-4', '/backend/files/l753f8m3yKGoAELNx5dA.png', '1000000000000', 20, '4', 5, 0, '2024-07-25 16:51:19', '2025-02-19 11:59:06'),
(23, 2, 'EURUSD', 'eurusd', '/backend/files/D6jOHgza0QAM44chmAlG.png', '10', 20, '2', 5, 1, '2024-08-04 15:33:45', '2025-06-05 21:53:35'),
(24, 3, 'AAPL', 'aapl', '/backend/files/1PIrCTbqXKs2M3K5g9qJ.png', '10', 20, '3', 5, 1, '2024-08-04 16:04:03', '2025-06-06 05:05:26');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_history`
--

CREATE TABLE `transaction_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` int(11) DEFAULT NULL COMMENT '1=deposit,2=withdraw,3=machine purchase,4=Send/Receive',
  `last_Id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `amount` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_history`
--

INSERT INTO `transaction_history` (`id`, `user_id`, `type`, `last_Id`, `description`, `amount`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Deposit', '1001', '2024-08-24 14:52:54', '2024-08-24 14:52:54'),
(2, 1, 3, 1, 'Mining Machine : [Dolphin Digger], Duration : 30', '10', '2024-08-24 14:55:50', '2024-08-24 14:55:50'),
(3, 3, 1, 2, 'Deposit', '1001', '2024-09-22 06:30:53', '2024-09-22 06:30:53'),
(4, 3, 3, 2, 'Mining Machine : [Dolphin Digger], Duration : 30', '10', '2024-09-22 06:31:55', '2024-09-22 06:31:55'),
(5, 3, 3, 3, 'Mining Machine : [Dolphin Digger], Duration : 30', '10', '2024-12-15 14:42:01', '2024-12-15 14:42:01'),
(6, NULL, 3, 4, 'Mining Machine : [Dolphin Digger], Duration : 30', '10', '2024-12-24 16:24:43', '2024-12-24 16:24:43'),
(7, NULL, 3, 5, 'Mining Machine : [Dolphin Digger], Duration : 30', '10', '2025-02-11 13:56:19', '2025-02-11 13:56:19'),
(8, 3, 3, 6, 'Mining Machine : [Dolphin Digger], Duration : 30', '10', '2025-02-18 14:25:55', '2025-02-18 14:25:55'),
(9, 3, 3, 7, 'Mining Machine : [Shark Driller], Duration : 30', '20', '2025-02-18 14:52:11', '2025-02-18 14:52:11'),
(10, 4, 1, 3, 'Deposit', '1001', '2026-12-12 08:09:55', '2026-12-12 08:09:55'),
(11, 3, 3, 8, 'Mining Machine : [Shark Driller], Duration : 30', '20', '2026-12-13 16:25:22', '2026-12-13 16:25:22'),
(12, NULL, 3, 9, 'Mining Machine : [Shark Driller], Duration : 30', '20', '2026-12-13 16:33:49', '2026-12-13 16:33:49'),
(13, 3, 3, 10, 'Mining Machine : [Dolphin Digger], Duration : 30', '10', '2026-12-13 16:38:49', '2026-12-13 16:38:49'),
(14, 3, 3, 11, 'Mining Machine : [Orca Drillmaster], Duration : 30', '30', '2026-12-16 14:13:13', '2026-12-16 14:13:13'),
(15, 3, 3, 12, 'Mining Machine : [Whale Excavator], Duration : 30', '40', '2026-12-16 14:40:15', '2026-12-16 14:40:15');

-- --------------------------------------------------------

--
-- Table structure for table `transfer`
--

CREATE TABLE `transfer` (
  `id` int(11) NOT NULL,
  `previous_user_id` int(11) DEFAULT NULL,
  `transer_user_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ocn_id` varchar(255) DEFAULT NULL,
  `ocn_address` varchar(255) DEFAULT NULL,
  `inviteCode` varchar(255) DEFAULT NULL,
  `ref_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `available_balance` double(10,8) DEFAULT NULL,
  `mining_amount` varchar(255) DEFAULT NULL,
  `level_commission` int(11) DEFAULT NULL,
  `show_password` varchar(225) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `real_name` varchar(255) DEFAULT NULL,
  `phone_number` varchar(225) DEFAULT NULL,
  `image` varchar(225) DEFAULT NULL,
  `doc_file` varchar(255) DEFAULT NULL,
  `address` varchar(225) DEFAULT NULL,
  `address_1` varchar(255) DEFAULT NULL,
  `address_2` varchar(255) DEFAULT NULL,
  `website` varchar(225) DEFAULT NULL,
  `github` varchar(225) DEFAULT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `twitter` varchar(225) DEFAULT NULL,
  `instagram` varchar(225) DEFAULT NULL,
  `nationality_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `register_bonus` int(11) DEFAULT NULL,
  `otp` int(11) DEFAULT NULL,
  `facebook` varchar(225) DEFAULT NULL,
  `wallet_balance` decimal(10,2) DEFAULT NULL,
  `old_pin` varchar(255) DEFAULT '000000',
  `new_pin` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `telegram` varchar(255) DEFAULT NULL,
  `whtsapp` varchar(255) DEFAULT NULL,
  `othersway_connect` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `entry_by` int(11) DEFAULT NULL,
  `register_ip` varchar(255) DEFAULT NULL,
  `lastlogin_ip` varchar(255) DEFAULT NULL,
  `lastlogin_country` varchar(255) DEFAULT NULL,
  `lastlogin_datetime` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `logged_out` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `ocn_id`, `ocn_address`, `inviteCode`, `ref_id`, `employee_id`, `role_id`, `email`, `available_balance`, `mining_amount`, `level_commission`, `show_password`, `password`, `name`, `real_name`, `phone_number`, `image`, `doc_file`, `address`, `address_1`, `address_2`, `website`, `github`, `gender`, `date_of_birth`, `twitter`, `instagram`, `nationality_id`, `state_id`, `register_bonus`, `otp`, `facebook`, `wallet_balance`, `old_pin`, `new_pin`, `email_verified_at`, `telegram`, `whtsapp`, `othersway_connect`, `remember_token`, `entry_by`, `register_ip`, `lastlogin_ip`, `lastlogin_country`, `lastlogin_datetime`, `created_at`, `updated_at`, `status`, `logged_out`) VALUES
(1, NULL, '6f21357fs863ce24ce21c1a82f49a7d5d13', '0000123', 0, 4, 1, 'dev1@mail.com', 1.00000000, NULL, 1, 'dev1@mail.com', '$2a$12$oT7dmrympiE1Y1tfnz8iIOYWGL1qLEtpB5LDmVAwVEhxZ6rPHLmJq', 'Dev1', NULL, '0000123', '/backend/files/hZkagctUSINKsFU64UJr.png', NULL, 'Dhaka', '', '', 'http://localhost:3000/profile', 'http://localhost:3000/profile', '', '1982-01-30', 'http://localhost:3000/profile', 'http://localhost:3000/profile', 0, 0, 0, NULL, 'http://localhost:3000/profile', NULL, '000000', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '127.0.0.1', NULL, '2026-12-12 16:46:16', '2023-06-22 03:20:43', '2026-12-12 10:46:16', 1, NULL),
(2, 'OCN000000009', '0d3a3ea346cd912d77ed72a874ee622a', '99082839', 8, NULL, 2, 'master@gmail.com', 3.00000000, '0', 3, 'master@gmail.com', '$2a$12$XiAIhAiRzX5QWO1.WImkv.HN1QeF3e.nBGUA0jWB8LnJR6sNWgvjy', 'Master', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, NULL, NULL, NULL, '123456', '123456', NULL, NULL, NULL, NULL, NULL, NULL, '127.0.0.1', '103.210.17.135', NULL, '2024-08-05 02:54:18', '2024-07-11 12:45:08', '2026-12-12 04:48:24', 1, NULL),
(3, NULL, NULL, '33040022', NULL, NULL, 2, 'user1@gmail.com', 3.00000000, NULL, 3, 'user1@gmail.com', '$2y$10$BA.TDg8ZoDBmwfoOax6bS.Ih0jClV.Rafb0shEjwtN9Eld6OOUca.', 'user1@gmail.com', 'user', '5455545', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, '111', '', NULL, NULL, NULL, NULL, '111', NULL, '000000', NULL, NULL, '111', '111', NULL, NULL, 1, NULL, '127.0.0.1', NULL, '2026-12-19 10:41:47', NULL, '2026-12-19 04:41:47', 1, NULL),
(4, 'OCN000000004', '1e6e3b49cc9b7746f8ab4d1f4f8da2ab', '49051303', 2, NULL, 2, 'kamrul@gmail.com', 5.00000000, NULL, NULL, 'kamrul@gmail.com', '$2y$10$TiiLo1liCmnxm2aP.WV5ceDsxWnz0KTir.0NZeZBtqj1qYwNDF3py', 'kamrul', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, NULL, NULL, NULL, '000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '127.0.0.1', '127.0.0.1', NULL, '2026-12-12 13:52:45', '2026-12-12 04:48:25', '2026-12-12 07:52:45', 1, NULL),
(5, 'OCN000000005', '82da8e4233dea2bda931b8dde29550c3', '51327803', 3, NULL, 2, 'ibrahmeem@gmail.com', 5.00000000, NULL, NULL, 'ibrahmeem@gmail.com', '$2y$10$4m0R0HbIKwOhfGBHlQOzdOqlrshBxQkw/vsyMoFpA7iHEJqXCuNvG', 'ibrahmeem', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, NULL, NULL, NULL, '000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '127.0.0.1', NULL, NULL, NULL, '2026-12-14 04:38:52', '2026-12-14 04:38:52', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_bot_history`
--

CREATE TABLE `user_bot_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `mining_category_id` int(11) DEFAULT NULL,
  `boost_setting_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `level_cost` int(11) DEFAULT NULL,
  `hours` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_bot_history`
--

INSERT INTO `user_bot_history` (`id`, `user_id`, `mining_category_id`, `boost_setting_id`, `name`, `level_cost`, `hours`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Level-1', 0, 1, '2024-08-24 14:56:26', '2024-08-24 14:56:26'),
(2, 3, 1, 1, 'Level-1', 0, 1, '2025-02-18 14:46:33', '2025-02-18 14:46:33'),
(3, 3, 1, 1, 'Level-1', 0, 1, '2025-02-18 14:46:51', '2025-02-18 14:46:51'),
(4, 3, 1, 2, 'Level-2', 1, 12, '2025-02-18 14:47:51', '2025-02-18 14:47:51'),
(5, 3, 1, 3, 'Level-3', 2, 24, '2025-02-18 14:48:01', '2025-02-18 14:48:01'),
(6, 3, 2, 5, 'Level-1', 0, 2, '2026-12-14 15:00:46', '2026-12-14 15:00:46'),
(7, 3, 2, 6, 'Level-2', 2, 12, '2026-12-14 15:01:03', '2026-12-14 15:01:03'),
(8, 3, 2, 7, 'Level-3', 5, 24, '2026-12-14 15:01:10', '2026-12-14 15:01:10'),
(9, 3, 2, 8, 'Level-4', 15, 2880, '2026-12-14 15:02:47', '2026-12-14 15:02:47');

-- --------------------------------------------------------

--
-- Table structure for table `user_mining_history`
--

CREATE TABLE `user_mining_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `mining_category_id` int(11) DEFAULT NULL,
  `boost_mining_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `level_cost` int(11) DEFAULT NULL,
  `mining_per_seconds` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_mining_history`
--

INSERT INTO `user_mining_history` (`id`, `user_id`, `mining_category_id`, `boost_mining_id`, `name`, `level_cost`, `mining_per_seconds`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Level-1', 0, 1, '2024-08-24 14:56:20', '2024-08-24 14:56:20'),
(2, 1, 1, 2, 'Level-2', 2, 2, '2024-08-24 14:56:34', '2024-08-24 14:56:34'),
(3, 3, 1, 1, 'Level-1', 0, 1, '2024-09-22 06:34:06', '2024-09-22 06:34:06'),
(4, 3, 1, 2, 'Level-2', 2, 2, '2024-09-22 06:35:04', '2024-09-22 06:35:04'),
(5, 3, 1, 3, 'Level-3', 3, 3, '2025-02-18 14:45:09', '2025-02-18 14:45:09'),
(6, 3, 1, 4, 'Level-4', 4, 4, '2025-02-18 14:45:19', '2025-02-18 14:45:19'),
(7, 3, 1, 5, 'Level-5', 5, 5, '2026-12-14 14:28:34', '2026-12-14 14:28:34'),
(8, 3, 1, 6, 'Level-6', 6, 6, '2026-12-14 15:16:07', '2026-12-14 15:16:07'),
(9, 3, 2, 11, 'Level-1', 0, 2, '2026-12-15 07:50:19', '2026-12-15 07:50:19'),
(10, 3, 4, 31, 'Level-1', 0, 6, '2026-12-16 16:30:01', '2026-12-16 16:30:01');

-- --------------------------------------------------------

--
-- Table structure for table `user_mining_log`
--

CREATE TABLE `user_mining_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `mining_cat_id` int(11) DEFAULT NULL,
  `ocn_balance` varchar(255) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_mining_log`
--

INSERT INTO `user_mining_log` (`id`, `user_id`, `mining_cat_id`, `ocn_balance`, `created_at`, `updated_at`) VALUES
(1, 2, 1, NULL, '2024-08-04 20:54:22', '2024-08-04 20:54:22'),
(2, 2, 2, NULL, '2024-08-04 20:54:23', '2024-08-04 20:54:23'),
(3, 2, 3, NULL, '2024-08-04 20:54:23', '2024-08-04 20:54:23'),
(4, 2, 4, NULL, '2024-08-04 20:54:25', '2024-08-04 20:54:25'),
(5, 1, 1, '360', '2024-08-24 14:50:15', '2024-08-25 01:30:23'),
(6, 1, 2, NULL, '2024-08-24 14:50:16', '2024-08-25 01:30:25'),
(7, 1, 3, NULL, '2024-08-24 14:50:17', '2024-08-25 01:30:27'),
(8, 1, 4, NULL, '2024-08-24 14:50:17', '2024-08-25 01:30:28'),
(9, 3, 1, '136176', '2024-09-22 06:28:44', '2026-12-17 05:34:24'),
(10, 3, 2, '36340', '2024-09-22 06:28:45', '2026-12-16 15:24:49'),
(11, 3, 3, '216000', '2024-09-22 06:28:46', '2026-12-17 05:34:37'),
(12, 3, 4, NULL, '2024-09-22 06:28:47', '2026-12-15 02:55:29'),
(13, 4, 1, NULL, '2026-12-12 04:49:39', '2026-12-12 08:08:52'),
(14, 4, 2, NULL, '2026-12-12 04:49:40', '2026-12-12 08:08:52'),
(15, 4, 3, NULL, '2026-12-12 04:49:41', '2026-12-12 08:08:53'),
(16, 4, 4, NULL, '2026-12-12 04:49:41', '2026-12-12 08:08:53');

-- --------------------------------------------------------

--
-- Table structure for table `user_wallet_address`
--

CREATE TABLE `user_wallet_address` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `global_user_wall_add_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `delete_time` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_wallet_address`
--

INSERT INTO `user_wallet_address` (`id`, `user_id`, `global_user_wall_add_id`, `name`, `status`, `created_at`, `updated_at`, `delete_time`) VALUES
(1, 1, 4, 'TKhvhGhUjkn1GzTZrpM9hwoMZhXaPt9iVt', 1, '2024-08-24 20:52:40', '2024-08-24 14:52:40', '2024-08-24 21:22:40'),
(2, 3, 5, 'TPNPcdTMUnq9HS1ejeZzGf7BJukq3NscQV', 1, '2024-09-22 12:30:29', '2024-09-22 06:30:29', '2024-09-22 13:00:29'),
(3, 4, 6, 'TBhZ5ZyMbZjGpqYm8cxip9M2Nm3SjFeAgR', 1, '2026-12-12 08:09:06', '2026-12-12 08:09:06', '2026-12-12 08:39:06');

-- --------------------------------------------------------

--
-- Table structure for table `verifyemail`
--

CREATE TABLE `verifyemail` (
  `id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL COMMENT '1=active,0=inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `verifyemail`
--

INSERT INTO `verifyemail` (`id`, `email`, `code`, `status`, `created_at`, `updated_at`) VALUES
(16, 'jannat@gmail.com', '8951', 1, '2024-07-11 12:44:25', '2024-07-11 12:44:25');

-- --------------------------------------------------------

--
-- Table structure for table `withdraw`
--

CREATE TABLE `withdraw` (
  `id` int(11) NOT NULL,
  `withdrawID` varchar(255) DEFAULT NULL,
  `depscription` text DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `withdrawal_amount` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `receivable_amount` int(11) DEFAULT NULL,
  `wallet_address` varchar(255) DEFAULT NULL,
  `withdrawal_pin` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `transection_fee` int(11) NOT NULL COMMENT '%',
  `payable_amount` double(10,2) DEFAULT NULL COMMENT 'After 5% deduction amount',
  `status` int(11) DEFAULT NULL COMMENT ' 	0=Review,2=Reject,1=Approved 	',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdrawal_method`
--

CREATE TABLE `withdrawal_method` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `currency_type_id` int(11) DEFAULT NULL,
  `wallet_address` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_user_payment_address`
--
ALTER TABLE `add_user_payment_address`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wallet_address` (`wallet_address`);

--
-- Indexes for table `boost_boot_setting`
--
ALTER TABLE `boost_boot_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `boost_mining_setting`
--
ALTER TABLE `boost_mining_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buy_token`
--
ALTER TABLE `buy_token`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categorys`
--
ALTER TABLE `categorys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `community`
--
ALTER TABLE `community`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countdown`
--
ALTER TABLE `countdown`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currency_type`
--
ALTER TABLE `currency_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_history`
--
ALTER TABLE `customer_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposit`
--
ALTER TABLE `deposit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expense_history`
--
ALTER TABLE `expense_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `global_wallet_address`
--
ALTER TABLE `global_wallet_address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kyc`
--
ALTER TABLE `kyc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_pay_history`
--
ALTER TABLE `loan_pay_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_request`
--
ALTER TABLE `loan_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_return_request`
--
ALTER TABLE `loan_return_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_settings`
--
ALTER TABLE `loan_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manual_adjustment`
--
ALTER TABLE `manual_adjustment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mininghistory`
--
ALTER TABLE `mininghistory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mining_categogy`
--
ALTER TABLE `mining_categogy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mining_categogy_duration`
--
ALTER TABLE `mining_categogy_duration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mining_process_history`
--
ALTER TABLE `mining_process_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mining_history_user_category_status_index` (`user_id`,`mining_category_id`,`status`);

--
-- Indexes for table `mining_progress`
--
ALTER TABLE `mining_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mining_progress_user_run_unique` (`user_id`,`mining_history_id`),
  ADD KEY `mining_progress_user_category_index` (`user_id`,`mining_category_id`);

--
-- Indexes for table `mining_service_buy_history`
--
ALTER TABLE `mining_service_buy_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_status`
--
ALTER TABLE `order_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post_category`
--
ALTER TABLE `post_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produc_categories`
--
ALTER TABLE `produc_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produc_img_history`
--
ALTER TABLE `produc_img_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rewards_centers_settings`
--
ALTER TABLE `rewards_centers_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reward_center_request`
--
ALTER TABLE `reward_center_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rule`
--
ALTER TABLE `rule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trade`
--
ALTER TABLE `trade`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trading_category`
--
ALTER TABLE `trading_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trading_duration`
--
ALTER TABLE `trading_duration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trading_subcategory`
--
ALTER TABLE `trading_subcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_history`
--
ALTER TABLE `transaction_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transfer`
--
ALTER TABLE `transfer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ocn_id` (`ocn_id`),
  ADD UNIQUE KEY `inviteCode` (`inviteCode`);

--
-- Indexes for table `user_bot_history`
--
ALTER TABLE `user_bot_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_mining_history`
--
ALTER TABLE `user_mining_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_mining_log`
--
ALTER TABLE `user_mining_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_wallet_address`
--
ALTER TABLE `user_wallet_address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `verifyemail`
--
ALTER TABLE `verifyemail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdraw`
--
ALTER TABLE `withdraw`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdrawal_method`
--
ALTER TABLE `withdrawal_method`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_user_payment_address`
--
ALTER TABLE `add_user_payment_address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `boost_mining_setting`
--
ALTER TABLE `boost_mining_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `buy_token`
--
ALTER TABLE `buy_token`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categorys`
--
ALTER TABLE `categorys`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `community`
--
ALTER TABLE `community`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `countdown`
--
ALTER TABLE `countdown`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `country`
--
ALTER TABLE `country`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=247;

--
-- AUTO_INCREMENT for table `currency_type`
--
ALTER TABLE `currency_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customer_history`
--
ALTER TABLE `customer_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deposit`
--
ALTER TABLE `deposit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expense_history`
--
ALTER TABLE `expense_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `global_wallet_address`
--
ALTER TABLE `global_wallet_address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kyc`
--
ALTER TABLE `kyc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loan_pay_history`
--
ALTER TABLE `loan_pay_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_request`
--
ALTER TABLE `loan_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `loan_return_request`
--
ALTER TABLE `loan_return_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loan_settings`
--
ALTER TABLE `loan_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `manual_adjustment`
--
ALTER TABLE `manual_adjustment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mininghistory`
--
ALTER TABLE `mininghistory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mining_categogy`
--
ALTER TABLE `mining_categogy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `mining_categogy_duration`
--
ALTER TABLE `mining_categogy_duration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `mining_process_history`
--
ALTER TABLE `mining_process_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `mining_progress`
--
ALTER TABLE `mining_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mining_service_buy_history`
--
ALTER TABLE `mining_service_buy_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_status`
--
ALTER TABLE `order_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_category`
--
ALTER TABLE `post_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produc_categories`
--
ALTER TABLE `produc_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produc_img_history`
--
ALTER TABLE `produc_img_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rewards_centers_settings`
--
ALTER TABLE `rewards_centers_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reward_center_request`
--
ALTER TABLE `reward_center_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rule`
--
ALTER TABLE `rule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `setting`
--
ALTER TABLE `setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trade`
--
ALTER TABLE `trade`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `trading_category`
--
ALTER TABLE `trading_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `trading_duration`
--
ALTER TABLE `trading_duration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `trading_subcategory`
--
ALTER TABLE `trading_subcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `transaction_history`
--
ALTER TABLE `transaction_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `transfer`
--
ALTER TABLE `transfer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_bot_history`
--
ALTER TABLE `user_bot_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_mining_history`
--
ALTER TABLE `user_mining_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_mining_log`
--
ALTER TABLE `user_mining_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user_wallet_address`
--
ALTER TABLE `user_wallet_address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `verifyemail`
--
ALTER TABLE `verifyemail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `withdraw`
--
ALTER TABLE `withdraw`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `withdrawal_method`
--
ALTER TABLE `withdrawal_method`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
