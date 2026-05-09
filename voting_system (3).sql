-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 23, 2025 at 02:10 PM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `voting_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`, `created_at`) VALUES
(1, 'adminuser123', '$2y$10$8f7Qoz4FdwMp4JTpK0jPDuTS2eJfj9fTLAyzbk50ce5d0wxlIb4HG', '2025-07-21 17:08:23');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`announcement_id`, `title`, `message`, `created_at`) VALUES
(5, 'Urgent News', 'Hello Students', '2025-07-22 17:51:37');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `candidate_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `manifesto` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`candidate_id`, `student_id`, `position_id`, `election_id`, `manifesto`, `created_at`, `image_path`) VALUES
(14, 1, 7, 3, 'Power', '2025-07-20 11:47:55', 'candidate_1753012075_user.png'),
(15, 5, 6, 3, 'Knowledge', '2025-07-20 12:02:20', 'candidate_1753012940_bg.jpeg'),
(16, 6, 8, 3, 'hello', '2025-07-20 12:06:02', 'candidate_1753013162_bg3.jpg'),
(17, 96, 5, 3, 'Knowledge Justifies Power', '2025-07-20 12:06:42', 'candidate_1753013202_votingbg.jpg'),
(18, 97, 6, 3, 'Wisdom is Profitable', '2025-07-20 12:07:17', 'candidate_1753013237_auchilogo.png'),
(19, 7, 9, 3, 'Sports is my passion', '2025-07-20 12:08:24', 'candidate_1753013304_checkout.png'),
(20, 15, 8, 3, 'Hello People', '2025-07-20 12:09:09', 'candidate_1753013349_download (1).jpg'),
(21, 95, 5, 3, 'Inspiration', '2025-07-20 12:09:54', 'candidate_1753013394_download (2).jpg'),
(22, 98, 9, 3, 'Sports is life', '2025-07-20 12:10:47', 'candidate_1753013447_Abiodun.jpeg'),
(23, 18, 7, 3, 'Nice', '2025-07-20 12:11:50', 'candidate_1753013510_IMG_20220407_170814_896.jpg'),
(24, 3, 10, 4, 'hello', '2025-07-20 22:17:01', 'candidate_1753049821_IMG_20220407_170814_896.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `election_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('upcoming','active','ended') DEFAULT 'upcoming',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `published` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`election_id`, `title`, `description`, `status`, `start_date`, `end_date`, `created_at`, `published`) VALUES
(3, 'SUG 2025', 'SUG Election', 'ended', '2025-07-20 00:00:00', '2025-07-20 22:07:00', '2025-07-20 11:43:32', 1),
(4, 'Primary Election', 'Primaries', 'ended', '2025-07-20 23:03:00', '2025-07-22 00:04:00', '2025-07-20 22:05:12', 0),
(5, 'SUG 2026', 'SUG Election', 'upcoming', '2026-01-19 00:00:00', '2026-01-21 00:00:00', '2025-07-23 07:20:23', 0);

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `position_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `max_selectable` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`position_id`, `election_id`, `title`, `max_selectable`) VALUES
(5, 3, 'SUG President', 1),
(6, 3, 'SUG Vice President', 1),
(7, 3, 'Secretary General', 1),
(8, 3, 'Treasurer', 1),
(9, 3, 'Sport Director', 1),
(10, 4, 'Welfare Person', 1);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` int(100) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `othername` varchar(100) NOT NULL,
  `sex` varchar(100) NOT NULL,
  `mat_no` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `department` varchar(100) NOT NULL,
  `level` varchar(100) NOT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `code_expiry` datetime DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `surname`, `othername`, `sex`, `mat_no`, `email`, `department`, `level`, `verification_code`, `code_expiry`, `is_verified`) VALUES
