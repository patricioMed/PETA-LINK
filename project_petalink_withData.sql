-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2025 at 06:06 AM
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
-- Database: `project_petalink`
--

-- --------------------------------------------------------

--
-- Table structure for table `anniversary`
--

CREATE TABLE `anniversary` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `flowerName` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `availability` tinyint(1) DEFAULT 1,
  `category` varchar(50) NOT NULL DEFAULT 'anniversary'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anniversary`
--

INSERT INTO `anniversary` (`id`, `owner_id`, `flowerName`, `price`, `image_path`, `feedback`, `rating`, `availability`, `category`) VALUES
(1, 3, 'Red Rose', 200, 'uploads/1760153013_Red Rose.jpg', NULL, NULL, 1, 'anniversary'),
(3, 2, 'Red Rose', 300, 'uploads/1760153462_Red Rose.jpg', NULL, NULL, 1, 'anniversary'),
(5, 2, 'Sunflower', 200, 'uploads/1760155719_Sunflower.webp', NULL, NULL, 1, 'anniversary'),
(6, 1, 'Hydrangea', 300, 'uploads/1760161438_Hydrangea.webp', NULL, NULL, 1, 'anniversary'),
(7, 1, 'Tulip', 230, 'uploads/1760161647_Tulip.webp', NULL, NULL, 1, 'anniversary'),
(8, 1, 'Jasmine', 300, 'uploads/1760161676_Jasmine.jpg', NULL, NULL, 1, 'anniversary'),
(9, 2, 'Freesia', 200, 'uploads/1760162383_Freesia.jpg', NULL, NULL, 1, 'anniversary'),
(10, 2, 'White Rose', 230, 'uploads/1760162400_White Rose.jpg', NULL, NULL, 1, 'anniversary'),
(11, 2, 'Calla Lily', 200, 'uploads/1760162433_Calla Lily.webp', NULL, NULL, 1, 'anniversary'),
(12, 3, 'Sunflower', 200, 'uploads/1760163370_Sunflower.webp', NULL, NULL, 1, 'anniversary'),
(13, 3, 'Freesia', 210, 'uploads/1760163385_Freesia.jpg', NULL, NULL, 1, 'anniversary'),
(14, 3, 'White Rose', 200, 'uploads/1760163404_White Rose.jpg', NULL, NULL, 1, 'anniversary'),
(15, 3, 'Hydrangea', 230, 'uploads/1760163417_Hydrangea.webp', NULL, NULL, 1, 'anniversary'),
(17, 1, 'Flower Test 1', 100, 'uploads/1760448158_unique.jpg', NULL, NULL, 1, 'anniversary'),
(20, 1, 'Bunny', 235, 'uploads/1762357461_LAMB PLUSHIE WITH TULIP.JPG', NULL, NULL, 1, 'anniversary'),
(21, 1, 'Red Rose 1', 230, 'uploads/1760584444_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', NULL, NULL, 1, 'anniversary'),
(22, 1, 'Bear', 200, 'uploads/1760585280_WE BARE BEARS.JPG', NULL, NULL, 1, 'anniversary, birthday'),
(23, 1, 'Stargazer Lily', 290, 'uploads/1760587313_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', NULL, NULL, 1, 'anniversary, valentines'),
(24, 1, 'Bunny', 235, 'uploads/1762357461_LAMB PLUSHIE WITH TULIP.JPG', NULL, NULL, 1, 'anniversary'),
(50, 1, 'red rose bueat', 100, 'uploads/1760596916_WE BARE BEARS.JPG', NULL, NULL, 1, 'anniversary, birthday, valentines'),
(52, 3, 'Bears', 1234, 'uploads/1760600872_WE BARE BEARS.JPG', NULL, NULL, 1, 'anniversary, birthday'),
(53, 1, 'sunflower', 150, 'uploads/1761190807_chocolate1.jpeg', NULL, NULL, 1, 'anniversary, birthday'),
(55, 1, 'Chocolate-filled Strawberries 01', 506, 'uploads/1762353157_BISCOFF AND NUTELLA BROWNIES.JPG', NULL, NULL, 1, 'anniversary, birthday, valentines'),
(56, 1, 'Biscoff and Nutella Brownies', 399, 'uploads/1760503077_BISCOFF AND NUTELLA BROWNIES.JPG', NULL, NULL, 1, 'anniversary, others'),
(57, 1, 'Bunny', 235, 'uploads/1762357461_LAMB PLUSHIE WITH TULIP.JPG', NULL, NULL, 1, 'anniversary'),
(58, 1, 'Flower Test 002', 290, 'uploads/1762383993_Red Rose.jpg', NULL, NULL, 1, 'anniversary, valentines');

-- --------------------------------------------------------

--
-- Table structure for table `birthday`
--

CREATE TABLE `birthday` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `flowerName` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `category` varchar(50) NOT NULL DEFAULT 'birthday'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `birthday`
--

INSERT INTO `birthday` (`id`, `owner_id`, `flowerName`, `price`, `image_path`, `availability`, `category`) VALUES
(3, 1, 'Freesia', 240, 'uploads/1760161729_Freesia.jpg', 1, 'birthday'),
(4, 1, 'Peony', 230, 'uploads/1760161745_Peony.jpg', 1, 'birthday'),
(5, 1, 'Stargazer Lily', 250, 'uploads/1760161766_Stargazer Lily.webp', 1, 'birthday'),
(6, 1, 'Daisy', 200, 'uploads/1760161787_Daisy.jpg', 1, 'birthday'),
(7, 2, 'Ranunculus', 255, 'uploads/1760162457_Ranunculus.jpg', 1, 'birthday'),
(8, 2, 'Jasmine', 200, 'uploads/1760162474_Jasmine.jpg', 1, 'birthday'),
(9, 2, 'Gladiolus', 200, 'uploads/1760162612_Gladiolus.webp', 1, 'birthday'),
(10, 2, 'Hydrangea', 230, 'uploads/1760162635_Hydrangea.webp', 1, 'birthday'),
(11, 3, 'Peony', 200, 'uploads/1760163448_Peony.jpg', 1, 'birthday'),
(12, 3, 'Lavender', 210, 'uploads/1760163460_Lavender.webp', 1, 'birthday'),
(13, 3, 'Camellia', 250, 'uploads/1760163477_Camellia.png', 1, 'birthday'),
(14, 3, 'Jasmine', 200, 'uploads/1760163490_Jasmine.jpg', 1, 'birthday'),
(15, 3, 'Gladiolus', 200, 'uploads/1760163504_Gladiolus.webp', 0, 'birthday'),
(16, 1, 'Flower 01', 200, 'uploads/1760530374_unique.jpg', 1, 'birthday'),
(17, 1, 'Red Rose', 200, 'uploads/1760584148_WE BARE BEARS.JPG', 1, 'birthday'),
(19, 1, 'sunflower', 150, 'uploads/1761190807_chocolate1.jpeg', 1, 'anniversary, birthday'),
(37, 3, 'Bears', 1234, 'uploads/1760600872_WE BARE BEARS.JPG', 1, 'anniversary, birthday'),
(43, 1, 'Chocolate-filled Strawberries 01', 506, 'uploads/1762353157_BISCOFF AND NUTELLA BROWNIES.JPG', 1, 'anniversary, birthday, valentines'),
(44, 1, 'Red Rose', 235, 'uploads/1762357461_LAMB PLUSHIE WITH TULIP.JPG', 1, 'anniversary, birthday');

-- --------------------------------------------------------

--
-- Table structure for table `checkout_history`
--

CREATE TABLE `checkout_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `flower_id` int(11) DEFAULT NULL,
  `flowerName` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `purchase_date` datetime DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `delivery_address` varchar(255) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Completed',
  `owner_id` int(11) DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `viewed` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `checkout_history`
--

