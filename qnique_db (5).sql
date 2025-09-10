CREATE DATABASE qnique_db;
USE qnique_db;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `branches` (
  `branch_id` int NOT NULL,
  `branch_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `branches`
  ADD PRIMARY KEY (`branch_id`);

ALTER TABLE `branches`
  MODIFY `branch_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

INSERT INTO `branches` (`branch_id`, `branch_name`) VALUES
(1, 'Sathorn'),
(2, 'Silom Complex'),
(3, 'Lat Phrao');


CREATE TABLE `category` (
  `category_id` int NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `category_value` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

ALTER TABLE `category`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;


INSERT INTO `category` (`category_id`, `category_name`, `category_value`) VALUES
(1, 'Lipolytic Solutions', 'lipolyticsolutions'),
(2, 'Skin Whitening and Brightening Agents', 'skinwhitening'),
(3, 'Anti-Aging and Rejuvenating Compounds', 'antiaging'),
(4, 'Vitamins and Antioxidants', 'vitaminsantioxidants'),
(5, 'Botulinum Toxin', 'botulinumtoxin'),
(6, 'Dermal Fillers', 'dermalfillers'),
(7, 'Enzymes and Plant Extracts', 'enzymesplantextracts'),
(8, 'Depigmentation Solutions', 'depigmentation'),
(9, 'Microneedling Serums', 'microneedlingserums');


CREATE TABLE `mainstock` (
  `main_id` int NOT NULL,
  `product_id` int NOT NULL,
  `total_quantity` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


ALTER TABLE `mainstock`
  ADD PRIMARY KEY (`main_id`),
  ADD KEY `product_id` (`product_id`);

ALTER TABLE `mainstock`
  MODIFY `main_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

ALTER TABLE `mainstock`
  ADD CONSTRAINT `mainstock_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

INSERT INTO `mainstock` (`main_id`, `product_id`, `total_quantity`) VALUES
(21, 1, 300),
(22, 2, 98),
(23, 3, 150),
(24, 4, 350),
(25, 5, 600),
(26, 6, 350),
(27, 7, 400),
(28, 8, 480),
(29, 9, 250),
(30, 10, 200),
(31, 11, 300),
(32, 12, 250),
(33, 13, 350),
(34, 14, 400),
(35, 15, 320),
(36, 16, 280),
(37, 17, 150),
(38, 18, 170),
(39, 19, 200),
(40, 20, 220);


CREATE TABLE `products` (
  `product_id` int NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category_id` varchar(100) DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

ALTER TABLE `products`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

INSERT INTO `products` (`product_id`, `product_name`, `category_id`, `unit`, `size`) VALUES
(1, 'Lipolytic Solution A', '1', 'Bottle', '100ml'),
(2, 'Lipolytic Solution B1', '1', 'Bottle', '150ml'),
(3, 'Skin Whitening Cream', '2', 'Tube', '50g'),
(4, 'Skin Brightening Serum', '2', 'Bottle', '30ml'),
(5, 'Anti-Aging Night Cream', '3', 'Jar', '50g'),
(6, 'Rejuvenating Mask', '3', 'Sheet', '1pc'),
(7, 'Vitamin C Serum', '4', 'Bottle', '30ml'),
(8, 'Antioxidant Capsule', '4', 'Box', '60 capsules'),
(9, 'Botulinum Toxin Type A', '5', 'Vial', '100 units'),
(10, 'Botulinum Toxin Type B', '5', 'Vial', '50 units'),
(11, 'Hyaluronic Acid Filler', '6', 'Syringe', '1ml'),
(12, 'Collagen Dermal Filler', '6', 'Syringe', '1.5ml'),
(13, 'Enzyme Peeling Gel', '7', 'Tube', '100g'),
(14, 'Plant Extract Mask', '7', 'Sheet', '1pc'),
(15, 'Depigmentation Cream', '8', 'Jar', '30g'),
(16, 'Depigmentation Serum', '8', 'Bottle', '20ml'),
(17, 'Microneedling Vitamin C', '9', 'Ampoule', '5ml'),
(18, 'Microneedling Hyaluronic Acid', '9', 'Ampoule', '10ml'),
(19, 'Microneedling Peptide Serum', '9', 'Ampoule', '5ml'),
(20, 'Microneedling Brightening Serum', '9', 'Ampoule', '10ml'),
(22, 'Botox D', '5', 'Bottle', '200ml');


CREATE TABLE `stock` (
  `stock_id` int NOT NULL,
  `branch_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `stock`
  ADD PRIMARY KEY (`stock_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `product_id` (`product_id`);

ALTER TABLE `stock`
  MODIFY `stock_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

CREATE TABLE `stockmovements` (
  `movement_id` int NOT NULL,
  `stock_id` int DEFAULT NULL,
  `movement_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `quantity` int DEFAULT NULL,
  `movement_type` enum('pending','complete','cancel') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `stockmovements`
  ADD PRIMARY KEY (`movement_id`),
  ADD KEY `stock_id` (`stock_id`);

ALTER TABLE `stockmovements`
  MODIFY `movement_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

CREATE TABLE `users` (
  `UserID` int NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` enum('Admin','User','Manager') NOT NULL,
  `branch_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `UserID` (`UserID`);

ALTER TABLE `users`
  MODIFY `UserID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

INSERT INTO `users` (`UserID`, `Username`, `Password`, `Role`, `branch_id`) VALUES
(1, 'user1', '$2y$10$tL/InR15U3V5cxifXsSdyeiLObB.CFUuDkKjtgKCTlxS3LwD7Geve', 'User', 1),
(2, 'user2', '$2y$10$NNP8VWtt1F3kELGeQRNPDOl4i5CY6Vx0rGYaPi7tZpgZ7t9dPLqqa', 'User', 2),
(3, 'admin1', '$2y$10$ASd3rTLeqAfmM1/a6FD9we7BLmbbb.j5K0k7YvrYUROTu7fIJJA8a', 'Admin', 3),
(4, 'admin2', '$2y$10$Nti5i5vfRvGhq6stlrXGMO1y.e/8lFjBCr4ej/y2FceUJ.niNeeYK', 'Admin', 2),
(5, 'admin3', '$2y$10$oUT5NIrehsiRInEvqRPlD.HUWtOdqMKxx2H8IQ9SzVNCAkiyAOWwC', 'Admin', 3),
(6, 'user3', '$2y$10$82wo5hyJ8FChn2J1X9V1nuVK97aFVPSY3MKRhjr.QuIJYtLzUlCwS', 'User', 1),
(7, 'manager1', '$2y$10$t/vM/kZAI79GL2hw6red7OARe8F3Ps.NPkUqyphWkXuJUFPAN5qNe', 'Manager', 1);

COMMIT;

