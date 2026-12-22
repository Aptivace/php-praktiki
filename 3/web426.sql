CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Азалия'),
(2, 'cacacdc');
CREATE TABLE `products` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `category_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `products` (`id`, `name`, `price`, `text`, `category_id`) VALUES
(13, 'фывфыв', '123.00', '123', 1),
(14, 'asdasd', '123.00', 'йцу', 2),
(15, 'rjn', '345.00', 'qweqwe qwet', 2),
(16, '345', '234.00', '234', 2),
(17, 'мандарин', '3.00', 'вкун', 1);
CREATE TABLE `images` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `url` varchar(255) NOT NULL,
  `product_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `images` (`id`, `url`, `product_id`) VALUES
(18, 'upload/6ab4c2899c064.png', 13),
(19, 'upload/6ab4c2899c9da.png', 13),
(20, 'upload/6ab4c2899d388.png', 13),
(21, 'upload/6abb698108e76.jpg', 14),
(22, 'upload/6abb6aeb5604f.jpg', 15),
(23, 'upload/6abb6afa82487.jpg', 16),
(24, 'upload/6abb715b46527.jpg', 17);
