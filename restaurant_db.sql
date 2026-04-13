-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2026 at 11:00 AM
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
-- Database: `restaurant_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `address` text NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `email`, `phone_number`, `address`, `password`) VALUES
(1, 'Alice Johnson', 'alice.johnson@email.com', '1234567890', '123 Elm Street', 'password123'),
(2, 'Bob Smith', 'bob.smith@email.com', '2345678901', '456 Oak Avenue', 'password234'),
(3, 'Charlie Brown', 'charlie.brown@email.com', '3456789012', '789 Pine Road', 'password345'),
(4, 'David Wilson', 'david.wilson@email.com', '4567890123', '101 Maple Lane', 'password456'),
(5, 'Eva Davis', 'eva.davis@email.com', '5678901234', '202 Birch Blvd', 'password567'),
(6, 'Frank Moore', 'frank.moore@email.com', '6789012345', '303 Cedar Crescent', 'password678'),
(7, 'Grace Taylor', 'grace_taylor@email.com', '7890123456', '404 Willow Way', 'password789'),
(8, 'Hannah Martinez', 'hannah.martinez@email.com', '8901234567', '505 Redwood Circle', 'password890'),
(9, 'Ivy Lee', 'ivy.lee@email.com', '9012345678', '606 Elmwood Parkway', 'password901'),
(10, 'Jack Kim', 'jack.kim@email.com', '12389765432', '707 Oak Tree Drive', 'password123'),
(11, 'Lily Clark', 'lily.clark@email.com', '2348765432', '808 Pine Street', 'password234'),
(12, 'Mason Walker', 'mason.walker@email.com', '3457654321', '909 Maple Lane', 'password345'),
(13, 'Nina Harris', 'nina.harris@email.com', '4566543210', '1011 Cedar Street', 'password456'),
(14, 'Oscar Lewis', 'oscar.lewis@email.com', '5675432109', '1112 Willow Drive', 'password567'),
(15, 'Paul Adams', 'paul.adams@email.com', '678432109', '1213 Redwood Terrace', 'password678'),
(16, 'Quinn Scott', 'quinn.scott@email.com', '7893210987', '1314 Birch Lane', 'password789'),
(17, 'Riley Perez', 'riley.perez@email.com', '8902109876', '1415 Elm Street', 'password890'),
(18, 'Sophia Roberts', 'sophia.roberts@email.com', '9011098765', '1516 Oak Park', 'password901'),
(19, 'Tommy Carter', 'tommy.carter@email.com', '1230987654', '1617 Pinewood Ave', 'password123'),
(20, 'Uma Nelson', 'uma.nelson@email.com', '2349876543', '1718 Cedar Street', 'password234'),
(24, 'Walter White', 'heisenberg@gmail.com', '666666', 'ABQ', 'meth');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `name`, `email`, `phone_number`, `role`, `password`) VALUES
(1, 'John Doe', 'john.doe@restaurant.com', '1234567890', 'Driver', 'driverpass1'),
(2, 'Alice Green', 'alice.green@restaurant.com', '2345678901', 'Driver', 'driverpass2'),
(3, 'Bob White', 'bob.white@restaurant.com', '3456789012', 'Driver', 'driverpass3'),
(4, 'Charlie Black', 'charlie.black@restaurant.com', '4567890123', 'Driver', 'driverpass4'),
(5, 'David Blue', 'david.blue@restaurant.com', '5678901234', 'Driver', 'driverpass5'),
(6, 'Eva Red', 'eva.red@restaurant.com', '6789012345', 'Driver', 'driverpass6'),
(7, 'Frank Yellow', 'frank.yellow@restaurant.com', '7890123456', 'Driver', 'driverpass7'),
(8, 'Grace Pink', 'grace.pink@restaurant.com', '8901234567', 'Driver', 'driverpass8'),
(9, 'Hannah Gray', 'hannah.gray@restaurant.com', '9012345678', 'Driver', 'driverpass9'),
(10, 'Ivy Brown', 'ivy.brown@restaurant.com', '1239876543', 'Driver', 'driverpass10'),
(11, 'Jack Purple', 'jack.purple@restaurant.com', '2348765432', 'Manager', 'manager123'),
(12, 'Lily Orange', 'lily.orange@restaurant.com', '3457654321', 'Chef', 'chef123'),
(13, 'Mason White', 'mason.white@restaurant.com', '4566543210', 'Driver', 'driverpass1'),
(14, 'Nina Silver', 'nina.silver@restaurant.com', '5675432109', 'Chef', 'manajer456'),
(15, 'Oscar Blue', 'oscar.blue@restaurant.com', '6784321098', 'Chef', 'chef456'),
(16, 'Paul Green', 'paul.green@restaurant.com', '7893210987', 'Driver', 'driverpass12'),
(17, 'Quinn Yellow', 'quinn.yellow@restaurant.com', '8902109876', 'Manager', 'manager789'),
(18, 'Riley Black', 'riley.black@restaurant.com', '9011098765', 'Chef', 'chef789'),
(19, 'Sophia Gray', 'sophia.gray@restaurant.com', '1230987654', 'Driver', 'driverpass13'),
(20, 'Tommy Brown', 'tommy.brown@restaurant.com', '2349876543', 'Chef', 'driverpass14');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `ingredient_id` int(11) NOT NULL,
  `ingredient_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `unit_of_measure` varchar(50) NOT NULL,
  `price_per_unit` decimal(10,2) NOT NULL,
  `stock` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`ingredient_id`, `ingredient_name`, `description`, `unit_of_measure`, `price_per_unit`, `stock`) VALUES