(1, 1717307284, 'Abu', 'Silifah', 'female', 'ICT/125230364', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(2, 1717307560, 'Abu', 'Peter Emmanuel', 'male', 'ICT/125230657', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(3, 1717307625, 'Adamu', 'Prosper', 'male', 'ICT/125230015', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(4, 1717307851, 'Adebayo', 'Thompson Oke', 'male', 'ICT/125230586', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(5, 1717307937, 'Adeche', 'John', 'male', 'ICT/125230822', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(6, 1717308026, 'Ajayi', 'Temitope Elizabeth ', 'female', 'ICT/125230636', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(7, 1717308092, 'Ernest', 'Happy', 'male', 'ICT/125230274', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(8, 1717308136, 'Ehimen', 'Miracle', 'female', 'ICT/125230412', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(9, 1717308178, 'Francis', 'King', 'male', 'ICT/125230413', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(10, 1717308265, 'Gabriel', 'Adewumi success', 'female', 'ICT/125230941', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(11, 1717308326, 'Ezoba', 'Osarodion Emmanuel', 'male', 'ICT/125230548', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(12, 1717308458, 'Elimigbe', 'Victory', 'female', 'ICT/125230923', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(13, 1717308517, 'Hassan', 'Abdulhameed', 'male', 'ICT/125230798', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(14, 1717308644, 'Ezike', 'Paul', 'male', 'ICT/125230531', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(15, 1717308690, 'Fabode', 'Victor', 'male', 'ICT/125230001', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(16, 1717308725, 'Eromosele', 'Joshua', 'male', 'ICT/125230199', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(17, 1717308788, 'Ifenowo', 'Abigail', 'female', 'ICT/125230341', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(18, 1717308950, 'Musa', 'Ganiyu', 'male', 'ICT/125230421', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(19, 1717309009, 'Oladepo', 'Success', 'female', 'ICT/125230593', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(20, 1717309049, 'Pius', 'Joshua', 'male', 'ICT/125230939', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(21, 1717309110, 'Shaibu', 'Emmanuel Omoti', 'male', 'ICT/125230637', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(22, 1717309196, 'Uneze', 'Gracious', 'female', 'ICT/125230267', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(23, 1717309276, 'Sanusi', 'Kelvin Sanusi', 'male', 'ICT/125230344', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(24, 1717309318, 'Okon', 'Destiny', 'male', 'ICT/125230891', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(25, 1717309387, 'Musa', 'Holiness', 'female', 'ICT/125230518', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(26, 1717309439, 'Mbonu', 'Miracle', 'male', 'ICT/125230562', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(27, 1717309526, 'Iyere', 'Angel', 'female', 'ICT/125230818', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(28, 1717309566, 'Dania', 'Favour', 'female', 'ICT/125230797', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(29, 1717309648, 'Bello', 'Imran Peace', 'male', 'ICT/125230700', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(30, 1717309753, 'Chime', 'Destiny', 'male', 'ICT/125230086', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(31, 1717309834, 'Alaba', 'Emmanuel', 'male', 'ICT/125230062', NULL, 'computer science', 'nd1', NULL, NULL, 0),
(32, 1717310052, 'Abiodun', 'Ojo', 'male', 'ICT/125220300', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(33, 1717310127, 'Abu', 'Shaka', 'male', 'ICT/225220655', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(34, 1717310170, 'Adeoye', 'Peace Modupe', 'female', 'ICT/125220624', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(35, 1717310360, 'Abudu', 'Hassan', 'male', 'ICT/125220380', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(36, 1717310416, 'Aduku', 'Lawrence', 'male', 'ICT/125220801', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(37, 1717310467, 'Andrew', 'Caleb', 'male', 'ICT/125220326', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(38, 1717310526, 'David', 'Osaretin Hope', 'female', 'ICT/125220576', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(39, 1717310560, 'Eleta', 'Victory', 'female', 'ICT/125220079', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(40, 1717310606, 'Friday', 'Nosa', 'male', 'ICT/125220427', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(41, 1717310645, 'Idris', 'Destiny Chinedu', 'male', 'ICT/125220074', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(42, 1717310709, 'Isaac', 'Omayoza', 'female', 'ICT/125220742', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(43, 1717310741, 'Ismaila', 'Yusuf', 'male', 'ICT/125220428', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(44, 1717310773, 'John', 'Michael', 'male', 'ICT/125220070', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(45, 1717310817, 'Momoh', 'Azeez', 'male', 'ICT/125220350', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(46, 1717310847, 'Musa', 'Aliyat', 'female', 'ICT/125220699', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(47, 1717310900, 'Oboh', 'Emmanuel', 'male', 'ICT/125220812', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(48, 1717310941, 'Ojo', 'Emmanuel', 'male', 'ICT/125220544', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(49, 1717311012, 'OKOYOMON ', 'JOSEPHINE', 'female', 'ICT/125220009', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(50, 1717311049, 'Paul', 'Isreal', 'male', 'ICT/125220823', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(51, 1717311152, 'Ridwan', 'Rasheed', 'male', 'ICT/125230752', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(52, 1717311189, 'Victor', 'David', 'male', 'ICT/125220016', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(53, 1717311226, 'Sanni', 'Precious', 'female', 'ICT/125220513', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(54, 1717311278, 'Yakubu', 'Nefisat', 'female', 'ICT/125220336', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(55, 1717311335, 'Sidi', 'Gift', 'female', 'ICT/125220269', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(56, 1717311376, 'Owoyele', 'Timileyin', 'male', 'ICT/125220131', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(57, 1717311431, 'Musa', 'Adijat Taiwo', 'female', 'ICT/125220385', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(58, 1717311470, 'Martins', 'Paul', 'male', 'ICT/125220318', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(59, 1717311508, 'Igbi', 'Hope', 'male', 'ICT/125220739', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(60, 1717311575, 'Benson', 'Nelson', 'male', 'ICT/125220021', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(61, 1717311625, 'Ailodion', 'Victor', 'male', 'ICT/125220803', NULL, 'computer science', 'nd2', NULL, NULL, 0),
(62, 1717311994, 'Adamu', 'Aishat', 'female', 'ICT/2252300003', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(63, 1717312050, 'Afojie', 'Jacob', 'male', 'ICT/2252300408', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(64, 1717312113, 'Agana', 'Maxwell', 'male', 'ICT/2252300015', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(65, 1717312169, 'Bash', 'Jennifer', 'female', 'ICT/2252300082', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(66, 1717312209, 'Ayuba', 'Monday', 'male', 'ICT/2252300513', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(67, 1717312252, 'Bello', 'Faiza', 'female', 'ICT/2252300848', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(68, 1717312295, 'Charles', 'Wisdom', 'male', 'ICT/2252300560', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(69, 1717312332, 'Chinoso', 'Barnabas', 'male', 'ICT/2252300061', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(70, 1717312368, 'Dania', 'Augustine', 'male', 'ICT/2252300384', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(71, 1717312409, 'Ebenezer', 'Bright', 'male', 'ICT/2252300083', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(72, 1717312450, 'Ejovi', 'Joy', 'female', 'ICT/2252300297', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(73, 1717312496, 'Felix', 'David', 'male', 'ICT/2252300214', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(74, 1717312555, 'Iboboli', 'Abigail', 'female', 'ICT/2252300169', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(75, 1717312598, 'Ikegu', 'Yoma', 'male', 'ICT/2252300481', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(76, 1717312650, 'Jackson', 'david', 'male', 'ICT/2252300004', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(77, 1717312695, 'Kalu', 'Ifeoma', 'female', 'ICT/2252300909', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(78, 1717312777, 'Matthew', 'Blessing', 'female', 'ICT/2252300277', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(79, 1717312811, 'Ogio', 'Miracle', 'male', 'ICT/2252300009', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(80, 1717312854, 'Ojo', 'Daniel', 'male', 'ICT/2252300115', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(81, 1717312900, 'Omugo', 'Miracle', 'female', 'ICT/2252300668', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(82, 1717312941, 'Salami', 'Saidat', 'female', 'ICT/2252300483', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(83, 1717312977, 'Saiki', 'Wisdom', 'male', 'ICT/2252300373', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(84, 1717313021, 'Sunday', 'Godstime', 'male', 'ICT/2252300889', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(85, 1717313058, 'Simon', 'Precious', 'male', 'ICT/225230821', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(86, 1717313097, 'Umoru', 'Jaribu', 'male', 'ICT/2252300189', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(87, 1717313153, 'Jolly', 'wisdom', 'male', 'ICT/2252300007', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(88, 1717313176, 'Jolly', 'Promise', 'male', 'ICT/2252300322', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(89, 1717313251, 'Elesin', 'Joy Etana', 'female', 'ICT/2252300817', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(90, 1717313342, 'Olomu', 'Gift Efe', 'male', 'ICT/2252300451', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(91, 1717313406, 'Amadin', 'David', 'male', 'ICT/2252300247', NULL, 'computer science', 'hnd1', NULL, NULL, 0),
(92, 1717313634, 'Abass', 'Jamaludeen', 'male', 'ICT/2252290090', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(93, 1717313693, 'Abraham', 'Ruth Osas', 'female', 'ICT/2252290491', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(94, 1717313749, 'Adesigbin', 'Ayoola Najeem', 'male', 'ICT/2252290315', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(95, 1717313785, 'Ahamefuna', 'Promise', 'male', 'ICT/2252290320', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(96, 1717313810, 'Inetiabor', 'Clement', 'male', 'ICT/2252290210', 'clementsamuel679@gmail.com', 'computer science', 'hnd2', NULL, NULL, 0),
(97, 1717313835, 'Isaac', 'Samuel', 'male', 'ICT/2252290296', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(98, 1717313870, 'Amedu', 'Abidemi Daniel', 'male', 'ICT/2252290641', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(99, 1717313898, 'Geli', 'Ilabeshi Friday', 'male', 'ICT/2252290640', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(100, 1717313929, 'Imasuen', 'Daisy Akugbe', 'female', 'ICT/2252290332', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(101, 1717313966, 'Ajayi', 'Deborah', 'female', 'ICT/2252290115', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(102, 1717314040, 'Akande', 'Lucky', 'male', 'ICT/2252290537', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(103, 1717314062, 'Aliu', 'Sherifat', 'female', 'ICT/2252290098', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(104, 1717314116, 'Aliu', 'Saliu', 'male', 'ICT/2252290331', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(105, 1717314143, 'Braimah', 'Dauda', 'male', 'ICT/2252290489', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(106, 1717314190, 'Bello', 'Faruk', 'male', 'ICT/2252290345', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(107, 1717314247, 'Diepiriye', 'mercy', 'female', 'ICT/2252290584', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(108, 1717314291, 'Femi', 'Wilfred', 'male', 'ICT/2252290654', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(109, 1717314314, 'Hassan', 'Faruk', 'male', 'ICT/2252290013', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(110, 1717314376, 'Ibrahim', 'Habibat', 'female', 'ICT/2252290295', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(111, 1717314403, 'Idon', 'Mike', 'male', 'ICT/2252290032', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(112, 1717314475, 'Nwodo', 'Jude Obinna', 'male', 'ICT/2252290052', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(113, 1717314544, 'Momodu', 'Joshua', 'male', 'ICT/2252290289', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(114, 1717314572, 'Mukolo', 'Jessy', 'male', 'ICT/2252290323', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(115, 1717314647, 'Mamudu', 'Mariam Treasure', 'female', 'ICT/2252290179', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(116, 1717314678, 'Odah', 'Victory', 'female', 'ICT/2252290164', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(117, 1717314800, 'Otsu', 'Moses', 'male', 'ICT/2252290056', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(118, 1717314836, 'Ujong', 'Faith', 'female', 'ICT/2252290066', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(119, 1717314899, 'Omoaghe', 'Gift', 'female', 'ICT/2252290521', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(120, 1717314925, 'Omoregie', 'Great', 'male', 'ICT/2252290531', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(121, 1717314966, 'Okon', 'Esther', 'female', 'ICT/2252290152', NULL, 'computer science', 'hnd2', NULL, NULL, 0),
(122, 1717315121, 'Abbass', 'Wisdom', 'male', 'ICT/113230127', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(123, 1717315183, 'Abdulkareem', 'Halimat', 'female', 'ICT/113230329', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(124, 1717315223, 'Abu', 'Peace', 'female', 'ICT/113230997', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(125, 1717315273, 'Abugu', 'Amaka', 'female', 'ICT/113230245', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(126, 1717315313, 'Adams', 'Victor', 'male', 'ICT/113230086', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(127, 1717315354, 'Adebudo', 'Queen', 'female', 'ICT/113230685', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(128, 1717315417, 'Adejumo', 'Samson', 'male', 'ICT/113230273', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(129, 1717315457, 'Adudu', 'Favour', 'female', 'ICT/113230641', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(130, 1717315497, 'Adeniyi', 'Eunice', 'female', 'ICT/113230189', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(131, 1717315552, 'Aliu', 'Zainab', 'female', 'ICT/113230584', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(132, 1717315597, 'Aminu', 'Destiny', 'male', 'ICT/113230844', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(133, 1717315672, 'Anthony', 'Princess', 'female', 'ICT/113230253', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(134, 1717315712, 'Bello', 'Precious', 'female', 'ICT/113230030', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(135, 1717315760, 'Buhari', 'Bilikis', 'female', 'ICT/113230737', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(136, 1717315799, 'Dania', 'Favour', 'female', 'ICT/113230903', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(137, 1717315843, 'Dauda', 'Fatima', 'female', 'ICT/113230322', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(138, 1717315895, 'Efe', 'Favour lizzy', 'female', 'ICT/113230398', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(139, 1717315941, 'Ekundayo', 'Juliet', 'female', 'ICT/113230221', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(140, 1717315990, 'Emperor', 'Blessing', 'female', 'ICT/113230156', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(141, 1717316040, 'Eyo', 'Deborah', 'female', 'ICT/113230436', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(142, 1717316081, 'Gideon', 'Ezekiel', 'male', 'ICT/113230621', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(143, 1717316159, 'George', 'Goodluck', 'male', 'ICT/113230101', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(144, 1717316204, 'Haruna', 'Safiyah', 'female', 'ICT/113230172', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(145, 1717316249, 'Edode', 'Daniel', 'male', 'ICT/113230031', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(146, 1717316287, 'Idris', 'Rashidat', 'female', 'ICT/113230228', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(147, 1717316327, 'Imaku', 'Gift', 'female', 'ICT/113230105', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(148, 1717316368, 'Isaac', 'Success', 'male', 'ICT/113230331', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(149, 1717316407, 'Isaac', 'Gift', 'female', 'ICT/113230456', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(150, 1717316475, 'Monday', 'Blessing', 'female', 'ICT/113230582', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(151, 1717316522, 'Oboh', 'Joshua', 'male', 'ICT/113230755', NULL, 'mass communication', 'nd1', NULL, NULL, 0),
(152, 1717316596, 'Abu', 'Theresa', 'female', 'ICT/113220618', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(153, 1717316778, 'Adele', 'Peace', 'female', 'ICT/113220890', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(154, 1717316825, 'Adele', 'Paul', 'male', 'ICT/113220967', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(155, 1717316893, 'Adamu', 'Selimat', 'female', 'ICT/113220209', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(156, 1717316923, 'Adudu', 'Evelyn', 'female', 'ICT/113220010', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(157, 1717316984, 'Agu', 'Gift', 'female', 'ICT/113220905', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(158, 1717317041, 'Aigbe', 'Divine', 'male', 'ICT/113220790', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(159, 1717317083, 'Ajayi', 'Kemi', 'female', 'ICT/113220652', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(160, 1717317127, 'Alex', 'Juliet', 'female', 'ICT/113220345', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(161, 1717317167, 'Alfa', 'Glory', 'female', 'ICT/113220204', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(162, 1717317214, 'Audu', 'John', 'male', 'ICT/113220597', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(163, 1717317280, 'Ayedun', 'Jumoke', 'female', 'ICT/113220225', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(164, 1717317339, 'Aziza', 'Josephine', 'female', 'ICT/113220089', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(165, 1717317381, 'Bayo', 'Deborah', 'female', 'ICT/113220637', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(166, 1717317421, 'Bello', 'Ruth', 'female', 'ICT/113220216', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(167, 1717317475, 'Braimah', 'Aishat', 'female', 'ICT/113220633', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(168, 1717317519, 'Dania', 'Ruth', 'female', 'ICT/113220059', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(169, 1717317563, 'Edeki', 'Victor', 'male', 'ICT/113220530', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(170, 1717317613, 'Eze', 'Chiamaka', 'female', 'ICT/113220960', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(171, 1717317664, 'Goodluck', 'Faith', 'female', 'ICT/113220039', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(172, 1717317714, 'Idode', 'Ruth', 'female', 'ICT/113220860', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(173, 1717317765, 'Isaac', 'Joy', 'female', 'ICT/113220218', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(174, 1717317819, 'Jamani', 'Hope', 'female', 'ICT/113220876', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(175, 1717317910, 'Luke', 'Favour', 'male', 'ICT/113220622', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(176, 1717317957, 'Lawani', 'Glory anita', 'female', 'ICT/113220691', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(177, 1717318004, 'Monday', 'Happy', 'female', 'ICT/113220827', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(178, 1717318045, 'Musa', 'Zainab', 'female', 'ICT/113220630', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(179, 1717318089, 'Oboh', 'Elizabeth', 'female', 'ICT/113220747', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(180, 1717318141, 'Ojo', 'Endurance', 'male', 'ICT/113220147', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(181, 1717318219, 'Stephen', 'Luke', 'male', 'ICT/113220834', NULL, 'mass communication', 'nd2', NULL, NULL, 0),
(182, 1717318367, 'Abdullai', 'Saidat', 'female', 'ICT/2132390808', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(183, 1717318428, 'Alfred', 'Angela', 'female', 'ICT/2132390543', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(184, 1717318498, 'Aziza', 'Progress', 'female', 'ICT/2132390115', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(185, 1717318543, 'Balogun', 'Charity', 'female', 'ICT/2132390824', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(186, 1717318585, 'Danladi', 'Aishat', 'female', 'ICT/2132390039', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(187, 1717318633, 'Egbon', 'Blessing', 'female', 'ICT/2132390331', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(188, 1717318681, 'Ogala', 'Ella', 'female', 'ICT/2132390518', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(189, 1717318733, 'Okolo', 'Raymond', 'male', 'ICT/2132390142', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(190, 1717318781, 'Soji', 'Sarah Joy', 'female', 'ICT/2132390414', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(191, 1717318860, 'Olorunda', 'Favour', 'female', 'ICT/2132390101', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(192, 1717318915, 'Kingsley', 'Priscilla', 'female', 'ICT/2132390076', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(193, 1717318969, 'Ibitoye', 'Bunmi', 'female', 'ICT/2132390560', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(194, 1717319017, 'Momodu', 'Waliyat', 'female', 'ICT/2132390363', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(195, 1717319130, 'Ibrahim', 'Mohammed', 'male', 'ICT/2132390412', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(196, 1717319176, 'Emoefe', 'Vera', 'female', 'ICT/2132390237', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(197, 1717319242, 'John', 'Christabel', 'female', 'ICT/2132390038', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(198, 1717319294, 'Philip', 'Gift', 'female', 'ICT/2132390822', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(199, 1717319340, 'Shaka', 'Hindat', 'female', 'ICT/2132390148', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(200, 1717319388, 'Momoh', 'Jennifer', 'female', 'ICT/2132390150', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(201, 1717319440, 'Ejim', 'Margaret', 'female', 'ICT/2132390245', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(202, 1717319513, 'Nwafor', 'Grace', 'female', 'ICT/2132390662', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(203, 1717319579, 'Edward', 'Benedicta', 'female', 'ICT/2132390498', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(204, 1717319704, 'Andrew', 'Juliet', 'female', 'ICT/2132390709', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(205, 1717319773, 'Adewole', 'Victoria', 'female', 'ICT/2132390388', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(206, 1717319843, 'Ehkosun', 'Joy', 'female', 'ICT/2132390342', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(207, 1717319897, 'Ayuba', 'Nana', 'female', 'ICT/2132390104', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(208, 1717319972, 'Okocha', 'Agatha', 'female', 'ICT/2132390037', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(209, 1717320041, 'Okeke', 'Hope', 'female', 'ICT/2132390432', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(210, 1717320097, 'Oghwe', 'Promise', 'male', 'ICT/2132390649', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(211, 1717320160, 'Akanbi', 'Oluwaseun', 'female', 'ICT/2132390300', NULL, 'mass communication', 'hnd1', NULL, NULL, 0),
(212, 1717321622, 'Abass', 'Rukayat', 'female', 'ICT/2132270434', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(213, 1717321651, 'Abibi', 'Suleman', 'male', 'ICT/2132270625', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(214, 1717321710, 'Abubakar', 'Aminat', 'female', 'ICT/2132270565', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(215, 1717321738, 'Adomoh', 'Isaac', 'male', 'ICT/2132270069', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(216, 1717321763, 'Agene', 'Mary', 'female', 'ICT/2132270234', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(217, 1717321793, 'Ahmed', 'Nana', 'female', 'ICT/2132270064', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(218, 1717321821, 'Alabi', 'Oluwakemi', 'female', 'ICT/2132270511', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(219, 1717321870, 'Alasa', 'Aishat', 'female', 'ICT/2132270125', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(220, 1717321889, 'Aliu', 'Hope', 'female', 'ICT/2132270191', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(221, 1717321918, 'Alfred', 'Rume', 'male', 'ICT/2132270514', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(222, 1717321944, 'Amos', 'Happiness', 'female', 'ICT/2132270231', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(223, 1717321971, 'Bamidele', 'Olajide', 'male', 'ICT/2132270009', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(224, 1717321998, 'Benjamin', 'Blessing', 'female', 'ICT/2132270857', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(225, 1717322029, 'Chamber', 'Deborah', 'female', 'ICT/2132270202', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(226, 1717322054, 'Clark', 'Faith', 'female', 'ICT/2132270359', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(227, 1717322106, 'Cyril', 'Sophia', 'female', 'ICT/2132270982', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(228, 1717322126, 'David', 'Testify', 'female', 'ICT/2132270350', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(229, 1717322161, 'Dennis', 'Diana', 'female', 'ICT/2132270131', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(230, 1717322200, 'Duru', 'Godspower', 'male', 'ICT/2132270281', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(231, 1717322232, 'Edafe', 'Kelvin', 'male', 'ICT/2132270198', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(232, 1717322265, 'Eya', 'Paulina', 'female', 'ICT/2132270214', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(233, 1717322306, 'Goodluck', 'Philip', 'male', 'ICT/2132270528', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(234, 1717322352, 'Israel', 'Precious', 'female', 'ICT/2132270276', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(235, 1717322383, 'Itomo', 'Mercy', 'female', 'ICT/2132270250', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(236, 1717322417, 'Kabiru', 'Halimat', 'female', 'ICT/2132270373', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(237, 1717322444, 'Izomo', 'Gift', 'female', 'ICT/2132270550', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(238, 1717322475, 'Lucky', 'Favour', 'female', 'ICT/2132270367', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(239, 1717322504, 'Momoh', 'Winifred', 'female', 'ICT/2132270377', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(240, 1717322532, 'Moses', 'Victor', 'male', 'ICT/2132270449', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(241, 1717322561, 'Obashi', 'Ugochi', 'female', 'ICT/2132270016', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(242, 1717322595, 'Ojo', 'Precious', 'female', 'ICT/2132270536', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(243, 1717322626, 'Oni', 'Sandra', 'female', 'ICT/2132270566', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(244, 1717322662, 'Otigho', 'Victor', 'male', 'ICT/2132270489', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(245, 1717322688, 'Paul', 'Henry', 'male', 'ICT/2132270074', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(246, 1717322718, 'Sani', 'Gift', 'female', 'ICT/2132270419', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(247, 1717322748, 'Taiwo', 'Mary', 'female', 'ICT/2132270981', NULL, 'mass communication', 'hnd2', NULL, NULL, 0),
(248, 1717323054, 'Abudu', 'Mariam', 'female', 'ICT/121230071', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(249, 1717323094, 'Akande', 'Peter', 'male', 'ICT/121230249', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(250, 1717323123, 'Aliu', 'Happiness', 'female', 'ICT/121230289', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(251, 1717323154, 'Ayo', 'Augustina', 'male', 'ICT/121230306', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(252, 1717323182, 'Bashiru', 'Favour', 'female', 'ICT/121230101', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(253, 1717323215, 'Bassey', 'Peace', 'female', 'ICT/121230246', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(254, 1717323245, 'Dada', 'Goodness', 'female', 'ICT/121230251', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(255, 1717323281, 'Dauda', 'Peter', 'male', 'ICT/121230008', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(256, 1717323317, 'Dirisu', 'Marvelous', 'male', 'ICT/121230169', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(257, 1717323347, 'Gatha', 'Gift', 'female', 'ICT/121230206', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(258, 1717323387, 'Habib', 'Simbiat', 'female', 'ICT/121230400', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(259, 1717323422, 'Enike', 'Precious', 'female', 'ICT/121230158', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(260, 1717323454, 'Ibrahim', 'Sherifat', 'female', 'ICT/121230426', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(261, 1717323502, 'Idodo', 'Joseph', 'male', 'ICT/121230419', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(262, 1717323541, 'Isaac', 'Gift', 'female', 'ICT/121230430', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(263, 1717323613, 'Inotu', 'Victory', 'female', 'ICT/121230335', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(264, 1717323649, 'Isah', 'Awawu', 'female', 'ICT/121230116', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(265, 1717323701, 'Israel', 'Amaka Glory', 'female', 'ICT/1212300028', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(266, 1717323739, 'John', 'Michael', 'male', 'ICT/121230354', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(267, 1717323775, 'Malik', 'Joy', 'female', 'ICT/121230295', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(268, 1717323805, 'Lucky', 'Christiana', 'female', 'ICT/121230361', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(269, 1717323843, 'Kingsley', 'Goodnews', 'male', 'ICT/121230280', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(270, 1717323879, 'Obi', 'Favour', 'female', 'ICT/121230058', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(271, 1717323939, 'Odidih', 'Monica', 'female', 'ICT/121230420', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(272, 1717323985, 'Iyoko', 'Esther', 'female', 'ICT/121230139', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(273, 1717324024, 'Peter', 'Dominion', 'male', 'ICT/121230061', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(274, 1717324057, 'Shaka', 'Faridah', 'female', 'ICT/121230026', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(275, 1717324091, 'Sado', 'Favour', 'female', 'ICT/121230266', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(276, 1717324142, 'Timothy', 'Gift', 'female', 'ICT/121230244', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(277, 1717324183, 'Sunday', 'Blessing', 'female', 'ICT/121230141', NULL, 'Office Technology', 'nd1', NULL, NULL, 0),
(278, 1717324353, 'Amos', 'Vivian', 'female', 'ICT/121220207', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(279, 1717324439, 'Anthony', 'Favour', 'female', 'ICT/121220138', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(280, 1717324469, 'Adamu', 'Mariam', 'female', 'ICT/121220069', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(281, 1717324492, 'Gabriel', 'Joy', 'female', 'ICT/121220248', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(282, 1717324531, 'Christopher', 'James', 'male', 'ICT/121220281', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(283, 1717324565, 'Deji', 'ThankGod', 'male', 'ICT/121220001', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(284, 1717324591, 'Ewan', 'Helen', 'female', 'ICT/121220223', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(285, 1717324621, 'Jerome', 'Mercy', 'female', 'ICT/121220214', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(286, 1717324650, 'Idodo', 'Destiny', 'male', 'ICT/121220094', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(287, 1717324676, 'Inusa', 'Precious', 'female', 'ICT/121220246', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(288, 1717324703, 'James', 'Emmanuel', 'male', 'ICT/121220011', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(289, 1717324733, 'Joseph', 'Blessing', 'male', 'ICT/121220029', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(290, 1717324763, 'John', 'Georgina', 'female', 'ICT/121220225', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(291, 1717324801, 'Obifah', 'Esther', 'female', 'ICT/121220075', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(292, 1717324829, 'Okoye', 'Gift', 'female', 'ICT/121220234', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(293, 1717324859, 'Omoniyi', 'Godwin', 'male', 'ICT/121220251', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(294, 1717324890, 'Oluwaseun', 'Favour', 'female', 'ICT/121220042', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(295, 1717324991, 'Onah', 'Chioma', 'female', 'ICT/121220012', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(296, 1717325018, 'Samuel', 'Blessing', 'female', 'ICT/121220077', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(297, 1717325052, 'Peter', 'Favour', 'female', 'ICT/121220224', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(298, 1717325083, 'Saliu', 'Faridat', 'female', 'ICT/121220009', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(299, 1717325115, 'Robert', 'Zion', 'female', 'ICT/121220226', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(300, 1717325170, 'Pius', 'Faith', 'female', 'ICT/121220502', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(301, 1717325198, 'Samson', 'Miracle', 'female', 'ICT/121220141', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(302, 1717325222, 'Simon', 'Hope', 'female', 'ICT/121220280', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(303, 1717325247, 'Samuel', 'Tina', 'female', 'ICT/121220218', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(304, 1717325303, 'Soya', 'Favour', 'female', 'ICT/121220196', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(305, 1717325348, 'Sunday', 'Peace', 'female', 'ICT/121220231', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(306, 1717325393, 'Oboh', 'Wisdom', 'male', 'ICT/121220275', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(307, 1717325430, 'Braimah', 'James', 'male', 'ICT/121220235', NULL, 'Office Technology', 'nd2', NULL, NULL, 0),
(308, 1717325524, 'Abass', 'Chidera', 'female', 'ICT/2212380226', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(309, 1717325572, 'Adeleye', 'Jumoke', 'female', 'ICT/2212300087', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(310, 1717325608, 'Abgaje', 'Rita', 'female', 'ICT/2212300168', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(311, 1717325636, 'Agbo', 'Jennifer', 'female', 'ICT/2212300110', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(312, 1717325670, 'Anthony', 'Abigail', 'female', 'ICT/2212300478', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(313, 1717325702, 'Aliu', 'Happiness', 'female', 'ICT/2212300032', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(314, 1717325742, 'Alegunleko', 'Emmanuel', 'male', 'ICT/2212300183', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(315, 1717325773, 'Ariola', 'Comfort', 'female', 'ICT/2212300468', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(316, 1717325802, 'Ayo', 'Habibat', 'female', 'ICT/2212300376', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(317, 1717325829, 'Bello', 'Wisdom', 'female', 'ICT/2212300617', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(318, 1717325868, 'Badmus', 'Razaki', 'male', 'ICT/2212300254', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(319, 1717325920, 'Braimah', 'Latifat', 'female', 'ICT/2212300556', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(320, 1717325950, 'Dako', 'Maris', 'female', 'ICT/221230055', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(321, 1717325984, 'Dickson', 'Favour', 'female', 'ICT/2212300309', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(322, 1717326012, 'Duna', 'Ahmed', 'male', 'ICT/2212300364', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(323, 1717326049, 'Ejeka', 'Chioma', 'female', 'ICT/2212300374', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(324, 1717326089, 'Eze', 'Glory', 'female', 'ICT/2212300533', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(325, 1717326158, 'Folorunsho', 'Shola', 'male', 'ICT/2212300132', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(326, 1717326186, 'Francis', 'Joy', 'female', 'ICT/2212300368', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(327, 1717326366, 'Imaru', 'Glory', 'female', 'ICT/2212300470', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(328, 1717326405, 'Isah', 'Ibrahim', 'male', 'ICT/2212300285', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(329, 1717326435, 'Israel', 'success', 'male', 'ICT/2212300190', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(330, 1717326466, 'Iyoha', 'Anita', 'female', 'ICT/2212300336', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(331, 1717326499, 'Kayode', 'Olanike', 'male', 'ICT/2212300048', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(332, 1717326538, 'Lawani', 'Precious', 'male', 'ICT/2212300250', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(333, 1717326573, 'Malik', 'Tawa', 'female', 'ICT/2212300375', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(334, 1717326608, 'Odili', 'Ijeoma', 'female', 'ICT/2212300462', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(335, 1717326673, 'Oni', 'Josephine', 'female', 'ICT/2212300145', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(336, 1717326709, 'Pius', 'Loveth', 'female', 'ICT/2212300127', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(337, 1717326742, 'Salaki', 'Destiny', 'male', 'ICT/2212300018', NULL, 'Office Technology', 'hnd1', NULL, NULL, 0),
(338, 1717326952, 'Abu', 'Mariam', 'female', 'ICT/2212290237', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(339, 1717327009, 'Abisoye', 'Mercy', 'female', 'ICT/2212290119', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(340, 1717329727, 'Ajakaiye', 'Charity', 'female', 'ICT/2212290120', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(341, 1717330093, 'Ajayi', 'Mary', 'female', 'ICT/2212290266', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(342, 1717330129, 'Alabi', 'Oluwabukola', 'female', 'ICT/2212290182', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(343, 1717330160, 'Adeniyi', 'Elizabeth', 'female', 'ICT/2212290268', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(344, 1717330193, 'Aigbe', 'Victory', 'female', 'ICT/2212290539', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(345, 1717330221, 'Amedu', 'Victory', 'female', 'ICT/2212290107', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(346, 1717330265, 'Bayode', 'Charity', 'female', 'ICT/2212290026', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(347, 1717330290, 'Balogun', 'Ajara', 'female', 'ICT/2212290453', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(348, 1717330620, 'Braimah', 'Faith', 'female', 'ICT/2212290057', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(349, 1717330654, 'Dazumi', 'Aminat', 'female', 'ICT/2212290039', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(350, 1717330685, 'Felix', 'Lucky', 'male', 'ICT/2212290279', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(351, 1717330717, 'Gabriel', 'Innocent', 'male', 'ICT/2212290028', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(352, 1717330744, 'Ibrahim', 'Aris', 'female', 'ICT/2212290212', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(353, 1717330779, 'Imoni', 'Mary', 'female', 'ICT/2212290179', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(354, 1717330802, 'Isah', 'Adijat', 'female', 'ICT/2212290102', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(355, 1717330831, 'James', 'Mary', 'female', 'ICT/2212290270', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(356, 1717330861, 'Jerome', 'Joan', 'female', 'ICT/2212290184', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(357, 1717330891, 'Joseph', 'Bose', 'female', 'ICT/2212290244', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(358, 1717330917, 'Julius', 'Bridget', 'female', 'ICT/2212290067', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(359, 1717330967, 'Momodu', 'Ramat', 'female', 'ICT/2212290245', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(360, 1717330998, 'Odion', 'Patience', 'female', 'ICT/2212290071', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(361, 1717331033, 'Ojo', 'Ruth', 'female', 'ICT/2212290087', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(362, 1717331066, 'Emmanuel', 'Lucky', 'male', 'ICT/2212290340', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(363, 1717331095, 'Paul', 'Blessing', 'female', 'ICT/2212290256', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(364, 1717331142, 'Umoru', 'Kadijat', 'female', 'ICT/2212290177', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(365, 1717331174, 'Yusuf', 'Fatimah', 'female', 'ICT/2212290881', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(366, 1717331220, 'Okoye', 'Mary', 'female', 'ICT/2212290149', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(367, 1717331246, 'Maka', 'Endurance', 'female', 'ICT/2212290318', NULL, 'Office Technology', 'hnd2', NULL, NULL, 0),
(368, 1717331334, 'Adams', 'Justice', 'male', 'ICT/122230109', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(369, 1717331375, 'Ahmed', 'Jessica', 'female', 'ICT/122230108', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(370, 1717331405, 'David', 'Elizabeth', 'female', 'ICT/122230080', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(371, 1717331442, 'Agene', 'Priscilla', 'female', 'ICT/122230099', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(372, 1717331469, 'Clement', 'Emmanuel', 'male', 'ICT/122230077', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(373, 1717331503, 'Edafe', 'Cynthia', 'female', 'ICT/122230103', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(374, 1717331553, 'Ehimen', 'Favour', 'female', 'ICT/122230071', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(375, 1717331585, 'Ejaye', 'Faith', 'female', 'ICT/122230073', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(376, 1717331614, 'Sado', 'Jeremiah', 'male', 'ICT/122230117', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(377, 1717331649, 'Salawu', 'gift', 'female', 'ICT/122230112', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(378, 1717331689, 'Ezike', 'Divine', 'female', 'ICT/122230038', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(379, 1717331838, 'Afuaman', 'Success', 'male', 'ICT/122230092', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(380, 1717331889, 'Amodu', 'Success', 'female', 'ICT/122230098', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(381, 1717331934, 'Durojaye', 'Godswill', 'male', 'ICT/122230018', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(382, 1717332011, 'Chibuogwu', 'Praise', 'female', 'ICT/122230084', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(383, 1717332081, 'Edijala', 'Benedicta', 'female', 'ICT/122230062', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(384, 1717332192, 'Ebosele', 'Cynthia', 'female', 'ICT/122230111', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(385, 1717332264, 'Ebhalemen', 'Blessed', 'male', 'ICT/122230102', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(386, 1717332320, 'Egbuke', 'Henritta', 'female', 'ICT/122230072', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(387, 1717332378, 'Eghieye', 'Favour', 'female', 'ICT/122230063', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(388, 1717332412, 'Jonathan', 'Joy', 'female', 'ICT/122230100', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(389, 1717332458, 'Ogah', 'Silas', 'male', 'ICT/122230110', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(390, 1717332540, 'Etusi', 'Precious', 'female', 'ICT/122230106', NULL, 'statistics', 'nd1', NULL, NULL, 0),
(391, 1717332622, 'Ebegbe', 'Blessing', 'female', 'ICT/122220136', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(392, 1717332657, 'Amedu', 'Khadijat', 'female', 'ICT/122220127', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(393, 1717332701, 'Arizugo', 'Franklin', 'male', 'ICT/122220117', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(394, 1717332817, 'Balogun', 'Jennifer', 'female', 'ICT/122220524', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(395, 1717332853, 'Ibrahim', 'Maruff', 'male', 'ICT/122220115', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(396, 1717332889, 'Idris', 'Confidence', 'male', 'ICT/122220121', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(397, 1717332938, 'Martins', 'Shedrack', 'male', 'ICT/122220131', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(398, 1717332972, 'Nwabueze', 'Promise', 'male', 'ICT/122220522', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(399, 1717333019, 'Momoh', 'Iyanu', 'female', 'ICT/122220135', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(400, 1717333056, 'Momoh', 'Kabiru', 'female', 'ICT/122220139', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(401, 1717333089, 'Monday', 'Favour', 'female', 'ICT/122220134', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(402, 1717333787, 'Olorunda', 'Peter', 'male', 'ICT/122220002', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(403, 1717333815, 'Ojo', 'Hope', 'male', 'ICT/122220120', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(404, 1717333856, 'Odeh', 'Loveth', 'female', 'ICT/122220122', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(405, 1717333901, 'Okpara', 'Maureen', 'female', 'ICT/122220142', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(406, 1717333936, 'Okutu', 'Precious', 'female', 'ICT/122220124', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(407, 1717333973, 'Ojie', 'Evelyn', 'female', 'ICT/122220140', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(408, 1717334002, 'Obende', 'Michael', 'male', 'ICT/122220129', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(409, 1717334051, 'Ogweda', 'Faruk', 'male', 'ICT/122220123', NULL, 'statistics', 'nd2', NULL, NULL, 0),
(410, 1717520721, 'Abdullai', 'Destiny', 'male', 'ICT/2222380341', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(411, 1717520760, 'Adeniyi', 'Tunde', 'male', 'ICT/2222380045', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(412, 1717520790, 'Ajila', 'Esther', 'female', 'ICT/2222380129', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(413, 1717520821, 'Amuta', 'Ngozi', 'female', 'ICT/2222380390', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(414, 1717520860, 'Idahosa', 'Faith', 'female', 'ICT/2222380027', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(415, 1717520893, 'David', 'Daniel', 'male', 'ICT/2222380229', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(416, 1717520925, 'Ebojie', 'Jude', 'male', 'ICT/2222380208', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(417, 1717520960, 'John', 'Doris', 'female', 'ICT/2222380026', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(418, 1717520997, 'James', 'Gift', 'female', 'ICT/2222380002', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(419, 1717521028, 'Paul', 'Josephine', 'female', 'ICT/2222380127', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(420, 1717521065, 'Jacob', 'Theophilus', 'male', 'ICT/2222380353', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(421, 1717521097, 'Onos', 'Stephen', 'male', 'ICT/2222380506', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(422, 1717521152, 'Omorefe', 'Gift', 'female', 'ICT/2222380132', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(423, 1717521183, 'Pius', 'Ezekiel', 'male', 'ICT/2222380202', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(424, 1717521212, 'Tunde', 'Glory', 'female', 'ICT/2222380126', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(425, 1717521264, 'Yusuf', 'Basit', 'male', 'ICT/2222380008', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(426, 1717521396, 'Francis', 'Ifeanyi', 'male', 'ICT/2222380218', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(427, 1717521432, 'Andrew', 'Anietie', 'male', 'ICT/2222380051', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(428, 1717521485, 'Ateka', 'Destiny', 'male', 'ICT/2222380137', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(429, 1717521524, 'America', 'Joy', 'female', 'ICT/2222380064', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(430, 1717521594, 'Anthony', 'Meshach', 'male', 'ICT/2222380016', NULL, 'statistics', 'hnd1', NULL, NULL, 0),
(431, 1717521678, 'Abu', 'Prosper', 'male', 'ICT/2222290005', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(432, 1717521717, 'Adamu', 'Hamza', 'male', 'ICT/2222290054', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(433, 1717521758, 'Alabi', 'Victor', 'male', 'ICT/2222290149', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(434, 1717521800, 'Aruna', 'Jemila', 'female', 'ICT/2222290216', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(435, 1717521829, 'Ayeni', 'Deborah', 'female', 'ICT/2222290285', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(436, 1717521862, 'Asha', 'Gift', 'female', 'ICT/2222290288', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(437, 1717521916, 'Jacob', 'Tosin', 'male', 'ICT/2222290011', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(438, 1717521946, 'Aiyelangbe', 'David', 'male', 'ICT/2222290002', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(439, 1717521971, 'Odikpa', 'Blessing', 'female', 'ICT/2222290017', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(440, 1717521994, 'Ndanwa', 'Victor', 'male', 'ICT/2222290111', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(441, 1717522021, 'Reis', 'Maria', 'female', 'ICT/2222290103', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(442, 1717522051, 'Bode', 'Busayo', 'female', 'ICT/2222290059', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(443, 1717522082, 'Adeeko', 'Kunle', 'male', 'ICT/2222290123', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(444, 1717522114, 'Oladeji', 'Olanide', 'male', 'ICT/2222290788', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(445, 1717522138, 'Giwa', 'Abimbola', 'male', 'ICT/2222290514', NULL, 'statistics', 'hnd2', NULL, NULL, 0);
INSERT INTO `students` (`id`, `student_id`, `surname`, `othername`, `sex`, `mat_no`, `email`, `department`, `level`, `verification_code`, `code_expiry`, `is_verified`) VALUES
(446, 1717522172, 'Arobonosen', 'Beatrice', 'female', 'ICT/2222290444', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(447, 1717522202, 'Philip', 'Rachel', 'female', 'ICT/2222290010', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(448, 1717522234, 'Ogenyi', 'Patience', 'female', 'ICT/2222290909', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(449, 1717522258, 'Okpopo', 'Maxwell', 'male', 'ICT/2222290234', NULL, 'statistics', 'hnd2', NULL, NULL, 0),
(450, 1717522289, 'Onah', 'Precious', 'female', 'ICT/2222290555', NULL, 'statistics', 'hnd2', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `vote_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `vote_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`vote_id`, `student_id`, `election_id`, `position_id`, `candidate_id`, `vote_time`) VALUES
(10, 96, 3, 7, 23, '2025-07-20 12:12:34'),
(11, 96, 3, 9, 19, '2025-07-20 12:12:34'),
(12, 96, 3, 5, 17, '2025-07-20 12:12:34'),
(13, 96, 3, 6, 18, '2025-07-20 12:12:34'),
(14, 96, 3, 8, 16, '2025-07-20 12:12:34'),
(15, 97, 3, 7, 23, '2025-07-20 12:18:45'),
(16, 97, 3, 9, 22, '2025-07-20 12:18:45'),
(17, 97, 3, 5, 17, '2025-07-20 12:18:45'),
(18, 97, 3, 6, 18, '2025-07-20 12:18:45'),
(19, 97, 3, 8, 20, '2025-07-20 12:18:45'),
(20, 99, 3, 7, 23, '2025-07-20 21:03:08'),
(21, 99, 3, 9, 22, '2025-07-20 21:03:08'),
(22, 99, 3, 5, 17, '2025-07-20 21:03:08'),
(23, 99, 3, 6, 18, '2025-07-20 21:03:08'),
(24, 99, 3, 8, 16, '2025-07-20 21:03:08'),
(25, 1, 4, 10, 24, '2025-07-21 09:55:46'),
(26, 97, 4, 10, 24, '2025-07-21 10:20:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`candidate_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `position_id` (`position_id`),
  ADD KEY `fk_election_id` (`election_id`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`election_id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`position_id`),
  ADD KEY `election_id` (`election_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`vote_id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`election_id`,`position_id`),
  ADD KEY `election_id` (`election_id`),
  ADD KEY `position_id` (`position_id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `candidate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `election_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=451;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `vote_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `candidates_ibfk_2` FOREIGN KEY (`position_id`) REFERENCES `positions` (`position_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_election_id` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE;

--
-- Constraints for table `positions`
--
ALTER TABLE `positions`
  ADD CONSTRAINT `positions_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_3` FOREIGN KEY (`position_id`) REFERENCES `positions` (`position_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_4` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`candidate_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
