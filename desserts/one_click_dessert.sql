-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2025 at 05:48 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `one_click_dessert`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(3, 'admin', '$2y$10$Zbsy.VxUSXvKVynpB8dYnetaOQirGTpPN.4r0qDO5vvLD/LAsU6lC');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `dessert_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `custom_baskets`
--

CREATE TABLE `custom_baskets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `basket_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `custom_basket_items`
--

CREATE TABLE `custom_basket_items` (
  `id` int(11) NOT NULL,
  `basket_id` int(11) DEFAULT NULL,
  `dessert_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `desserts`
--

CREATE TABLE `desserts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `desserts`
--

INSERT INTO `desserts` (`id`, `name`, `description`, `price`, `quantity`, `image`, `category_id`) VALUES
(1, 'Gulab Jamun', 'Milk-solid-based dessert soaked in rose-flavored syrup.', 350.00, 0, 'images/1.jpg', 1),
(2, 'Jalebi', 'Deep-fried sweet soaked in sugary syrup.', 250.00, 0, 'images/2.jpg', 1),
(3, 'Ras Malai', 'Soft paneer balls soaked in sweetened milk.', 400.00, 0, 'images/3.jpg', 1),
(4, 'Kheer', 'Rice pudding with cardamom and nuts.', 320.00, 0, 'images/4.png', 1),
(5, 'Barfi', 'Condensed milk sweet, often with pistachio or coconut.', 500.00, 0, 'images/5.jpg', 1),
(6, 'Falooda', 'Cold dessert made with noodles, milk, and ice cream.', 450.00, 0, 'images/6.jpg', 1),
(7, 'Zarda', 'Sweet yellow rice with nuts and raisins.', 300.00, 0, 'images/7.jpg', 1),
(8, 'Gajar Ka Halwa', 'Carrot-based sweet with ghee and milk.', 500.00, 0, 'images/8.jpg', 1),
(9, 'Besan Ladoo', 'Gram flour sweet balls.', 300.00, 0, 'images/9.jpg', 1),
(10, 'Sheer Khurma', 'Vermicelli dessert with milk and dates.', 420.00, 0, 'images/10.jpg', 1),
(11, 'Tiramisu', 'Coffee-flavored layered dessert.', 550.00, 0, 'images/11.webp', 2),
(12, 'Cannoli', 'Tube-shaped pastry filled with sweet ricotta.', 480.00, 0, 'images/12.jpg', 2),
(13, 'Panna Cotta', 'Creamy dessert with fruit coulis.', 450.00, 0, 'images/13.jpg', 2),
(14, 'Gelato', 'Italian-style ice cream.', 390.00, 0, 'images/14.jpg', 2),
(15, 'Affogato', 'Espresso poured over vanilla gelato.', 420.00, 0, 'images/15.jpg', 2),
(16, 'Zeppole', 'Fried dough balls with powdered sugar.', 350.00, 0, 'images/16.jpg', 2),
(17, 'Sfogliatella', 'Layered pastry with ricotta filling.', 400.00, 0, 'images/17.webp', 2),
(18, 'Amaretti Cookies', 'Crispy almond-flavored cookies.', 330.00, 0, 'images/18.webp', 2),
(19, 'Budino', 'Italian pudding dessert.', 400.00, 0, 'images/19.webp', 2),
(20, 'Ricotta Cheesecake', 'Italian-style cheesecake.', 500.00, 0, 'images/20.webp', 2),
(21, 'Baklava', 'Layers of filo pastry filled with nuts and syrup.', 4.50, 0, 'images/21.webp', 3),
(22, 'Basbousa', 'Semolina cake soaked in rose water syrup.', 320.00, 0, 'images/22.webp', 3),
(23, 'Maamoul', 'Shortbread filled with dates or nuts.', 300.00, 0, 'images/23.webp', 3),
(24, 'Kunafa', 'Shredded pastry with sweet cheese.', 520.00, 0, 'images/24.webp', 3),
(25, 'Halva', 'Tahini-based dense sweet.', 480.00, 0, 'images/25.webp', 3),
(26, 'Qatayef', 'Stuffed pancake served during Ramadan.', 400.00, 0, 'images/26.webp', 3),
(27, 'Zalabia', 'Arabic-style deep-fried dough soaked in syrup.', 310.00, 0, 'images/27.jpg', 3),
(28, 'Rice Pudding', 'Creamy rice pudding with cinnamon.', 340.00, 0, 'images/28.webp', 3),
(29, 'Date Roll', 'Roll made with dates and nuts.', 330.00, 0, 'images/29.webp', 3),
(30, 'Aish el Saraya', 'Bread pudding soaked in sugar syrup and topped with cream.', 410.00, 0, 'images/30.webp', 3),
(93, 'Markoliop', 'Sweet and delicious dessert', 780.00, 0, 'images/686873e2d1dc6_2.jpg', 7);

-- --------------------------------------------------------

--
-- Table structure for table `dessert_categories`
--

CREATE TABLE `dessert_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `region` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dessert_categories`
--

INSERT INTO `dessert_categories` (`id`, `category_name`, `region`) VALUES
(1, 'Pakistani Desserts', 'Pakistan'),
(2, 'Italian Desserts', 'Italy'),
(3, 'Arabic Desserts', 'Middle East'),
(7, 'Europyan Desserts', 'Islamabad');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `order_date` datetime NOT NULL,
  `contact` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `order_date`, `contact`, `address`, `total_amount`, `payment_method`, `status`, `created_at`) VALUES
(7, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Jhelum', 4.50, '', 'Pending', '2025-07-05 13:06:48'),
(8, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Jhelum', 3.50, 'debit', 'Pending', '2025-07-05 14:16:17'),
(9, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Sargodha', 3.20, 'cod', 'Pending', '2025-07-05 14:36:53'),
(10, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Sargodha', 3.20, '', 'Pending', '2025-07-05 14:38:30'),
(11, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Jhelum', 3.50, '', 'Pending', '2025-07-05 14:44:56'),
(12, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Jhelum', 4.00, '', 'Pending', '2025-07-05 14:51:15'),
(13, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Jhelum', 4.00, '', 'Pending', '2025-07-05 14:53:18'),
(14, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Jhelum', 4.50, '', 'Pending', '2025-07-05 14:57:49'),
(15, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Jhelum', 3.70, 'credit', 'Pending', '2025-07-05 14:59:15'),
(16, 7, 'Shahrukh', '0000-00-00 00:00:00', '2147483647', 'Jhelum', 4.20, 'cod', 'Pending', '2025-07-05 15:16:21'),
(17, 7, '', '0000-00-00 00:00:00', '', 'Jhelum', 4.50, 'card', 'Pending', '2025-07-05 15:31:59'),
(18, 7, '', '0000-00-00 00:00:00', '', 'Jhelum', 4.00, 'card', 'Completed', '2025-07-05 15:32:14');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `image`, `subtotal`) VALUES
(1, 1, 2, 'Jalebi', 300.00, 1, '', 2.00),
(2, 2, 4, 'Kheer', 200.00, 1, '', 3.00),
(3, 2, 5, 'Barfi', 480.00, 1, '', 2.00),
(4, 2, 6, 'Falooda', 350.00, 1, '', 4.00),
(5, 2, 2, 'Jalebi', 250.00, 2, '', 5.00),
(6, 3, 2, 'Jalebi', 250.00, 4, '', 10.00),
(7, 3, 1, 'Gulab Jamun', 350.00, 3, '', 10.00),
(8, 3, 12, 'Cannoli', 480.00, 1, '', 4.00),
(9, 4, 26, 'Qatayef', 400.00, 1, '', 4.00),
(10, 4, 30, 'Aish el Saraya', 410.00, 1, '', 4.00),
(11, 4, 28, 'Rice Pudding', 340.00, 1, '', 3.00),
(12, 5, 5, 'Barfi', 280.00, 1, '', 2.00),
(13, 6, 1, 'Gulab Jamun', 350.00, 1, '', 3.00),
(14, 7, 6, 'Falooda', 450.00, 1, '', 4.00),
(15, 8, 1, 'Gulab Jamun', 350.00, 1, '', 3.00),
(16, 0, 2, 'Jalebi', 250.00, 1, '', 2.00),
(17, 0, 30, 'Aish el Saraya', 410.00, 1, '', 4.00),
(18, 11, 16, 'Zeppole', 350.00, 1, '', 3.00),
(19, 12, 3, 'Ras Malai', 400.00, 1, '', 4.00),
(20, 13, 17, 'Sfogliatella', 400.00, 1, '', 4.00),
(21, 14, 6, 'Falooda', 450.00, 1, '', 4.00),
(22, 15, 8, 'Gajar Ka Halwa', 370.00, 1, '', 3.00),
(23, 16, 10, 'Sheer Khurma', 420.00, 1, '', 4.00),
(24, 17, 6, 'Falooda', 450.00, 1, '', NULL),
(25, 18, 3, 'Ras Malai', 400.00, 1, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact` int(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `contact`, `address`, `created_at`) VALUES
(6, 'Ahmad', 'ahmj@gmail.com', '$2y$10$3IyR4WxuTkKYwa/B.1.vk.ctHU7YQ7nYF9qJUOJ4bxM18APUVQSWe', 2147483647, 'Islamabad', '2025-06-04 18:18:21'),
(7, 'Shahrukh', 'shah@gmail.com', '$2y$10$16wYdby0AgeQr5TcR.Sj.OvieIp56MJhgB3SnVi1cMyiTTTYwmTq.', 2147483647, 'Jhelum', '2025-07-05 08:16:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `dessert_id` (`dessert_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custom_baskets`
--
ALTER TABLE `custom_baskets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `custom_basket_items`
--
ALTER TABLE `custom_basket_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `basket_id` (`basket_id`),
  ADD KEY `dessert_id` (`dessert_id`);

--
-- Indexes for table `desserts`
--
ALTER TABLE `desserts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `dessert_categories`
--
ALTER TABLE `dessert_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `custom_baskets`
--
ALTER TABLE `custom_baskets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `custom_basket_items`
--
ALTER TABLE `custom_basket_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `desserts`
--
ALTER TABLE `desserts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `dessert_categories`
--
ALTER TABLE `dessert_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`dessert_id`) REFERENCES `desserts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `custom_baskets`
--
ALTER TABLE `custom_baskets`
  ADD CONSTRAINT `custom_baskets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `custom_basket_items`
--
ALTER TABLE `custom_basket_items`
  ADD CONSTRAINT `custom_basket_items_ibfk_1` FOREIGN KEY (`basket_id`) REFERENCES `custom_baskets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `custom_basket_items_ibfk_2` FOREIGN KEY (`dessert_id`) REFERENCES `desserts` (`id`);

--
-- Constraints for table `desserts`
--
ALTER TABLE `desserts`
  ADD CONSTRAINT `desserts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `dessert_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
