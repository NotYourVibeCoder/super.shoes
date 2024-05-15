-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2024 at 07:59 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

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
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `heading` text NOT NULL,
  `sub_heading` text NOT NULL,
  `content` text NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `heading`, `sub_heading`, `content`, `image`) VALUES
(1, 'Introduction', 'Discover Hassle-Free Rentals with Ghumi Ghumi', 'At Ghumi Ghumi, we believe in making the rental process as seamless and stress-free as possible. With our user-friendly platform and extensive selection of rental options, discovering hassle-free rentals has never been easier.\r\n\r\nGhumi Ghumi offers a diverse range of rental items, including equipment, vehicles, properties, and more, all conveniently accessible at your fingertips. Whether you\'re planning a DIY project, a weekend getaway, or a special event, Ghumi Ghumi has everything you need to make it a success.\r\n\r\nOur platform is designed to simplify the rental experience from start to finish. With intuitive search and filtering options, finding the perfect rental item is quick and effortless. Plus, our transparent pricing and flexible rental terms ensure that you know exactly what to expect every step of the way.', 'Handshake.png'),
(3, 'Our Mission', 'Empowering Convenience Through Seamless Rentals', 'At Ghumi Ghumi, our mission is to simplify the rental process, making it convenient and accessible for everyone. We strive to provide a seamless platform that connects renters with a diverse range of high-quality rental options, ensuring that every rental experience is stress-free and enjoyable.', 'mission2.jpg'),
(4, 'Our Values', 'Transparency, Reliability, and Customer Satisfaction', 'At the heart of Ghumi Ghumi are our core values of transparency, reliability, and customer satisfaction. We believe in conducting our business with honesty and integrity, always striving to exceed the expectations of our customers. By prioritizing transparency in pricing, reliability in service, and unwavering commitment to customer satisfaction, we aim to build trust and long-lasting relationships with our clients.', 'value.jpg'),
(5, 'Our Story', 'From Concept to Convenience: The Ghumi Ghumi Journey', 'Ghumi Ghumi began with a simple yet powerful idea: to revolutionize the rental industry by providing a one-stop destination for all rental needs. Founded by a team of passionate individuals with a shared vision for convenience and accessibility, Ghumi Ghumi has grown from a concept into a thriving platform that connects renters with a vast array of rental options. Along the way, we\'ve encountered challenges, celebrated milestones, and remained dedicated to our mission of empowering convenience through seamless rentals.', 'story.png'),
(6, 'Our Team', 'Meet the Driving Force Behind Ghumi Ghumi', 'At Ghumi Ghumi, our team is our greatest asset. Comprised of dedicated professionals from diverse backgrounds, we share a common goal of delivering excellence in every aspect of our business. From our tech-savvy developers to our customer-centric support staff, each member of the Ghumi Ghumi team plays a vital role in ensuring the success of our platform and the satisfaction of our customers.', 'team.png'),
(7, 'Why Choose Us', 'Experience the Ghumi Ghumi Difference', 'Why choose Ghumi Ghumi for your rental needs? The answer is simple: we offer unmatched convenience, reliability, and satisfaction. With a vast selection of high-quality rental options, transparent pricing, and exceptional customer service, Ghumi Ghumi makes renting easier than ever before. Whether you\'re in need of equipment, vehicles, properties, or any other rental item, you can trust Ghumi Ghumi to provide a seamless rental experience from start to finish.', 'choose us.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `pickup_date` text NOT NULL,
  `return_date` text NOT NULL,
  `price` int(11) NOT NULL,
  `pickup_location` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `user_id`, `vehicle_id`, `pickup_date`, `return_date`, `price`, `pickup_location`) VALUES
