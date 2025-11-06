-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 11:55 AM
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
-- Database: `db_pawsandplay`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(30) NOT NULL,
  `admin_email` varchar(30) NOT NULL,
  `admin_password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'sanjana', 'sanjanasanju12300@gmail.com', '123qwe!@#QWE');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` int(30) NOT NULL,
  `booking_date` varchar(30) NOT NULL,
  `booking_amount` int(30) NOT NULL,
  `booking_status` int(11) NOT NULL DEFAULT 0,
  `user_id` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `booking_date`, `booking_amount`, `booking_status`, `user_id`) VALUES
(7, '2025-10-31', 11700, 1, 4),
(8, '2025-10-31', 11700, 1, 4),
(9, '2025-10-31', 11700, 2, 4),
(10, '2025-10-31', 0, 0, 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bookservicebody`
--

CREATE TABLE `tbl_bookservicebody` (
  `bookservicebody_id` int(30) NOT NULL,
  `service_id` int(30) NOT NULL,
  `bookservicehead_id` int(30) NOT NULL,
  `bookservicebody_status` int(11) NOT NULL,
  `caretaker_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_bookservicebody`
--

INSERT INTO `tbl_bookservicebody` (`bookservicebody_id`, `service_id`, `bookservicehead_id`, `bookservicebody_status`, `caretaker_id`) VALUES
(9, 19, 13, 4, 7),
(10, 19, 14, 4, 7),
(11, 19, 15, 4, 7),
(12, 19, 16, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bookservicehead`
--

CREATE TABLE `tbl_bookservicehead` (
  `bookservicehead_id` int(11) NOT NULL,
  `bookservicehead_amount` int(60) NOT NULL,
  `bookservicehead_status` int(11) NOT NULL DEFAULT 0,
  `bookservicehead_date` varchar(60) NOT NULL,
  `user_id` int(30) NOT NULL,
  `bookservicehead_fordate` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_bookservicehead`
--

INSERT INTO `tbl_bookservicehead` (`bookservicehead_id`, `bookservicehead_amount`, `bookservicehead_status`, `bookservicehead_date`, `user_id`, `bookservicehead_fordate`) VALUES
(13, 1500, 1, '2025-10-31', 4, ''),
(14, 1500, 1, '2025-10-31', 4, ''),
(15, 1500, 2, '2025-10-31', 4, ''),
(16, 0, 0, '2025-10-31', 4, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `brand_id` int(30) NOT NULL,
  `brand_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`brand_id`, `brand_name`) VALUES
(14, 'PetElite Accessories'),
(15, 'Pawpal Store'),
(16, 'HappyTail Hub'),
(17, 'Whisker Luxe');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_caretaker`
--

CREATE TABLE `tbl_caretaker` (
  `caretaker_id` int(30) NOT NULL,
  `caretaker_name` varchar(30) NOT NULL,
  `caretaker_email` varchar(30) NOT NULL,
  `caretaker_password` varchar(30) NOT NULL,
  `caretaker_address` varchar(30) NOT NULL,
  `caretaker_proof` varchar(30) NOT NULL,
  `caretaker_status` int(11) NOT NULL DEFAULT 0,
  `place_id` int(30) NOT NULL,
  `caretaker_experience` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_caretaker`
--

INSERT INTO `tbl_caretaker` (`caretaker_id`, `caretaker_name`, `caretaker_email`, `caretaker_password`, `caretaker_address`, `caretaker_proof`, `caretaker_status`, `place_id`, `caretaker_experience`) VALUES
(7, 'Riya Sam', 'riyasam03@gamil.com', 'Riya123@', 'Thayil(H),pulikkal', 'Screenshot (25).png', 1, 19, '0'),
(8, 'Abi Joy', 'abijoy611@gmail.com', '123qwe!@#QWE', 'Car', 'basketball.jpeg', 1, 17, '0');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` int(30) NOT NULL,
  `cart_quantity` int(11) NOT NULL DEFAULT 1,
  `booking_id` int(30) NOT NULL,
  `product_id` int(30) NOT NULL,
  `cart_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `cart_quantity`, `booking_id`, `product_id`, `cart_status`) VALUES
(7, 1, 7, 24, 1),
(8, 1, 7, 25, 1),
(9, 1, 8, 24, 1),
(10, 1, 8, 25, 1),
(12, 13, 9, 25, 1),
(13, 1, 10, 25, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(7, 'Pet Beds'),
(8, 'Food Bowls'),
(9, 'Toys'),
(10, 'Shampoo'),
(11, 'Collars & Leashes');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(30) NOT NULL,
  `complaint_title` varchar(30) NOT NULL,
  `complaint_content` varchar(100) NOT NULL,
  `complaint_status` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) NOT NULL,
  `complaint_reply` varchar(60) NOT NULL,
  `reply_id` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_status`, `user_id`, `complaint_reply`, `reply_id`) VALUES
(4, 'poor quality', 'low quality', 1, 2, 'Sorry for the inconvinience, we will make much better change', 0),
(6, 'poor maintanance', 'improper training', 1, 2, 'ok your complaint has been considered', 0),
(9, 'Pet food Expired', 'We recieved pet food that has already expired', 1, 2, 'We will consider next time, please mind to return the parcel', 0),
(10, 'Djkhkjhslkjf', 'sfhdjgop', 0, 4, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(12, 'Kollam'),
(13, 'Eranakulam'),
(14, 'Malappuram'),
(15, 'Kottayam'),
(16, 'Kozhikode');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery`
--