(1, 'Tomato', 'Fresh red tomatoes', 'kg', 5.00, 84.00),
(2, 'Lettuce', 'Crisp green lettuce', 'kg', 2.00, 170.75),
(3, 'Cheese', 'Cheddar cheese', 'kg', 8.00, 184.25),
(4, 'Chicken Breast', 'Boneless chicken breast', 'kg', 10.00, 120.90),
(5, 'Beef', 'Ground Beef', 'kg', 12.00, 163.00),
(6, 'Rice', 'Long-grain rice', 'kg', 3.00, 200.00),
(7, 'Pasta', 'Spaghetti pasta', 'kg', 4.00, 91.50),
(8, 'Onion', 'Fresh onions', 'kg', 1.00, 134.40),
(9, 'Garlic', 'Fresh garlic cloves', 'kg', 6.00, 73.75),
(10, 'Salt', 'Fine table salt', 'kg', 0.50, 295.00),
(11, 'Olive Oil', 'Extra virgin olive oil', 'liters', 10.00, 76.56),
(12, 'Butter', 'Unsalted butter', 'kg', 7.00, 62.00),
(13, 'Eggs', 'Fresh large eggs', 'dozen', 3.00, 240.00),
(14, 'Bread', 'Freshly baked bread', 'loaf', 2.00, 126.50),
(15, 'Lemon', 'Fresh lemons', 'kg', 4.00, 349.80),
(16, 'Spinach', 'Fresh spinach leaves', 'kg', 5.00, 83.10),
(17, 'Mushrooms', 'Fresh mushrooms', 'kg', 8.00, 46.80),
(18, 'Pepper', 'Black pepper', 'kg', 3.00, 93.50),
(19, 'Bacon', 'Crispy bacon strips', 'kg', 15.00, 297.20),
(20, 'Avocado', 'Fresh ripe avocado', 'each', 2.00, 60.00),
(21, 'Broccoli', 'Fresh green broccoli', 'kg', 1.20, 92.80),
(22, 'Heavy Cream', 'Rich and creamy milk product', 'liters', 2.00, 45.50),
(23, 'Potatoes', 'Freshly cut potatoes for fries', 'kg', 0.50, 180.00),
(24, 'Tea Leaves', 'Loose leaf tea for iced tea', 'kg', 3.00, 92.50),
(25, 'Water', 'Clean drinking water', 'liters', 0.10, 290.00),
(26, 'Tomato Sauce', 'Sauce made from tomatoes for pasta', 'kg', 2.50, 70.00),
(27, 'Taco Shells', 'Crispy taco shells for tacos', 'box', 3.50, 54.00),
(28, 'Broth', 'Vegetable or chicken broth for soup', 'liters', 1.50, 20.00),
(29, 'Balsamic Vinegar', 'Vinegar with a sweet taste for salads', 'liters', 3.00, 38.00),
(30, 'Zucchini', 'Fresh zucchini for veggie burger patty', 'kg', 1.00, 57.25),
(31, 'Caesar Dressing', 'Dressing made with anchovies and garlic', 'liters', 2.50, 46.00),
(32, 'Sugar', 'Granulated sugar for sweetening', 'kg', 0.80, 74.00),
(33, 'Basil', 'Fresh basil leaves', 'kg', 10.00, 96.00),
(34, 'Flour', 'All-purpose flour', 'kg', 2.00, 79.50),
(35, 'Cocoa Powder', 'Finely ground powder made from cocoa beans, used for making chocolate and baking', 'kg', 10.00, 96.00),
(36, 'Shrimp', 'Fresh shrimp, commonly used in seafood dishes', 'kg', 15.00, 68.00),
(37, 'Mozzarella', 'Fresh mozzarella cheese, used in various dishes like pizza and salads', 'kg', 10.00, 48.00),
(38, 'Veggie Patty', 'Vegetarian patty made from plant based ingredients', 'kg', 15.00, 83.50),
(39, 'Apples', 'Fresh red apples', 'kg', 4.00, 92.50),
(40, 'Milk', 'Fresh whole milk', 'liters', 3.00, 105.00),
(41, 'Coffee', 'Ground coffee beans', 'kg', 15.00, 40.00),
(42, 'Salmon', 'Fresh salmons', 'kg', 20.00, 23.60),
(43, 'Sparkling water', '', 'liters', 0.20, 20.00);

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `menu_id` int(11) NOT NULL,
  `menu_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock_amount` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`menu_id`, `menu_name`, `description`, `category`, `price`, `stock_amount`) VALUES
