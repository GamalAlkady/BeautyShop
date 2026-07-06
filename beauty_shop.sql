-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 08:46 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `beauty_shop`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_AddOrderItem` (IN `p_order_id` INT, IN `p_product_id` INT, IN `p_quantity` INT)   BEGIN
    INSERT INTO order_items (order_id, product_id, quantity) 
    VALUES (p_order_id, p_product_id, p_quantity);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_AddProduct` (IN `p_name` VARCHAR(150), IN `p_img` TEXT, IN `p_description` TEXT, IN `p_price` DECIMAL(10,2), IN `p_category_id` INT)   BEGIN
    INSERT INTO products (name,img, description, price, category_id) 
    VALUES (p_name, p_img, p_description, p_price, p_category_id);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_BookAppointment` (IN `p_user_id` INT, IN `p_appointment_date` DATETIME, IN `p_service_type` VARCHAR(150))   BEGIN
    INSERT INTO appointments (user_id, appointment_date, service_type) 
    VALUES (p_user_id, p_appointment_date, p_service_type);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_CreateOrder` (IN `p_user_id` INT, IN `p_total_amount` DECIMAL(10,2), OUT `p_order_id` INT)   BEGIN
    INSERT INTO orders (user_id, order_date, total_amount) 
    VALUES (p_user_id, NOW(), p_total_amount);
    
    SET p_order_id = LAST_INSERT_ID();
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_DeleteProduct` (IN `p_id` INT)   BEGIN
    DELETE FROM products WHERE product_id = p_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetAllCategories` ()   SELECT category_id, category_name 
    FROM categories 
    ORDER BY category_name$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetAllProducts` ()   BEGIN
    SELECT p.*, c.category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    ORDER BY p.name;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetAllUsers` ()   BEGIN
    SELECT user_id, name, email, phone 
    FROM users 
    ORDER BY name;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetFeaturedProducts` ()   SELECT p.*, c.category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    ORDER BY p.product_id DESC 
    LIMIT 3$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetProductById` (IN `p_id` INT)   BEGIN
    SELECT p.*, c.category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    WHERE p.product_id = p_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetUserAppointments` (IN `p_user_id` INT)   BEGIN
    SELECT * FROM appointments 
    WHERE user_id = p_user_id 
    ORDER BY appointment_date DESC;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetUserOrders` (IN `p_user_id` INT)   BEGIN
    SELECT o.*, 
           COUNT(oi.order_item_id) as items_count
    FROM orders o 
    LEFT JOIN order_items oi ON o.order_id = oi.order_id 
    WHERE o.user_id = p_user_id 
    GROUP BY o.order_id 
    ORDER BY o.order_date DESC;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_LoginUser` (IN `p_email` VARCHAR(150))   BEGIN
    SELECT * 
    FROM users 
    WHERE email = p_email;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_RegisterUser` (IN `p_name` VARCHAR(100), IN `p_email` VARCHAR(150), IN `p_password` VARCHAR(255), IN `p_phone` VARCHAR(20))   BEGIN
    INSERT INTO users (name, email, password, phone) 
    VALUES (p_name, p_email, p_password, p_phone);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_SearchProducts` (IN `p_search_term` VARCHAR(150))   BEGIN
    SELECT p.*, c.category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    WHERE p.name LIKE CONCAT('%', p_search_term, '%') 
    OR p.description LIKE CONCAT('%', p_search_term, '%')
    ORDER BY p.name;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_UpdateProduct` (IN `p_product_id` INT, IN `p_name` VARCHAR(150), IN `p_img` TEXT, IN `p_description` TEXT, IN `p_price` DECIMAL(10,2))   BEGIN
    UPDATE products 
    SET name = p_name, img = p_img, description = p_description, price = p_price 
    WHERE product_id = p_product_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `appointment_date` datetime DEFAULT NULL,
  `service_type` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Skincare'),
(2, 'Makeup'),
(3, 'Tools & Accessories');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` datetime DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `img` text NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `img`, `description`, `price`, `category_id`) VALUES
(1, 'Hydrating Moisturizer', 'image/product1.webp', 'Lightweight cream for deep hydration and glowing skin.', '25.00', 1),
(2, 'Matte Lipstick', 'image/product2.webp', 'Long-lasting matte finish with rich pigments.', '15.00', 2),
(3, 'Vitamin C Face Mask', 'image/product3.jpg', 'Brightening mask to revive dull and tired skin.', '20.00', 1),
(4, 'Brightening Serum', 'image/product5.webp', 'Concentrated serum to even skin tone and reduce spots.', '30.00', 1),
(5, 'Makeup Brush Set', 'image/product6.jpg', 'Professional brush set for flawless makeup application.', '40.00', 3),
(6, 'Refreshing Toner', 'image/product7.webp', 'Refreshes pores and balances skin pH after cleansing.', '18.00', 1),
(7, 'Anti-Aging Eye Cream', 'image/product8.webp', 'Targets fine lines and hydrates delicate eye area.', '28.00', 1),
(8, 'Sunscreen SPF50', 'image/product9.jpg', 'High-protection sunscreen, light and non-greasy.', '22.00', 1),
(15, 'test4', 'image/img_69308f22c491b9.71152278_Jabal_Sawda.jpeg', 'test test', '95.00', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `role`) VALUES
(3, 'ssss', 'admin@user.com', '$2y$10$vNrUHEl/w2xfhjZN3Y3ogufcOcVsyjrfsz4tE61EAnciElqPNI.7W', '967774637912', 'admin'),
(4, 'rrrrrr', 'user@user.com', '$2y$10$K6xcfyexRmV.y1Wo0yJl1us5L5glUshTeGaVn6A.I1dcNMDmGS5ZG', '9677373637912', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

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
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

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
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