(1, 2, 1, '2024-02-14', '2024-02-24', 2440, 'Daman'),
(7, 2, 4, '2024-03-04', '2024-03-15', 550000, 'Umargam'),
(8, 7, 5, '2024-03-22', '2024-03-29', 3500, 'Vapi'),
(11, 6, 1, '2024-03-19', '2024-03-20', 1211, 'Daman'),
(13, 6, 6, '2024-03-20', '2024-03-22', 3000, 'Umargam'),
(18, 7, 6, '2024-03-30', '2024-03-31', 1500, 'Umargam'),
(19, 7, 1, '2024-03-31', '2024-04-06', 7266, 'Vapi'),
(20, 6, 5, '2024-04-02', '2024-04-16', 7000, 'Daman');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `first_name` text NOT NULL,
  `last_name` text NOT NULL,
  `city` text NOT NULL,
  `state` text NOT NULL,
  `country` text NOT NULL,
  `pin_code` int(11) NOT NULL,
  `mail_address` text NOT NULL,
  `feedback` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `first_name`, `last_name`, `city`, `state`, `country`, `pin_code`, `mail_address`, `feedback`) VALUES
(4, 'Jakob', 'nielson', 'Borivali East', 'Maharashtra', 'India', 400066, 'jakob12@yahoo.com', 'Can your expand services to my location'),
(5, 'Ghasita', 'Ram', 'Rajendra Nagar', 'Maharashtra', 'India', 400066, 'ghasitaram@yahoo.com', 'Your services are poor in terms of providing vehicle rents in the number of places, which are mainly two.');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`) VALUES
(1, 'Do you love your clients?', 'Obviously, this is an invalid question to ask our company because our number one priority is the happiness of our customers.'),
(3, 'Do you wash your cars?', 'Absolutely! At our online rental service, we understand the importance of a clean and well-presented vehicle for your comfort and satisfaction. That\'s why each car undergoes a thorough cleaning and sanitization process after every rental. We ensure that both the interior and exterior are meticulously detailed to meet our high standards, so you can enjoy a fresh and pleasant driving experience every time. Your safety and well-being are our top priorities. 🚗✨'),
(4, 'What are your thoughts on your vehicles are they better than other rental services?', 'We take pride in our fleet of vehicles, ensuring they are well-maintained, reliable, and equipped with the latest features for comfort and safety. We believe our attention to detail and customer service sets us apart from other rental services. Your satisfaction is our top priority, and we’re committed to providing you with an exceptional driving experience.'),
(5, 'Are car rentals available for self-drive?', 'Yes, our car rental services are exclusively for self-drive, providing you with the freedom and privacy to enjoy your journey. We do not offer chauffeur services, as we believe in giving our customers the autonomy to explore at their own pace. Our wide range of vehicles is available for you to choose from, ensuring you find the perfect match for your driving preferences and trip requirements. 🚗🔑'),
(6, 'Eligibility criteria for car rental?', 'There is age requirement is of 18 years old.'),
(7, 'What guidelines does a car rental company follow for cleaning and sanitation?', 'Car rental companies adhere to stringent cleaning and sanitation guidelines to ensure the safety and well-being of their customers. Here\'s an overview of the typical procedures they follow: Deep Cleaning, Sanitization and Inspection. These measures are designed to provide customers with peace of mind and a safe, comfortable rental experience.'),
(8, 'Can I cancel my car rental?', 'Yes, you can cancel your car rental. We understand that plans can change, and we strive to be as flexible as possible. For most bookings, you can cancel for free up to a certain period before the rental period begins. Please check the specific terms and conditions related to your reservation for details on cancellation policies and potential fees. If you need any assistance or have further questions, our customer service team is here to help you. 🚗🛑'),
(9, 'Which cities are open for car rental? ', 'Our car rental services are available in a select number of cities, offering a variety of vehicles for your convenience. Here are a few cities where you can find us: Daman, Vapi, Surat, and Umargam.');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `image` text NOT NULL,
  `wheeler` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `name`, `image`, `wheeler`) VALUES
(1, 'Swift LXI', 'swift.jpeg', 'four'),
(2, 'Hero Honda', 'herohonda.jpeg', 'two'),
(4, 'Hyundai Creta', 'Hyundai-Creta.jpg', 'four'),
(5, 'Mercedes Benz', 'Mercedes Benz.jpeg', 'luxuries');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `full_name` text NOT NULL,
  `user_name` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `account` text NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `full_name`, `user_name`, `email`, `password`, `account`) VALUES
(1, 'Dillip Kumar Sahoo', 'crazyboi', 'crazyboi@gmail.com', 'crazyboi', 'admin'),
(2, 'Bhupendra Jogi', 'jogi', 'jogi123@yahoo.com', 'jogi', 'user'),
(4, 'Joginder Singh', 'Singh', 'Singh@mail.com', 'singh', 'user'),
(6, 'Monika Singh', 'Monika', 'monikasingh@gmail.com', 'Mmnika', 'user'),
(7, 'Henil Prajapati', 'henilcode', 'henilcode@yahoo.com', 'henilcode', 'user'),
(8, 'Prabhat Sahoo', 'Tiger786', 'tiger@gmail.com', 'tiger', 'user');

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
  `rent` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `booked` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle`
