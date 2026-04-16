-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 16, 2026 at 05:01 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ifc_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(11) NOT NULL,
  `password` varchar(25) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `admin_id`, `password`, `status`) VALUES
(1, '77648', '202601', 1),
(2, 'admin', 'admin1234', 1);

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `participant_id` varchar(50) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `firstname` varchar(250) DEFAULT NULL,
  `lastname` varchar(250) DEFAULT NULL,
  `country` varchar(250) DEFAULT NULL,
  `state` varchar(250) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `organisation` varchar(255) DEFAULT NULL,
  `datetime` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `participant_id`, `title`, `firstname`, `lastname`, `country`, `state`, `phone_number`, `email_address`, `organisation`, `datetime`, `status`) VALUES
(1, '431766', 'Pastor', 'Adekunle', 'Gold', 'Nigeria', 'Bauchi State', '+2347061899666', 'greatenitan233@gmail.com', 'workerfree', '2026-04-15 15:50:44', 1);

-- --------------------------------------------------------

--
-- Table structure for table `credentials`
--

CREATE TABLE `credentials` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `credentials`
--

INSERT INTO `credentials` (`id`, `name`, `value`) VALUES
(1, 'openrouter_key', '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');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_bookings`
--

CREATE TABLE `hotel_bookings` (
  `id` int(11) NOT NULL,
  `hotel_id` varchar(50) DEFAULT NULL,
  `hotel_name` varchar(255) NOT NULL,
  `hotel_image` varchar(250) DEFAULT 'img/hotels/modal.jpg',
  `hotel_website` varchar(255) DEFAULT NULL,
  `hotel_phone` varchar(50) DEFAULT NULL,
  `hotel_address` varchar(225) DEFAULT NULL,
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_bookings`
--

INSERT INTO `hotel_bookings` (`id`, `hotel_id`, `hotel_name`, `hotel_image`, `hotel_website`, `hotel_phone`, `hotel_address`, `status`) VALUES
(1, '84954', 'BON Hotel Delta', 'assets/img/hotels/bonhotels.jpg', 'https://bonhotels.com/hotel/delta/', '+234806 870 0306', 'Km 3 Nigerian Port Authority (N.P.A) Expressway, Ekpan, Warri ', 1),
(2, '45993', 'BON Hotel Hyatti Warri ', 'assets/img/hotels/bonhyatti.jpg', 'https://bonhotels.com/hotel/hyatti-warri/', '+234703 900 6667', 'Police Station, 2 Omamor Street, off Refinery Rd, opposite Ekpan, Warri ', 1),
(3, '53993', 'Jubilee Retreat and Conference Centre', 'assets/img/hotels/jubileehotels.jpg', 'https://hotels.ng/hotel/1004904-jubilee-conference-centre-delta', '+234913 913 6673', 'Jubilee Retreat and Conference Centre\n5, Enerhen Road, Effurun, Warri, Warri, Delta', 1),
(4, '23993', 'FONSECA\'S PLACE', 'assets/img/hotels/Fonseca.jpg', 'https://fonsecasplace.com/', ' +234 813 212 9475', '2 Paulina Ewherido Street,Beside Ekpan General Hospital.\nUvwie LGA, Delta State', 1),
(6, '84793', 'Eliko Hotels', 'assets/img/hotels/elikohotels.jpg', 'https://hotels.ng/hotel/69222-eliko-hotels', ' +234810 298 2264', 'Refinery Rd, Effurun, Near Ekpan Police station, Warri 330102, Delta', 1),
(7, '65993', 'Brookview Hotel & Resorts Limited', 'assets/img/hotels/brookviewhotel.jpg', 'https://plistbooking.com/hotels-short-lets/brookview-hotel-and-resort-in-warri/', '+234706 550 5456', 'Plot 25, Off Old, 27 Etefia Close, Airport Road, off Akpagha Street, Effurun, Warri City 332104, Delta', 1),
(8, '90993', 'Oduah Hotel & Suites (OHS)', 'assets/img/hotels/Oduahotel.jpg', 'https://hotels.ng/hotel/1007496-oduah-hotel-and-suites-delta', '+234803 508 6369', 'B11,IFFIE LAYOUT, OFF Refinery Rd, Ekpan, Warri', 1),
(9, '85093', 'Velas Apartment And Lodge | Hotel in Warri', 'assets/img/hotels/VelasApartment.jpg', 'https://hotels.ng/hotel/1470811-velas-apartment-and-lodge', '+234 702 656 4676', '15 Erorude Street Off Newlayout Road Off Jakpa Road Effurun Warri.', 1),
(12, NULL, 'Ishaka Hotel', 'assets/img/hotels/ishakahotel.jpg', '#', '+234 812 345 6789', 'Refinery Road, Effurun, Delta State', 1),
(13, NULL, 'Tegaton Hotels', 'assets/img/hotels/tegatonhotels.jpg', '#', '+234 803 456 7890', 'Off Airport Road, Warri, Delta State', 1);

-- --------------------------------------------------------

--
-- Table structure for table `speakers`
--

