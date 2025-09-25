-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 27, 2023 at 09:10 AM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `online_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pid` int NOT NULL,
  `uid` int NOT NULL,
  `qty` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `pid`, `uid`, `qty`) VALUES
(21, 72, 18, 1),
(20, 71, 18, 1),
(14, 87, 9, 1),
(19, 35, 1, 3),
(18, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `cid` int NOT NULL AUTO_INCREMENT,
  `cname` varchar(20) NOT NULL,
  PRIMARY KEY (`cid`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cid`, `cname`) VALUES
(1, 'Electronics'),
(2, 'Ladies Wears'),
(3, 'Mens Wear'),
(4, 'Kids Wear'),
(5, 'Furnitures'),
(6, 'Home Appliances'),
(7, 'Electronics Gadgets');

-- --------------------------------------------------------

--
-- Table structure for table `order_info`
--

DROP TABLE IF EXISTS `order_info`;
CREATE TABLE IF NOT EXISTS `order_info` (
  `oid` int NOT NULL AUTO_INCREMENT,
  `uid` int NOT NULL,
  `pcount` int NOT NULL,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` int NOT NULL DEFAULT '1',
  `total_amt` int NOT NULL,
  PRIMARY KEY (`oid`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_info`
--

INSERT INTO `order_info` (`oid`, `uid`, `pcount`, `time`, `status`, `total_amt`) VALUES
(1, 1, 1, '2023-12-18 19:33:13', 1, 5500),
(2, 1, 2, '2023-12-18 19:43:22', 0, 55000),
(3, 8, 3, '2023-12-18 21:28:16', 1, 5299),
(4, 9, 1, '2023-12-19 04:07:31', 0, 5500),
(5, 1, 3, '2023-12-26 14:51:28', 2, 36149),
(6, 1, 1, '2023-12-26 14:54:54', 0, 25000),
(7, 1, 1, '2023-12-26 15:12:03', 2, 399),
(8, 8, 1, '2023-12-24 16:00:01', 1, 5700),
(9, 9, 1, '2023-12-23 16:00:01', 1, 6200),
(10, 12, 1, '2023-12-22 16:00:01', 1, 9999),
(11, 15, 1, '2023-12-21 16:00:01', 1, 325),
(12, 8, 1, '2023-12-20 16:00:01', 1, 199),
(13, 9, 1, '2023-12-19 16:00:01', 1, 3750);

-- --------------------------------------------------------

--
-- Table structure for table `order_product`
--

DROP TABLE IF EXISTS `order_product`;
CREATE TABLE IF NOT EXISTS `order_product` (
  `opid` int NOT NULL AUTO_INCREMENT,
  `oid` int NOT NULL,
  `pid` int NOT NULL,
  `qty` int NOT NULL,
  `amt` int NOT NULL,
  PRIMARY KEY (`opid`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_product`
--

INSERT INTO `order_product` (`opid`, `oid`, `pid`, `qty`, `amt`) VALUES
(1, 1, 74, 1, 5500),
(2, 2, 2, 1, 25000),
(3, 2, 3, 1, 30000),
(4, 3, 50, 1, 299),
(5, 3, 73, 1, 3500),
(6, 3, 15, 1, 1500),
(7, 4, 75, 1, 5500),
(8, 5, 33, 1, 35000),
(9, 5, 50, 8, 1200),
(10, 5, 86, 1, 999),
(11, 6, 2, 2, 50000),
(12, 7, 63, 1, 399);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `pid` int NOT NULL AUTO_INCREMENT,
  `pname` varchar(50) NOT NULL,
  `cid` int NOT NULL,
  `price` int NOT NULL,
  `img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `qty` int NOT NULL DEFAULT '100',
  PRIMARY KEY (`pid`)
) ENGINE=MyISAM AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`pid`, `pname`, `cid`, `price`, `img`, `qty`) VALUES
(1, 'Samsung galaxy s7 edge', 1, 5000, 'product07.png', 100),
(2, 'iPhone 5s', 1, 25000, 'http___pluspng.com_img-png_iphone-hd-png-iphone-apple-png-file-550.png', 100),
(3, 'iPad air 2', 1, 30000, 'da4371ffa192a115f922b1c0dff88193.png', 100),
(4, 'iPhone 6s', 1, 32000, 'http___pluspng.com_img-png_iphone-6s-png-iphone-6s-gold-64gb-1000.png', 100),
(5, 'iPad 2', 1, 10000, 'iPad-air.png', 100),
(6, 'samsung Laptop r series', 1, 35000, 'laptop_PNG5939.png', 100),
(7, 'Laptop Pavillion', 1, 50000, 'laptop_PNG5930.png', 100),
(8, 'Sony', 1, 40000, '530201353846AM_635_sony_xperia_z.png', 100),
(9, 'iPhone New', 1, 12000, 'iphone-hd-png-iphone-apple-png-file-550.png', 100),
(10, 'Red Ladies dress', 2, 1000, 'red dress.jpg', 100),
(11, 'Blue Heave dress', 2, 1200, 'images.jpg', 100),
(12, 'Ladies Casual Cloths', 2, 1500, '7475-ladies-casual-dresses-summer-two-colors-pleated.jpg', 100),
(13, 'SpringAutumnDress', 2, 1200, 'Spring-Autumn-Winter-Young-Ladies-Casual-Wool-Dress-Women-s-One-Piece-Dresse-Dating-Clothes-Medium.jpg', 100),
(14, 'Casual Dress', 2, 1400, 'download.jpg', 100),
(15, 'Formal Look', 2, 1500, 'shutterstock_203611819.jpg', 100),
(16, 'Sweter for men', 3, 600, '2012-Winter-Sweater-for-Men-for-better-outlook.jpg', 100),
(17, 'Gents formal', 3, 1000, 'gents-formal-250x250.jpg', 100),
(19, 'Formal Coat', 3, 3000, 'images (1).jpg', 100),
(20, 'Mens Sweeter', 3, 1600, 'Winter-fashion-men-burst-sweater.png', 100),
(21, 'T shirt', 3, 800, 'IN-Mens-Apparel-Voodoo-Tiles-09._V333872612_.jpg', 100),
(22, 'Yellow T shirt ', 4, 1300, '1.0x0.jpg', 100),
(23, 'Girls cloths', 4, 1900, 'GirlsClothing_Widgets.jpg', 100),
(24, 'Blue T shirt', 4, 700, 'images.jpg', 100),
(25, 'Yellow girls dress', 4, 750, 'images (3).jpg', 100),
(27, 'Formal look', 4, 690, 'image28.jpg', 100),
(32, 'Book Shelf', 5, 2500, 'furniture-book-shelf-250x250.jpg', 100),
(33, 'Refrigerator', 6, 35000, 'CT_WM_BTS-BTC-AppliancesHome_20150723.jpg', 100),
(34, 'Emergency Light', 6, 1000, 'emergency light.JPG', 100),
(35, 'Vaccum Cleaner', 6, 6000, 'images (2).jpg', 100),
(36, 'Iron', 6, 1500, 'iron.JPG', 100),
(37, 'LED TV', 6, 20000, 'images (4).jpg', 100),
(38, 'Microwave Oven', 6, 3500, 'images.jpg', 100),
(39, 'Mixer Grinder', 6, 2500, 'singer-mixer-grinder-mg-46-medium_4bfa018096c25dec7ba0af40662856ef.jpg', 100),
(40, 'Formal girls dress', 2, 3000, 'girl-walking.jpg', 100),
(45, 'Samsung Galaxy Note 3', 1, 10000, 'samsung_galaxy_note3_note3neo.JPG', 100),
(46, 'Samsung Galaxy Note 3', 1, 10000, 'samsung_galaxy_note3_note3neo.JPG', 100),
(47, 'Laptop', 4, 650, 'product01.png', 100),
(48, 'Headphones', 1, 250, 'product05.png', 100),
(49, 'Headphones', 1, 250, 'product05.png', 100),
(50, 'boys shirts', 3, 350, 'pm1.JPG', 100),
(51, 'boys shirts', 3, 270, 'pm2.JPG', 100),
(52, 'boys shirts', 3, 453, 'pm3.JPG', 100),
(53, 'boys shirts', 3, 220, 'ms1.JPG', 100),
(54, 'boys shirts', 3, 290, 'ms2.JPG', 100),
(55, 'boys shirts', 3, 259, 'ms3.JPG', 100),
(56, 'boys shirts', 3, 299, 'pm7.JPG', 100),
(57, 'boys shirts', 3, 260, 'i3.JPG', 100),
(58, 'boys shirts', 3, 350, 'pm9.JPG', 100),
(59, 'boys shirts', 3, 855, 'a2.JPG', 100),
(60, 'boys shirts', 3, 150, 'pm11.JPG', 100),
(61, 'boys shirts', 3, 215, 'pm12.JPG', 100),
(62, 'boys shirts', 3, 299, 'pm13.JPG', 100),
(63, 'boys Jeans Pant', 3, 550, 'pt1.JPG', 100),
(64, 'boys Jeans Pant', 3, 460, 'pt2.JPG', 100),
(65, 'boys Jeans Pant', 3, 470, 'pt3.JPG', 100),
(66, 'boys Jeans Pant', 3, 480, 'pt4.JPG', 100),
(67, 'boys Jeans Pant', 3, 360, 'pt5.JPG', 100),
(68, 'boys Jeans Pant', 3, 550, 'pt6.JPG', 100),
(69, 'boys Jeans Pant', 3, 390, 'pt7.JPG', 100),
(70, 'boys Jeans Pant', 3, 399, 'pt8.JPG', 100),
(71, 'Samsung galaxy s7', 1, 5000, 'product07.png', 100),
(72, 'sony Headphones', 7, 3500, 'product02.png', 100),
(73, 'samsung Headphones', 7, 3500, 'product05.png', 100),
(74, 'HP i5 laptop', 1, 5500, 'product01.png', 100),
(75, 'HP i7 laptop 8gb ram', 1, 5500, 'product03.png', 100),
(76, 'sony note 6gb ram', 1, 4500, 'product04.png', 100),
(77, 'MSV laptop 16gb ram NVIDEA Graphics', 1, 5499, 'product06.png', 100),
(78, 'dell laptop 8gb ram intel integerated Graphics', 1, 4579, 'product08.png', 100),
(79, 'camera with 3D pixels', 7, 2569, 'product09.png', 100),
(81, 'Kids blue dress', 4, 300, '1543993724_pg4.jpg', 100),
(82, 'wowflag', 4, 666, '1703664941_red-flag.png', 100),
(83, 'test product', 1, 999, '1702932942_-7Q5-dyngK15ToS65-7c.jpg.medium.jpg', 100),
(84, 'test product 2', 1, 999, '1702935140_-7Q5-ecnvK18ToS65-6m.jpg.medium.jpg', 100),
(88, 'amiya', 3, 888, '1703663746_1557198509901.gif', 100),
(86, 'amiya', 7, 999, '1702957468_1557195578160.gif', 100),
(87, 'amiya', 7, 99999, '1702958896_1557195580767.png', 100),
(80, 'kids blue dress', 4, 300, '1543993724_pg4.jpg', 100);

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

DROP TABLE IF EXISTS `review`;
CREATE TABLE IF NOT EXISTS `review` (
  `rid` int NOT NULL,
  `pid` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `review` text NOT NULL,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `rating` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shopcart`
--

DROP TABLE IF EXISTS `shopcart`;
CREATE TABLE IF NOT EXISTS `shopcart` (
  `sid` int NOT NULL AUTO_INCREMENT,
  `pid` int NOT NULL,
  `uid` int NOT NULL,
  `qty` int NOT NULL,
  PRIMARY KEY (`sid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_info`
--

DROP TABLE IF EXISTS `user_info`;
CREATE TABLE IF NOT EXISTS `user_info` (
  `uid` int NOT NULL AUTO_INCREMENT,
  `username` varchar(20) NOT NULL,
  `password` varchar(100) NOT NULL,
  `salt` varchar(100) NOT NULL,
  `type` int NOT NULL DEFAULT '1',
  `valid` int NOT NULL DEFAULT '1',
  `createtime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(300) NOT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_info`
--

INSERT INTO `user_info` (`uid`, `username`, `password`, `salt`, `type`, `valid`, `createtime`, `first_name`, `last_name`, `phone`, `email`, `address`) VALUES
(1, 'test', '90bec50f578d1b58d08f56e974907d5a', '231696cf538ebbdaed816d3a644a5bfc', 1, 1, '2023-12-18 18:12:29', 'fname', 'lname', '12345678', 'test@mail.com', 'address'),
(3, 'admin', 'bbaa57260473d80202b2a1ad465d9874', '3cff08fe8753b81d030ea8e24a1510d5', 0, 1, '2023-12-18 18:49:42', '', '', '', '', ''),
(6, 'root', '6237bd5833c31a13d54a8fe3e66434ac', 'd93afb67032a7b6621390531b301c5c6', 0, 1, '2023-12-18 20:36:35', 'test', 'testsurname', '12345678', 'abc@mail.com', 'www'),
(8, 'test3', '9ecb985169c195ef9d793259604e1231', '687511c538359ee4e7c76cbb7feb298a', 1, 1, '2023-12-18 20:39:15', 'fname', 'lname', '12345678', 'abc@mail.com', 'hong kong'),
(9, 'test6', 'fb46e5ad36c772522cc77801039c5e40', '1df9b1218640f496904ff2e148d53d73', 1, 1, '2023-12-19 04:04:15', 'fname', 'lname', '12345678', 'abc@mail.com', ''),
(15, 'test5', '59c396d8f72e522ef7ef0a4dca17cc8f', 'de43daca246a195214be30014e7f9e03', 1, 1, '2023-12-26 17:06:30', '', '', '', '', ''),
(12, 'test9', '01072d446406196ab05fa7c42def9bb1', '0484117b12f085eca215812fa8abc265', 1, 1, '2023-12-26 16:59:43', '', '', '', '', ''),
(14, 'test7', '504664b8cb16bac14aebf8353cc4af92', 'c773b374b8e6be0b28c790c2fbd0f8db', 1, 1, '2023-12-26 17:01:54', '', '', '', '', ''),
(19, 'admin2', 'c34d9fd17f7d6b2ce037d0b4a5572132', '75db83bc6da01d9462959e3f3d5b1ab7', 0, 1, '2023-12-26 17:18:03', '', '', '', '', ''),
(18, 'test2', '49909c612e891f75e49d19da453cb2c9', '950ce7d9843e5a13d42a9e8cddf4d354', 1, 1, '2023-12-26 17:17:53', '', '', '', '', '');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