INSERT INTO `checkout_history` (`id`, `user_id`, `flower_id`, `flowerName`, `price`, `quantity`, `total`, `purchase_date`, `payment_method`, `delivery_address`, `feedback`, `rating`, `status`, `owner_id`, `category`, `viewed`) VALUES
(1, 2, 1, 'Red Rose - (Rainzha)', 200.00, 1, 200.00, '2025-10-11 12:02:00', 'COD', NULL, 'Nice!!!', 5, 'Completed', 3, '', 1),
(3, 2, 3, 'Red Rose - (Airenes)', 300.00, 1, 300.00, '2025-10-11 12:03:02', 'COD', NULL, NULL, NULL, 'Delivered', 2, '', 1),
(4, 2, 8, 'Sunflower - (Airenes)', 200.00, 1, 200.00, '2025-10-11 13:41:30', 'Pick Up', NULL, NULL, NULL, 'Pending', 2, '', 0),
(5, 2, 58, 'Hydrangea', 230.00, 1, 230.00, '2025-10-11 14:48:59', 'Pick Up', NULL, 'Yeahhhh woahhh!!!', 3, 'Completed', 3, '', 1),
(6, 3, 58, 'Hydrangea', 230.00, 2, 460.00, '2025-10-11 14:51:03', 'COD', NULL, 'Damn!!!', 4, 'Completed', 3, '', 1),
(7, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 08:52:16', 'Pick Up', NULL, NULL, NULL, 'Pending', 3, '', 0),
(8, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 08:53:01', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(9, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 08:54:22', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(10, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 08:57:28', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(11, 2, 4, 'Sunflower', 200.00, 2, 400.00, '2025-10-12 09:03:34', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(12, 2, 4, 'Sunflower', 200.00, 5, 1000.00, '2025-10-12 09:04:11', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(13, 2, 4, 'Sunflower', 200.00, 9, 1800.00, '2025-10-12 09:10:14', 'Pick Up', NULL, NULL, NULL, 'Pending', 1, '', 0),
(14, 2, 4, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 09:10:48', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(15, 2, 4, 'Sunflower', 200.00, 6, 1200.00, '2025-10-12 09:15:36', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(16, 2, 4, 'Sunflower', 200.00, 2, 400.00, '2025-10-12 09:15:57', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(17, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 09:20:27', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(18, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 09:20:44', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(19, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 09:21:04', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(20, 2, 58, 'Hydrangea', 200.00, 8, 1600.00, '2025-10-12 09:30:58', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(21, 2, 10, 'Hydrangea', 200.00, 1, 200.00, '2025-10-12 09:37:00', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(22, 2, 4, 'Sunflower', 200.00, 18, 3600.00, '2025-10-12 09:37:24', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(23, 2, 4, 'Sunflower', 200.00, 2, 400.00, '2025-10-12 09:38:05', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(24, 2, 10, 'Hydrangea', 200.00, 1, 200.00, '2025-10-12 09:38:27', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(25, 2, 4, 'Sunflower', 200.00, 2, 400.00, '2025-10-12 09:39:01', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(26, 2, 13, 'Freesia', 200.00, 2, 400.00, '2025-10-12 09:39:49', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(27, 2, 13, 'Freesia', 200.00, 1, 200.00, '2025-10-12 09:40:23', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(28, 2, 52, 'Sunflower', 200.00, 2, 400.00, '2025-10-12 09:59:49', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(29, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 10:22:28', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(30, 2, 58, 'Hydrangea', 200.00, 1, 200.00, '2025-10-12 10:22:49', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(31, 2, 43, 'Freesia', 200.00, 1, 200.00, '2025-10-12 10:23:24', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(32, 2, 52, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 11:18:26', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(33, 2, 52, 'Sunflower', 200.00, 7, 1400.00, '2025-10-12 11:49:15', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(34, 2, 52, 'Sunflower', 200.00, 3, 600.00, '2025-10-12 12:32:57', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(35, 2, 52, 'Sunflower', 200.00, 5, 1000.00, '2025-10-12 13:05:55', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(36, 2, 52, 'Sunflower', 200.00, 9, 1800.00, '2025-10-12 13:06:55', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(37, 2, 4, 'Sunflower HFS', 200.00, 2, 400.00, '2025-10-12 13:27:02', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(38, 2, 52, 'Sunflower', 200.00, 4, 800.00, '2025-10-12 13:27:48', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(39, 2, 43, 'Freesia', 200.00, 1, 200.00, '2025-10-12 13:30:36', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(40, 2, 4, 'Sunflower HFS', 200.00, 1, 200.00, '2025-10-12 13:42:37', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(41, 2, 4, 'Sunflower HFS', 200.00, 5, 1000.00, '2025-10-12 13:43:57', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(42, 2, 4, 'Sunflower HFS', 200.00, 1, 200.00, '2025-10-12 13:44:40', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(43, 2, 43, 'Freesia', 200.00, 1, 200.00, '2025-10-12 13:45:23', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(44, 2, 43, 'Freesia', 200.00, 1, 200.00, '2025-10-12 13:46:32', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(45, 2, 43, 'Freesia', 200.00, 1, 200.00, '2025-10-12 14:06:38', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(46, 2, 43, 'Freesia', 200.00, 2, 400.00, '2025-10-12 14:16:48', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(47, 2, 43, 'Freesia', 200.00, 1, 200.00, '2025-10-12 14:34:57', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(48, 2, 13, 'Freesia', 200.00, 1, 200.00, '2025-10-12 14:49:31', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(49, 2, 50, 'Gladiolus', 200.00, 1, 200.00, '2025-10-12 14:51:00', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(50, 2, 44, 'White Rose', 200.00, 1, 200.00, '2025-10-12 14:57:56', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(52, 2, 43, 'Freesia', 200.00, 1, 200.00, '2025-10-12 15:18:02', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(53, 2, 4, 'Sunflower HFS', 200.00, 1, 200.00, '2025-10-12 15:41:26', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(54, 2, 25, 'Freesia', 200.00, 1, 200.00, '2025-10-12 15:41:46', 'COD', NULL, NULL, NULL, 'Pending', 2, '', 0),
(55, 2, 10, 'Hydrangea', 200.00, 1, 200.00, '2025-10-12 15:42:45', 'COD', NULL, NULL, NULL, 'Pending', 1, '', 0),
(56, 2, 26, 'White Rose', 230.00, 1, 230.00, '2025-10-12 15:44:34', 'COD', NULL, 'Nice hehe!!!', 5, 'Completed', 2, '', 1),
(57, 2, 29, 'Jasmine', 200.00, 1, 200.00, '2025-10-12 15:47:40', 'COD', NULL, NULL, NULL, 'Pending', 2, '', 0),
(58, 3, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-12 17:18:12', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(59, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-12 17:19:01', 'COD', NULL, 'Nice one!!!', 4, 'Completed', 3, '', 1),
(60, 2, 7, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 17:31:41', 'COD', NULL, NULL, NULL, 'Pending', 2, '', 0),
(61, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-12 18:04:28', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(62, 2, 10, 'Hydrangea', 200.00, 1, 200.00, '2025-10-12 18:06:52', 'COD', NULL, 'Woahh Nice!!!', 4, 'Completed', 1, '', 1),
(63, 2, 3, 'Red Rose', 300.00, 2, 600.00, '2025-10-13 07:09:58', 'COD', NULL, 'may notif na!!!', 5, 'Completed', 2, '', 1),
(64, 11, 10, 'Hydrangea', 200.00, 1, 200.00, '2025-10-13 12:23:04', 'COD', NULL, NULL, NULL, 'Completed', 1, '', 1),
(65, 11, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-13 12:23:55', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(66, 11, 4, 'Sunflower HFS', 200.00, 1, 200.00, '2025-10-13 12:23:55', 'COD', NULL, NULL, NULL, 'Out for Delivery', 1, '', 1),
(67, 11, 26, 'White Rose', 230.00, 1, 230.00, '2025-10-13 13:40:56', 'Pick Up', NULL, NULL, NULL, 'Pick Up', 2, '', 0),
(68, 11, 4, 'Sunflower HFS', 200.00, 1, 200.00, '2025-10-13 13:45:25', 'COD', NULL, NULL, NULL, 'Confirmed/Preparing', 1, '', 1),
(69, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-13 16:50:43', 'COD', NULL, NULL, NULL, 'Pending', 3, '', 0),
(70, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-13 16:52:11', 'COD', NULL, 'Damnn!!!', 5, 'Completed', 3, '', 1),
(72, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-13 19:24:27', 'Pick Up', NULL, NULL, NULL, 'Out for Delivery', 3, '', 1),
(73, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-13 19:30:36', 'COD', NULL, NULL, NULL, 'Confirmed/Preparing', 3, '', 1),
(74, 2, 4, 'Sunflower HFS', 200.00, 1, 200.00, '2025-10-13 19:45:28', 'COD', NULL, 'Damn!!!', 5, 'Completed', 1, '', 1),
(75, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-13 21:33:42', 'COD', 'UDD', 'Test 123!!!', 5, 'Completed', 3, '', 1),
(76, 2, 3, 'Red Rose', 300.00, 1, 300.00, '2025-10-13 21:53:40', 'COD', 'UDD2', NULL, NULL, 'Out for delivery', 2, '', 1),
(77, 2, 12, 'Jasmine', 300.00, 1, 300.00, '2025-10-13 21:57:39', 'COD', 'UDD3', NULL, NULL, 'Pending', 1, '', 0),
(78, 2, 12, 'Jasmine', 300.00, 1, 300.00, '2025-10-13 22:07:21', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(79, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-13 22:11:15', 'Pick Up', 'Dagupan', 'Haytsss!!!', 4, 'Completed', 3, '', 1),
(80, 2, 42, 'Sunflower', 200.00, 1, 200.00, '2025-10-13 22:12:47', 'COD', 'UDD4', NULL, NULL, 'Out for Delivery', 3, '', 1),
(81, 2, 45, 'Hydrangea', 230.00, 1, 230.00, '2025-10-13 22:31:42', 'Pick Up', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(82, 2, 13, 'Freesia', 200.00, 1, 200.00, '2025-10-13 22:56:48', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(83, 2, 12, 'Jasmine', 300.00, 1, 300.00, '2025-10-13 22:57:56', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(84, 2, 10, 'Hydrangea', 200.00, 1, 200.00, '2025-10-13 22:57:56', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(85, 2, 7, 'Sunflower', 200.00, 1, 200.00, '2025-10-13 23:01:25', 'COD', 'Dagupan', NULL, NULL, 'Pending', 2, '', 0),
(86, 2, 12, 'Jasmine', 300.00, 1, 300.00, '2025-10-13 23:03:40', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(87, 17, 27, 'Calla Lily', 220.00, 1, 220.00, '2025-10-14 10:19:45', 'Pick Up', 'Street,Bou,Dag', NULL, NULL, 'Pending', 2, '', 0),
(88, 11, 3, 'Red Rose', 300.00, 1, 300.00, '2025-10-14 15:31:35', 'COD', 'Bonuan Gueset, Dagupan City', NULL, NULL, 'Pending', 2, '', 0),
(89, 11, 3, 'Red Rose', 300.00, 1, 300.00, '2025-10-14 15:41:19', 'COD', 'Bonuan Gueset, Dagupan City', NULL, NULL, 'Pending', 2, '', 0),
(91, 11, 45, 'Hydrangea', 230.00, 1, 230.00, '2025-10-14 15:52:14', 'COD', 'Bonuan Gueset, Dagupan City', NULL, NULL, 'Pending', 3, '', 0),
(92, 11, 44, 'White Rose', 200.00, 1, 200.00, '2025-10-14 15:55:39', 'COD', 'Bonuan Gueset, Dagupan City', NULL, NULL, 'Pending', 3, '', 0),
(93, 11, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-14 16:10:24', 'COD', 'Bonuan Gueset, Dagupan City', NULL, NULL, 'Pending', 3, '', 0),
(95, 2, 12, 'Jasmine', 300.00, 1, 300.00, '2025-10-14 23:27:43', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(96, 2, 42, 'Sunflower', 200.00, 1, 200.00, '2025-10-15 00:55:58', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(97, 2, 42, 'Sunflower', 200.00, 4, 800.00, '2025-10-15 00:56:14', 'COD', 'Dagupan', 'DAMN!!! 1234', 5, 'Completed', 3, '', 1),
(98, 2, 47, 'Lavender', 210.00, 1, 210.00, '2025-10-15 01:19:30', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(99, 2, 54, 'Stargazer Lily', 260.00, 1, 260.00, '2025-10-15 01:24:19', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(100, 2, 45, 'Hydrangea', 200.00, 1, 200.00, '2025-10-15 01:27:49', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(101, 2, 53, 'Tulip', 230.00, 1, 230.00, '2025-10-15 01:30:28', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(102, 2, 14, 'Peony', 230.00, 1, 230.00, '2025-10-15 01:57:50', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(104, 2, 46, 'Peony', 200.00, 1, 200.00, '2025-10-15 02:00:11', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(105, 2, 4, 'Sunflower HFS', 200.00, 1, 200.00, '2025-10-15 02:23:44', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(106, 2, 45, 'Hydrangea', 230.00, 1, 230.00, '2025-10-15 04:09:44', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(107, 11, 44, 'White Rose', 200.00, 10, 2000.00, '2025-10-15 10:23:35', 'COD', 'Bonuan Gueset, Dagupan City', NULL, NULL, 'Pending', 3, '', 0),
(108, 2, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-15 10:31:48', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(109, 2, 42, 'Sunflower', 200.00, 1, 200.00, '2025-10-15 10:40:15', 'Pick Up', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(110, 2, 11, 'Tulip', 230.00, 1, 230.00, '2025-10-15 10:40:53', 'Pick Up', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(111, 2, 3, 'Red Rose', 300.00, 1, 300.00, '2025-10-15 10:50:59', 'COD', 'Dagupan', NULL, NULL, 'Pending', 2, '', 0),
(112, 2, 25, 'Freesia', 200.00, 1, 200.00, '2025-10-15 10:55:44', 'COD', 'Dagupan', NULL, NULL, 'Pending', 2, '', 0),
(113, 2, 43, 'Freesia', 210.00, 1, 210.00, '2025-10-15 10:57:38', 'COD', 'Dagupan', NULL, NULL, 'Completed', 3, '', 1),
(114, 2, 26, 'White Rose', 230.00, 5, 1150.00, '2025-10-15 10:59:24', 'COD', 'Dagupan', NULL, NULL, 'Pending', 2, '', 0),
(115, 2, 3, 'Red Rose', 300.00, 1, 300.00, '2025-10-15 11:00:55', 'Pick Up', 'Street,Bou,Dag', NULL, NULL, 'Pending', 2, '', 0),
(116, 2, 45, 'Hydrangea', 230.00, 1, 230.00, '2025-10-15 11:03:10', 'COD', 'Dagupan', 'nicwes!!', 5, 'Completed', 3, '', 1),
(117, 2, 43, 'Freesia', 210.00, 1, 210.00, '2025-10-15 11:05:21', 'COD', 'Dagupan', 'nice 123!!!', 4, 'Completed', 3, '', 1),
(118, 2, 44, 'White Rose', 200.00, 1, 200.00, '2025-10-15 11:17:51', 'COD', 'Dagupan', 'damn!!!!', 5, 'Completed', 3, '', 1),
(119, 2, 23, 'Lavender', 200.00, 1, 200.00, '2025-10-15 11:18:53', 'COD', 'pOGO mANGALDAN, pANGASINAN', 'Nice!!!!', 5, 'Completed', 1, '', 1),
(120, 2, 63, 'Chocolate-filled Strawberries', 550.00, 1, 550.00, '2025-10-15 12:40:41', 'COD', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(121, 2, 45, 'Hydrangea', 230.00, 1, 230.00, '2025-10-15 13:24:54', 'COD', 'Dagupan', NULL, NULL, 'Pending', 3, '', 0),
(122, 2, 68, 'We Bare Bears Plushie', 350.00, 1, 350.00, '2025-10-15 13:25:30', 'Pick Up', 'Dagupan', NULL, NULL, 'Pending', 1, '', 0),
(123, 2, 68, 'We Bare Bears Plushie', 350.00, 1, 350.00, '2025-10-15 13:26:03', 'COD', 'pOGO mANGALDAN, pANGASINANNN', NULL, NULL, 'Pending', 1, '', 0),
(124, 2, 68, 'We Bare Bears Plushie', 350.00, 1, 350.00, '2025-10-15 13:27:31', 'COD', 'HO', NULL, NULL, 'Out for delivery', 1, '', 1),
(125, 25, 14, 'Peony', 230.00, 1, 230.00, '2025-10-15 15:37:17', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 1, '', 0),
(126, 25, 45, 'Hydrangea', 230.00, 1, 230.00, '2025-10-15 15:39:01', 'Pick Up', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'beta', 1, 'Out for delivery', 3, '', 1),
(127, 25, 72, 'Flower 01', 200.00, 1, 200.00, '2025-10-15 20:46:56', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'Nice Beta Test!', 3, 'Completed', 1, '', 1),
(128, 25, 71, 'Red Rose', 200.00, 1, 200.00, '2025-10-15 22:58:31', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 1, '', 0),
(129, 25, 3, 'Red Rose', 300.00, 3, 900.00, '2025-10-17 20:03:39', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0),
(130, 25, 1, 'Red Rose', 200.00, 3, 600.00, '2025-10-17 20:04:34', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Confirmed/Preparing', 3, '', 1),
(131, 25, 7, 'Sunflower', 200.00, 1, 200.00, '2025-10-17 20:10:43', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0),
(132, 25, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-23 11:33:27', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 3, '', 0),
(133, 25, 27, 'Calla Lily', 220.00, 1, 220.00, '2025-10-23 11:35:15', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0),
(134, 25, 27, 'Calla Lily', 200.00, 1, 200.00, '2025-10-23 11:36:00', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0),
(135, 25, 83, 'sunflower', 150.00, 1, 150.00, '2025-10-23 12:39:17', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 1, '', 0),
(136, 25, 110, 'Bears', 1234.00, 1, 1234.00, '2025-11-05 22:37:51', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'We bears!!!', 5, 'Completed', 3, '', 1),
(137, 25, 62, 'Flower Test 1', 100.00, 1, 100.00, '2025-11-06 11:58:58', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 1, '', 0),
(138, 25, 83, 'sunflower', 150.00, 5, 750.00, '2025-11-06 12:03:56', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'ghgfhf', 4, 'Completed', 1, '', 1),
(139, 25, 108, 'red rose bueat', 100.00, 1, 100.00, '2025-11-06 12:37:09', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 1, '', 0),
(140, 25, 37, 'Tulip', 220.00, 3, 660.00, '2025-11-06 12:47:14', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0),
(141, 25, 7, 'Sunflower', 200.00, 1, 200.00, '2025-11-06 12:57:25', 'COD', 'binmaley pangasinan', NULL, NULL, 'Pending', 2, '', 0),
(142, 25, 110, 'Bears', 1234.00, 1, 1234.00, '2025-11-06 13:02:00', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'good', 4, 'Completed', 3, '', 1),
(143, 25, 3, 'Red Rose', 300.00, 1, 300.00, '2025-11-06 13:37:33', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0),
(144, 25, 27, 'Calla Lily', 200.00, 1, 200.00, '2025-11-06 14:00:42', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0),
(145, 25, 115, 'Flower Test 002', 290.00, 3, 870.00, '2025-11-06 14:09:24', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'accurate to image', 5, 'Completed', 1, '', 1),
(146, 25, 28, 'Ranunculus', 255.00, 1, 255.00, '2025-11-06 14:35:15', 'Pick Up', 'pOGO mANGALDAN, pANGASINAN', NULL, NULL, 'Pending', 2, '', 0),
(147, 28, 27, 'Calla Lily', 220.00, 1, 220.00, '2025-11-06 15:10:45', 'COD', 'ST, ST,ST', 'asasas', 4, 'Completed', 2, '', 1),
(148, 28, 77, 'Stargazer Lily', 290.00, 1, 290.00, '2025-11-06 15:10:45', 'COD', 'ST, ST,ST', NULL, NULL, 'Pending', 1, '', 0),
(149, 25, 110, 'Bears', 1234.00, 1, 1234.00, '2025-11-06 15:34:53', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Completed', 3, '', 1),
(150, 25, 28, 'Ranunculus', 255.00, 1, 255.00, '2025-11-06 16:35:52', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0),
(151, 25, 42, 'Sunflower', 240.00, 2, 480.00, '2025-11-06 16:35:52', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Out for delivery', 3, '', 1),
(152, 25, 1, 'Red Rose', 200.00, 2, 400.00, '2025-11-06 16:44:19', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Completed', 3, '', 1),
(153, 25, 115, 'Flower Test 002', 290.00, 1, 290.00, '2025-11-07 05:48:25', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 1, '', 0),
(154, 25, 10, 'Hydrangea', 300.00, 1, 300.00, '2025-11-07 09:18:33', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 1, '', 0),
(155, 25, 10, 'Hydrangea', 300.00, 1, 300.00, '2025-11-07 09:56:46', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 1, '', 0),
(156, 25, 43, 'Freesia', 210.00, 1, 210.00, '2025-11-07 13:36:19', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 3, '', 0),
(157, 25, 25, 'Freesia', 200.00, 1, 200.00, '2025-11-07 13:56:57', 'COD', '137 Ildefonso St, Brgy Capaoay, San Jacinto', NULL, NULL, 'Pending', 2, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `flowers`
--

CREATE TABLE `flowers` (
  `flower_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `flowerName` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `availability` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flowers`
--

INSERT INTO `flowers` (`flower_id`, `owner_id`, `flowerName`, `description`, `price`, `image`, `created_at`, `availability`) VALUES
(1, 3, 'Red Rose', '', 200.00, 'uploads/1760153013_Red Rose.jpg', '2025-10-11 03:23:33', 1),
(3, 2, 'Red Rose', '', 300.00, 'uploads/1760153462_Red Rose.jpg', '2025-10-11 03:31:02', 1),
(4, 1, 'Sunflower HFS', '', 200.00, 'uploads/1760154144_Sunflower.webp', '2025-10-11 03:42:24', 1),
(7, 2, 'Sunflower', '', 200.00, 'uploads/1760155719_Sunflower.webp', '2025-10-11 04:08:39', 1),
(8, 2, 'Sunflower', '', 200.00, 'uploads/1760155719_Sunflower.webp', '2025-10-11 04:09:08', 1),
(10, 1, 'Hydrangea', '', 300.00, 'uploads/1760161438_Hydrangea.webp', '2025-10-11 05:43:58', 1),
(11, 1, 'Tulip', '', 230.00, 'uploads/1760161647_Tulip.webp', '2025-10-11 05:47:27', 1),
(12, 1, 'Jasmine', '', 300.00, 'uploads/1760161676_Jasmine.jpg', '2025-10-11 05:47:56', 1),
(13, 1, 'Freesia', '', 240.00, 'uploads/1760161729_Freesia.jpg', '2025-10-11 05:48:49', 1),
(14, 1, 'Peony', '', 230.00, 'uploads/1760161745_Peony.jpg', '2025-10-11 05:49:05', 1),
(16, 1, 'Daisy', '', 200.00, 'uploads/1760161787_Daisy.jpg', '2025-10-11 05:49:47', 1),
(17, 1, 'Orchid', '', 200.00, 'uploads/1760162017_Orchid.webp', '2025-10-11 05:53:37', 1),
(18, 1, 'Gladiolus', '', 230.00, 'uploads/1760162041_Gladiolus.webp', '2025-10-11 05:54:01', 1),
(19, 1, 'Calla Lily', '', 200.00, 'uploads/1760162057_Calla Lily.webp', '2025-10-11 05:54:17', 1),
(20, 1, 'Lisianthus', '', 200.00, 'uploads/1760162073_Lisianthus.png', '2025-10-11 05:54:33', 1),
(21, 1, 'White Rose', '', 230.00, 'uploads/1760162106_White Rose.jpg', '2025-10-11 05:55:06', 1),
(22, 1, 'Alstroemeria', '', 255.00, 'uploads/1760162125_Alstroemeria.jpg', '2025-10-11 05:55:25', 1),
(23, 1, 'Lavender', '', 200.00, 'uploads/1760162161_Lavender.webp', '2025-10-11 05:56:01', 1),
(24, 1, 'Camellia', '', 200.00, 'uploads/1760162179_Camellia.png', '2025-10-11 05:56:19', 1),
(25, 2, 'Freesia', '', 200.00, 'uploads/1760162383_Freesia.jpg', '2025-10-11 05:59:43', 1),
(26, 2, 'White Rose', '', 230.00, 'uploads/1760162400_White Rose.jpg', '2025-10-11 06:00:00', 1),
(27, 2, 'Calla Lily', '', 200.00, 'uploads/1760162433_Calla Lily.webp', '2025-10-11 06:00:33', 1),
(28, 2, 'Ranunculus', '', 255.00, 'uploads/1760162457_Ranunculus.jpg', '2025-10-11 06:00:57', 1),
(29, 2, 'Jasmine', '', 200.00, 'uploads/1760162474_Jasmine.jpg', '2025-10-11 06:01:14', 1),
(30, 2, 'Gladiolus', '', 200.00, 'uploads/1760162612_Gladiolus.webp', '2025-10-11 06:03:32', 1),
(31, 2, 'Hydrangea', '', 230.00, 'uploads/1760162635_Hydrangea.webp', '2025-10-11 06:03:55', 1),
(32, 2, 'Hydrangea', '', 200.00, 'uploads/1760163080_Hydrangea.webp', '2025-10-11 06:11:20', 1),
(33, 2, 'Stargazer Lily', '', 230.00, 'uploads/1760163101_Stargazer Lily.webp', '2025-10-11 06:11:41', 1),
(34, 2, 'Lisianthus', '', 210.00, 'uploads/1760163124_Lisianthus.png', '2025-10-11 06:12:04', 1),
(35, 2, 'Calla Lily', '', 220.00, 'uploads/1760163146_Calla Lily.webp', '2025-10-11 06:12:26', 1),
(36, 2, 'White Rose', '', 260.00, 'uploads/1760163166_White Rose.jpg', '2025-10-11 06:12:46', 1),
(37, 2, 'Tulip', '', 220.00, 'uploads/1760163181_Tulip.webp', '2025-10-11 06:13:01', 1),
(38, 2, 'Red Rose', '', 240.00, 'uploads/1760163207_Red Rose.jpg', '2025-10-11 06:13:27', 1),
(39, 2, 'Pink Carnation', '', 230.00, 'uploads/1760163226_Pink Carnation.jpg', '2025-10-11 06:13:46', 1),
(40, 2, 'Sunflower', '', 200.00, 'uploads/1760163240_Sunflower.webp', '2025-10-11 06:14:00', 1),
(41, 2, 'Jasmine', '', 200.00, 'uploads/1760163253_Jasmine.jpg', '2025-10-11 06:14:13', 1),
(42, 3, 'Sunflower', '', 200.00, 'uploads/1760163370_Sunflower.webp', '2025-10-11 06:16:10', 1),
(43, 3, 'Freesia', '', 210.00, 'uploads/1760163385_Freesia.jpg', '2025-10-11 06:16:25', 1),
(44, 3, 'White Rose', '', 200.00, 'uploads/1760163404_White Rose.jpg', '2025-10-11 06:16:44', 1),
(45, 3, 'Hydrangea', '', 230.00, 'uploads/1760163417_Hydrangea.webp', '2025-10-11 06:16:57', 1),
(46, 3, 'Peony', '', 200.00, 'uploads/1760163448_Peony.jpg', '2025-10-11 06:17:28', 1),
(47, 3, 'Lavender', '', 210.00, 'uploads/1760163460_Lavender.webp', '2025-10-11 06:17:40', 1),
(48, 3, 'Camellia', '', 250.00, 'uploads/1760163477_Camellia.png', '2025-10-11 06:17:57', 1),
(49, 3, 'Jasmine', '', 200.00, 'uploads/1760163490_Jasmine.jpg', '2025-10-11 06:18:10', 1),
(50, 3, 'Gladiolus', '', 200.00, 'uploads/1760163504_Gladiolus.webp', '2025-10-11 06:18:24', 1),
(51, 3, 'Lisianthus', '', 200.00, 'uploads/1760163529_Lisianthus.png', '2025-10-11 06:18:49', 1),
(52, 3, 'Sunflower', '', 240.00, 'uploads/1760163550_Sunflower.webp', '2025-10-11 06:19:10', 1),
(53, 3, 'Tulip', '', 200.00, 'uploads/1760163561_Tulip.webp', '2025-10-11 06:19:21', 1),
(54, 3, 'Stargazer Lily', '', 260.00, 'uploads/1760163575_Stargazer Lily.webp', '2025-10-11 06:19:35', 1),
(55, 3, 'Camellia', '', 230.00, 'uploads/1760163592_Camellia.png', '2025-10-11 06:19:52', 1),
(56, 3, 'Calla Lily', '', 230.00, 'uploads/1760163614_Calla Lily.webp', '2025-10-11 06:20:14', 1),
(57, 3, 'Peony', '', 210.00, 'uploads/1760163629_Peony.jpg', '2025-10-11 06:20:29', 1),
(58, 3, 'Hydrangea', '', 200.00, 'uploads/1760163641_Hydrangea.webp', '2025-10-11 06:20:41', 1),
(59, 3, 'Tulip', '', 230.00, 'uploads/1760163655_Tulip.webp', '2025-10-11 06:20:55', 1),
(60, 3, 'Jasmine', '', 230.00, 'uploads/1760163669_Jasmine.jpg', '2025-10-11 06:21:09', 1),
(61, 1, 'fLOWER 1', '', 200.00, 'uploads/1760429797_finalLogo_real.png', '2025-10-14 08:16:37', 0),
(62, 1, 'Flower Test 1', '', 100.00, 'uploads/1760448158_unique.jpg', '2025-10-14 13:21:34', 0),
(63, 1, 'Chocolate-filled Strawberries 01', '', 506.00, 'uploads/1762353157_BISCOFF AND NUTELLA BROWNIES.JPG', '2025-10-15 04:29:10', 1),
(64, 1, 'Biscoff and Nutella Brownies', '', 399.00, 'uploads/1760503077_BISCOFF AND NUTELLA BROWNIES.JPG', '2025-10-15 04:29:50', 1),
(65, 1, 'Coquette Bento Cake', '', 500.00, 'uploads/1760503091_COQUETTE BENTO CAKE.JPG', '2025-10-15 04:30:43', 1),
(66, 1, 'Vanilla Bento Cake with Mixed Berries', '', 800.00, 'uploads/1760503118_VANILLA BENTO CAKE WITH MIXED BERRIES.JPG', '2025-10-15 04:31:19', 1),
(67, 1, 'Lamb Plushie with Tulip', '', 400.00, 'uploads/1760503131_LAMB PLUSHIE WITH TULIP.JPG', '2025-10-15 04:31:45', 1),
(68, 1, 'We Bare Bears Plushie', '', 350.00, 'uploads/1760503145_WE BARE BEARS.JPG', '2025-10-15 04:32:10', 1),
(71, 1, 'Bunny', '', 235.00, 'uploads/1762357461_LAMB PLUSHIE WITH TULIP.JPG', '2025-10-15 12:10:19', 1),
(72, 1, 'Flower 01', '', 200.00, 'uploads/1760530374_unique.jpg', '2025-10-15 12:11:30', 1),
(73, 1, 'Flower 3', '', 300.00, 'uploads/1760530418_unique.jpg', '2025-10-15 12:13:38', 1),
(74, 1, 'Flower 4', '', 300.00, 'uploads/1760530443_unique.jpg', '2025-10-15 12:14:03', 1),
(75, 1, 'Chocolate', '', 1000.00, 'uploads/1760530472_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', '2025-10-15 12:14:32', 1),
(76, 1, 'Bear', '', 200.00, '0', '2025-10-16 03:28:00', 1),
(77, 1, 'Stargazer Lily', '', 290.00, 'uploads/1760587313_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', '2025-10-16 04:01:53', 1),
(78, 1, 'Bunny', '', 235.00, 'uploads/1762357461_LAMB PLUSHIE WITH TULIP.JPG', '2025-10-16 04:03:26', 1),
(79, 1, 'Bear 02', '', 200.00, 'uploads/1760587698_WE BARE BEARS.JPG', '2025-10-16 04:08:18', 1),
(80, 1, 'hatdog', '', 100.00, 'uploads/1760587802_9d85d96d-406a-483a-b134-fe0b9797fd13.jpg', '2025-10-16 04:10:02', 1),
(81, 1, 'Red Rose 001', '', 99.00, 'uploads/1760588298_0f274b60-09ed-4d19-a956-08cc08873e39.jpeg', '2025-10-16 04:18:18', 1),
(82, 1, 'Hydrangea', '', 12.00, 'uploads/1760588853_VANILLA BENTO CAKE WITH MIXED BERRIES.JPG', '2025-10-16 04:27:33', 1),
(83, 1, 'sunflower', '', 150.00, 'uploads/1761190807_chocolate1.jpeg', '2025-10-16 04:48:50', 1),
(84, 1, 'Bunny', '', 235.00, 'uploads/1762357461_LAMB PLUSHIE WITH TULIP.JPG', '2025-10-16 04:50:21', 1),
(85, 1, 'Red Rose 002', '', 456.00, 'uploads/1760591965_VANILLA BENTO CAKE WITH MIXED BERRIES.JPG', '2025-10-16 04:57:54', 1),
(86, 1, 'sunflower', '', 150.00, 'uploads/1761190807_chocolate1.jpeg', '2025-10-16 05:08:32', 1),
(87, 1, 'Kath', '', 2345678.00, 'uploads/1760591996_chocolate1.jpeg', '2025-10-16 05:19:56', 1),
(88, 1, 'Zeke', '', 123456.00, 'uploads/1760592227_WE BARE BEARS.JPG', '2025-10-16 05:23:47', 1),
(89, 1, 'ghervie', '', 99999999.99, 'uploads/1760592421_COQUETTE BENTO CAKE.JPG', '2025-10-16 05:27:01', 1),
(90, 1, 'Stargazer Lily', '', 290.00, 'uploads/1760587313_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', '2025-10-16 05:31:16', 1),
(91, 1, 'tr', '', 34.00, 'uploads/1760592740_BISCOFF AND NUTELLA BROWNIES.JPG', '2025-10-16 05:32:20', 1),
(92, 1, 'rtyu', '', 234.00, 'uploads/1760592773_BISCOFF AND NUTELLA BROWNIES.JPG', '2025-10-16 05:32:53', 1),
(93, 1, 'Worjub', '', 12.00, 'uploads/1760592834_chocolate1.jpeg', '2025-10-16 05:33:54', 1),
(94, 1, 'rrr', '', 45.00, 'uploads/1760592983_BISCOFF AND NUTELLA BROWNIES.JPG', '2025-10-16 05:36:23', 1),
(95, 1, 'fghjk', '', 23.00, 'uploads/1760593064_BISCOFF AND NUTELLA BROWNIES.JPG', '2025-10-16 05:37:44', 1),
(96, 1, 'Red Rose beta', '', 1111.00, 'uploads/1760593474_WE BARE BEARS.JPG', '2025-10-16 05:44:34', 1),
(97, 1, 'zeke test1', '', 1.00, 'uploads/1760593785_WE BARE BEARS.JPG', '2025-10-16 05:49:45', 1),
(98, 1, 'testw', '', 1.00, 'uploads/1760593975_COQUETTE BENTO CAKE.JPG', '2025-10-16 05:52:55', 1),
(99, 1, 'hahaha', '', 12356.00, 'uploads/1760594399_CHOCOLATE-FILLED STRAWBERRIES.JPG', '2025-10-16 05:59:59', 1),
(100, 1, 'WASRDFYHJK', '', 34567.00, 'uploads/1760594860_WE BARE BEARS.JPG', '2025-10-16 06:07:40', 1),
(101, 1, 'ytfyg', '', 567.00, 'uploads/1760595034_LAMB PLUSHIE WITH TULIP.JPG', '2025-10-16 06:10:34', 1),
(102, 1, 'dfghjkl', '', 1234567.00, 'uploads/1760595175_RANIEZHA FLOWER SHOP.PNG', '2025-10-16 06:12:55', 1),
(103, 1, 'tsjbd', '', 23.00, 'uploads/1760595616_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', '2025-10-16 06:20:16', 1),
(104, 1, 'beta 001', '', 1233.00, 'uploads/1760595655_david-travis-aVvZJC0ynBQ-unsplash.jpg', '2025-10-16 06:20:55', 1),
(105, 1, 'BETTT', '', 1234.00, 'uploads/1760596042_chocolate1.jpeg', '2025-10-16 06:26:39', 1),
(107, 1, 'q', '', 12.00, 'uploads/1760596774_VANILLA BENTO CAKE WITH MIXED BERRIES.JPG', '2025-10-16 06:39:34', 1),
(108, 1, 'red rose bueat', '', 100.00, 'uploads/1760596916_WE BARE BEARS.JPG', '2025-10-16 06:41:56', 1),
(110, 3, 'Bears', '', 1234.00, 'uploads/1760600872_WE BARE BEARS.JPG', '2025-10-16 07:47:52', 1),
(113, 1, 'Chocolate-filled Strawberries 01', '', 506.00, 'uploads/1762353157_BISCOFF AND NUTELLA BROWNIES.JPG', '2025-11-05 13:27:23', 1),
(114, 1, 'Bunny', '', 235.00, 'uploads/1762357461_LAMB PLUSHIE WITH TULIP.JPG', '2025-11-05 15:44:21', 1),
(115, 1, 'Flower Test 002', '', 290.00, 'uploads/1762383993_Red Rose.jpg', '2025-11-05 23:06:33', 1);

-- --------------------------------------------------------

--
-- Table structure for table `flowershopowners`
--

CREATE TABLE `flowershopowners` (
  `owner_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `map_link` varchar(255) DEFAULT NULL,
  `shop_image` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `shop_name` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flowershopowners`
--

INSERT INTO `flowershopowners` (`owner_id`, `user_id`, `name`, `email`, `contact_number`, `map_link`, `shop_image`, `address`, `verified`, `status`, `shop_name`, `latitude`, `longitude`) VALUES
(1, 6, 'Highlands', 'highlandsFlowershop01@gmail.com', '09913184992', 'https://maps.app.goo.gl/DZ7imfNy5zUbovCX9?g_st=ipc', '../frontend/uploads/1760425622_finalLogo - Copy.png', 'Dagupan', 0, 'approved', 'Highlands Flower Shop', 16.05071800, 120.34081400),
(2, 7, 'Airenes', 'airenesFloraldesign01@gmail.com', '09913184992', 'https://maps.app.goo.gl/5syaGUZwGx1fLHd37?g_st=ipc', '../frontend/uploads/1760418918_finalLogo_real.png', 'Dagupan', 0, 'approved', 'Airenes Floral Design', 16.04090700, 120.33453000),
(3, 8, 'Rainzha', 'rainzhaFlowershop01@gmail.com', '09913182894', NULL, NULL, 'Dagupan', 0, 'approved', 'Rainzha Flower Shop', 16.04430000, 120.34370000),
(6, 14, 'Mark Ezekiel Zareno', 'zarenumarc9@gmail.com', '09454059987', NULL, NULL, 'Dagupan', 0, 'approved', 'kielshop', NULL, NULL),
(7, 16, 'Highlands 02', 'highlandsFlowershop02@gmail.com', '09086747231', NULL, NULL, 'Dagupan City', 0, 'approved', 'Highlands Flower Shop 02', 16.05071800, 120.34081400),
(11, 23, 'Highlands 03', 'highlandsFlowershop03@gmail.com', '09913184943', NULL, NULL, '404 Ildefonso St, Brgy Capaoay, San Jacinto', 0, 'pending', 'Highlands Flower Shop 03', NULL, NULL),
(12, 24, 'Highlands 04', 'highlandsFlowershop04@gmail.com', '09913184943', NULL, NULL, '403 Ildefonso St, Brgy Capaoay, San Jacinto', 0, 'pending', 'Highlands Flower Shop 04', NULL, NULL),
(13, 26, 'Beta Pat Shop', 'airenesFloraldesign001@gmail.com', '09913184943', NULL, NULL, '137 Ildefonso St, Brgy Capaoay, San Jacinto', 0, 'rejected', 'Airenes Floral Design 101', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `others`
--

CREATE TABLE `others` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `flowerName` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `category` varchar(50) NOT NULL DEFAULT 'others'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `others`
--

INSERT INTO `others` (`id`, `owner_id`, `flowerName`, `price`, `image_path`, `availability`, `category`) VALUES
(1, 1, 'Chocolate-filled Strawberries', 550, 'uploads/1760503066_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', 1, 'others'),
(2, 1, 'Biscoff and Nutella Brownies', 399, 'uploads/1760503077_BISCOFF AND NUTELLA BROWNIES.JPG', 1, 'anniversary, others'),
(3, 1, 'Coquette Bento Cake', 500, 'uploads/1760503091_COQUETTE BENTO CAKE.JPG', 1, 'others'),
(4, 1, 'Vanilla Bento Cake with Mixed Berries', 800, 'uploads/1760503118_VANILLA BENTO CAKE WITH MIXED BERRIES.JPG', 1, 'others'),
(5, 1, 'Lamb Plushie with Tulip', 400, 'uploads/1760503131_LAMB PLUSHIE WITH TULIP.JPG', 1, 'others'),
(6, 1, 'We Bare Bears Plushie', 350, 'uploads/1760503145_WE BARE BEARS.JPG', 1, 'others'),
(7, 1, 'Chocolate', 1000, 'uploads/1760530472_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', 1, 'others');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `flower_id` int(11) NOT NULL,
  `flowerName` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','checkedout') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `user_id`, `owner_id`, `flower_id`, `flowerName`, `price`, `quantity`, `total`, `purchase_date`, `status`) VALUES
(24, 2, 1, 10, 'Hydrangea', 200.00, 3, 600.00, '2025-10-12 01:33:34', 'checkedout'),
(50, 2, 2, 7, 'Sunflower', 200.00, 1, 200.00, '2025-10-12 05:27:23', 'pending'),
(53, 2, 1, 10, 'Hydrangea', 200.00, 1, 200.00, '2025-10-12 05:32:36', 'pending'),
(59, 2, 2, 25, 'Freesia', 200.00, 1, 200.00, '2025-10-12 05:48:45', 'pending'),
(63, 2, 1, 13, 'Freesia', 200.00, 1, 200.00, '2025-10-12 06:11:33', 'pending'),
(64, 2, 1, 13, 'Freesia', 200.00, 1, 200.00, '2025-10-12 06:14:48', 'pending'),
(108, 17, 2, 3, 'Red Rose', 300.00, 1, 300.00, '2025-10-14 01:37:02', 'pending'),
(109, 17, 2, 27, 'Calla Lily', 200.00, 1, 200.00, '2025-10-14 01:37:24', 'pending'),
(116, 11, 3, 43, 'Freesia', 210.00, 1, 210.00, '2025-10-14 07:56:12', 'pending'),
(132, 11, 2, 27, 'Calla Lily', 200.00, 1, 200.00, '2025-10-15 02:21:36', 'pending'),
(143, 2, 1, 22, 'Alstroemeria', 255.00, 1, 255.00, '2025-10-15 03:20:38', 'pending'),
(153, 25, 3, 1, 'Red Rose', 200.00, 1, 200.00, '2025-10-17 12:02:54', 'pending'),
(163, 25, 2, 28, 'Ranunculus', 255.00, 1, 255.00, '2025-11-06 04:01:01', 'pending'),
(165, 25, 1, 10, 'Hydrangea', 300.00, 1, 300.00, '2025-11-06 04:30:02', 'pending'),
(170, 25, 1, 24, 'Camellia', 200.00, 1, 200.00, '2025-11-06 05:36:49', 'pending'),
(172, 25, 1, 83, 'sunflower', 150.00, 5, 750.00, '2025-11-06 05:57:19', 'pending'),
(174, 25, 1, 72, 'Flower 01', 200.00, 1, 200.00, '2025-11-06 06:02:16', 'pending'),
(175, 25, 3, 49, 'Jasmine', 200.00, 1, 200.00, '2025-11-06 06:02:39', 'pending'),
(176, 25, 3, 110, 'Bears', 1234.00, 1, 1234.00, '2025-11-06 06:03:56', 'pending'),
(177, 25, 1, 13, 'Freesia', 240.00, 1, 240.00, '2025-11-06 06:04:10', 'pending'),
(178, 25, 1, 14, 'Peony', 230.00, 1, 230.00, '2025-11-06 06:04:16', 'pending'),
(180, 25, 2, 28, 'Ranunculus', 255.00, 1, 255.00, '2025-11-06 06:11:03', 'pending'),
(183, 25, 3, 47, 'Lavender', 210.00, 1, 210.00, '2025-11-06 06:12:30', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `flower_category` enum('anniversary','birthday','valentines','sympathy') NOT NULL,
  `flower_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sympathy`
--

CREATE TABLE `sympathy` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `flowerName` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `category` varchar(50) NOT NULL DEFAULT 'sympathy'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sympathy`
--

INSERT INTO `sympathy` (`id`, `owner_id`, `flowerName`, `price`, `image_path`, `availability`, `category`) VALUES
(1, 1, 'Red Rose', 300, 'uploads/1760160085_Red Rose.jpg', 1, 'sympathy'),
(2, 1, 'White Rose', 230, 'uploads/1760162106_White Rose.jpg', 1, 'sympathy'),
(3, 1, 'Alstroemeria', 255, 'uploads/1760162125_Alstroemeria.jpg', 1, 'sympathy'),
(4, 1, 'Lavender', 200, 'uploads/1760162161_Lavender.webp', 1, 'sympathy'),
(5, 1, 'Camellia', 200, 'uploads/1760162179_Camellia.png', 1, 'sympathy'),
(6, 2, 'Stargazer Lily', 230, 'uploads/1760163101_Stargazer Lily.webp', 1, 'sympathy'),
(7, 2, 'Red Rose', 240, 'uploads/1760163207_Red Rose.jpg', 1, 'sympathy'),
(8, 2, 'Pink Carnation', 230, 'uploads/1760163226_Pink Carnation.jpg', 1, 'sympathy'),
(9, 2, 'Sunflower', 200, 'uploads/1760163240_Sunflower.webp', 1, 'sympathy'),
(10, 2, 'Jasmine', 200, 'uploads/1760163253_Jasmine.jpg', 1, 'sympathy'),
(11, 3, 'Calla Lily', 230, 'uploads/1760163614_Calla Lily.webp', 1, 'sympathy'),
(12, 3, 'Peony', 210, 'uploads/1760163629_Peony.jpg', 1, 'sympathy'),
(13, 3, 'Hydrangea', 200, 'uploads/1760163641_Hydrangea.webp', 1, 'sympathy'),
(14, 3, 'Tulip', 230, 'uploads/1760163655_Tulip.webp', 1, 'sympathy'),
(15, 3, 'Jasmine', 230, 'uploads/1760163669_Jasmine.jpg', 1, 'sympathy'),
(16, 1, 'Flower 4', 300, 'uploads/1760530443_unique.jpg', 1, 'sympathy');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('admin','owner','customer') NOT NULL DEFAULT 'customer',
  `shop_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `contact_number`, `address`, `role`, `shop_name`) VALUES
(1, 'Kathstone', 'petalinkKathstone@gmail.com', '$2y$10$LatqFsaPmuR5EDz8ucKrYOb76yy16s/35suTkXx4.T5./2nkZX7pG', '09913184943', 'addressSecret', 'admin', ''),
(2, 'Patrick Medrano', 'patrickCustomer01@gmail.com', '$2y$10$6uE7xu23b1O2kPgsGF6eAOmuTz81AsKkQhA2LjrRH5aMDB1sjyKk6', '09913184943', 'Dagupan', 'customer', ''),
(3, 'Mark Ezekiel Zareno', 'zekeCustomer01@gmail.com', '$2y$10$Qs6k/iMns4lrzqujVrmptOg/TyHeMSzYadSbTv3QMY3VWM802q6yO', '09086747231', 'Dagupan', 'customer', ''),
(4, 'Kathleen Charm Daroy', 'kathCustomer01@gmail.com', '$2y$10$ZAIswZcLVEDx83fTUbS2PODpURfbTNvlFmxiU2NXsLAKUoPQQLoNG', '09913184989', 'Dagupan', 'customer', ''),
(5, 'Rahm Soriano', 'rahmCustomer01@gmail.com', '$2y$10$fqTDr1kOk4UeqjlbEczJ/uaegrMvn4gfagcrdvq9vTFzvFqRl9mSK', '09913184929', 'Dagupan', 'customer', ''),
(6, 'Highlands', 'highlandsFlowershop01@gmail.com', '$2y$10$BBMveuB9XG/HA1gnimODk.IlWRHkVxkjnRN6ysNooLl2sEOEL8.H6', '09086747212', 'Dagupan', 'owner', 'Highlands Flower Shop'),
(7, 'Airenes', 'airenesFloraldesign01@gmail.com', '$2y$10$6B.PCSaAB10cM5JEWupe1e5zFANnAWpNyft4MO192.nJDk5UnJKfa', '09913184992', 'Dagupan', 'owner', 'Airenes Floral Design'),
(8, 'Rainzha', 'rainzhaFlowershop01@gmail.com', '$2y$10$pBbNOFZOHL2h7dgFRmRWOOSCVyyu2f21e9tVCcnFVs7ms9l3zcapm', '09913182894', 'Dagupan', 'owner', 'Rainzha Flower Shop'),
(11, 'Mark Ezekiel Zareno', 'zarenumarc8@gmail.com', '$2y$10$kgzibUB1UUHVa8H/kQQhF.AmFIm.Il.XQGn9SwMqPkuf.0oCFtCqG', '09454059987', 'Bonuan Gueset, Dagupan City', 'customer', ''),
(12, 'Rham', 'rahmCustomer02@gmail.com', '$2y$10$t8gmdkf4VbwNu77MoAS1PegoEyoLbMGp3qUaHC6wGKJsGKMhclkdi', '09086747231', 'addressSecret', 'customer', ''),
(14, 'Mark Ezekiel Zareno', 'zarenumarc9@gmail.com', '$2y$10$HxYSBNVTwoH/8.cx/RbEH.BZ72gsGxDRbGQuHRd2bizl6hosF7ne.', '09454059987', 'Dagupan', 'owner', 'kielshop'),
(15, 'Patrick Medrano', 'patrickCustomer02@gmail.com', '$2y$10$9HlZVoHSuGbRFJlr/Q/Qfez4nC0tbLpbICfGdHvTOPPvI/wZGYQH.', '09913184943', 'Ildefonso St, Brgy. Capaoay, San Jacinto, Pangasinan', 'customer', ''),
(16, 'Highlands 02', 'highlandsFlowershop02@gmail.com', '$2y$10$cHyZhd.2Ow9B/qCZCnfQ9eeCavAqSELZN74PCWohyHUq3A/a0rNKi', '09086747231', 'Dagupan City', 'owner', 'Highlands Flower Shop 02'),
(17, 'zareno', 'zarenuumarkuu8@gmail.com', '$2y$10$RbxcftS/ezyRaBp6YUCO9..vXCmxyWy4iHD60fgNNKb/yuejxQMAO', '09999999999', 'ja', 'customer', ''),
(23, 'Highlands 03', 'highlandsFlowershop03@gmail.com', '$2y$10$.EOSG91qnDR02pj3mhE6SudN.oEepDMPIwTk1bBVI33bqhUiRbC2i', '09913184943', '404 Ildefonso St, Brgy Capaoay, San Jacinto', 'owner', 'Highlands Flower Shop 03'),
(24, 'Highlands 04', 'highlandsFlowershop04@gmail.com', '$2y$10$wh3nRNYOwqeu8i5EwqJdLOXbAcWaPBq70VltSHQ8ytiCSQ6paf8pu', '09913184943', '403 Ildefonso St, Brgy Capaoay, San Jacinto', 'owner', 'Highlands Flower Shop 04'),
(25, 'Pat Beta 001', 'patrickCustomer001@gmail.com', '$2y$10$v7akAVnBTQI1kp8w/PL4l.swM7mYRWPsvJyxAnF7q7SND3myrP4sO', '09913184943', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'customer', ''),
(26, 'Beta Pat Shop', 'airenesFloraldesign001@gmail.com', '$2y$10$ieOijklsseJGnjttnf2uBuimZG8MSgL4y4QvGIpP7XCJWPRMrQtW6', '09913184943', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'owner', 'Airenes Floral Design 001'),
(27, 'Patrick', 'rahmCustomer03@gmail.com', '$2y$10$Y/ehZoc20jnD0uBcZNpbkuOh0w1IKCzF1uv66z/kS7HJ6B1mgtaYO', '09913184943', '137 Ildefonso St, Brgy Capaoay, San Jacinto', 'customer', '');

--
-- Triggers `users`
--
DELIMITER $$
CREATE TRIGGER `insert_flowershop_owner` AFTER INSERT ON `users` FOR EACH ROW BEGIN
  IF NEW.role = 'owner' THEN
    INSERT INTO flowershopowners (`user_id`, `name`, `email`, `contact_number`, `address`)
    VALUES (NEW.id, NEW.name, NEW.email, NEW.contact_number, NEW.address);
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `valentines`
--

CREATE TABLE `valentines` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `flowerName` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `category` varchar(50) NOT NULL DEFAULT 'valentines'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `valentines`
--

INSERT INTO `valentines` (`id`, `owner_id`, `flowerName`, `price`, `image_path`, `availability`, `category`) VALUES
(1, 1, 'Red Rose', 200, 'uploads/1760155650_Red Rose.jpg', 1, 'valentines'),
(2, 1, 'Orchid', 200, 'uploads/1760162017_Orchid.webp', 1, 'valentines'),
(3, 1, 'Gladiolus', 230, 'uploads/1760162041_Gladiolus.webp', 1, 'valentines'),
(4, 1, 'Calla Lily', 200, 'uploads/1760162057_Calla Lily.webp', 1, 'valentines'),
(5, 1, 'Lisianthus', 200, 'uploads/1760162073_Lisianthus.png', 1, 'valentines'),
(6, 2, 'Hydrangea', 200, 'uploads/1760163080_Hydrangea.webp', 1, 'valentines'),
(7, 2, 'Lisianthus', 210, 'uploads/1760163124_Lisianthus.png', 1, 'valentines'),
(8, 2, 'Calla Lily', 220, 'uploads/1760163146_Calla Lily.webp', 1, 'valentines'),
(9, 2, 'White Rose', 260, 'uploads/1760163166_White Rose.jpg', 1, 'valentines'),
(10, 2, 'Tulip', 220, 'uploads/1760163181_Tulip.webp', 1, 'valentines'),
(11, 3, 'Lisianthus', 200, 'uploads/1760163529_Lisianthus.png', 1, 'valentines'),
(12, 3, 'Sunflower', 240, 'uploads/1760163550_Sunflower.webp', 1, 'valentines'),
(13, 3, 'Tulip', 200, 'uploads/1760163561_Tulip.webp', 1, 'valentines'),
(14, 3, 'Stargazer Lily', 260, 'uploads/1760163575_Stargazer Lily.webp', 1, 'valentines'),
(15, 3, 'Camellia', 230, 'uploads/1760163592_Camellia.png', 0, 'valentines'),
(16, 1, 'Flower 3', 300, 'uploads/1760530418_unique.jpg', 1, 'valentines'),
(24, 1, 'Chocolate-filled Strawberries 01', 506, 'uploads/1762353157_BISCOFF AND NUTELLA BROWNIES.JPG', 1, 'anniversary, birthday, valentines'),
(25, 1, 'Stargazer Lily', 290, 'uploads/1760587313_CHOCOLATE-FILLED STRAWBERRIES (1).JPG', 1, 'anniversary, valentines'),
(26, 1, 'Flower Test 002', 290, 'uploads/1762383993_Red Rose.jpg', 1, 'anniversary, valentines');

-- --------------------------------------------------------

--
-- Table structure for table `verification`
--

CREATE TABLE `verification` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `dti_registration` varchar(255) DEFAULT NULL,
  `barangay_clearance` varchar(255) DEFAULT NULL,
  `business_permit` varchar(255) DEFAULT NULL,
  `bir_certificate` varchar(255) DEFAULT NULL,
  `fire_safety` varchar(255) DEFAULT NULL,
  `sanitary_permit` varchar(255) DEFAULT NULL,
  `zoning_clearance` varchar(255) DEFAULT NULL,
  `sss_philhealth_pagibig` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_idf` int(11) NOT NULL,
  `viewed` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `verification`
--

INSERT INTO `verification` (`id`, `user_id`, `owner_id`, `dti_registration`, `barangay_clearance`, `business_permit`, `bir_certificate`, `fire_safety`, `sanitary_permit`, `zoning_clearance`, `sss_philhealth_pagibig`, `status`, `submitted_at`, `user_idf`, `viewed`) VALUES
(1, 2, 1, '../frontend/verification/2/dti_registration_1760152146.jpg', '../frontend/verification/2/barangay_clearance_1760152146.jpg', '../frontend/verification/2/business_permit_1760152146.jpg', '../frontend/verification/2/bir_certificate_1760152146.jpg', '../frontend/verification/2/fire_safety_1760152146.jpg', '../frontend/verification/2/sanitary_permit_1760152146.jpg', '../frontend/verification/2/zoning_clearance_1760152146.jpg', '../frontend/verification/2/sss_philhealth_pagibig_1760152146.jpg', 'approved', '2025-10-11 03:09:06', 0, 1),
(2, 3, 2, '../frontend/verification/3/dti_registration_1760152518.jpg', '../frontend/verification/3/barangay_clearance_1760152518.jpg', '../frontend/verification/3/business_permit_1760152518.jpg', '../frontend/verification/3/bir_certificate_1760152518.jpg', '../frontend/verification/3/fire_safety_1760152518.jpg', '../frontend/verification/3/sanitary_permit_1760152518.jpg', '../frontend/verification/3/zoning_clearance_1760152518.jpg', '../frontend/verification/3/sss_philhealth_pagibig_1760152518.jpg', 'approved', '2025-10-11 03:15:18', 0, 1),
(3, 4, 3, '../frontend/verification/4/dti_registration_1760152823.jpg', '../frontend/verification/4/barangay_clearance_1760152823.jpg', '../frontend/verification/4/business_permit_1760152823.jpg', '../frontend/verification/4/bir_certificate_1760152823.jpg', '../frontend/verification/4/fire_safety_1760152823.jpg', '../frontend/verification/4/sanitary_permit_1760152823.jpg', '../frontend/verification/4/zoning_clearance_1760152823.jpg', '../frontend/verification/4/sss_philhealth_pagibig_1760152823.jpg', 'approved', '2025-10-11 03:20:23', 0, 0),
(4, 11, 6, '../frontend/verification/11/dti_registration_1760328217.jpg', 'frontend/verification/6/CHOCOLATE-FILLED STRAWBERRIES.JPG', '../frontend/verification/11/business_permit_1760328217.jpg', '../frontend/verification/11/bir_certificate_1760328217.jpg', '../frontend/verification/11/fire_safety_1760328217.jpg', '../frontend/verification/11/sanitary_permit_1760328217.jpg', '../frontend/verification/11/zoning_clearance_1760328217.jpg', '../frontend/verification/11/sss_philhealth_pagibig_1760328217.jpg', 'approved', '2025-10-13 04:03:37', 0, 1),
(5, 15, 7, '../frontend/verification/15/dti_registration_1760373549.jpg', '../frontend/verification/15/barangay_clearance_1760373549.jpg', '../frontend/verification/15/business_permit_1760373549.jpg', '../frontend/verification/15/bir_certificate_1760373549.jpg', '../frontend/verification/15/fire_safety_1760373549.jpg', '../frontend/verification/15/sanitary_permit_1760373549.jpg', '../frontend/verification/15/zoning_clearance_1760373549.jpg', '../frontend/verification/15/sss_philhealth_pagibig_1760373549.jpg', 'approved', '2025-10-13 16:39:09', 0, 0),
(6, 25, 13, NULL, '../frontend/verification/25/barangay_clearance_1760513232.jpg', '../frontend/verification/25/business_permit_1760513232.jpg', NULL, NULL, NULL, NULL, '../frontend/verification/25/sss_philhealth_pagibig_1760513232.jpg', 'rejected', '2025-10-15 07:27:12', 0, 1),
(7, 6, 1, NULL, '../uploads/barangay_1760582717.JPG', '../uploads/business_1760582717.JPG', NULL, NULL, NULL, NULL, '../uploads/sss_1760582717.JPG', 'pending', '2025-10-15 23:41:55', 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anniversary`
--
ALTER TABLE `anniversary`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `birthday`
--
ALTER TABLE `birthday`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `checkout_history`
--
ALTER TABLE `checkout_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `checkout_history_fk_1` (`flower_id`);

--
-- Indexes for table `flowers`
--
ALTER TABLE `flowers`
  ADD PRIMARY KEY (`flower_id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `flowershopowners`
--
ALTER TABLE `flowershopowners`
  ADD PRIMARY KEY (`owner_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `others`
--
ALTER TABLE `others`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ratings_ibfk_2` (`flower_id`);

--
-- Indexes for table `sympathy`
--
ALTER TABLE `sympathy`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `valentines`
--
ALTER TABLE `valentines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `verification`
--
ALTER TABLE `verification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_verification_owner` (`owner_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anniversary`
--
ALTER TABLE `anniversary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `birthday`
--
ALTER TABLE `birthday`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `checkout_history`
--
ALTER TABLE `checkout_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=158;

--
-- AUTO_INCREMENT for table `flowers`
--
ALTER TABLE `flowers`
  MODIFY `flower_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `flowershopowners`
--
ALTER TABLE `flowershopowners`
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `others`
--
ALTER TABLE `others`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sympathy`
--
ALTER TABLE `sympathy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `valentines`
--
ALTER TABLE `valentines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `verification`
--
ALTER TABLE `verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anniversary`
--
ALTER TABLE `anniversary`
  ADD CONSTRAINT `anniversary_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `flowershopowners` (`owner_id`) ON DELETE CASCADE;

--
-- Constraints for table `birthday`
--
ALTER TABLE `birthday`
  ADD CONSTRAINT `birthday_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `flowershopowners` (`owner_id`) ON DELETE CASCADE;

--
-- Constraints for table `checkout_history`
--
ALTER TABLE `checkout_history`
  ADD CONSTRAINT `checkout_history_fk_1` FOREIGN KEY (`flower_id`) REFERENCES `flowers` (`flower_id`) ON DELETE CASCADE;

--
-- Constraints for table `flowers`
--
ALTER TABLE `flowers`
  ADD CONSTRAINT `flowers_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `flowershopowners` (`owner_id`) ON DELETE CASCADE;

--
-- Constraints for table `flowershopowners`
--
ALTER TABLE `flowershopowners`
  ADD CONSTRAINT `flowershopowners_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `others`
--
ALTER TABLE `others`
  ADD CONSTRAINT `others_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `flowershopowners` (`owner_id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sympathy`
--
ALTER TABLE `sympathy`
  ADD CONSTRAINT `sympathy_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `flowershopowners` (`owner_id`) ON DELETE CASCADE;

--
-- Constraints for table `valentines`
--
ALTER TABLE `valentines`
  ADD CONSTRAINT `valentines_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `flowershopowners` (`owner_id`) ON DELETE CASCADE;

--
-- Constraints for table `verification`
--
ALTER TABLE `verification`
  ADD CONSTRAINT `fk_verification_owner` FOREIGN KEY (`owner_id`) REFERENCES `flowershopowners` (`owner_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `verification_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
