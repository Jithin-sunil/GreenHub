-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 02, 2025 at 12:36 PM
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
-- Database: `db_greenhub`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `admin_email` varchar(50) NOT NULL,
  `admin_password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'SHINE SHIBU', 'shineshibu75@gmail.com', 'SHIINE_123_shibu'),
(2, 'GAYOS M AJI', 'gayos25@gmail.com', 'GAYOS_123_bca');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` int(11) NOT NULL,
  `booking_amount` varchar(10) NOT NULL,
  `booking_todate` varchar(50) NOT NULL,
  `booking_date` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `charger_id` int(11) NOT NULL,
  `booking_status` int(11) NOT NULL DEFAULT 0,
  `slot_id` int(11) NOT NULL,
  `booking_unit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `booking_amount`, `booking_todate`, `booking_date`, `user_id`, `charger_id`, `booking_status`, `slot_id`, `booking_unit`) VALUES
(1, '1800', '2025-07-23', 20250715, 1, 1, 2, 1, 12),
(2, '', '2025-07-24', 20250715, 2, 1, 0, 1, 0),
(3, '', '2025-07-24', 20250715, 2, 2, 0, 4, 0),
(4, '', '2025-07-17', 20250715, 2, 1, 0, 1, 0),
(5, '', '2025-07-16', 20250715, 2, 2, 0, 4, 0),
(6, '4800', '2025-07-25', 20250715, 2, 2, 1, 2, 24),
(7, '', '2025-07-31', 20250716, 1, 1, 0, 1, 0),
(8, '4000', '2025-07-22', 20250716, 1, 2, 2, 2, 20),
(9, '', '2025-07-11', 20250725, 1, 1, 0, 1, 0),
(10, '', '2025-08-19', 20250802, 1, 1, 0, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`brand_id`, `brand_name`) VALUES
(11, 'cars'),
(13, 'fruits'),
(15, 'phones');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(7, 'cars'),
(8, 'bikes');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_charger`
--

