-- Pamilu Chemical Industries Database
-- MySQL Database Export

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Database: `pamilu_db`
CREATE DATABASE IF NOT EXISTS `pamilu_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pamilu_db`;

-- --------------------------------------------------------

-- Table structure for table `products`
CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `cas_number` varchar(50) DEFAULT NULL,
  `purity` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `products`
INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category`, `cas_number`, `purity`, `status`, `created_at`) VALUES
(1, 'Paracetamol', 'High-quality pharmaceutical grade paracetamol for pain relief medications', '850.00', 'paracetamol.jpg', 'API', '103-90-2', '99.5%', 'active', '2024-01-01 00:00:00'),
(2, 'Aspirin', 'Pure aspirin powder for pharmaceutical manufacturing', '1200.00', 'aspirin.jpg', 'API', '50-78-2', '99.0%', 'active', '2024-01-01 00:00:00'),
(3, 'Lactose Monohydrate', 'Pharmaceutical grade lactose for tablet formulation', '450.00', 'lactose.jpg', 'Excipient', '64044-51-5', '99.8%', 'active', '2024-01-01 00:00:00'),
(4, 'Microcrystalline Cellulose', 'High-quality MCC for tablet binding and disintegration', '680.00', 'mcc.jpg', 'Excipient', '9004-34-6', '99.0%', 'active', '2024-01-01 00:00:00'),
(5, 'Magnesium Stearate', 'Pharmaceutical lubricant for tablet manufacturing', '920.00', 'mg-stearate.jpg', 'Excipient', '557-04-0', '98.5%', 'active', '2024-01-01 00:00:00'),
(6, 'Sodium Starch Glycolate', 'Super disintegrant for immediate release tablets', '1150.00', 'ssg.jpg', 'Excipient', '9063-38-1', '99.2%', 'active', '2024-01-01 00:00:00');

-- --------------------------------------------------------

-- Table structure for table `orders`
CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table structure for table `order_items`
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table structure for table `contact_messages`
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Indexes for dumped tables

-- Indexes for table `products`
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

-- Indexes for table `orders`
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

-- Indexes for table `order_items`
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

-- Indexes for table `contact_messages`
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

-- AUTO_INCREMENT for dumped tables

-- AUTO_INCREMENT for table `products`
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- AUTO_INCREMENT for table `orders`
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- AUTO_INCREMENT for table `order_items`
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- AUTO_INCREMENT for table `contact_messages`
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- Constraints for dumped tables

-- Constraints for table `order_items`
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

COMMIT;