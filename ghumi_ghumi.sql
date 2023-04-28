-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 28, 2023 at 11:22 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ghumi ghumi`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `start_date` text NOT NULL,
  `end_date` text NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `first_name` text NOT NULL,
  `last_name` text NOT NULL,
  `pin_code` int(11) NOT NULL,
  `mail_address` text NOT NULL,
  `feedback` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `first_name`, `last_name`, `pin_code`, `mail_address`, `feedback`) VALUES
(1, 'keval', 'bhanushali', 396, 'keval@gmail.com', 'Lorem ipsum dolor sit');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `full_name` text NOT NULL,
  `user_name` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `id` int(11) NOT NULL,
  `company` text DEFAULT NULL,
  `name` text DEFAULT NULL,
  `model` text DEFAULT NULL,
  `wheeler` text DEFAULT NULL,
  `ac_type` text DEFAULT NULL,
  `seater` int(11) DEFAULT NULL,
  `gear_type` text DEFAULT NULL,
  `luggage_capacity` int(11) DEFAULT NULL,
  `avail_from` text DEFAULT NULL,
  `avail_to` text DEFAULT NULL,
  `with_ac` text DEFAULT NULL,
  `without_ac` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `booked` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle`
--

INSERT INTO `vehicle` (`id`, `company`, `name`, `model`, `wheeler`, `ac_type`, `seater`, `gear_type`, `luggage_capacity`, `avail_from`, `avail_to`, `with_ac`, `without_ac`, `image`, `booked`) VALUES
(1, 'Maruti  Suzuki', 'Swift', 'LXI', 'Four Wheeler', 'AC', 4, 'Manual', 2, 'Vapi', 'Daman', '1211', '1121', 'fourw1.png,fourw3.png,fourw4.png', 0),
(2, 'Maruti suzuki', 'Ertiga', 'VI', 'Four Wheeler', 'AC', 7, 'Auto', 4, 'Vapi', 'Ahmedabad', '18000', '15000', 'baleno_inside.png,baleno_inside2.png,baleno_outside.png', 0),
(3, 'Lamborghini', 'URUS', 'S', 'Luxury', 'AC', 5, 'Auto', 2, 'Bhilad', 'Surat', '20000', 'Not Available', 'lux1.png,lux2.png,lux3.png', 0);

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_details`
--

CREATE TABLE `vehicle_details` (
  `id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `mileage` int(11) DEFAULT NULL,
  `fuel` text DEFAULT NULL,
  `internal_feature` text DEFAULT NULL,
  `external_feature` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `vehicle_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle_details`
--

INSERT INTO `vehicle_details` (`id`, `description`, `mileage`, `fuel`, `internal_feature`, `external_feature`, `rating`, `vehicle_id`) VALUES
(5, 'Swift speaks performance, style and dynamism from every angle. Its new dual-tone sporty design is sharp and purposeful, and accentuated by the Sporty Cross Mesh Grille with Bold Chrome Accent, precision cut two-tone alloy wheels and LED projector headlamps. Limitless Thrills have never looked this good!', 22, 'Petrol', 'A/C fulltime,Audio Music', '4 Doors,2 Outlooking Glass,Emergency Break', 3, 1),
(6, 'Hello I Love Ertiga : )', 22, 'Petrol', 'A/C fulltime,Audio Music,Video Music', '4 Doors', 4, 2),
(7, 'The Urus embodies a visionary concept through the realization of a Super Sport Utility Vehicle born from pure Lamborghini DNA. In the Lamborghini Urus S, performance, design and exclusivity are evolved, revealing even greater strength and a heightened perception of luxury. Urus S is the most accomplished super SUV, one that combines maximum capability and comfort on any terrain and road condition. Get ready to experience an elevated luxury lifestyle in the newest Lamborghini SSUV.', 8, 'Petrol', 'A/C fulltime,Audio Music,Video Music,Special Set,Sound Proof,Statellite Tracker', '4 Doors,2 Outlooking Glass,Awesome Balance System,Powerful Head Light,Emergency Break,Emergency Safety Tools', 5, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_id` (`vehicle_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_id` (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