CREATE TABLE `tbl_gallery` (
  `gallery_id` int(30) NOT NULL,
  `gallery_file` varchar(30) NOT NULL,
  `product_id` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_gallery`
--

INSERT INTO `tbl_gallery` (`gallery_id`, `gallery_file`, `product_id`) VALUES
(1, 'Screenshot 2025-06-04 220553.p', 0),
(2, 'Screenshot (25).png', 0),
(3, 'Screenshot (20).png', 0),
(4, 'Screenshot (21).png', 0),
(5, 'Screenshot 2025-06-04 220553.p', 0),
(6, 'Screenshot (20).png', 0),
(7, 'Screenshot (20).png', 16),
(8, 'Screenshot (21).png', 16),
(9, 'Screenshot (20).png', 25);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(30) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(6, 'Kondotty', 4),
(7, 'Vadakara', 5),
(8, 'adoor', 2),
(10, 'Kaloor', 7),
(11, 'Adoor', 10),
(12, 'Perinthalmanna', 4),
(13, 'Thondayad', 5),
(14, 'Aluva', 7),
(15, 'Chadayamangalam', 12),
(16, 'Kottarakkara', 12),
(17, 'Aluva', 13),
(18, 'Muvattupuzha', 13),
(19, 'Kondotty', 14),
(20, 'Kottakkal', 14),
(22, 'Changanacherry', 15),
(23, 'Vadakara', 16),
(24, 'Pala', 15),
(25, 'Koylandi', 16);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `product_id` int(30) NOT NULL,
  `product_name` varchar(30) NOT NULL,
  `product_details` varchar(60) NOT NULL,
  `product_photo` varchar(500) NOT NULL,
  `product_price` int(30) NOT NULL,
  `vendor_id` int(30) NOT NULL,
  `subcategory_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `product_name`, `product_details`, `product_photo`, `product_price`, `vendor_id`, `subcategory_id`) VALUES