CREATE TABLE `speakers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `orderposition` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `speakers`
--

INSERT INTO `speakers` (`id`, `name`, `title`, `description`, `image_path`, `status`, `orderposition`) VALUES
(13, 'Pastor Korede Komaiya', 'The Master\'s Place Int\'l Church', 'The visionary Convener of IFC and a global voice for transformation. Pst. KK is an apostolic arrowhead dedicated to helping founders build systems and structures for global ministry impact.', 'assets/img/speakers/1.png', 1, 1),
(14, 'Pastor Esther Komaiya', 'The Master\'s Place Int\'l Church', 'A pillar of wisdom and co-convener of IFC. Pst. Esther provides strategic direction and spiritual oversight, specializing in holistic leadership health and the nurturing of prophetic mandates.', 'assets/img/speakers/2.png', 1, 2),
(15, 'Pastor Matthew Ashimolowo', 'Kingsway Int\'l Christian Centre', 'A strategic pioneer and global communicator. Pst. Matthew decodes the complexities of ministry expansion and marketplace insurgency with surgical precision and wisdom.', 'assets/img/speakers/4.png', 1, 4),
(16, 'Dr Mensa Otabil', 'Int\\\'l Central Gospel Church, Ghana', 'A transformational leader and visionary architect. Dr. Otabil focuses on the institutionalization of kingdom values and the raising of territorial pioneers across Africa and the world.', 'assets/img/speakers/4a.png', 1, 6),
(17, 'Pastor David Ibiyeomie', 'Salvation Ministries Nigeria', 'A high-voltage voice for territorial dominion and growth. Pst. Ibiyeomie specializes in shattering growth barriers and imparting the fresh fire required for global ministry resonance.', 'assets/img/speakers/5.png', 1, 7),
(18, 'Pastor Biodun Fatoyinbo', 'The Commonwealth of Zion', 'A charismatic reformer and cultural architect. Pst. Biodun focuses on the innovative scope of ministry in the 21st century and the importance of excellence in leadership.', 'assets/img/speakers/7.png', 1, 9),
(19, 'Rev Tony Akinyemi', 'The Shepherd’s Flock Int\'l Church', 'A pioneer of holistic leadership and strategic succession. Rev. Tony provides blueprints for legacy and the spiritual discipline required to remain consistent in the mandate.', 'assets/img/speakers/8.png', 1, 11),
(20, 'Dr. Paul Enenche', 'Dunamis International Gospel Centre.', 'Paul Enenche is a strong voice in revival, prayer, and kingdom impact.\r\n\r\nAs founder of Dunamis International Gospel Centre, he has raised a generation focused on intense prayer, holiness, and power. His ministry emphasizes spiritual fire, discipline, and visible transformation in believers’ lives.\r\n\r\n', 'assets/img/speakers/9.jpg', 1, 8),
(21, 'Dr. Mike Murdock', 'The Wisdom Center, Texas', 'The voice of wisdom and supernatural finance. Dr. Murdock shares the secret keys to financial breakthrough and the unwavering loyalty required to sustain God-given mandates.', 'assets/img/speakers/6.png', 1, 5),
(22, 'Pastor Poju Oyemade', 'Covenant Christian Centre', 'A teacher of the word and visionary host of The Platform. Pst. Poju specializes in the intersection of faith, governance, and national development.', 'assets/img/speakers/10a.jpg', 1, 10),
(23, 'Bishop David Oyedepo', 'Living Faith Church Nigeria', 'David Oyedepo is a global giant in faith and kingdom finance.\nThrough Living Faith Church Worldwide, he has raised believers who combine strong faith with real-world impact, especially in finances and leadership. His work has pushed the Church to think bigger—spiritually and economically—making it more influential on a global scale.', 'assets/img/speakers/3.png', 1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `submission_values`
--

CREATE TABLE `submission_values` (
  `id` int(11) NOT NULL,
  `participant_id` varchar(100) NOT NULL,
  `participant_qr_image` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `organisation` varchar(255) DEFAULT NULL,
  `datetime` timestamp NOT NULL DEFAULT current_timestamp(),
  `options` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submission_values`
--

INSERT INTO `submission_values` (`id`, `participant_id`, `participant_qr_image`, `title`, `firstname`, `lastname`, `country`, `state`, `phone_number`, `email_address`, `organisation`, `datetime`, `options`, `status`) VALUES
(1, '431766', '431766.png', 'Pastor', 'Adekunle', 'Gold', 'Nigeria', 'Bauchi State', '+2347061899666', 'greatenitan233@gmail.com', 'workerfree', '2026-04-15 14:50:25', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `credentials`
--
ALTER TABLE `credentials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `idx_name` (`name`);

--
-- Indexes for table `hotel_bookings`
--
ALTER TABLE `hotel_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `speakers`
--
ALTER TABLE `speakers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `submission_values`
--
ALTER TABLE `submission_values`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `credentials`
--
ALTER TABLE `credentials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hotel_bookings`
--
ALTER TABLE `hotel_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `speakers`
--
ALTER TABLE `speakers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `submission_values`
--
ALTER TABLE `submission_values`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
