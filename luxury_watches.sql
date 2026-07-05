-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2026 at 06:12 AM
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
-- Database: `luxury_watches`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `established_year` year(4) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `description`, `country`, `established_year`, `created_at`) VALUES
(1, 'Rolex', NULL, 'Thụy Sĩ', '1905', '2025-11-06 13:18:02'),
(2, 'Omega', NULL, 'Thụy Sĩ', '0000', '2025-11-06 13:18:02'),
(3, 'Cartier', NULL, 'Pháp', '0000', '2025-11-06 13:18:02');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `session_id`, `product_id`, `quantity`, `created_at`) VALUES
(87, 1, NULL, 41, 1, '2026-07-01 07:36:48');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `created_at`) VALUES
(1, 'Đồng hồ nam', 'Các mẫu đồng hồ dành cho nam giới', NULL, '2025-11-06 13:18:02'),
(2, 'Đồng hồ đôi', 'Các mẫu đồng hồ cặp dành cho cả nam và nữ', NULL, '2025-11-06 13:18:02'),
(3, 'Đồng hồ nữ', 'Các mẫu đồng hồ dành cho nữ giới', NULL, '2025-11-06 14:47:50');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','replied') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
(1, '121', 'vophuc436@gmail.com', '2121', '2121', 'new', '2026-06-17 09:23:06');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_number` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `billing_address` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `total_amount`, `status`, `shipping_address`, `billing_address`, `payment_method`, `payment_status`, `notes`, `created_at`, `updated_at`) VALUES
(54, 25, 'ORD-20260701-6A44D8834E64E', 30000000.00, 'cancelled', '211', '211', 'cod', 'failed', '1212', '2026-07-01 09:06:11', '2026-07-01 09:06:11'),
(55, 25, 'ORD-20260701-6A44D8E1856DE', 99999999.99, 'cancelled', '21', '21', 'banking', 'failed', '21', '2026-07-01 09:07:45', '2026-07-01 09:07:45'),
(56, 25, 'ORD-20260701-6A44D907A64AA', 99999999.99, 'pending', '2121', '2121', 'cod', 'pending', '2121', '2026-07-01 09:08:23', '2026-07-01 09:08:23'),
(57, 25, 'ORD-20260702-6A45AFCC3E11A', 10000000.00, 'pending', '21', '21', 'cod', 'pending', '12', '2026-07-02 00:24:44', '2026-07-02 00:24:44');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(53, 54, 41, 3, 10000000.00, 30000000.00),
(54, 55, 41, 13, 10000000.00, 99999999.99),
(55, 56, 41, 15, 10000000.00, 99999999.99),
(56, 57, 41, 1, 10000000.00, 10000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` bigint(20) DEFAULT NULL,
  `original_price` bigint(20) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `stock` int(11) DEFAULT 0,
  `featured` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `original_price`, `category_id`, `brand_id`, `sku`, `image`, `gallery`, `features`, `stock`, `featured`, `status`, `created_at`, `updated_at`) VALUES