(1, 'Caesar Salad', 'Crisp Romaine with Caesar dressing and croutons', 'Appetizer', 17.08, 34),
(2, 'Margherita Pizza', 'Tomato, mozzarella, and basil', 'Main Course', 26.75, 33),
(3, 'Beef Burger', 'Juicy beef patty with lettuce, cheese, and pickles', 'Main Course', 22.05, 51),
(4, 'Chicken Wings', 'Buffalo-style chicken wings', 'Appetizer', 17.45, 61),
(5, 'Grilled Salmon', 'Grilled salmon served with vegetables', 'Main Course', 32.55, 24),
(6, 'Pasta Alfredo', 'Creamy Alfredo pasta with chicken', 'Main Course', 24.25, 40),
(7, 'French Fries', 'Crispy golden fries', 'Side Dish', 9.53, 83),
(8, 'Chocolate Cake', 'Rich and moist chocolate cake', 'Dessert', 23.58, 14),
(9, 'Iced Tea', 'Refreshing iced tea with lemon', 'Drink', 9.98, 124),
(10, 'Lemonade', 'Freshly squuezed lemonade', 'Drink', 10.08, 106),
(11, 'Spaghetti Bolognese', 'Spaghetti with rich meat sauce', 'Main Course', 26.00, 35),
(12, 'Steak', 'Grilled to perfection, served with sides', 'Main Course', 24.05, 29),
(13, 'Shrimp Tacos', 'Soft tacos filled with seasoned shrimp', 'Main Course', 18.25, 53),
(14, 'Soup of the Day', 'Chef\'s special soup', 'Appetizer', 13.50, 39),
(15, 'Caprese Salad', 'Tomato, mozzarella, and basil with balsamic glaze', 'Appetizer', 15.38, 29),
(16, 'Cheeseburger', 'Beef patty with  cheese and toppings', 'Main Course', 20.80, 62),
(17, 'Veggie Burger', 'Vegetarian patty with fresh veggies', 'Main Course', 21.88, 49),
(18, 'Chicken Caesar Wrap', 'Grilled chicken wrapped with Causar salad', 'Side Dish', 20.83, 21),
(19, 'Apple Pie', 'Homemade apple pie with cinnamon', 'Dessert', 17.20, 20),
(20, 'Cappuccino', 'Rich espresso with steamed milk and foam', 'Drink', 14.43, 92),
(22, 'Fried Rice Hongkong', '', 'Main Course', NULL, NULL),
(23, 'Complete Breakfast', 'Best dish to start the day!', 'Main Course', 50.00, 4);

