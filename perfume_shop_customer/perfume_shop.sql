-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2025 at 01:17 PM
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
-- Database: `perfume_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brand_id`, `brand_name`) VALUES
(11, 'Armaf'),
(10, 'Billie Eilish'),
(9, 'Calvin Klein'),
(2, 'Chanel'),
(8, 'Creed'),
(1, 'Dior'),
(4, 'Gucci'),
(7, 'Prada'),
(12, 'Tom Ford'),
(5, 'Versace'),
(6, 'Victoria\'s Secret'),
(3, 'YSL');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Eau de Parfum'),
(2, 'Eau de Toilette'),
(4, 'Parfum'),
(3, 'Unisex');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `contact_id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`contact_id`, `full_name`, `email`, `message`, `created_at`) VALUES
(1, 'Kaung Lin', '2306090003@students.stamford.edu', 'Fuck off asshole', '2025-10-05 11:05:37');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `full_name`, `phone`, `email`) VALUES
(2, 'Jimmy', '09751699444', 'Jimbeast@gmail.com'),
(3, 'Vino', '0893856013', 'vinogay@gmail.com'),
(4, 'Amin', '0954834023', 'dadrazz@gmail.com'),
(5, 'Kaung Lin', '0656034013', '2306090003@students.stamford.edu');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `total` decimal(12,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `order_date`, `total`) VALUES
(1, 2, '2025-09-14 13:52:29', 427.00),
(2, 3, '2025-09-14 13:55:38', 139.00),
(3, 4, '2025-09-14 14:10:45', 278.00),
(4, 5, '2025-10-05 17:47:54', 199.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `qty`, `unit_price`) VALUES
(1, 1, 2, 1, 149.00),
(3, 2, 3, 1, 139.00),
(4, 3, 1, 1, 129.00),
(5, 3, 2, 1, 149.00),
(6, 4, 14, 1, 199.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `size_ml` decimal(6,2) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `stock_qty` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `image_url` varchar(255) DEFAULT 'images/default.jpg',
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `sku`, `product_name`, `brand_id`, `category_id`, `size_ml`, `unit_price`, `stock_qty`, `is_active`, `image_url`, `description`) VALUES
(1, 'DIO-SAV-100', 'Dior Sauvage', 1, 1, 100.00, 129.00, 24, 1, 'images/sauvage.jpg', 'Fresh, spicy, and woody fragrance for men. Long-lasting scent.'),
(2, 'CHA-COC-100', 'Coco Mademoiselle', 2, 1, 100.00, 149.00, 16, 1, 'images/coco.jpg', 'Classic feminine fragrance with floral and citrus notes.'),
(3, 'YSL-LTB-100', 'YSL Libre', 3, 1, 100.00, 139.00, 17, 1, 'images/ysl.jpg', 'Floral and vanilla fragrance for women'),
(4, 'GUC-BLO-100', 'Gucci Bloom', 4, 1, 100.00, 119.00, 15, 1, 'images/gucci.jpg', 'A rich floral fragrance with jasmine and tuberose, representing modern femininity'),
(5, 'VER-ERO-100', 'Versace Eros', 5, 2, 100.00, 110.00, 20, 1, 'images/versace.jpg', 'Fresh, woody and slightly oriental fragrance for men — confident and energetic'),
(6, 'VS-HPL-100', 'VS Him Platinum', 6, 1, 100.00, 129.00, 10, 1, 'images/VS.jpg', 'A fresh masculine fragrance with sage, cedarwood, and vibrant ozonic notes'),
(7, 'PRA-LHM-100', 'L\'Homme Prada', 7, 2, 100.00, 119.00, 20, 1, 'images/prada.jpg', 'A sophisticated men\'s fragrance blending iris, amber, neroli, and patchouli for a refined, modern scent'),
(8, 'CHA-BLU-100', 'Bleu De Chanel', 2, 1, 100.00, 149.00, 10, 1, 'images/Bleude.jpg', 'A timeless woody aromatic fragrance with citrus, sandalwood, and cedar for an elegant masculine scent'),
(9, 'CRD-GIT-100', 'Creed Green Irish Tweed', 8, 1, 100.00, 289.00, 2, 1, 'images/creed.jpg', 'A classic, fresh and sophisticated scent with lemon, verbena, violet leaves, and sandalwood'),
(10, 'YSL-Y-100', 'Yves Saint Laurent Y', 3, 2, 100.00, 110.00, 30, 1, 'images/Y.jpg', 'A fresh and modern fragrance with bergamot, sage, and cedarwood, embodying confidence and masculinity'),
(11, 'CK-ETR-100', 'CK Eternity Air', 9, 2, 100.00, 129.00, 10, 1, 'images/Air.jpg', 'A fresh fragrance with mandarin, juniper berries, and sea notes, evoking lightness and vitality'),
(12, 'BLI-ELI-100', 'Eilish', 10, 1, 100.00, 169.00, 5, 1, 'images/Billie.jpg', 'A warm, sweet, and cozy fragrance with sugared petals, creamy vanilla, and musk'),
(13, 'ARM-CDN-100', 'Club De Nuit', 11, 4, 100.00, 189.00, 16, 1, 'images/club.jpg', 'A bold and long-lasting fragrance with lemon, birch, jasmine, and musk, known as an affordable alternative to Creed Aventus'),
(14, 'TOM-OUD-100', 'Tom Ford Oud Wood', 12, 4, 100.00, 199.00, 9, 1, 'images/tom.jpg', 'A luxurious and exotic fragrance with rare oud, sandalwood, and amber creating a warm and sensual scent');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`),
  ADD UNIQUE KEY `brand_name` (`brand_name`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `brand_id` (`brand_id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`brand_id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