(30, 'Đồng hồ nam Rolex Classic 1', 'Rolex Class 1 là dòng đồng hồ sang trọng, biểu tượng của đẳng cấp và sự tinh tế. Với thiết kế tinh xảo, mặt số rõ ràng, vỏ đồng hồ làm từ thép không gỉ hoặc vàng cao cấp, Rolex Class 1 mang đến cảm giác vừa hiện đại vừa cổ điển. Bộ máy Automatic của Rolex đảm bảo độ chính xác tuyệt đối, bền bỉ với thời gian, cùng khả năng chống nước vượt trội, thích hợp cả khi đi biển hay hoạt động thể thao. Dây đeo có thể bằng kim loại hoặc da cao cấp, ôm sát tay, mang lại sự thoải mái và phong cách lịch lãm.', 100000000, 200000000, 1, 1, 'ROLEX0001', 'uploads/1763865705_69227469880fb_rolex1.jpg', NULL, NULL, 8, 1, 'active', '2025-11-23 02:41:45', '2025-11-23 02:41:45'),
(31, 'Đồng hồ nam Omega Sport 1', 'Đồng hồ thể thao cao cấp, thiết kế mạnh mẽ, mặt số rõ ràng, vỏ thép không gỉ, chống nước tốt, bộ máy chính xác, dây đeo chắc chắn. Lý tưởng cho phong cách năng động và thể thao.', 10000000, 0, 1, 2, 'OMEGA0031', 'uploads/1763865836_692274ec5fcd7_omega1.jpg', NULL, NULL, 9, 1, 'active', '2025-11-23 02:43:56', '2025-11-23 02:43:56'),
(32, 'Đồng hồ nam Cartier 1', 'Đồng hồ sang trọng, thiết kế thanh lịch, vỏ kim loại quý, mặt số tinh xảo, bộ máy chính xác, dây đeo thoải mái. Biểu tượng phong cách và đẳng cấp vượt thời gian.', 3900000, 0, 1, 3, 'CARTIER0032', 'uploads/1763865876_6922751435c2f_cartier1.jpg', NULL, NULL, 9, 1, 'active', '2025-11-23 02:44:36', '2025-11-23 02:44:36'),
(33, 'Đồng hồ đôi Rolex 1', 'Bộ đôi sang trọng, thiết kế tinh tế, vỏ thép không gỉ hoặc vàng, bộ máy Automatic chính xác, chống nước, dây ôm tay thoải mái. Hoàn hảo cho cặp đôi muốn thể hiện phong cách lịch lãm và đẳng cấp.', 20000000, 0, 2, 1, 'ROLEX0033', 'uploads/1763865972_6922757474dea_couplerolex1.jpg', NULL, NULL, 30, 0, 'active', '2025-11-23 02:46:12', '2025-11-23 02:46:12'),
(34, 'Đồng hồ đôi Rolex 2', 'Cặp đồng hồ sang trọng, thiết kế hiện đại, mặt số tinh xảo, vỏ thép không gỉ, bộ máy Automatic chính xác, chống nước tốt. Phong cách hoàn hảo cho cặp đôi năng động và thanh lịch.', 20000000, 0, 2, 1, 'ROLEX0034', 'uploads/1763866031_692275af52eed_couplerolex2.jpg', NULL, NULL, 9, 0, 'active', '2025-11-23 02:47:11', '2025-11-23 02:47:11'),
(35, 'Đồng hồ đôi Omega 1', 'Cặp đồng hồ thể thao cao cấp, thiết kế mạnh mẽ, mặt số rõ ràng, vỏ thép không gỉ, bộ máy chính xác, chống nước tốt, dây đeo chắc chắn. Lý tưởng cho cặp đôi năng động và phong cách.', 20000000, 0, 2, 2, 'OMEGA0035', 'uploads/1763866096_692275f05bb63_coupleomega1.jpg', NULL, NULL, 98, 0, 'active', '2025-11-23 02:48:16', '2025-11-23 02:48:16'),
(36, 'Đồng hồ đôi Omega 2', 'Cặp đồng hồ thể thao sang trọng, thiết kế hiện đại, vỏ thép không gỉ, mặt số tinh xảo, bộ máy chính xác, chống nước tốt. Phù hợp cho cặp đôi yêu thích phong cách năng động và tinh tế.', 20000000, 0, 2, 2, 'OMEGA0036', 'uploads/1763866153_692276296b946_coupleomega2.jpg', NULL, NULL, 63, 0, 'active', '2025-11-23 02:49:13', '2025-11-23 02:49:13'),
(37, 'Đồng hồ đôi Cartier 1', 'Cặp đồng hồ sang trọng, thiết kế thanh lịch, vỏ kim loại quý, mặt số tinh xảo, bộ máy chính xác, dây đeo thoải mái. Biểu tượng phong cách và đẳng cấp dành cho cặp đôi.', 19000000, 20000000, 2, 3, 'CARTIER0037', 'uploads/1763866268_6922769cdfd0d_couplecartier1.jpg', NULL, NULL, 87, 0, 'active', '2025-11-23 02:51:08', '2025-11-23 02:51:08'),
(38, 'Đồng hồ đôi Cartier 2', 'Cặp đồng hồ tinh tế, thiết kế sang trọng, vỏ kim loại cao cấp, mặt số thanh lịch, bộ máy chính xác, dây đeo êm ái. Hoàn hảo cho cặp đôi yêu thích phong cách lịch lãm và đẳng cấp.', 16000000, 19000000, 2, 3, 'CARTIER0038', 'uploads/1763866407_69227727bfdd3_couplecartier2.jpg', NULL, NULL, 69, 1, 'active', '2025-11-23 02:53:27', '2025-11-23 02:53:27'),
(39, 'Đồng hồ nữ Rolex 1', 'Thiết kế tinh tế dành cho nữ, vỏ thép không gỉ hoặc vàng, mặt số thanh lịch, bộ máy Automatic chính xác, dây đeo ôm tay. Tôn lên phong cách sang trọng và đẳng cấp cho phái đẹp.', 9999999, 0, 3, 1, 'ROLEX0039', 'uploads/1763866665_69227829d8b95_women_rolex.jpg', NULL, NULL, 1, 0, 'active', '2025-11-23 02:57:45', '2025-11-23 02:57:45'),
(40, 'Đồng hồ nữ Omega 1', 'Thiết kế thanh lịch dành cho nữ, vỏ thép không gỉ, mặt số tinh xảo, bộ máy chính xác, dây đeo thoải mái. Hoàn hảo cho phong cách sang trọng và hiện đại của phái đẹp.', 6900000, 0, 2, 2, 'OMEGA0040', 'uploads/1763866719_6922785f67540_women_omega.jpg', NULL, NULL, 99, 1, 'active', '2025-11-23 02:58:39', '2025-11-23 02:58:39'),
(41, 'Đồng hồ nữ Cartier 1', 'Thiết kế tinh tế dành cho nữ, vỏ kim loại quý, mặt số thanh lịch, bộ máy chính xác, dây đeo thoải mái. Biểu tượng sang trọng và đẳng cấp cho phái đẹp.', 10000000, 0, 3, 3, 'CARTIER003', 'uploads/1763866760_69227888b671b_women_cartier.jpg', NULL, NULL, 0, 1, 'active', '2025-11-23 02:59:20', '2025-11-23 02:59:20');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `title` varchar(255) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `title`, `comment`, `created_at`) VALUES
(17, 41, 1, 1, 'Đánh giá từ khách hàng đã mua sản phẩm', 'NHƯ SHIT', '2026-07-01 05:34:54'),
(18, 41, 1, 5, 'Đánh giá từ khách hàng đã mua sản phẩm', '211221', '2026-07-01 05:44:46'),
(19, 41, 1, 5, 'Đánh giá từ khách hàng đã mua sản phẩm', '1', '2026-07-01 05:51:33'),
(20, 41, 1, 5, 'Đánh giá từ khách hàng đã mua sản phẩm', '1', '2026-07-01 05:51:35'),
(21, 41, 1, 5, 'Đánh giá từ khách hàng đã mua sản phẩm', '2', '2026-07-01 05:51:37'),
(22, 41, 1, 5, 'Đánh giá từ khách hàng đã mua sản phẩm', '4', '2026-07-01 05:51:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('customer','admin','staff') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `address`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@luxurywatches.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '', '', '', 'admin', '2025-11-06 13:18:02', '2026-07-01 00:27:03'),
(25, 'dc24v7x634', 'dc24v7x634@gmail.com', '$2y$10$x8ih20eWlf.5.S2wMswm.u/o6nSBzJ7Wo3kaAeRDbJh6pZDCdQTvi', '', NULL, NULL, 'customer', '2026-07-01 09:01:13', '2026-07-01 09:01:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