CREATE TABLE `tbl_charger` (
  `charger_id` int(11) NOT NULL,
  `chargertype_id` int(11) NOT NULL,
  `charger_amount` int(11) NOT NULL,
  `evstation_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_charger`
--

INSERT INTO `tbl_charger` (`charger_id`, `chargertype_id`, `charger_amount`, `evstation_id`) VALUES
(1, 1, 150, 1),
(2, 2, 200, 1),
(3, 1, 500, 2),
(4, 1, 500, 3),
(5, 2, 250, 3),
(6, 2, 300, 2),
(7, 1, 100, 5),
(8, 2, 50, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_chargertype`
--

CREATE TABLE `tbl_chargertype` (
  `chargertype_id` int(11) NOT NULL,
  `charger_type` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_chargertype`
--

INSERT INTO `tbl_chargertype` (`chargertype_id`, `charger_type`) VALUES
(1, 'Fast charger'),
(2, 'Slow charger');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(500) NOT NULL,
  `complaint_content` text NOT NULL,
  `complaint_date` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `complaint_reply` varchar(10000) NOT NULL,
  `complaint_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_date`, `user_id`, `complaint_reply`, `complaint_status`) VALUES
(1, 'server down', 'almost every day server is down', '2025-07-15', 1, 'sorry for trouble', 1),
(2, 'not proper working', 'issues on working', '2025-07-15', 2, 'sorry we fix it as soon as possible', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(2, 'Ernakulam'),
(3, 'Idukki'),
(4, 'Kollam'),
(5, 'kottayam'),
(6, 'kannur'),
(7, 'iduki'),
(8, 'idukkki');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_evstation`
--

CREATE TABLE `tbl_evstation` (
  `evstation_id` int(11) NOT NULL,
  `evstation_name` varchar(50) NOT NULL,
  `evstation_email` varchar(50) NOT NULL,
  `evstation_contact` varchar(15) NOT NULL,
  `evstation_description` varchar(50) NOT NULL,
  `evstation_photo` varchar(250) NOT NULL,
  `place_id` int(11) NOT NULL,
  `evstation_password` varchar(20) NOT NULL,
  `evstation_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_evstation`
--

INSERT INTO `tbl_evstation` (`evstation_id`, `evstation_name`, `evstation_email`, `evstation_contact`, `evstation_description`, `evstation_photo`, `place_id`, `evstation_password`, `evstation_status`) VALUES
(1, 'AS CHARGING EV', 'aschargingEV25@gmail.com', '9876543213', '80% offerS', 'download (4).jpeg', 1, 'AS_123_best', 2),
(2, 'GSA CHARGING ', 'gsa45@gamil.com', '8560956869', 'best chargeing ever', 'download (1).jpeg', 2, 'GSA_123_charging', 1),
(3, 'SSCHARGING', 'sscharging@gmail.com', '9656684311', '40%offer', 'download.jpeg', 3, 'SS_123_charging', 1),
(5, 'CHARGEEV', 'gsa55@gamil.com', '8965784321', '45%offer', 'download.jpeg', 4, 'CHARGE_123_ev', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(10000) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `user_id`) VALUES
(1, 'good working', 1),
(2, 'amazing website', 2),
(3, 'ok good', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `place_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `district_id`, `place_name`) VALUES
(1, 2, 'MUVATTUPUZHA'),
(2, 3, 'Adimali'),
(3, 4, 'Kollam Beach'),
(4, 2, 'kothamagalam'),
(5, 3, 'Munnar place'),
(9, 4, 'Kollam Beach'),
(10, 2, 'kalllorkad'),
(11, 2, 'anicad'),
(12, 3, 'highrange'),
(13, 4, 'thenmala'),
(14, 5, 'vayala'),
(15, 2, 'vayala');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_content` varchar(100) NOT NULL,
  `rating_datetime` varchar(50) NOT NULL,
  `rating_data` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `evstation_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_content`, `rating_datetime`, `rating_data`, `user_id`, `evstation_id`) VALUES
(1, 'Hello', '2025-08-02 11:42:25', 3, 1, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_slot`
--

CREATE TABLE `tbl_slot` (
  `slot_id` int(11) NOT NULL,
  `slot_fromtime` varchar(100) NOT NULL,
  `slot_totime` varchar(100) NOT NULL,
  `chargertype_id` int(11) NOT NULL,
  `evstation_id` int(11) NOT NULL,
  `slot_count` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_slot`
--

INSERT INTO `tbl_slot` (`slot_id`, `slot_fromtime`, `slot_totime`, `chargertype_id`, `evstation_id`, `slot_count`) VALUES
(1, '05:35', '19:30', 1, 5, ''),
(2, '06:40', '17:36', 2, 2, ''),
(3, '07:37', '20:37', 1, 1, ''),
(4, '05:39', '21:39', 2, 3, ''),
(5, '15:07', '16:07', 1, 1, ''),
(6, '18:13', '06:13', 1, 1, ''),
(7, '16:13', '20:17', 1, 1, '50');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcat`
--

CREATE TABLE `tbl_subcat` (
  `subcategory_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcat`
--

INSERT INTO `tbl_subcat` (`subcategory_id`, `category_id`, `subcategory_name`) VALUES
(4, 0, 'vegetable'),
(8, 7, 'Bolero'),
(10, 6, 'vegetables'),
(11, 0, 'vegetables'),
(13, 8, 'Unicorn');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `user_email` varchar(50) NOT NULL,
  `user_contact` varchar(15) NOT NULL,
  `user_password` varchar(50) NOT NULL,
  `place_id` int(11) NOT NULL,
  `user_address` varchar(100) NOT NULL,
  `user_photo` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_password`, `place_id`, `user_address`, `user_photo`) VALUES
(1, 'FEBIN MANI', 'febin24@gmail.com', '6790807560', 'FEBIN_123_mani', 1, 'ernakullam,muvattupuzha,', 'download (5).jpeg'),
(2, 'NIRMAL BOBY', 'nirmal25@gmail.com', '9080705670', 'NIRMAL_123_boby', 2, 'koothatukullam,muvatupuzha', 'download (6).jpeg'),
(3, 'Alen aa', 'alen43f@gmail.com', '7890564345', '123-Alen-@234', 1, 'muvattupuzha\r\nernakulam', 'Screenshot 2025-07-22 140718.png'),
(4, 'Albin aa', 'alen43f@gmail.com', '7890564349', 'Elbin_@234', 3, 'muvattupuzha\r\nernakulam', 'Screenshot 2025-07-22 140718.png'),
(5, 'Elbin', 'elbin24@gmail.com', '7890564340', 'Elbin_12@34', 10, 'muvattupuzha\r\nernakulam', 'Screenshot 2025-07-03 150527.png'),
(6, 'Aleena Raju', 'aleena@gmail.com', '8590882217', '!@#123Aleena', 10, 'chenakottil (H)', 'Screenshot 2025-07-03 150527.png'),
(7, 'Nirmal', 'nirmal@gamil.com', '7569985678', 'nirmal@123_BOBY', 1, 'muvattupuzha\r\nernakulam', 'Screenshot 2025-07-03 150527.png');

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
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_charger`
--
ALTER TABLE `tbl_charger`
  ADD PRIMARY KEY (`charger_id`);

--
-- Indexes for table `tbl_chargertype`
--
ALTER TABLE `tbl_chargertype`
  ADD PRIMARY KEY (`chargertype_id`);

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
-- Indexes for table `tbl_evstation`
--
ALTER TABLE `tbl_evstation`
  ADD PRIMARY KEY (`evstation_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_slot`
--
ALTER TABLE `tbl_slot`
  ADD PRIMARY KEY (`slot_id`);

--
-- Indexes for table `tbl_subcat`
--
ALTER TABLE `tbl_subcat`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_charger`
--
ALTER TABLE `tbl_charger`
  MODIFY `charger_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_chargertype`
--
ALTER TABLE `tbl_chargertype`
  MODIFY `chargertype_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_evstation`
--
ALTER TABLE `tbl_evstation`
  MODIFY `evstation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_slot`
--
ALTER TABLE `tbl_slot`
  MODIFY `slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_subcat`
--
ALTER TABLE `tbl_subcat`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