-- --------------------------------------------------------

--
-- Table structure for table `menu_ingredients`
--

CREATE TABLE `menu_ingredients` (
  `menu_ingredient_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `measurement_unit` varchar(50) NOT NULL,
  `ingredient_cost` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_ingredients`
--

INSERT INTO `menu_ingredients` (`menu_ingredient_id`, `menu_id`, `ingredient_id`, `quantity`, `measurement_unit`, `ingredient_cost`) VALUES
(40, 1, 2, 0.50, 'kg', 1.00),
(41, 1, 3, 0.20, 'kg', 1.60),
(42, 1, 14, 0.10, 'loaf', 0.20),
(43, 1, 8, 0.10, 'kg', 0.10),
(44, 1, 9, 0.05, 'kg', 0.30),
(45, 2, 3, 0.30, 'kg', 2.40),
(46, 2, 1, 0.20, 'kg', 1.00),
(47, 2, 33, 0.05, 'kg', 0.50),
(48, 2, 9, 0.05, 'kg', 0.30),
(49, 3, 5, 0.30, 'kg', 3.60),
(50, 3, 2, 0.05, 'kg', 0.10),
(51, 3, 3, 0.10, 'kg', 0.80),
(52, 3, 14, 0.10, 'loaf', 0.20),
(53, 4, 4, 0.30, 'kg', 3.00),
(54, 4, 9, 0.05, 'kg', 0.30),
(55, 4, 18, 0.05, 'kg', 0.15),
(56, 4, 10, 0.05, 'kg', 0.03),
(57, 5, 4, 0.30, 'kg', 3.00),
(58, 5, 16, 0.20, 'kg', 1.00),
(59, 5, 15, 0.10, 'kg', 0.40),
(60, 5, 17, 0.10, 'kg', 0.80),
(61, 6, 7, 0.30, 'kg', 1.20),
(62, 6, 4, 0.30, 'kg', 3.00),
(63, 6, 12, 0.10, 'kg', 0.70),
(64, 6, 9, 0.05, 'kg', 0.30),
(65, 6, 22, 0.10, 'liters', 0.20),
(66, 7, 23, 0.20, 'kg', 0.10),
(68, 8, 35, 0.20, 'kg', 2.00),
(69, 8, 34, 0.10, 'kg', 0.20),
(70, 8, 13, 0.10, 'dozen', 0.30),
(71, 8, 12, 0.05, 'kg', 0.35),
(72, 8, 32, 0.10, 'kg', 0.08),
(73, 9, 24, 0.05, 'kg', 0.15),
(74, 9, 15, 0.05, 'kg', 0.20),
(75, 9, 32, 0.05, 'kg', 0.04),
(76, 10, 15, 0.10, 'kg', 0.40),
(77, 10, 32, 0.10, 'kg', 0.08),
(78, 10, 25, 0.50, 'liters', 0.05),
(79, 11, 7, 0.30, 'kg', 1.20),
(80, 11, 5, 0.40, 'kg', 4.80),
(81, 11, 8, 0.10, 'kg', 0.10),
(82, 11, 9, 0.05, 'kg', 0.30),
(83, 11, 26, 0.20, 'kg', 0.50),
(84, 12, 5, 0.40, 'kg', 4.80),
(85, 12, 16, 0.20, 'kg', 1.00),
(86, 13, 36, 0.20, 'kg', 3.00),
(87, 13, 8, 0.05, 'kg', 0.05),
(88, 13, 9, 0.05, 'kg', 0.30),
(89, 13, 27, 0.10, 'box', 0.35),
(91, 14, 16, 0.05, 'kg', 0.25),
(93, 14, 18, 0.05, 'kg', 0.15),
(94, 15, 1, 0.20, 'kg', 1.00),
(95, 2, 37, 0.20, 'kg', 2.00),
(96, 15, 37, 0.10, 'kg', 1.00),
(97, 15, 33, 0.05, 'kg', 0.50),
(98, 15, 29, 0.05, 'liters', 0.15),
(99, 16, 5, 0.30, 'kg', 3.60),
(100, 16, 2, 0.10, 'kg', 0.20),
(101, 16, 3, 0.10, 'kg', 0.80),
(102, 16, 14, 0.10, 'loaf', 0.20),
(103, 17, 38, 0.30, 'kg', 4.50),
(104, 17, 2, 0.05, 'kg', 0.10),
(105, 17, 14, 0.10, 'loaf', 0.20),
(106, 18, 3, 0.20, 'kg', 1.60),
(107, 18, 4, 0.30, 'kg', 3.00),
(108, 19, 15, 0.10, 'kg', 0.40),
(109, 19, 39, 0.30, 'kg', 1.20),
(110, 8, 40, 1.00, 'liters', 3.00),
(111, 20, 40, 0.25, 'liters', 0.75),
(112, 20, 41, 0.10, 'kg', 1.50),
(113, 2, 34, 0.50, 'kg', 1.00),
(114, 3, 34, 0.30, 'kg', 0.60),
(115, 6, 34, 0.40, 'kg', 0.80),
(116, 19, 34, 0.50, 'kg', 1.00),
(117, 1, 31, 0.05, 'liters', 0.13),
(118, 3, 8, 0.02, 'kg', 0.02),
(119, 5, 42, 0.20, 'kg', 4.00),
(120, 5, 21, 0.10, 'kg', 0.12),
(121, 5, 11, 0.02, 'liters', 0.20),
(123, 7, 11, 0.02, 'liters', 0.20),
(124, 7, 10, 0.01, 'kg', 0.01),
(125, 9, 25, 1.00, 'liters', 0.10),
(126, 12, 21, 0.10, 'kg', 0.12),
(127, 12, 11, 0.02, 'liters', 0.20),
(128, 13, 2, 0.05, 'kg', 0.10),
(129, 14, 28, 1.00, 'liters', 1.50),
(130, 16, 8, 0.02, 'kg', 0.02),
(131, 17, 3, 0.05, 'kg', 0.40),
(132, 17, 30, 0.05, 'kg', 0.05),
(133, 18, 31, 0.05, 'liters', 0.13),
(134, 18, 2, 0.05, 'kg', 0.10),
(135, 19, 12, 0.10, 'kg', 0.70),
(136, 19, 32, 0.10, 'kg', 0.08),
(137, 20, 32, 0.02, 'kg', 0.02),
(139, 23, 13, 2.00, 'dozen', 6.00),
(140, 23, 19, 0.70, 'kg', 10.50);

-- --------------------------------------------------------

--
-- Stand-in structure for view `menu_with_avg_rating`
-- (See below for the actual view)
--
CREATE TABLE `menu_with_avg_rating` (
`menu_id` int(11)
,`menu_name` varchar(100)
,`description` text
,`category` varchar(50)
,`price` decimal(10,2)
,`stock_amount` int(11)
,`avg_rating` decimal(14,4)
);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `customer_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_date`, `customer_id`, `employee_id`, `total_amount`, `payment_method`, `status`) VALUES
(30, '2024-12-01 21:39:01', 1, 1, 54.12, 'Cash', 'Completed'),
(31, '2024-12-01 21:39:05', 1, 2, 34.03, 'Cash', 'Completed'),
(32, '2024-12-01 21:39:09', 2, 3, 64.55, 'Credit Card', 'Completed'),
(33, '2024-12-01 21:39:13', 3, 4, 56.03, 'Digital Wallet', 'Completed'),
(34, '2024-12-01 21:39:18', 4, 5, 44.21, 'Digital Wallet', 'Completed'),
(35, '2024-12-01 21:39:23', 5, 6, 96.88, 'Digital Wallet', 'Completed'),
(36, '2024-12-01 21:39:27', 6, 7, 66.74, 'Cash', 'Completed'),
(37, '2024-12-01 21:39:32', 7, 8, 100.21, 'Credit Card', 'Completed'),
(38, '2024-12-01 21:39:36', 8, 10, 176.15, 'Cash', 'Completed'),
(39, '2024-12-01 21:39:41', 9, 13, 154.55, 'Digital Wallet', 'Completed'),
(40, '2024-12-01 21:39:47', 10, 16, 83.47, 'Cash', 'Completed'),
(41, '2024-12-01 21:39:53', 11, 19, 84.34, 'Cash', 'Completed'),
(42, '2024-12-01 21:39:58', 12, 20, 57.73, 'Credit Card', 'Completed'),
(43, '2024-12-01 21:40:04', 13, 1, 58.86, 'Credit Card', 'Completed'),
(44, '2024-12-01 21:40:10', 14, 2, 121.33, 'Digital Wallet', 'Completed'),
(45, '2024-12-01 21:40:16', 15, 3, 50.00, 'Digital Wallet', 'Completed'),
(46, '2024-12-01 21:40:23', 16, 4, 228.00, 'Digital Wallet', 'Completed'),
(47, '2024-12-01 21:40:28', 17, 5, 128.65, 'Cash', 'Completed'),
(48, '2024-12-01 21:40:34', 18, 6, 122.18, 'Credit Card', 'Completed'),
(49, '2024-12-01 21:40:41', 19, 7, 68.06, 'Credit Card', 'Completed'),
(50, '2024-12-01 21:40:46', 20, 8, 102.09, 'Digital Wallet', 'Completed'),
(53, '2024-12-12 01:04:46', 1, 13, 51.61, 'Cash', 'pending'),
(54, '2024-12-08 06:53:26', 10, NULL, 78.00, 'Cash', 'pending'),
(55, '2024-12-08 07:26:18', 10, NULL, 34.90, 'Cash', 'pending'),
(56, '2024-12-08 07:27:12', 10, NULL, 53.93, 'Cash', 'pending'),
(57, '2025-05-27 00:28:58', 24, NULL, 87.31, 'Cash', 'Pending'),
(58, '2025-05-30 04:14:47', 1, NULL, 30.88, 'Cash', 'Pending'),
(59, '2025-06-03 00:24:49', 1, NULL, 10.08, 'Cash', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `menu_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `menu_id`, `quantity`, `unit_price`, `total_price`) VALUES
(54, 30, 1, 2, 17.08, 34.16),
(55, 30, 9, 2, 9.98, 19.96),
(56, 31, 9, 1, 9.98, 9.98),
(57, 31, 12, 1, 24.05, 24.05),
(58, 32, 14, 3, 13.50, 40.50),
(59, 32, 12, 1, 24.05, 24.05),
(60, 33, 20, 1, 14.43, 14.43),
(61, 33, 16, 2, 20.80, 41.60),
(62, 34, 9, 2, 9.98, 19.96),
(63, 34, 6, 1, 24.25, 24.25),
(64, 35, 11, 2, 26.00, 52.00),
(65, 35, 12, 1, 24.05, 24.05),
(66, 35, 18, 1, 20.83, 20.83),
(67, 36, 1, 2, 17.08, 34.16),
(68, 36, 15, 1, 15.38, 15.38),
(69, 36, 19, 1, 17.20, 17.20),
(70, 37, 8, 1, 23.58, 23.58),
(71, 37, 13, 3, 18.25, 54.75),
(72, 37, 17, 1, 21.88, 21.88),
(73, 38, 11, 4, 26.00, 104.00),
(74, 38, 12, 3, 24.05, 72.15),
(75, 39, 4, 2, 17.45, 34.90),
(76, 39, 2, 2, 26.75, 53.50),
(77, 39, 3, 3, 22.05, 66.15),
(78, 40, 15, 2, 15.38, 30.76),
(79, 40, 10, 2, 10.08, 20.16),
(80, 40, 5, 1, 32.55, 32.55),
(81, 41, 16, 1, 20.80, 20.80),
(82, 41, 17, 1, 21.88, 21.88),
(83, 41, 18, 2, 20.83, 41.66),
(84, 42, 10, 1, 10.08, 10.08),
(85, 42, 7, 5, 9.53, 47.65),
(86, 43, 4, 2, 17.45, 34.90),
(87, 43, 20, 1, 14.43, 14.43),
(88, 43, 7, 1, 9.53, 9.53),
(89, 44, 6, 2, 24.25, 48.50),
(90, 44, 11, 2, 26.00, 52.00),
(91, 44, 18, 1, 20.83, 20.83),
(92, 45, 14, 1, 13.50, 13.50),
(93, 45, 13, 2, 18.25, 36.50),
(94, 46, 9, 7, 9.98, 69.86),
(95, 46, 10, 3, 10.08, 30.24),
(96, 46, 2, 3, 26.75, 80.25),
(97, 46, 7, 5, 9.53, 47.65),
(98, 47, 3, 2, 22.05, 44.10),
(99, 47, 5, 1, 32.55, 32.55),
(100, 47, 11, 2, 26.00, 52.00),
(101, 48, 1, 2, 17.08, 34.16),
(102, 48, 14, 1, 13.50, 13.50),
(103, 48, 15, 2, 15.38, 30.76),
(104, 48, 17, 2, 21.88, 43.76),
(105, 49, 8, 1, 23.58, 23.58),
(106, 49, 19, 2, 17.20, 34.40),
(107, 49, 10, 1, 10.08, 10.08),
(108, 50, 9, 3, 9.98, 29.94),
(109, 50, 12, 3, 24.05, 72.15),
(112, 53, 1, 2, 17.08, 34.16),
(113, 53, 4, 1, 17.45, 17.45),
(114, 54, 11, 3, 26.00, 78.00),
(115, 55, 4, 2, 17.45, 34.90),
(116, 56, 4, 1, 17.45, 17.45),
(117, 56, 20, 1, 14.43, 14.43),
(118, 56, 3, 1, 22.05, 22.05),
(119, 56, 1, 2, 17.08, 34.16),
(120, 57, 4, 2, 17.45, 34.90),
(121, 57, 3, 1, 22.05, 22.05),
(122, 57, 7, 1, 9.53, 9.53),
(123, 57, 18, 1, 20.83, 20.83),
(124, 58, 10, 1, 10.08, 10.08),
(125, 58, 16, 1, 20.80, 20.80),
(126, 59, 10, 1, 10.08, 10.08);

--
-- Triggers `order_items`
--
DELIMITER $$
CREATE TRIGGER `update_stock_after_order_items` AFTER INSERT ON `order_items` FOR EACH ROW BEGIN
    DECLARE current_stock INT;

    -- Get the current stock for the menu item
    SELECT stock_amount INTO current_stock
    FROM menus
    WHERE menu_id = NEW.menu_id;

    -- If there's enough stock, update it
    IF current_stock >= NEW.quantity THEN
        UPDATE menus
        SET stock_amount = stock_amount - NEW.quantity
        WHERE menu_id = NEW.menu_id;
    ELSE
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Insufficient stock';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `popular_menus`
-- (See below for the actual view)
--
CREATE TABLE `popular_menus` (
`menu_id` int(11)
,`menu_name` varchar(100)
,`order_count` decimal(32,0)
,`avg_rating` decimal(14,4)
,`combined_score` decimal(39,5)
);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comments` varchar(100) DEFAULT NULL,
  `review_date` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `customer_id`, `menu_id`, `rating`, `comments`, `review_date`) VALUES
