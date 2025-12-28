-- phpMyAdmin SQL Dump
-- Cơ sở dữ liệu mới đã được sửa lỗi
-- Database: btl1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `btl1`
--
CREATE DATABASE IF NOT EXISTS `btl1` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `btl1`;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `cate_id` int(11) NOT NULL AUTO_INCREMENT,
  `cate_name` varchar(255) NOT NULL,
  `cate_img` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`cate_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`cate_id`, `cate_name`, `cate_img`, `created_at`) VALUES
(1, 'Trà sữa mỗi ngày', 'img/category/logo_19.png', NOW()),
(2, 'Kem tươi mỗi ngày', 'img/category/logo_6.png', NOW()),
(3, 'Sản phẩm về trà', 'img/category/logo_18.png', NOW()),
(4, 'Sản phẩm liên quan', 'img/category/logo_16.png', NOW());

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product`
--

CREATE TABLE `product` (
  `item_id` int(11) NOT NULL AUTO_INCREMENT,
  `cate_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_price` int(11) NOT NULL,
  `item_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`item_id`),
  KEY `cate_id` (`cate_id`),
  CONSTRAINT `product_category_fk` FOREIGN KEY (`cate_id`) REFERENCES `category` (`cate_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product`
--

INSERT INTO `product` (`item_id`, `cate_id`, `item_name`, `item_price`, `item_image`, `created_at`) VALUES
(75, 1, 'Trà sữa Matcha trà xanh', 39000, 'img/product/mill_tea_1.jpg', NOW()),
(76, 1, 'Trà sữa Matcha phô mai', 49000, 'img/product/mill_tea_13.jpeg', NOW()),
(77, 1, 'Trà sữa chân châu ô long', 49000, 'img/product/mill_tea_3.jpg', NOW()),
(78, 1, 'Trà sữa chân châu trà xanh', 39000, 'img/product/mill_tea_9.jfif', NOW()),
(79, 1, 'Trà sữa Matcha đường nâu kem cheese', 49000, 'img/product/mill_tea_17.jpg', NOW()),
(80, 1, 'Trà sữa Matcha kem cheese muối biển', 49000, 'img/product/mill_tea_7.jpg', NOW()),
(81, 1, 'Trà sữa Matcha phô mai sữa nóng', 49000, 'img/product/mill_tea_16.jpg', NOW()),
(82, 1, 'Trà sữa Matcha chân châu đường đen', 49000, 'img/product/mill_tea_6.jfif', NOW()),
(83, 1, 'Trà sữa Mimosa', 59000, 'img/product/mill_tea_14.jpg', NOW()),
(84, 1, 'Trà sữa Matcha vị cà phê', 59000, 'img/product/mill_tea_2.jfif', NOW()),
(86, 1, 'Trà sữa Matcha đậu đỏ', 59000, 'img/product/mill_tea_8.jpg', NOW()),
(87, 1, 'Trà sữa Matcha kem thái', 59000, 'img/product/mill_tea_18.png', NOW()),
(88, 2, 'Bánh Biscotti vị trà xanh', 39000, 'img/product/cake_1.jpg', NOW()),
(89, 2, 'Bánh cookie trà xanh', 39000, 'img/product/cake_2.png', NOW()),
(90, 2, 'Bánh Cupcake Trà Xanh', 39000, 'img/product/cake_3.jpg', NOW()),
(91, 2, 'Bánh trà Craker Nhân Trà Xanh', 39000, 'img/product/cake_4.jpg', NOW()),
(92, 2, 'Bánh Matcha', 49000, 'img/product/cake_6.jpg', NOW()),
(93, 2, 'Bánh Oreo vị Bánh cuộn trà xanh', 49000, 'img/product/cake_7.jpg', NOW()),
(94, 2, 'Bánh sốp cuộn vị phô mai', 49000, 'img/product/cake_9.jpg', NOW()),
(95, 2, 'Bánh kem gato matcha trà xanh', 49000, 'img/product/cake_5.jpg', NOW()),
(96, 2, 'Bánh Tipo trà xanh cookies', 49000, 'img/product/cake_10.jpg', NOW()),
(97, 2, 'Bánh rán doremon nhân trà xanh', 49000, 'img/product/cake_8.jpg', NOW()),
(98, 2, 'Bánh trà Craker Nhân Trà Xanh', 49000, 'img/product/cake_11.jpg', NOW()),
(99, 2, 'Bánh dẻo đậu xanh chay', 49000, 'img/product/cake_12.png', NOW()),
(100, 3, 'Bột match', 39000, 'img/product/product_tea_2.jpg', NOW()),
(101, 3, 'Bột Matcha Milk Trà xanh Nhật Bản', 39000, 'img/product/product_tea_3.jpg', NOW()),
(102, 3, 'Mát tra trà Xanh túi lọc Nhật bản hộp 50 gó', 49000, 'img/product/product_tea_5.jpg', NOW()),
(103, 3, 'Trà OOlong Tea+Plus', 29000, 'img/product/product_tea_8.jpg', NOW()),
(104, 3, 'Trà xanh CoZy hộp 50g', 59000, 'img/product/product_tea_10.jpg', NOW()),
(105, 3, 'Trà Xanh Túi Lọc -Tân Cương Xanh', 49000, 'img/product/product_tea_12.jpg', NOW()),
(106, 3, 'Trà xanh không độ vị trà xanh', 29000, 'img/product/product_tea_11.jpg', NOW()),
(107, 3, 'Trà sen', 49000, 'img/product/product_tea_9.jpg', NOW()),
(108, 4, 'Bộ dưỡng da trà xanh Green Tea Special KT', 159000, 'img/product/related_products_1.jpg', NOW()),
(109, 4, 'Bột mặt nạ Thuốc Bắc', 139000, 'img/product/related_products_3.jfif', NOW()),
(110, 4, 'Kem chống nắng Naruko Tea Tree', 159000, 'img/product/related_products_2.jpg', NOW()),
(111, 4, 'Son dưỡng môi Innisfree-Trà xanh', 89000, 'img/product/related_products_4.jpg', NOW()),
(112, 4, 'Trà Xanh -Serum dưỡng trắng da', 139000, 'img/product/related_products_6.jpg', NOW()),
(113, 4, 'Trà xanh- cấp ẩm cho da Innisfree', 159000, 'img/product/related_products_7.jpg', NOW()),
(114, 4, 'Xà bông Chùm Ngây-Trà Xanh', 89000, 'img/product/related_products_8.jpg', NOW()),
(115, 4, 'Sữa rửa mặt Innisfree trà xanh', 89000, 'img/product/related_products_5.jpg', NOW());

-- --------------------------------------------------------
--
-- LƯU Ý: Hệ thống sử dụng Formspree để xử lý đơn hàng
-- Không cần bảng orders, order_items, customer vì đơn hàng được gửi qua email
-- Chỉ cần 2 bảng: category và product cho việc quản lý sản phẩm
--

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
