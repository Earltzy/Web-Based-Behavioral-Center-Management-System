-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 03:38 PM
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
-- Database: `brightfuturedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` int(100) NOT NULL,
  `street` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `postal_code` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `street`, `city`, `state`, `postal_code`) VALUES
(1, 'Block 12 Lot 9 Samasa HOA', 'City of Bacoor', 'Cavite', '4102'),
(2, 'CW9X+96P R&V Bldg', 'City of Imus', 'Cavite', '4103'),
(3, '2nd floor, CNC Bldg, Tirona Hwy,', 'City of Bacoor', 'Cavite', '4102'),
(4, '2nd Floor, Unit 5 & 6, Bigalbal Resort, Lantoc Tim', 'Naic', 'Cavite', '4110'),
(5, '2509 Anabu Kostal Rd', 'City of Imus', 'Cavite', '4103'),
(6, 'Blk 2 Lot 9 Lilac Street', 'Imus', 'Cavite', '4102');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `appointment_type` varchar(255) DEFAULT NULL,
  `patient_name` varchar(255) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `relationship` varchar(255) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `concern` varchar(1000) DEFAULT NULL,
  `centerId` int(11) DEFAULT NULL,
  `guardianId` int(11) DEFAULT NULL,
  `child_id` int(11) DEFAULT NULL,
  `appointment_status` varchar(20) NOT NULL,
  `consultation_photo` varchar(255) NOT NULL,
  `patient_birth_date` int(11) NOT NULL,
  `assignedTo` int(11) DEFAULT NULL,
  `additional_file_1` varchar(255) NOT NULL,
  `additional_file_2` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointment_prices`
--

CREATE TABLE `appointment_prices` (
  `id` int(11) NOT NULL,
  `center_Id` int(11) NOT NULL,
  `consultation_price` decimal(10,2) DEFAULT 0.00,
  `session_price` decimal(10,2) DEFAULT 0.00,
  `followup_price` decimal(10,2) DEFAULT 0.00,
  `professional_price` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_prices`
--