--

INSERT INTO `vehicle` (`id`, `company`, `name`, `model`, `wheeler`, `ac_type`, `seater`, `gear_type`, `luggage_capacity`, `avail_from`, `avail_to`, `rent`, `image`, `booked`) VALUES
(1, 'Maruti Suzuki', 'Swift', 'LXI', 'Four Wheeler', 'AC', 4, 'Manual', 2, 'Vapi', 'Daman', '1211', 'swift-01.webp,swift-02.webp,swift-03.webp', 1),
(4, 'BMW', 'IX', 'i20', 'Luxury', 'AC', 4, 'Auto', 2, 'Umargam', 'Surat', '50000', 'cq5dam.resized.img.1680.large.time1639379272336.jpg,cosySec (1).webp,cosySec.webp,download.webp', 0),
(5, 'TVS', 'iQube Tech', 'V1', 'Two Wheeler', 'NON-AC', 2, 'Manual', 1, 'Vapi', 'Daman', '500', 'racing-red01.webp,racing-red05.webp,racing-red07.webp', 1),
(6, 'Maruti Suzuki ', 'Fronx', 'Sigma 1.2L MT', 'Four Wheeler', 'AC', 4, 'Auto', 3, 'Umargam', 'Surat', '1500', 'fronx-exterior-left-front-three-quarter-2.webp,fronx-exterior-rear-view-2.webp,fronx-interior-dashboard-2.webp', 1);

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
(9, 'The all-electric BMW iX is a first of its kind in a future-oriented generation of automobiles. With fully-electric driving pleasure and newly-developed, precise and minimalist monolithic design, the all-electric BMW iX is a vision turned into reality. Discover the emblem of new era of mobility and electrify your sheer driving pleasure.', 95, 'Diesel', 'A/C fulltime,Audio Music,Video Music,Special Set,Statellite Tracker,Car Heater', '4 Doors,2 Outlooking Glass,Powerful Head Light,Emergency Break', 5, 4),
(10, 'Delivered on-road with every single charge, in every road condition. 100 kms of real-world range. Ride worries free. Every smart feature, right in the palm of your hand. The SmartXonnect app lets you access 56+ features from your phone.', 78, 'EV', 'Audio Music,Video Music,Statellite Tracker', '2 Outlooking Glass,Awesome Balance System,Powerful Head Light,Emergency Break', 4, 5),
(11, 'Maruti Fronx Sigma 1.2L MT is the petrol variant in the Maruti Fronx lineup and is priced at Rs. 7.51 Lakh. It gives a mileage of 21.79 kmpl. Maruti Fronx Sigma 1.2L MT is available in Manual transmission and offered in 6 colours: Nexa Blue (Celestial), Grandeur Grey, Earthen Brown, Opulent Red, Splendid Silver and Arctic White.', 21, 'CNG', 'A/C fulltime,Audio Music,Video Music,Statellite Tracker,Car Heater', '4 Doors,2 Outlooking Glass,Awesome Balance System,Powerful Head Light,Backup Fuel,Emergency Break', 3, 6);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `vehicle_id`) VALUES
(3, 6, 1),
(5, 6, 6),
(6, 6, 5),
(11, 7, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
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
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`root`@`localhost` EVENT `reset_vehicle_booking_status` ON SCHEDULE EVERY 1 DAY STARTS '2024-03-30 00:40:33' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    UPDATE vehicle v
    JOIN booking b ON v.id = b.vehicle_id
    SET v.booked = 0
    WHERE b.return_date < CURRENT_DATE AND v.booked = 1;
END$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
