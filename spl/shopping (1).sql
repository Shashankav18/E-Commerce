-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2024 at 05:37 PM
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
-- Database: `shopping`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE `adminlogin` (
  `id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminlogin`
--

INSERT INTO `adminlogin` (`id`, `email`, `password`) VALUES
(1, 'shashank@gmail.com', '123'),
(2, 'manvith@gmail.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `email`, `password`) VALUES
(1, 'shashankav@gamil.com', '123'),
(2, 'shashankav@gamil.com', '123'),
(3, 'manvith@gmail.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`) VALUES
(1, 'manvith@gmail.com'),
(2, 'shashankav@gamil.com');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `product` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` varchar(20) DEFAULT NULL,
  `details` varchar(400) DEFAULT NULL,
  `totalprice` varchar(20) NOT NULL,
  `admin_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `brand`, `product`, `quantity`, `price`, `details`, `totalprice`, `admin_id`) VALUES
(1, 'Samsung', 'Samsung s24 ultra', 100, '1000', 'Behold the Samsung Galaxy S24 Ultra (BLACK,512gb)(16gb RAM) snapdragon 8 gen 3 smartphone, an exceptional amalgamation of incredible technology and superior sophistication. Whether you\'re typing up a storm or jotting something down, Note Assist makes a long story short. New AI-powered editing options let you get the photo you want, like relocating objects and intelligently filling in the space the', '100000', 1),
(2, 'Asus', 'ASUS ROG Strix Scar 17 SE', 50, '1500', 'ASUS ROG Strix Scar 17 SE (2022) with 90Whr Battery Intel Core i9 12th Gen 12950HX - (32 GB/4 TB SSD/Windows 11 Home/16 GB Graphics/NVIDIA GeForce RTX 3080 Ti/240 Hz) G733CX-LL012WS Gaming Laptop (17.3 inch, Off Black Stealth, 3.00 Kg, With MS Office).1x Thunderbolt 4 support DisplayPort, 1x USB 3.2 Gen 2 Type-C support DisplayPort / power delivery / G-SYNC, 2x USB 3.2 Gen 1 Type-A.Laptop, Manual,', '75000', 2),
(3, 'Vivo', 'Vivo x100', 200, '790', 'The Vivo X100 Smartphone (Black 256gb)(12gb RAM) mediatech dimensity 9300 is a testament to Vivo\'s commitment to excellence, combining cutting-edge technology with stunning design. It\'s not just a phone; it\'s a canvas for your creativity, a portal to incredible visuals, and a companion built to withstand the challenges of life. Elevate your mobile experience with the Vivo X100 – where innovation m', '158000', 1),
(4, 'Sony', 'Sony WH-XB910N', 150, '120', 'Dive deep into music and do whatever you want to concentrate on with a Sony Bluetooth Headset. This headphone comes with an in-built microphone and Bluetooth connectivity option so that you can enjoy smooth conversations and music flow every day. Moreover, it features Extra Bass technology and a Noise Cancellation feature to provide you with an uninterrupted audio experience.', '18000', 1),
(5, 'Apple', 'Macbook Air Apple M2', 50, '1300', 'Apple 2023 Macbook Air Apple M2 - (8 GB/256 GB SSD/macOS Ventura) MQKP3HN/A (15.3 Inch, Space Grey, 1.51 Kg) Built-in Apps: App Store, Books, Calendar, Contacts, FaceTime, Find My, Freeform, GarageBand, Home, iMovie, Keynote, Mail, Maps, Messages, Music, Notes, Numbers, Pages, Photo Booth, Photos, Podcasts, Preview, QuickTime Player, Reminders, Safari, Shortcuts, Siri, Stocks, Time Machine, TV, Vo', '65000', 2),
(6, 'Samsung', 'Samsung watch6', 100, '300', 'The Samsung Watch 6 Classic smartwatch can elevate your lifestyle with easy access and a classy look. It comes with a large screen with a thin bezel to provide more screen space so you can view the display with more immersion. The quick charging feature of this smartwatch can charge up to 45% in about 30 minutes and a full charge can last up to 40 hours. You can experience a quick processing time ', '30000', 2);

-- --------------------------------------------------------

--
-- Table structure for table `shopnow`
--

CREATE TABLE `shopnow` (
  `id` int(11) NOT NULL,
  `product` varchar(50) DEFAULT NULL,
  `quantity` int(20) DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` bigint(10) DEFAULT NULL,
  `payment` varchar(20) NOT NULL,
  `address` varchar(300) DEFAULT NULL,
  `totalprice` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shopnow`
--

INSERT INTO `shopnow` (`id`, `product`, `quantity`, `name`, `email`, `phone`, `payment`, `address`, `totalprice`) VALUES
(4, 'Samsung s24 ultra', 1, 'shashank', 'shashankav@gamil.com', 9148207211, 'COD', 'srinivas institute of technology', '1090');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`id`, `name`, `email`, `password`) VALUES
(1, 'shashank', 'shashankav@gamil.com', '123'),
(2, 'Manvith', 'manvith@gmail.com', '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminlogin`
--
ALTER TABLE `adminlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product` (`product`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `shopnow`
--
ALTER TABLE `shopnow`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `product` (`product`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminlogin`
--
ALTER TABLE `adminlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shopnow`
--
ALTER TABLE `shopnow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `login`
--
ALTER TABLE `login`
  ADD CONSTRAINT `login_ibfk_1` FOREIGN KEY (`email`) REFERENCES `signup` (`email`);

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `adminlogin` (`id`);

--
-- Constraints for table `shopnow`
--
ALTER TABLE `shopnow`
  ADD CONSTRAINT `shopnow_ibfk_1` FOREIGN KEY (`email`) REFERENCES `signup` (`email`),
  ADD CONSTRAINT `shopnow_ibfk_2` FOREIGN KEY (`product`) REFERENCES `product` (`product`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