INSERT INTO `appointment_prices` (`id`, `center_Id`, `consultation_price`, `session_price`, `followup_price`, `professional_price`) VALUES
(1, 2, 100.00, 100.00, 100.00, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `center`
--

CREATE TABLE `center` (
  `Id` int(11) NOT NULL,
  `center_name` varchar(50) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `address_id` int(11) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `contact_number` varchar(100) DEFAULT NULL,
  `facebook_page` varchar(255) DEFAULT NULL,
  `business_registration` varchar(255) DEFAULT NULL,
  `permits` varchar(255) DEFAULT NULL,
  `lto_doh` varchar(255) DEFAULT NULL,
  `dole_compliance` varchar(255) DEFAULT NULL,
  `nbi_clearance` varchar(255) DEFAULT NULL,
  `document_status_updated_at` datetime DEFAULT NULL,
  `document_status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `rejection_date` datetime DEFAULT NULL,
  `rejected_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `center`
--

INSERT INTO `center` (`Id`, `center_name`, `logo`, `address_id`, `description`, `contact_number`, `facebook_page`, `business_registration`, `permits`, `lto_doh`, `dole_compliance`, `nbi_clearance`, `document_status_updated_at`, `document_status`, `rejection_reason`, `rejection_date`, `rejected_by`) VALUES
(1, 'Bright Future Behavioral Center', '../images/center-logo/photo_690ac4197db6c2.38000432.png', 2, 'Bright Future Behavioral Center specializes in ABA treatment that supports children with behavioral and developmental needs, helping them learn, grow, and thrive.', NULL, '', '../images/upload-files-verification\\1762314823_dti.jpg', '../images/upload-files-verification\\1762314823_permit.jpg', '../images/upload-files-verification\\1762314823_lto.jpg', '../images/upload-files-verification\\1762314823_dole.jpg', '../images/upload-files-verification\\1762314823_nbi.jpg', '2025-11-05 11:53:43', 'accepted', NULL, NULL, NULL),
(2, 'SMLC Behavioral Therapy Inc.', '../images/center-logo/photo_690ac549955562.57246632.jpg', 3, 'At SMLC Behavioral Therapy Inc., we partner with families to deliver compassionate ABA care that nurtures every child’s potential and promotes brighter, more independent futures.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'accepted', NULL, NULL, NULL),
(3, 'Feudan Behavioral Center', '../images/center-logo/photo_690ac68c9ace17.87986261.jpg', 4, 'At Feudan Behavioral Center, we deliver individualized ABA therapy that encourages growth, independence, and confidence—partnering with families to build lasting progress.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'accepted', NULL, NULL, NULL),
(4, 'Child Mines Learning Center', '../images/center-logo/photo_690ac88762f400.78599051.jpg', 5, 'Child Mines Behavioral Center specializes in ABA treatment for children with developmental and behavioral challenges, fostering learning, confidence, and independence.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'accepted', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `children`
--

CREATE TABLE `children` (
  `id` int(11) NOT NULL,
  `guardian_id` int(11) NOT NULL,
  `child_fullname` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `health_notes` text DEFAULT NULL,
  `birth_certificate` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `children`
--

INSERT INTO `children` (`id`, `guardian_id`, `child_fullname`, `date_of_birth`, `gender`, `relationship`, `health_notes`, `birth_certificate`, `created_at`) VALUES
(1, 3, 'Jhayden Mathew Cajila', '2017-09-04', 'Male', 'Legal Parent', 'skin issues', 'birth_690acc97802453.37469404.jpg', '2025-11-05 04:03:35');

-- --------------------------------------------------------

--
-- Table structure for table `initial_registration`
--

CREATE TABLE `initial_registration` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `registration_reset_token_hash` varchar(255) DEFAULT NULL,
  `registration_reset_token_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `initial_registration`
--

INSERT INTO `initial_registration` (`id`, `email`, `registration_reset_token_hash`, `registration_reset_token_expires_at`) VALUES
(1, 'michaellasantos0108@gmail.com', '2662f26375b3713ac8b3433d2882526dd3ebb25138bb2d18ef4e55419e01409a', '2025-11-05 12:11:40'),
(3, 'michaellasantos0228@gmail.com', '86eb42a9c4457ddb2fcf5bd687f3d486cc49f419b892cd3f9b618c9195c13763', '2025-11-05 12:19:06'),
(4, 'joshjabinal@gmail.com', 'e7fc03c19c19a92c9c8eba14392c4fa999e425ab3004bb9a15a272af1663e5c3', '2025-11-05 12:27:38'),
(5, 'garayalexcaranto@gmail.com', '5c0f069583bdaaa61ce4ddbe6629256d445ae7d51637a66e78ff9ccc8cdf5c93', '2025-11-05 12:33:39'),
(6, 'Hagridhedwig3024@gmail.com', '5a25624cfbea715aa1b43601aa8b3b587650675d31c75d2878e493186811dbe5', '2025-11-05 12:40:33');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `datetime_sent` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `sender_id`, `receiver_id`, `message`, `datetime_sent`) VALUES
(1, 3, 4, 'Good day,\r\n\r\nI hope this message finds you well. I would like to inquire', '0000-00-00 00:00:00'),
(2, 3, 4, 'Good day,\r\n\r\nThank you for reaching out to us! We appreciate your interest in our center.\r\n\r\nWe’d be happy to provide you with more information. Could you please share a few details, such as the age of the client/patient and the specific service you’re interested in? This will help us give you the most accurate information.', '2025-11-05 12:12:23'),
(3, 3, 5, 'Good day,\r\n\r\nI hope this message finds you well. I would like to inquire', '0000-00-00 00:00:00'),
(4, 3, 6, 'Good day,\r\n\r\nI hope this message finds you well. I would like to inquire', '0000-00-00 00:00:00'),
(5, 3, 7, 'Good day,\r\n\r\nI hope this message finds you well. I would like to inquire', '0000-00-00 00:00:00'),
(6, 3, 5, 'Good day,\r\n\r\nThank you for reaching out to us! We appreciate your interest in our center.\r\n\r\nWe’d be happy to provide you with more information about [specific topic mentioned]. Could you please share a few details, such as the age of the client/patient and the specific service you’re interested in? This will help us give you the most accurate information.', '2025-11-05 12:15:50'),
(7, 3, 6, 'Good day,\r\n\r\nThank you for reaching out to us! We appreciate your interest in our center.\r\n\r\nWe’d be happy to provide you with more information about [specific topic mentioned]. Could you please share a few details, such as the age of the client/patient and the specific service you’re interested in? This will help us give you the most accurate information.', '2025-11-05 12:16:34'),
(8, 3, 7, 'Good day,\r\n\r\nThank you for reaching out to us! We appreciate your interest in our center.\r\n\r\nWe’d be happy to provide you with more information about [specific topic mentioned]. Could you please share a few details, such as the age of the client/patient and the specific service you’re interested in? This will help us give you the most accurate information.', '2025-11-05 12:17:02'),
(9, 3, 4, 'Good day, Thank you for reaching out to us! We appreciate your interest in our center. We’d be happy to provide you with more information about [specific topic mentioned]. Could you please share a few details, such as the age of the client/patient and the specific service you’re interested in? This will help us give you the most accurate information.', '2025-11-05 12:20:00'),
(10, 4, 4, 'dafasad', '2025-11-05 12:22:15'),
(11, 4, 4, 'Good day, Thank you for reaching out to us! We appreciate your interest in our center. We’d be happy to provide you with more information. Could you please share a few details, such as the age of the client/patient and the specific service you’re interested in? This will help us give you the most accurate information.', '2025-11-05 12:24:40');

-- --------------------------------------------------------

--
-- Table structure for table `operating_hours`
--

CREATE TABLE `operating_hours` (
  `id` int(11) NOT NULL,
  `day_of_week` varchar(50) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `centerId` int(11) DEFAULT NULL,
  `isActive` tinyint(1) NOT NULL DEFAULT 1,
  `close_reason` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `operating_hours`
--

INSERT INTO `operating_hours` (`id`, `day_of_week`, `start_time`, `end_time`, `centerId`, `isActive`, `close_reason`) VALUES
(1, 'Monday', '08:00:00', '17:00:00', 1, 0, 'holiday'),
(2, 'Tuesday', '08:00:00', '17:00:00', 1, 1, NULL),
(3, 'Wednesday', '08:00:00', '17:00:00', 1, 1, NULL),
(4, 'Thursday', '08:00:00', '17:00:00', 1, 1, NULL),
(5, 'Friday', '08:00:00', '17:00:00', 1, 1, NULL),
(6, 'Saturday', '08:00:00', '17:00:00', 1, 1, NULL),
(7, 'Sunday', '08:00:00', '17:00:00', 1, 1, NULL),
(8, 'Monday', '08:00:00', '17:00:00', 2, 1, NULL),
(9, 'Tuesday', '08:00:00', '17:00:00', 2, 1, NULL),
(10, 'Wednesday', '08:00:00', '17:00:00', 2, 1, NULL),
(11, 'Thursday', '08:00:00', '17:00:00', 2, 1, NULL),
(12, 'Friday', '08:00:00', '17:00:00', 2, 1, NULL),
(13, 'Saturday', '08:00:00', '17:00:00', 2, 1, NULL),
(14, 'Sunday', '08:00:00', '17:00:00', 2, 1, NULL),
(15, 'Monday', '08:00:00', '17:00:00', 3, 1, NULL),
(16, 'Tuesday', '08:00:00', '17:00:00', 3, 1, NULL),
(17, 'Wednesday', '08:00:00', '17:00:00', 3, 1, NULL),
(18, 'Thursday', '08:00:00', '17:00:00', 3, 1, NULL),
(19, 'Friday', '08:00:00', '17:00:00', 3, 1, NULL),
(20, 'Saturday', '08:00:00', '17:00:00', 3, 1, NULL),
(21, 'Sunday', '08:00:00', '17:00:00', 3, 1, NULL),
(22, 'Monday', '08:00:00', '17:00:00', 4, 1, NULL),
(23, 'Tuesday', '08:00:00', '17:00:00', 4, 1, NULL),
(24, 'Wednesday', '08:00:00', '17:00:00', 4, 1, NULL),
(25, 'Thursday', '08:00:00', '17:00:00', 4, 1, NULL),
(26, 'Friday', '08:00:00', '17:00:00', 4, 1, NULL),
(27, 'Saturday', '08:00:00', '17:00:00', 4, 1, NULL),
(28, 'Sunday', '08:00:00', '17:00:00', 4, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient_progress`
--

CREATE TABLE `patient_progress` (
  `Id` int(11) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `Date` date NOT NULL,
  `Details` text DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `center` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `therapist_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `guardianId` int(11) NOT NULL,
  `child_id` int(11) NOT NULL,
  `centerId` int(11) NOT NULL,
  `service_price` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL DEFAULT current_timestamp(),
  `appointment_id` int(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `guardian_name` varchar(255) DEFAULT NULL,
  `service_type` varchar(255) DEFAULT NULL,
  `session_fee` decimal(10,2) DEFAULT NULL,
  `follow_up_fee` decimal(10,2) DEFAULT NULL,
  `consultation_fee` decimal(10,2) DEFAULT NULL,
  `professional_fee` decimal(10,2) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `Id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`Id`, `Name`) VALUES
(1, 'System Administrator'),
(2, 'Guardian'),
(3, 'Center'),
(4, 'Behavioral Analyst'),
(5, 'System Validator');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `isPaid` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) NOT NULL,
  `profile_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_of_birth` date NOT NULL,
  `address_id` int(11) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `mobile_number` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `center_Id` int(11) DEFAULT NULL,
  `gender` varchar(100) DEFAULT NULL,
  `reset_token_hash` varchar(255) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `registration_reset_token_hash` varchar(255) DEFAULT NULL,
  `registration_reset_token_expires_at` datetime DEFAULT NULL,
  `guardian_id` int(11) DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `certificates` varchar(255) DEFAULT NULL,
  `diploma` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `last_name`, `first_name`, `middle_name`, `profile_id`, `is_active`, `date_of_birth`, `address_id`, `username`, `password`, `mobile_number`, `email`, `center_Id`, `gender`, `reset_token_hash`, `reset_token_expires_at`, `photo`, `registration_reset_token_hash`, `registration_reset_token_expires_at`, `guardian_id`, `relationship`, `certificates`, `diploma`) VALUES
(1, '', '', '', 1, 1, '0000-00-00', NULL, 'admin', '$2y$10$f1lVSUnTw5QJSxWnukP.celN7qTk8fLxQyTt5rYITPcvHQ0rIma0G', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, '', '', '', 5, 1, '0000-00-00', NULL, 'systemvalidator', '$2y$10$oNsC4/46INPWbjJ7aTt2Ze/nah5zbjVbb/3dkxC8RQLMOpKmfyg2C', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'Santos', 'Michaella', 'Saricon', 2, 0, '2003-01-08', 1, 'michaella.santos', '$2y$10$qaZWmuDQAYGLI9FaaOhXke6YdWbMdn3RZtcJ32wM8w1tpG/j1CE5W', '09516325287', 'michaellasantos0108@gmail.com', NULL, 'female', NULL, NULL, '../images/guardians-photos/3df136dbef5c167126aa35fddddf8dc2.jpg', NULL, NULL, NULL, NULL, NULL, NULL),
(4, '', '', '', 3, 0, '0000-00-00', NULL, 'brightfuture', '$2y$10$KXwtzXPRzTBsRYFxyZQwwO0XmI3aSVd6CQY9ijXBE.gALw/iyuBX2', '', 'michaellasantos0228@gmail.com', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, '', '', '', 3, 0, '0000-00-00', NULL, 'smlcbehavioral', '$2y$10$5PaOPwocOGMz9ztDlLbhO.eHHxfQ/wGzC0pqSMHhOfTnCY/DihAcq', '', 'joshjabinal@gmail.com', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, '', '', '', 3, 0, '0000-00-00', NULL, 'fuedan', '$2y$10$i6BE31dJe3erDDChYb7iZO2/Hj9e32WWML7K3bz/vlcIFvUVHdktS', '', 'garayalexcaranto@gmail.com', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, '', '', '', 3, 0, '0000-00-00', NULL, 'childmines', '$2y$10$NY1tySNLe6ZP7hFb81cyruMAgfP9OPR2Hsw2qhVfyBAg2cf.m35Cy', '', 'Hagridhedwig3024@gmail.com', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'Jabinal', 'Janella', 'Martinez', 4, 0, '1995-06-25', 6, 'ninajanella', '$2y$10$LQFQDmJbMSNlaHGoc2CteuS.zv.v.Lq6HWKqsFrkXhC2Ys8.KK.AS', '9244733727', 'ninajanella@gmail.com', 1, 'female', NULL, NULL, '../images/analyst-photos/photo690acbd64e3817.13870844.jpg', NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `centerId` (`centerId`),
  ADD KEY `guardianId` (`guardianId`),
  ADD KEY `fk_assigned_to_user` (`assignedTo`),
  ADD KEY `fk_child_appointment` (`child_id`);

--
-- Indexes for table `appointment_prices`
--
ALTER TABLE `appointment_prices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_center` (`center_Id`);

--
-- Indexes for table `center`
--
ALTER TABLE `center`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`id`),
  ADD KEY `guardian_id` (`guardian_id`);

--
-- Indexes for table `initial_registration`
--
ALTER TABLE `initial_registration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `operating_hours`
--
ALTER TABLE `operating_hours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_operating_hours_center` (`centerId`);

--
-- Indexes for table `patient_progress`
--
ALTER TABLE `patient_progress`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `userId` (`userId`),
  ADD KEY `center` (`center`),
  ADD KEY `fk_appointment_id` (`appointment_id`),
  ADD KEY `fk_therapist_id` (`therapist_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `guardianId` (`guardianId`),
  ADD KEY `centerId` (`centerId`),
  ADD KEY `fk_appointment` (`appointment_id`),
  ADD KEY `fk_payment_child` (`child_id`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_plans_user` (`user_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reset_token_hash` (`reset_token_hash`),
  ADD KEY `profile_id` (`profile_id`),
  ADD KEY `fk_address` (`address_id`),
  ADD KEY `center_Id` (`center_Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointment_prices`
--
ALTER TABLE `appointment_prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `center`
--
ALTER TABLE `center`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `initial_registration`
--
ALTER TABLE `initial_registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `operating_hours`
--
ALTER TABLE `operating_hours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `patient_progress`
--
ALTER TABLE `patient_progress`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profile`
--
ALTER TABLE `profile`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_assigned_to_user` FOREIGN KEY (`assignedTo`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_child_appointment` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `appointment_prices`
--
ALTER TABLE `appointment_prices`
  ADD CONSTRAINT `fk_appointment_prices_center` FOREIGN KEY (`center_Id`) REFERENCES `center` (`Id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `children`
--
ALTER TABLE `children`
  ADD CONSTRAINT `children_ibfk_1` FOREIGN KEY (`guardian_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message`
--
ALTER TABLE `message`
  ADD CONSTRAINT `message_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `message_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `patient_progress`
--
ALTER TABLE `patient_progress`
  ADD CONSTRAINT `fk_appointment_id` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_therapist_id` FOREIGN KEY (`therapist_id`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `fk_payment_child` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `fk_user_plans_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