(2, 2, 6, 4, 'Good, but could use a bit more seasoning.', '2024-12-01 21:48:02'),
(3, 3, 15, 3, 'It was okay, but not my favorite.', '2024-12-01 21:48:53'),
(4, 4, 13, 5, 'Absolutely loved it! Perfect for a quick meal.', '2024-12-01 21:50:05'),
(5, 5, 11, 2, 'Too spicy for me, couldn\'t finish it.', '2024-12-01 22:09:47'),
(6, 6, 1, 4, 'Very fresh and tasty, but portion could be larger.', '2024-12-01 21:52:02'),
(7, 7, 14, 3, 'Decent, but lacked flavor in my opinion.', '2024-12-01 21:52:47'),
(8, 8, 2, 5, 'Perfect texture and taste, really enjoyed it.', '2024-12-01 21:53:43'),
(9, 9, 18, 4, 'Good, but could have been a bit more crispy.', '2024-12-01 21:54:42'),
(11, 11, 17, 1, 'Not great, had to throw it away.', '2024-12-01 21:56:44'),
(12, 12, 7, 4, 'Nice flavor, but a little too oily.', '2024-12-01 21:57:25'),
(13, 13, 8, 5, 'Very flavorful and filling, definitely ordering again!', '2024-12-01 22:08:58'),
(14, 14, 12, 4, 'Tasted good, but needed more seasoning.', '2024-12-01 22:07:44'),
(15, 15, 10, 3, 'It was okay, nothing special.', '2024-12-01 22:00:14'),
(16, 16, 17, 4, 'Tasty, though it could use some more vegetables.', '2024-12-01 22:08:17'),
(17, 17, 5, 5, 'Perfectly cooked and delicious, highly recommend.', '2024-12-01 22:07:01'),
(18, 18, 9, 2, 'Not what I expected, wasn\'t a fan.', '2024-12-01 22:03:31'),
(19, 19, 11, 5, 'Really great dish, definitely a repeat for me!', '2024-12-01 22:04:19'),
(20, 20, 19, 4, 'Good overall, though I prefer the previous one I tried.', '2024-12-01 22:06:04'),
(22, 2, 3, 5, 'Incredible, a great dish all around!', '2024-12-01 22:12:57'),
(23, 3, 6, 4, 'Really enjoyed it, just a little salty.', '2024-12-01 22:13:56'),
(24, 4, 16, 5, 'My favorite on the menu, will order again!', '2024-12-01 22:14:27'),
(25, 5, 13, 4, 'Very spicy but good overall', '2024-12-01 22:14:57'),
(26, 1, 1, 3, '', '2024-12-11 04:23:33');

