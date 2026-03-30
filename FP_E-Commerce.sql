-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 30, 2026 at 03:06 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `FP_E-Commerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` int(11) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `transaction_ref` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `current_step` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `address`, `phone`, `payment_method`, `status`, `transaction_ref`, `created_at`, `current_step`) VALUES
(1, 1, 860, 'mmo387@gmail.com', '018866756746', '', 'pending', NULL, '2026-03-28 14:10:21', 1),
(2, 1, 400, 'mmo387@gmail.com', '018866756746', '', 'cancelled', NULL, '2026-03-28 14:25:58', 1),
(3, 1, 960, 'moha35@gmail.com', '01567656746', 'Vodafone Cash', 'pending', NULL, '2026-03-28 14:17:23', 1),
(4, 1, 560, 'malak400@gmail.com', '0156765783', 'Vodafone Cash', 'pending', '098765', '2026-03-28 14:25:24', 1),
(5, 2, 1740, 'malak400@gmail.com', '01567656746', 'Vodafone Cash', 'cancelled', '5678', '2026-03-28 19:17:06', 1),
(6, 1, 1160, 'malakwa400@gmail.com', '0156765783', 'InstaPay', 'pending', '12345', '2026-03-29 15:20:53', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `image` text NOT NULL,
  `description` text NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `description`, `user_id`) VALUES
(1, 'skin oil', 400, '1774709468_product1.jpeg', 'for sensitive skin protect your body with soft efficte', 1),
(3, 'Roz Perfume', 280, '1774623257_product4.jpg', 'with pink efficte and roz smell like a flower', 1),
(4, 'Ouidad Shampoo', 580, '1774699524_Screen Shot 2026-03-28 at 2.04.56 PM.png', 'Ouidad Advanced Climate Control Defrizzing Shampoo for Curly Hair – Sulfate-Free Gentle Hair Cleanser with Shea Butter, Locks In Moisture & Locks Out Frizz, Helps Define & Repair Curls, All Curl Types', 1),
(5, 'female bag', 600, '1774712710_product8.jpeg', 'Women bag product from zara that extends to many items have more than one zipper to hold things form small to big ', 1),
(6, 'powder cream ', 150, '1774714333_product9.jpg', 'powder cream product for a beauty face to hide bad things in the face fo the best effect', 1),
(7, 'Body Oil', 530, '1774714991_product2.jpeg', 'This body oil moisturizes dry and dull-looking skin for visibly healthy-looking, glowing skin beauty aesthetic, beauty products, skin care, health, moisturizer', 1),
(8, 'Darmalogica Group', 2070, '1774715331_product6.webp', 'the best group for skin care has a body oil, salicylic siram , body lotion ,face corrector ,face primer and vitamin E to any damaged face', 1),
(9, 'SK-II Deodorant', 100, '1774715555_product3.webp', 'Skil Deodorant product remove bad smell from body and white under arm and kills bacteria ', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `email` text NOT NULL,
  `role` enum('buyer','seller') DEFAULT 'buyer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `role`) VALUES
(1, 'Malak Wael', '$2y$10$A4CgluorRIZmuKW51j14n.8ptGYi3mWcc7J6ZC0jqNr3RpSi2uphG', 'waelmalak873@gmail.com', 'seller'),
(2, 'maloka', '$2y$10$7nBTmZIslhBASu31505leOJbLKZ1lbuwisF4mHKFjFh2YaZv96JYW', 'malakaa870@gmail.com', 'buyer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