(15, 'Shampoo and conditioner', 'formulate specifically for a pets skin and coat', 'Screenshot 2025-06-04 220553.png', 500, 0, 0),
(16, 'Grooming wipes', 'convenient for quick cleanups,especially for paws,ears,face', 'Screenshot (22).png', 100, 0, 0),
(17, 'Brushes', 'Tool for de_shedding and untangling', 'Screenshot (20).png', 4646, 0, 0),
(18, 'DDAD', 'ASDAS', 'Screenshot (20).png', 234325, 0, 0),
(19, 'Comb', 'bgfuyt', 'Screenshot (22).png', 500, 0, 0),
(20, 'DRT', 'its is a chicken', 'Screenshot (20).png', 7867867, 0, 0),
(23, 'Wipe', 'iuter89t', 'Screenshot 2025-09-21 194135.png', 1200, 0, 5),
(24, 'Bowls', 'ytfsdyfeygdeg', 'Screenshot (20).png', 500, 5, 7),
(25, 'Beds pet', 'djfhgshf', 'Screenshot (26).png', 900, 5, 9),
(26, 'Blue plastic pet food bowl', 'hjkehnfk[pwe;ey80fjkkjfjkhf', 'Screenshot 2025-09-21 194135.png', 2500, 6, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_review`
--

CREATE TABLE `tbl_review` (
  `review_id` int(30) NOT NULL,
  `review_count` int(30) NOT NULL,
  `review_comment` varchar(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `product_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `review_datetime` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_review`
--

INSERT INTO `tbl_review` (`review_id`, `review_count`, `review_comment`, `user_id`, `product_id`, `service_id`, `review_datetime`) VALUES
(1, 3, 'Hello', 4, 24, 0, '2025-10-31 12:26:38'),
(2, 5, 'hello', 4, 25, 0, '2025-10-31 12:28:14');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_service`
--

CREATE TABLE `tbl_service` (
  `service_id` int(30) NOT NULL,
  `service_name` varchar(30) NOT NULL,
  `service_details` varchar(30) NOT NULL,
  `service_price` int(30) NOT NULL,
  `service_photo` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_service`
--

INSERT INTO `tbl_service` (`service_id`, `service_name`, `service_details`, `service_price`, `service_photo`) VALUES
(19, 'Grooming', 'Includes Wash,Shampoo,Blow dry', 1500, 'Screenshot (20).png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock`
--

CREATE TABLE `tbl_stock` (
  `stock_id` int(30) NOT NULL,
  `stock_quantity` varchar(30) NOT NULL,
  `stock_date` varchar(40) NOT NULL,
  `product_id` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_stock`
--

INSERT INTO `tbl_stock` (`stock_id`, `stock_quantity`, `stock_date`, `product_id`) VALUES
(1, '100', '0', 0),
(2, '200kg', '20250808', 0),
(3, '300kg', '20250808', 0),
(4, '23', '20250919', 16),
(5, '35', '2025-09-19', 16),
(6, '34', '2025-09-19', 21),
(7, '50', '2025-09-19', 22),
(8, '65', '2025-10-11', 23),
(9, '65', '2025-10-11', 24),
(10, '32', '2025-10-11', 25),
(11, '78', '2025-10-31', 25);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_name` varchar(30) NOT NULL,
  `subcategory_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_name`, `subcategory_id`, `category_id`) VALUES
('Audi', 1, 0),
('Bulldog', 2, 0),
('Persian cat', 3, 0),
('Steel', 4, 0),
('Wireless', 5, 11),
('Plastic food bowls', 6, 8),
('Ceramic bowls', 7, 8),
('Anti skid bowls', 8, 8),
('Standard cushion beds', 9, 7),
('Sofa style beds', 10, 7),
('Cooling beds', 11, 7),
('Anti dandruff  shampoo', 12, 10),
('Anti tick and flea shampoo', 13, 10),
('Chew toys', 14, 9),
('Teething toys', 15, 9);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(30) NOT NULL,
  `user_name` varchar(30) NOT NULL,
  `user_email` varchar(30) NOT NULL,
  `user_address` varchar(30) NOT NULL,
  `user_gender` varchar(30) NOT NULL,
  `user_dob` int(30) NOT NULL,
  `user_photo` varchar(500) NOT NULL,
  `user_password` varchar(30) NOT NULL,
  `place_id` int(30) NOT NULL,
  `user_contact` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_address`, `user_gender`, `user_dob`, `user_photo`, `user_password`, `place_id`, `user_contact`) VALUES
(4, 'Niya', 'niyasunny@gmail.com', 'Mangalathunada (H) Arackappady', 'female', 2004, 'Screenshot (21).png', '123qwe!@#QWE', 18, '9074539610'),
(5, 'Insha', 'inshaa123@gmail.com', 'hello', 'female', 2007, 'ananthu.jpg', '123qwe!@#QWE', 18, '9878787878');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vendor`
--

CREATE TABLE `tbl_vendor` (
  `vendor_id` int(60) NOT NULL,
  `vendor_name` varchar(60) NOT NULL,
  `vendor_email` varchar(60) NOT NULL,
  `vendor_password` varchar(60) NOT NULL,
  `vendor_address` varchar(60) NOT NULL,
  `vendor_photo` varchar(500) NOT NULL,
  `vendor_proof` varchar(60) NOT NULL,
  `vendor_status` int(11) NOT NULL DEFAULT 0,
  `place_id` int(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vendor`
--

INSERT INTO `tbl_vendor` (`vendor_id`, `vendor_name`, `vendor_email`, `vendor_password`, `vendor_address`, `vendor_photo`, `vendor_proof`, `vendor_status`, `place_id`) VALUES
(5, 'Roy Mathew J', 'roymathew01@gmail.com', '123qwe!@#QWE', 'Heavenvilla(H),Ranni', 'Screenshot (20).png', 'Screenshot (22).png', 1, 16),
(6, 'Alenjoy G', 'alenjoy12@gmail.com', '123qwe!@#QWE', 'asdfgdfg', 'badminton.jpeg', 'badminton.jpeg', 1, 18);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_bookservicebody`
--
ALTER TABLE `tbl_bookservicebody`
  ADD PRIMARY KEY (`bookservicebody_id`);

--
-- Indexes for table `tbl_bookservicehead`
--
ALTER TABLE `tbl_bookservicehead`
  ADD PRIMARY KEY (`bookservicehead_id`);

--
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `tbl_caretaker`
--
ALTER TABLE `tbl_caretaker`
  ADD PRIMARY KEY (`caretaker_id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  ADD PRIMARY KEY (`gallery_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tbl_review`
--
ALTER TABLE `tbl_review`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `tbl_service`
--
ALTER TABLE `tbl_service`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  ADD PRIMARY KEY (`vendor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_bookservicebody`
--
ALTER TABLE `tbl_bookservicebody`
  MODIFY `bookservicebody_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_bookservicehead`
--
ALTER TABLE `tbl_bookservicehead`
  MODIFY `bookservicehead_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `brand_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_caretaker`
--
ALTER TABLE `tbl_caretaker`
  MODIFY `caretaker_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  MODIFY `gallery_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `product_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_review`
--
ALTER TABLE `tbl_review`
  MODIFY `review_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_service`
--
ALTER TABLE `tbl_service`
  MODIFY `service_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  MODIFY `stock_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  MODIFY `vendor_id` int(60) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