-- --------------------------------------------------------

--
-- Structure for view `menu_with_avg_rating`
--
DROP TABLE IF EXISTS `menu_with_avg_rating`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `menu_with_avg_rating`  AS SELECT `menus`.`menu_id` AS `menu_id`, `menus`.`menu_name` AS `menu_name`, `menus`.`description` AS `description`, `menus`.`category` AS `category`, `menus`.`price` AS `price`, `menus`.`stock_amount` AS `stock_amount`, ifnull(avg(`reviews`.`rating`),0) AS `avg_rating` FROM (`menus` left join `reviews` on(`menus`.`menu_id` = `reviews`.`menu_id`)) GROUP BY `menus`.`menu_id` ;

-- --------------------------------------------------------

--
-- Structure for view `popular_menus`
--
DROP TABLE IF EXISTS `popular_menus`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `popular_menus`  AS SELECT `m`.`menu_id` AS `menu_id`, `m`.`menu_name` AS `menu_name`, coalesce(`o`.`order_count`,0) AS `order_count`, coalesce(avg(`r`.`rating`),0) AS `avg_rating`, coalesce(`o`.`order_count`,0) * 0.3 + coalesce(avg(`r`.`rating`),0) * 0.7 AS `combined_score` FROM ((`menus` `m` left join (select `oi`.`menu_id` AS `menu_id`,sum(`oi`.`quantity`) AS `order_count` from `order_items` `oi` group by `oi`.`menu_id`) `o` on(`m`.`menu_id` = `o`.`menu_id`)) left join `reviews` `r` on(`m`.`menu_id` = `r`.`menu_id`)) GROUP BY `m`.`menu_id`, `m`.`menu_name` ORDER BY coalesce(`o`.`order_count`,0) * 0.3 + coalesce(avg(`r`.`rating`),0) * 0.7 DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`ingredient_id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`menu_id`);

--
-- Indexes for table `menu_ingredients`
--
ALTER TABLE `menu_ingredients`
  ADD PRIMARY KEY (`menu_ingredient_id`),
  ADD KEY `menu_id` (`menu_id`),
  ADD KEY `ingredient_id` (`ingredient_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `ingredient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `menu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `menu_ingredients`
--
ALTER TABLE `menu_ingredients`
  MODIFY `menu_ingredient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_ingredients`
--
ALTER TABLE `menu_ingredients`
  ADD CONSTRAINT `menu_ingredients_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`menu_id`),
  ADD CONSTRAINT `menu_ingredients_ibfk_2` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`ingredient_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`menu_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`menu_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
