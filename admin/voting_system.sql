-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2025 at 12:35 AM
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
-- Database: `voting_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`election_id`, `title`, `description`, `status`, `start_date`, `end_date`, `created_at`, `published`) VALUES
(3, 'SUG 2025', 'SUG Election', 'ended', '2025-07-20 00:00:00', '2025-07-20 22:07:00', '2025-07-20 11:43:32', 1),
(4, 'Primary Election', 'Primaries', 'active', '2025-07-20 23:03:00', '2025-07-21 00:04:00', '2025-07-20 22:05:12', 0);

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `position_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `max_selectable` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
  `department` varchar(100) NOT NULL,
  `level` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `surname`, `othername`, `sex`, `mat_no`, `department`, `level`) VALUES
(1, 1717307284, 'Abu', 'Silifah', 'female', 'ICT/125230364', 'computer science', 'nd1'),
(2, 1717307560, 'Abu', 'Peter Emmanuel', 'male', 'ICT/125230657', 'computer science', 'nd1'),
(3, 1717307625, 'Adamu', 'Prosper', 'male', 'ICT/125230015', 'computer science', 'nd1'),
(4, 1717307851, 'Adebayo', 'Thompson Oke', 'male', 'ICT/125230586', 'computer science', 'nd1'),
(5, 1717307937, 'Adeche', 'John', 'male', 'ICT/125230822', 'computer science', 'nd1'),
(6, 1717308026, 'Ajayi', 'Temitope Elizabeth ', 'female', 'ICT/125230636', 'computer science', 'nd1'),
(7, 1717308092, 'Ernest', 'Happy', 'male', 'ICT/125230274', 'computer science', 'nd1'),
(8, 1717308136, 'Ehimen', 'Miracle', 'female', 'ICT/125230412', 'computer science', 'nd1'),
(9, 1717308178, 'Francis', 'King', 'male', 'ICT/125230413', 'computer science', 'nd1'),
(10, 1717308265, 'Gabriel', 'Adewumi success', 'female', 'ICT/125230941', 'computer science', 'nd1'),
(11, 1717308326, 'Ezoba', 'Osarodion Emmanuel', 'male', 'ICT/125230548', 'computer science', 'nd1'),
(12, 1717308458, 'Elimigbe', 'Victory', 'female', 'ICT/125230923', 'computer science', 'nd1'),
(13, 1717308517, 'Hassan', 'Abdulhameed', 'male', 'ICT/125230798', 'computer science', 'nd1'),
(14, 1717308644, 'Ezike', 'Paul', 'male', 'ICT/125230531', 'computer science', 'nd1'),
(15, 1717308690, 'Fabode', 'Victor', 'male', 'ICT/125230001', 'computer science', 'nd1'),
(16, 1717308725, 'Eromosele', 'Joshua', 'male', 'ICT/125230199', 'computer science', 'nd1'),
(17, 1717308788, 'Ifenowo', 'Abigail', 'female', 'ICT/125230341', 'computer science', 'nd1'),
(18, 1717308950, 'Musa', 'Ganiyu', 'male', 'ICT/125230421', 'computer science', 'nd1'),
(19, 1717309009, 'Oladepo', 'Success', 'female', 'ICT/125230593', 'computer science', 'nd1'),
(20, 1717309049, 'Pius', 'Joshua', 'male', 'ICT/125230939', 'computer science', 'nd1'),
(21, 1717309110, 'Shaibu', 'Emmanuel Omoti', 'male', 'ICT/125230637', 'computer science', 'nd1'),
(22, 1717309196, 'Uneze', 'Gracious', 'female', 'ICT/125230267', 'computer science', 'nd1'),
(23, 1717309276, 'Sanusi', 'Kelvin Sanusi', 'male', 'ICT/125230344', 'computer science', 'nd1'),
(24, 1717309318, 'Okon', 'Destiny', 'male', 'ICT/125230891', 'computer science', 'nd1'),
(25, 1717309387, 'Musa', 'Holiness', 'female', 'ICT/125230518', 'computer science', 'nd1'),
(26, 1717309439, 'Mbonu', 'Miracle', 'male', 'ICT/125230562', 'computer science', 'nd1'),
(27, 1717309526, 'Iyere', 'Angel', 'female', 'ICT/125230818', 'computer science', 'nd1'),
(28, 1717309566, 'Dania', 'Favour', 'female', 'ICT/125230797', 'computer science', 'nd1'),
(29, 1717309648, 'Bello', 'Imran Peace', 'male', 'ICT/125230700', 'computer science', 'nd1'),
(30, 1717309753, 'Chime', 'Destiny', 'male', 'ICT/125230086', 'computer science', 'nd1'),
(31, 1717309834, 'Alaba', 'Emmanuel', 'male', 'ICT/125230062', 'computer science', 'nd1'),
(32, 1717310052, 'Abiodun', 'Ojo', 'male', 'ICT/125220300', 'computer science', 'nd2'),
(33, 1717310127, 'Abu', 'Shaka', 'male', 'ICT/225220655', 'computer science', 'nd2'),
(34, 1717310170, 'Adeoye', 'Peace Modupe', 'female', 'ICT/125220624', 'computer science', 'nd2'),
(35, 1717310360, 'Abudu', 'Hassan', 'male', 'ICT/125220380', 'computer science', 'nd2'),
(36, 1717310416, 'Aduku', 'Lawrence', 'male', 'ICT/125220801', 'computer science', 'nd2'),
(37, 1717310467, 'Andrew', 'Caleb', 'male', 'ICT/125220326', 'computer science', 'nd2'),
(38, 1717310526, 'David', 'Osaretin Hope', 'female', 'ICT/125220576', 'computer science', 'nd2'),
(39, 1717310560, 'Eleta', 'Victory', 'female', 'ICT/125220079', 'computer science', 'nd2'),
(40, 1717310606, 'Friday', 'Nosa', 'male', 'ICT/125220427', 'computer science', 'nd2'),
(41, 1717310645, 'Idris', 'Destiny Chinedu', 'male', 'ICT/125220074', 'computer science', 'nd2'),
(42, 1717310709, 'Isaac', 'Omayoza', 'female', 'ICT/125220742', 'computer science', 'nd2'),
(43, 1717310741, 'Ismaila', 'Yusuf', 'male', 'ICT/125220428', 'computer science', 'nd2'),
(44, 1717310773, 'John', 'Michael', 'male', 'ICT/125220070', 'computer science', 'nd2'),
(45, 1717310817, 'Momoh', 'Azeez', 'male', 'ICT/125220350', 'computer science', 'nd2'),
(46, 1717310847, 'Musa', 'Aliyat', 'female', 'ICT/125220699', 'computer science', 'nd2'),
(47, 1717310900, 'Oboh', 'Emmanuel', 'male', 'ICT/125220812', 'computer science', 'nd2'),
(48, 1717310941, 'Ojo', 'Emmanuel', 'male', 'ICT/125220544', 'computer science', 'nd2'),
(49, 1717311012, 'OKOYOMON ', 'JOSEPHINE', 'female', 'ICT/125220009', 'computer science', 'nd2'),
(50, 1717311049, 'Paul', 'Isreal', 'male', 'ICT/125220823', 'computer science', 'nd2'),
(51, 1717311152, 'Ridwan', 'Rasheed', 'male', 'ICT/125230752', 'computer science', 'nd2'),
(52, 1717311189, 'Victor', 'David', 'male', 'ICT/125220016', 'computer science', 'nd2'),
(53, 1717311226, 'Sanni', 'Precious', 'female', 'ICT/125220513', 'computer science', 'nd2'),
(54, 1717311278, 'Yakubu', 'Nefisat', 'female', 'ICT/125220336', 'computer science', 'nd2'),
(55, 1717311335, 'Sidi', 'Gift', 'female', 'ICT/125220269', 'computer science', 'nd2'),
(56, 1717311376, 'Owoyele', 'Timileyin', 'male', 'ICT/125220131', 'computer science', 'nd2'),
(57, 1717311431, 'Musa', 'Adijat Taiwo', 'female', 'ICT/125220385', 'computer science', 'nd2'),
(58, 1717311470, 'Martins', 'Paul', 'male', 'ICT/125220318', 'computer science', 'nd2'),
(59, 1717311508, 'Igbi', 'Hope', 'male', 'ICT/125220739', 'computer science', 'nd2'),
(60, 1717311575, 'Benson', 'Nelson', 'male', 'ICT/125220021', 'computer science', 'nd2'),
(61, 1717311625, 'Ailodion', 'Victor', 'male', 'ICT/125220803', 'computer science', 'nd2'),
(62, 1717311994, 'Adamu', 'Aishat', 'female', 'ICT/2252300003', 'computer science', 'hnd1'),
(63, 1717312050, 'Afojie', 'Jacob', 'male', 'ICT/2252300408', 'computer science', 'hnd1'),
(64, 1717312113, 'Agana', 'Maxwell', 'male', 'ICT/2252300015', 'computer science', 'hnd1'),
(65, 1717312169, 'Bash', 'Jennifer', 'female', 'ICT/2252300082', 'computer science', 'hnd1'),
(66, 1717312209, 'Ayuba', 'Monday', 'male', 'ICT/2252300513', 'computer science', 'hnd1'),
(67, 1717312252, 'Bello', 'Faiza', 'female', 'ICT/2252300848', 'computer science', 'hnd1'),
(68, 1717312295, 'Charles', 'Wisdom', 'male', 'ICT/2252300560', 'computer science', 'hnd1'),
(69, 1717312332, 'Chinoso', 'Barnabas', 'male', 'ICT/2252300061', 'computer science', 'hnd1'),
(70, 1717312368, 'Dania', 'Augustine', 'male', 'ICT/2252300384', 'computer science', 'hnd1'),
(71, 1717312409, 'Ebenezer', 'Bright', 'male', 'ICT/2252300083', 'computer science', 'hnd1'),
(72, 1717312450, 'Ejovi', 'Joy', 'female', 'ICT/2252300297', 'computer science', 'hnd1'),
(73, 1717312496, 'Felix', 'David', 'male', 'ICT/2252300214', 'computer science', 'hnd1'),
(74, 1717312555, 'Iboboli', 'Abigail', 'female', 'ICT/2252300169', 'computer science', 'hnd1'),
(75, 1717312598, 'Ikegu', 'Yoma', 'male', 'ICT/2252300481', 'computer science', 'hnd1'),
(76, 1717312650, 'Jackson', 'david', 'male', 'ICT/2252300004', 'computer science', 'hnd1'),
(77, 1717312695, 'Kalu', 'Ifeoma', 'female', 'ICT/2252300909', 'computer science', 'hnd1'),
(78, 1717312777, 'Matthew', 'Blessing', 'female', 'ICT/2252300277', 'computer science', 'hnd1'),
(79, 1717312811, 'Ogio', 'Miracle', 'male', 'ICT/2252300009', 'computer science', 'hnd1'),
(80, 1717312854, 'Ojo', 'Daniel', 'male', 'ICT/2252300115', 'computer science', 'hnd1'),
(81, 1717312900, 'Omugo', 'Miracle', 'female', 'ICT/2252300668', 'computer science', 'hnd1'),
(82, 1717312941, 'Salami', 'Saidat', 'female', 'ICT/2252300483', 'computer science', 'hnd1'),
(83, 1717312977, 'Saiki', 'Wisdom', 'male', 'ICT/2252300373', 'computer science', 'hnd1'),
(84, 1717313021, 'Sunday', 'Godstime', 'male', 'ICT/2252300889', 'computer science', 'hnd1'),
(85, 1717313058, 'Simon', 'Precious', 'male', 'ICT/225230821', 'computer science', 'hnd1'),
(86, 1717313097, 'Umoru', 'Jaribu', 'male', 'ICT/2252300189', 'computer science', 'hnd1'),
(87, 1717313153, 'Jolly', 'wisdom', 'male', 'ICT/2252300007', 'computer science', 'hnd1'),
(88, 1717313176, 'Jolly', 'Promise', 'male', 'ICT/2252300322', 'computer science', 'hnd1'),
(89, 1717313251, 'Elesin', 'Joy Etana', 'female', 'ICT/2252300817', 'computer science', 'hnd1'),
(90, 1717313342, 'Olomu', 'Gift Efe', 'male', 'ICT/2252300451', 'computer science', 'hnd1'),
(91, 1717313406, 'Amadin', 'David', 'male', 'ICT/2252300247', 'computer science', 'hnd1'),
(92, 1717313634, 'Abass', 'Jamaludeen', 'male', 'ICT/2252290090', 'computer science', 'hnd2'),
(93, 1717313693, 'Abraham', 'Ruth Osas', 'female', 'ICT/2252290491', 'computer science', 'hnd2'),
(94, 1717313749, 'Adesigbin', 'Ayoola Najeem', 'male', 'ICT/2252290315', 'computer science', 'hnd2'),
(95, 1717313785, 'Ahamefuna', 'Promise', 'male', 'ICT/2252290320', 'computer science', 'hnd2'),
(96, 1717313810, 'Inetiabor', 'Clement', 'male', 'ICT/2252290210', 'computer science', 'hnd2'),
(97, 1717313835, 'Isaac', 'Samuel', 'male', 'ICT/2252290296', 'computer science', 'hnd2'),
(98, 1717313870, 'Amedu', 'Abidemi Daniel', 'male', 'ICT/2252290641', 'computer science', 'hnd2'),
(99, 1717313898, 'Geli', 'Ilabeshi Friday', 'male', 'ICT/2252290640', 'computer science', 'hnd2'),
(100, 1717313929, 'Imasuen', 'Daisy Akugbe', 'female', 'ICT/2252290332', 'computer science', 'hnd2'),
(101, 1717313966, 'Ajayi', 'Deborah', 'female', 'ICT/2252290115', 'computer science', 'hnd2'),
(102, 1717314040, 'Akande', 'Lucky', 'male', 'ICT/2252290537', 'computer science', 'hnd2'),
(103, 1717314062, 'Aliu', 'Sherifat', 'female', 'ICT/2252290098', 'computer science', 'hnd2'),
(104, 1717314116, 'Aliu', 'Saliu', 'male', 'ICT/2252290331', 'computer science', 'hnd2'),
(105, 1717314143, 'Braimah', 'Dauda', 'male', 'ICT/2252290489', 'computer science', 'hnd2'),
(106, 1717314190, 'Bello', 'Faruk', 'male', 'ICT/2252290345', 'computer science', 'hnd2'),
(107, 1717314247, 'Diepiriye', 'mercy', 'female', 'ICT/2252290584', 'computer science', 'hnd2'),
(108, 1717314291, 'Femi', 'Wilfred', 'male', 'ICT/2252290654', 'computer science', 'hnd2'),
(109, 1717314314, 'Hassan', 'Faruk', 'male', 'ICT/2252290013', 'computer science', 'hnd2'),
(110, 1717314376, 'Ibrahim', 'Habibat', 'female', 'ICT/2252290295', 'computer science', 'hnd2'),
(111, 1717314403, 'Idon', 'Mike', 'male', 'ICT/2252290032', 'computer science', 'hnd2'),
(112, 1717314475, 'Nwodo', 'Jude Obinna', 'male', 'ICT/2252290052', 'computer science', 'hnd2'),
(113, 1717314544, 'Momodu', 'Joshua', 'male', 'ICT/2252290289', 'computer science', 'hnd2'),
(114, 1717314572, 'Mukolo', 'Jessy', 'male', 'ICT/2252290323', 'computer science', 'hnd2'),
(115, 1717314647, 'Mamudu', 'Mariam Treasure', 'female', 'ICT/2252290179', 'computer science', 'hnd2'),
(116, 1717314678, 'Odah', 'Victory', 'female', 'ICT/2252290164', 'computer science', 'hnd2'),
(117, 1717314800, 'Otsu', 'Moses', 'male', 'ICT/2252290056', 'computer science', 'hnd2'),
(118, 1717314836, 'Ujong', 'Faith', 'female', 'ICT/2252290066', 'computer science', 'hnd2'),
(119, 1717314899, 'Omoaghe', 'Gift', 'female', 'ICT/2252290521', 'computer science', 'hnd2'),
(120, 1717314925, 'Omoregie', 'Great', 'male', 'ICT/2252290531', 'computer science', 'hnd2'),
(121, 1717314966, 'Okon', 'Esther', 'female', 'ICT/2252290152', 'computer science', 'hnd2'),
(122, 1717315121, 'Abbass', 'Wisdom', 'male', 'ICT/113230127', 'mass communication', 'nd1'),
(123, 1717315183, 'Abdulkareem', 'Halimat', 'female', 'ICT/113230329', 'mass communication', 'nd1'),
(124, 1717315223, 'Abu', 'Peace', 'female', 'ICT/113230997', 'mass communication', 'nd1'),
(125, 1717315273, 'Abugu', 'Amaka', 'female', 'ICT/113230245', 'mass communication', 'nd1'),
(126, 1717315313, 'Adams', 'Victor', 'male', 'ICT/113230086', 'mass communication', 'nd1'),
(127, 1717315354, 'Adebudo', 'Queen', 'female', 'ICT/113230685', 'mass communication', 'nd1'),
(128, 1717315417, 'Adejumo', 'Samson', 'male', 'ICT/113230273', 'mass communication', 'nd1'),
(129, 1717315457, 'Adudu', 'Favour', 'female', 'ICT/113230641', 'mass communication', 'nd1'),
(130, 1717315497, 'Adeniyi', 'Eunice', 'female', 'ICT/113230189', 'mass communication', 'nd1'),
(131, 1717315552, 'Aliu', 'Zainab', 'female', 'ICT/113230584', 'mass communication', 'nd1'),
(132, 1717315597, 'Aminu', 'Destiny', 'male', 'ICT/113230844', 'mass communication', 'nd1'),
(133, 1717315672, 'Anthony', 'Princess', 'female', 'ICT/113230253', 'mass communication', 'nd1'),
(134, 1717315712, 'Bello', 'Precious', 'female', 'ICT/113230030', 'mass communication', 'nd1'),
(135, 1717315760, 'Buhari', 'Bilikis', 'female', 'ICT/113230737', 'mass communication', 'nd1'),
(136, 1717315799, 'Dania', 'Favour', 'female', 'ICT/113230903', 'mass communication', 'nd1'),
(137, 1717315843, 'Dauda', 'Fatima', 'female', 'ICT/113230322', 'mass communication', 'nd1'),
(138, 1717315895, 'Efe', 'Favour lizzy', 'female', 'ICT/113230398', 'mass communication', 'nd1'),
(139, 1717315941, 'Ekundayo', 'Juliet', 'female', 'ICT/113230221', 'mass communication', 'nd1'),
(140, 1717315990, 'Emperor', 'Blessing', 'female', 'ICT/113230156', 'mass communication', 'nd1'),
(141, 1717316040, 'Eyo', 'Deborah', 'female', 'ICT/113230436', 'mass communication', 'nd1'),
(142, 1717316081, 'Gideon', 'Ezekiel', 'male', 'ICT/113230621', 'mass communication', 'nd1'),
(143, 1717316159, 'George', 'Goodluck', 'male', 'ICT/113230101', 'mass communication', 'nd1'),
(144, 1717316204, 'Haruna', 'Safiyah', 'female', 'ICT/113230172', 'mass communication', 'nd1'),
(145, 1717316249, 'Edode', 'Daniel', 'male', 'ICT/113230031', 'mass communication', 'nd1'),
(146, 1717316287, 'Idris', 'Rashidat', 'female', 'ICT/113230228', 'mass communication', 'nd1'),
(147, 1717316327, 'Imaku', 'Gift', 'female', 'ICT/113230105', 'mass communication', 'nd1'),
(148, 1717316368, 'Isaac', 'Success', 'male', 'ICT/113230331', 'mass communication', 'nd1'),
(149, 1717316407, 'Isaac', 'Gift', 'female', 'ICT/113230456', 'mass communication', 'nd1'),
(150, 1717316475, 'Monday', 'Blessing', 'female', 'ICT/113230582', 'mass communication', 'nd1'),
(151, 1717316522, 'Oboh', 'Joshua', 'male', 'ICT/113230755', 'mass communication', 'nd1'),
(152, 1717316596, 'Abu', 'Theresa', 'female', 'ICT/113220618', 'mass communication', 'nd2'),
(153, 1717316778, 'Adele', 'Peace', 'female', 'ICT/113220890', 'mass communication', 'nd2'),
(154, 1717316825, 'Adele', 'Paul', 'male', 'ICT/113220967', 'mass communication', 'nd2'),
(155, 1717316893, 'Adamu', 'Selimat', 'female', 'ICT/113220209', 'mass communication', 'nd2'),
(156, 1717316923, 'Adudu', 'Evelyn', 'female', 'ICT/113220010', 'mass communication', 'nd2'),
(157, 1717316984, 'Agu', 'Gift', 'female', 'ICT/113220905', 'mass communication', 'nd2'),
(158, 1717317041, 'Aigbe', 'Divine', 'male', 'ICT/113220790', 'mass communication', 'nd2'),
(159, 1717317083, 'Ajayi', 'Kemi', 'female', 'ICT/113220652', 'mass communication', 'nd2'),
(160, 1717317127, 'Alex', 'Juliet', 'female', 'ICT/113220345', 'mass communication', 'nd2'),
(161, 1717317167, 'Alfa', 'Glory', 'female', 'ICT/113220204', 'mass communication', 'nd2'),
(162, 1717317214, 'Audu', 'John', 'male', 'ICT/113220597', 'mass communication', 'nd2'),
(163, 1717317280, 'Ayedun', 'Jumoke', 'female', 'ICT/113220225', 'mass communication', 'nd2'),
(164, 1717317339, 'Aziza', 'Josephine', 'female', 'ICT/113220089', 'mass communication', 'nd2'),
(165, 1717317381, 'Bayo', 'Deborah', 'female', 'ICT/113220637', 'mass communication', 'nd2'),
(166, 1717317421, 'Bello', 'Ruth', 'female', 'ICT/113220216', 'mass communication', 'nd2'),
(167, 1717317475, 'Braimah', 'Aishat', 'female', 'ICT/113220633', 'mass communication', 'nd2'),
(168, 1717317519, 'Dania', 'Ruth', 'female', 'ICT/113220059', 'mass communication', 'nd2'),
(169, 1717317563, 'Edeki', 'Victor', 'male', 'ICT/113220530', 'mass communication', 'nd2'),
(170, 1717317613, 'Eze', 'Chiamaka', 'female', 'ICT/113220960', 'mass communication', 'nd2'),
(171, 1717317664, 'Goodluck', 'Faith', 'female', 'ICT/113220039', 'mass communication', 'nd2'),
(172, 1717317714, 'Idode', 'Ruth', 'female', 'ICT/113220860', 'mass communication', 'nd2'),
(173, 1717317765, 'Isaac', 'Joy', 'female', 'ICT/113220218', 'mass communication', 'nd2'),
(174, 1717317819, 'Jamani', 'Hope', 'female', 'ICT/113220876', 'mass communication', 'nd2'),
(175, 1717317910, 'Luke', 'Favour', 'male', 'ICT/113220622', 'mass communication', 'nd2'),
(176, 1717317957, 'Lawani', 'Glory anita', 'female', 'ICT/113220691', 'mass communication', 'nd2'),
(177, 1717318004, 'Monday', 'Happy', 'female', 'ICT/113220827', 'mass communication', 'nd2'),
(178, 1717318045, 'Musa', 'Zainab', 'female', 'ICT/113220630', 'mass communication', 'nd2'),
(179, 1717318089, 'Oboh', 'Elizabeth', 'female', 'ICT/113220747', 'mass communication', 'nd2'),
(180, 1717318141, 'Ojo', 'Endurance', 'male', 'ICT/113220147', 'mass communication', 'nd2'),
(181, 1717318219, 'Stephen', 'Luke', 'male', 'ICT/113220834', 'mass communication', 'nd2'),
(182, 1717318367, 'Abdullai', 'Saidat', 'female', 'ICT/2132390808', 'mass communication', 'hnd1'),
(183, 1717318428, 'Alfred', 'Angela', 'female', 'ICT/2132390543', 'mass communication', 'hnd1'),
(184, 1717318498, 'Aziza', 'Progress', 'female', 'ICT/2132390115', 'mass communication', 'hnd1'),
(185, 1717318543, 'Balogun', 'Charity', 'female', 'ICT/2132390824', 'mass communication', 'hnd1'),
(186, 1717318585, 'Danladi', 'Aishat', 'female', 'ICT/2132390039', 'mass communication', 'hnd1'),
(187, 1717318633, 'Egbon', 'Blessing', 'female', 'ICT/2132390331', 'mass communication', 'hnd1'),
(188, 1717318681, 'Ogala', 'Ella', 'female', 'ICT/2132390518', 'mass communication', 'hnd1'),
(189, 1717318733, 'Okolo', 'Raymond', 'male', 'ICT/2132390142', 'mass communication', 'hnd1'),
(190, 1717318781, 'Soji', 'Sarah Joy', 'female', 'ICT/2132390414', 'mass communication', 'hnd1'),
(191, 1717318860, 'Olorunda', 'Favour', 'female', 'ICT/2132390101', 'mass communication', 'hnd1'),
(192, 1717318915, 'Kingsley', 'Priscilla', 'female', 'ICT/2132390076', 'mass communication', 'hnd1'),
(193, 1717318969, 'Ibitoye', 'Bunmi', 'female', 'ICT/2132390560', 'mass communication', 'hnd1'),
(194, 1717319017, 'Momodu', 'Waliyat', 'female', 'ICT/2132390363', 'mass communication', 'hnd1'),
(195, 1717319130, 'Ibrahim', 'Mohammed', 'male', 'ICT/2132390412', 'mass communication', 'hnd1'),
(196, 1717319176, 'Emoefe', 'Vera', 'female', 'ICT/2132390237', 'mass communication', 'hnd1'),
(197, 1717319242, 'John', 'Christabel', 'female', 'ICT/2132390038', 'mass communication', 'hnd1'),
(198, 1717319294, 'Philip', 'Gift', 'female', 'ICT/2132390822', 'mass communication', 'hnd1'),
(199, 1717319340, 'Shaka', 'Hindat', 'female', 'ICT/2132390148', 'mass communication', 'hnd1'),
(200, 1717319388, 'Momoh', 'Jennifer', 'female', 'ICT/2132390150', 'mass communication', 'hnd1'),
(201, 1717319440, 'Ejim', 'Margaret', 'female', 'ICT/2132390245', 'mass communication', 'hnd1'),
(202, 1717319513, 'Nwafor', 'Grace', 'female', 'ICT/2132390662', 'mass communication', 'hnd1'),
(203, 1717319579, 'Edward', 'Benedicta', 'female', 'ICT/2132390498', 'mass communication', 'hnd1'),
(204, 1717319704, 'Andrew', 'Juliet', 'female', 'ICT/2132390709', 'mass communication', 'hnd1'),
(205, 1717319773, 'Adewole', 'Victoria', 'female', 'ICT/2132390388', 'mass communication', 'hnd1'),
(206, 1717319843, 'Ehkosun', 'Joy', 'female', 'ICT/2132390342', 'mass communication', 'hnd1'),
(207, 1717319897, 'Ayuba', 'Nana', 'female', 'ICT/2132390104', 'mass communication', 'hnd1'),
(208, 1717319972, 'Okocha', 'Agatha', 'female', 'ICT/2132390037', 'mass communication', 'hnd1'),
(209, 1717320041, 'Okeke', 'Hope', 'female', 'ICT/2132390432', 'mass communication', 'hnd1'),
(210, 1717320097, 'Oghwe', 'Promise', 'male', 'ICT/2132390649', 'mass communication', 'hnd1'),
(211, 1717320160, 'Akanbi', 'Oluwaseun', 'female', 'ICT/2132390300', 'mass communication', 'hnd1'),
(212, 1717321622, 'Abass', 'Rukayat', 'female', 'ICT/2132270434', 'mass communication', 'hnd2'),
(213, 1717321651, 'Abibi', 'Suleman', 'male', 'ICT/2132270625', 'mass communication', 'hnd2'),
(214, 1717321710, 'Abubakar', 'Aminat', 'female', 'ICT/2132270565', 'mass communication', 'hnd2'),
(215, 1717321738, 'Adomoh', 'Isaac', 'male', 'ICT/2132270069', 'mass communication', 'hnd2'),
(216, 1717321763, 'Agene', 'Mary', 'female', 'ICT/2132270234', 'mass communication', 'hnd2'),
(217, 1717321793, 'Ahmed', 'Nana', 'female', 'ICT/2132270064', 'mass communication', 'hnd2'),
(218, 1717321821, 'Alabi', 'Oluwakemi', 'female', 'ICT/2132270511', 'mass communication', 'hnd2'),
(219, 1717321870, 'Alasa', 'Aishat', 'female', 'ICT/2132270125', 'mass communication', 'hnd2'),
(220, 1717321889, 'Aliu', 'Hope', 'female', 'ICT/2132270191', 'mass communication', 'hnd2'),
(221, 1717321918, 'Alfred', 'Rume', 'male', 'ICT/2132270514', 'mass communication', 'hnd2'),
(222, 1717321944, 'Amos', 'Happiness', 'female', 'ICT/2132270231', 'mass communication', 'hnd2'),
(223, 1717321971, 'Bamidele', 'Olajide', 'male', 'ICT/2132270009', 'mass communication', 'hnd2'),
(224, 1717321998, 'Benjamin', 'Blessing', 'female', 'ICT/2132270857', 'mass communication', 'hnd2'),
(225, 1717322029, 'Chamber', 'Deborah', 'female', 'ICT/2132270202', 'mass communication', 'hnd2'),
(226, 1717322054, 'Clark', 'Faith', 'female', 'ICT/2132270359', 'mass communication', 'hnd2'),
(227, 1717322106, 'Cyril', 'Sophia', 'female', 'ICT/2132270982', 'mass communication', 'hnd2'),
(228, 1717322126, 'David', 'Testify', 'female', 'ICT/2132270350', 'mass communication', 'hnd2'),
(229, 1717322161, 'Dennis', 'Diana', 'female', 'ICT/2132270131', 'mass communication', 'hnd2'),
(230, 1717322200, 'Duru', 'Godspower', 'male', 'ICT/2132270281', 'mass communication', 'hnd2'),
(231, 1717322232, 'Edafe', 'Kelvin', 'male', 'ICT/2132270198', 'mass communication', 'hnd2'),
(232, 1717322265, 'Eya', 'Paulina', 'female', 'ICT/2132270214', 'mass communication', 'hnd2'),
(233, 1717322306, 'Goodluck', 'Philip', 'male', 'ICT/2132270528', 'mass communication', 'hnd2'),
(234, 1717322352, 'Israel', 'Precious', 'female', 'ICT/2132270276', 'mass communication', 'hnd2'),
(235, 1717322383, 'Itomo', 'Mercy', 'female', 'ICT/2132270250', 'mass communication', 'hnd2'),
(236, 1717322417, 'Kabiru', 'Halimat', 'female', 'ICT/2132270373', 'mass communication', 'hnd2'),
(237, 1717322444, 'Izomo', 'Gift', 'female', 'ICT/2132270550', 'mass communication', 'hnd2'),
(238, 1717322475, 'Lucky', 'Favour', 'female', 'ICT/2132270367', 'mass communication', 'hnd2'),
(239, 1717322504, 'Momoh', 'Winifred', 'female', 'ICT/2132270377', 'mass communication', 'hnd2'),
(240, 1717322532, 'Moses', 'Victor', 'male', 'ICT/2132270449', 'mass communication', 'hnd2'),
(241, 1717322561, 'Obashi', 'Ugochi', 'female', 'ICT/2132270016', 'mass communication', 'hnd2'),
(242, 1717322595, 'Ojo', 'Precious', 'female', 'ICT/2132270536', 'mass communication', 'hnd2'),
(243, 1717322626, 'Oni', 'Sandra', 'female', 'ICT/2132270566', 'mass communication', 'hnd2'),
(244, 1717322662, 'Otigho', 'Victor', 'male', 'ICT/2132270489', 'mass communication', 'hnd2'),
(245, 1717322688, 'Paul', 'Henry', 'male', 'ICT/2132270074', 'mass communication', 'hnd2'),
(246, 1717322718, 'Sani', 'Gift', 'female', 'ICT/2132270419', 'mass communication', 'hnd2'),
(247, 1717322748, 'Taiwo', 'Mary', 'female', 'ICT/2132270981', 'mass communication', 'hnd2'),
(248, 1717323054, 'Abudu', 'Mariam', 'female', 'ICT/121230071', 'Office Technology', 'nd1'),
(249, 1717323094, 'Akande', 'Peter', 'male', 'ICT/121230249', 'Office Technology', 'nd1'),
(250, 1717323123, 'Aliu', 'Happiness', 'female', 'ICT/121230289', 'Office Technology', 'nd1'),
(251, 1717323154, 'Ayo', 'Augustina', 'male', 'ICT/121230306', 'Office Technology', 'nd1'),
(252, 1717323182, 'Bashiru', 'Favour', 'female', 'ICT/121230101', 'Office Technology', 'nd1'),
(253, 1717323215, 'Bassey', 'Peace', 'female', 'ICT/121230246', 'Office Technology', 'nd1'),
(254, 1717323245, 'Dada', 'Goodness', 'female', 'ICT/121230251', 'Office Technology', 'nd1'),
(255, 1717323281, 'Dauda', 'Peter', 'male', 'ICT/121230008', 'Office Technology', 'nd1'),
(256, 1717323317, 'Dirisu', 'Marvelous', 'male', 'ICT/121230169', 'Office Technology', 'nd1'),
(257, 1717323347, 'Gatha', 'Gift', 'female', 'ICT/121230206', 'Office Technology', 'nd1'),
(258, 1717323387, 'Habib', 'Simbiat', 'female', 'ICT/121230400', 'Office Technology', 'nd1'),
(259, 1717323422, 'Enike', 'Precious', 'female', 'ICT/121230158', 'Office Technology', 'nd1'),
(260, 1717323454, 'Ibrahim', 'Sherifat', 'female', 'ICT/121230426', 'Office Technology', 'nd1'),
(261, 1717323502, 'Idodo', 'Joseph', 'male', 'ICT/121230419', 'Office Technology', 'nd1'),
(262, 1717323541, 'Isaac', 'Gift', 'female', 'ICT/121230430', 'Office Technology', 'nd1'),
(263, 1717323613, 'Inotu', 'Victory', 'female', 'ICT/121230335', 'Office Technology', 'nd1'),
(264, 1717323649, 'Isah', 'Awawu', 'female', 'ICT/121230116', 'Office Technology', 'nd1'),
(265, 1717323701, 'Israel', 'Amaka Glory', 'female', 'ICT/1212300028', 'Office Technology', 'nd1'),
(266, 1717323739, 'John', 'Michael', 'male', 'ICT/121230354', 'Office Technology', 'nd1'),
(267, 1717323775, 'Malik', 'Joy', 'female', 'ICT/121230295', 'Office Technology', 'nd1'),
(268, 1717323805, 'Lucky', 'Christiana', 'female', 'ICT/121230361', 'Office Technology', 'nd1'),
(269, 1717323843, 'Kingsley', 'Goodnews', 'male', 'ICT/121230280', 'Office Technology', 'nd1'),
(270, 1717323879, 'Obi', 'Favour', 'female', 'ICT/121230058', 'Office Technology', 'nd1'),
(271, 1717323939, 'Odidih', 'Monica', 'female', 'ICT/121230420', 'Office Technology', 'nd1'),
(272, 1717323985, 'Iyoko', 'Esther', 'female', 'ICT/121230139', 'Office Technology', 'nd1'),
(273, 1717324024, 'Peter', 'Dominion', 'male', 'ICT/121230061', 'Office Technology', 'nd1'),
(274, 1717324057, 'Shaka', 'Faridah', 'female', 'ICT/121230026', 'Office Technology', 'nd1'),
(275, 1717324091, 'Sado', 'Favour', 'female', 'ICT/121230266', 'Office Technology', 'nd1'),
(276, 1717324142, 'Timothy', 'Gift', 'female', 'ICT/121230244', 'Office Technology', 'nd1'),
(277, 1717324183, 'Sunday', 'Blessing', 'female', 'ICT/121230141', 'Office Technology', 'nd1'),
(278, 1717324353, 'Amos', 'Vivian', 'female', 'ICT/121220207', 'Office Technology', 'nd2'),
(279, 1717324439, 'Anthony', 'Favour', 'female', 'ICT/121220138', 'Office Technology', 'nd2'),
(280, 1717324469, 'Adamu', 'Mariam', 'female', 'ICT/121220069', 'Office Technology', 'nd2'),
(281, 1717324492, 'Gabriel', 'Joy', 'female', 'ICT/121220248', 'Office Technology', 'nd2'),
(282, 1717324531, 'Christopher', 'James', 'male', 'ICT/121220281', 'Office Technology', 'nd2'),
(283, 1717324565, 'Deji', 'ThankGod', 'male', 'ICT/121220001', 'Office Technology', 'nd2'),
(284, 1717324591, 'Ewan', 'Helen', 'female', 'ICT/121220223', 'Office Technology', 'nd2'),
(285, 1717324621, 'Jerome', 'Mercy', 'female', 'ICT/121220214', 'Office Technology', 'nd2'),
(286, 1717324650, 'Idodo', 'Destiny', 'male', 'ICT/121220094', 'Office Technology', 'nd2'),
(287, 1717324676, 'Inusa', 'Precious', 'female', 'ICT/121220246', 'Office Technology', 'nd2'),
(288, 1717324703, 'James', 'Emmanuel', 'male', 'ICT/121220011', 'Office Technology', 'nd2'),
(289, 1717324733, 'Joseph', 'Blessing', 'male', 'ICT/121220029', 'Office Technology', 'nd2'),
(290, 1717324763, 'John', 'Georgina', 'female', 'ICT/121220225', 'Office Technology', 'nd2'),
(291, 1717324801, 'Obifah', 'Esther', 'female', 'ICT/121220075', 'Office Technology', 'nd2'),
(292, 1717324829, 'Okoye', 'Gift', 'female', 'ICT/121220234', 'Office Technology', 'nd2'),
(293, 1717324859, 'Omoniyi', 'Godwin', 'male', 'ICT/121220251', 'Office Technology', 'nd2'),
(294, 1717324890, 'Oluwaseun', 'Favour', 'female', 'ICT/121220042', 'Office Technology', 'nd2'),
(295, 1717324991, 'Onah', 'Chioma', 'female', 'ICT/121220012', 'Office Technology', 'nd2'),
(296, 1717325018, 'Samuel', 'Blessing', 'female', 'ICT/121220077', 'Office Technology', 'nd2'),
(297, 1717325052, 'Peter', 'Favour', 'female', 'ICT/121220224', 'Office Technology', 'nd2'),
(298, 1717325083, 'Saliu', 'Faridat', 'female', 'ICT/121220009', 'Office Technology', 'nd2'),
(299, 1717325115, 'Robert', 'Zion', 'female', 'ICT/121220226', 'Office Technology', 'nd2'),
(300, 1717325170, 'Pius', 'Faith', 'female', 'ICT/121220502', 'Office Technology', 'nd2'),
(301, 1717325198, 'Samson', 'Miracle', 'female', 'ICT/121220141', 'Office Technology', 'nd2'),
(302, 1717325222, 'Simon', 'Hope', 'female', 'ICT/121220280', 'Office Technology', 'nd2'),
(303, 1717325247, 'Samuel', 'Tina', 'female', 'ICT/121220218', 'Office Technology', 'nd2'),
(304, 1717325303, 'Soya', 'Favour', 'female', 'ICT/121220196', 'Office Technology', 'nd2'),
(305, 1717325348, 'Sunday', 'Peace', 'female', 'ICT/121220231', 'Office Technology', 'nd2'),
(306, 1717325393, 'Oboh', 'Wisdom', 'male', 'ICT/121220275', 'Office Technology', 'nd2'),
(307, 1717325430, 'Braimah', 'James', 'male', 'ICT/121220235', 'Office Technology', 'nd2'),
(308, 1717325524, 'Abass', 'Chidera', 'female', 'ICT/2212380226', 'Office Technology', 'hnd1'),
(309, 1717325572, 'Adeleye', 'Jumoke', 'female', 'ICT/2212300087', 'Office Technology', 'hnd1'),
(310, 1717325608, 'Abgaje', 'Rita', 'female', 'ICT/2212300168', 'Office Technology', 'hnd1'),
(311, 1717325636, 'Agbo', 'Jennifer', 'female', 'ICT/2212300110', 'Office Technology', 'hnd1'),
(312, 1717325670, 'Anthony', 'Abigail', 'female', 'ICT/2212300478', 'Office Technology', 'hnd1'),
(313, 1717325702, 'Aliu', 'Happiness', 'female', 'ICT/2212300032', 'Office Technology', 'hnd1'),
(314, 1717325742, 'Alegunleko', 'Emmanuel', 'male', 'ICT/2212300183', 'Office Technology', 'hnd1'),
(315, 1717325773, 'Ariola', 'Comfort', 'female', 'ICT/2212300468', 'Office Technology', 'hnd1'),
(316, 1717325802, 'Ayo', 'Habibat', 'female', 'ICT/2212300376', 'Office Technology', 'hnd1'),
(317, 1717325829, 'Bello', 'Wisdom', 'female', 'ICT/2212300617', 'Office Technology', 'hnd1'),
(318, 1717325868, 'Badmus', 'Razaki', 'male', 'ICT/2212300254', 'Office Technology', 'hnd1'),
(319, 1717325920, 'Braimah', 'Latifat', 'female', 'ICT/2212300556', 'Office Technology', 'hnd1'),
(320, 1717325950, 'Dako', 'Maris', 'female', 'ICT/221230055', 'Office Technology', 'hnd1'),
(321, 1717325984, 'Dickson', 'Favour', 'female', 'ICT/2212300309', 'Office Technology', 'hnd1'),
(322, 1717326012, 'Duna', 'Ahmed', 'male', 'ICT/2212300364', 'Office Technology', 'hnd1'),
(323, 1717326049, 'Ejeka', 'Chioma', 'female', 'ICT/2212300374', 'Office Technology', 'hnd1'),
(324, 1717326089, 'Eze', 'Glory', 'female', 'ICT/2212300533', 'Office Technology', 'hnd1'),
(325, 1717326158, 'Folorunsho', 'Shola', 'male', 'ICT/2212300132', 'Office Technology', 'hnd1'),
(326, 1717326186, 'Francis', 'Joy', 'female', 'ICT/2212300368', 'Office Technology', 'hnd1'),
(327, 1717326366, 'Imaru', 'Glory', 'female', 'ICT/2212300470', 'Office Technology', 'hnd1'),
(328, 1717326405, 'Isah', 'Ibrahim', 'male', 'ICT/2212300285', 'Office Technology', 'hnd1'),
(329, 1717326435, 'Israel', 'success', 'male', 'ICT/2212300190', 'Office Technology', 'hnd1'),
(330, 1717326466, 'Iyoha', 'Anita', 'female', 'ICT/2212300336', 'Office Technology', 'hnd1'),
(331, 1717326499, 'Kayode', 'Olanike', 'male', 'ICT/2212300048', 'Office Technology', 'hnd1'),
(332, 1717326538, 'Lawani', 'Precious', 'male', 'ICT/2212300250', 'Office Technology', 'hnd1'),
(333, 1717326573, 'Malik', 'Tawa', 'female', 'ICT/2212300375', 'Office Technology', 'hnd1'),
(334, 1717326608, 'Odili', 'Ijeoma', 'female', 'ICT/2212300462', 'Office Technology', 'hnd1'),
(335, 1717326673, 'Oni', 'Josephine', 'female', 'ICT/2212300145', 'Office Technology', 'hnd1'),
(336, 1717326709, 'Pius', 'Loveth', 'female', 'ICT/2212300127', 'Office Technology', 'hnd1'),
(337, 1717326742, 'Salaki', 'Destiny', 'male', 'ICT/2212300018', 'Office Technology', 'hnd1'),
(338, 1717326952, 'Abu', 'Mariam', 'female', 'ICT/2212290237', 'Office Technology', 'hnd2'),
(339, 1717327009, 'Abisoye', 'Mercy', 'female', 'ICT/2212290119', 'Office Technology', 'hnd2'),
(340, 1717329727, 'Ajakaiye', 'Charity', 'female', 'ICT/2212290120', 'Office Technology', 'hnd2'),
(341, 1717330093, 'Ajayi', 'Mary', 'female', 'ICT/2212290266', 'Office Technology', 'hnd2'),
(342, 1717330129, 'Alabi', 'Oluwabukola', 'female', 'ICT/2212290182', 'Office Technology', 'hnd2'),
(343, 1717330160, 'Adeniyi', 'Elizabeth', 'female', 'ICT/2212290268', 'Office Technology', 'hnd2'),
(344, 1717330193, 'Aigbe', 'Victory', 'female', 'ICT/2212290539', 'Office Technology', 'hnd2'),
(345, 1717330221, 'Amedu', 'Victory', 'female', 'ICT/2212290107', 'Office Technology', 'hnd2'),
(346, 1717330265, 'Bayode', 'Charity', 'female', 'ICT/2212290026', 'Office Technology', 'hnd2'),
(347, 1717330290, 'Balogun', 'Ajara', 'female', 'ICT/2212290453', 'Office Technology', 'hnd2'),
(348, 1717330620, 'Braimah', 'Faith', 'female', 'ICT/2212290057', 'Office Technology', 'hnd2'),
(349, 1717330654, 'Dazumi', 'Aminat', 'female', 'ICT/2212290039', 'Office Technology', 'hnd2'),
(350, 1717330685, 'Felix', 'Lucky', 'male', 'ICT/2212290279', 'Office Technology', 'hnd2'),
(351, 1717330717, 'Gabriel', 'Innocent', 'male', 'ICT/2212290028', 'Office Technology', 'hnd2'),
(352, 1717330744, 'Ibrahim', 'Aris', 'female', 'ICT/2212290212', 'Office Technology', 'hnd2'),
(353, 1717330779, 'Imoni', 'Mary', 'female', 'ICT/2212290179', 'Office Technology', 'hnd2'),
(354, 1717330802, 'Isah', 'Adijat', 'female', 'ICT/2212290102', 'Office Technology', 'hnd2'),
(355, 1717330831, 'James', 'Mary', 'female', 'ICT/2212290270', 'Office Technology', 'hnd2'),
(356, 1717330861, 'Jerome', 'Joan', 'female', 'ICT/2212290184', 'Office Technology', 'hnd2'),
(357, 1717330891, 'Joseph', 'Bose', 'female', 'ICT/2212290244', 'Office Technology', 'hnd2'),
(358, 1717330917, 'Julius', 'Bridget', 'female', 'ICT/2212290067', 'Office Technology', 'hnd2'),
(359, 1717330967, 'Momodu', 'Ramat', 'female', 'ICT/2212290245', 'Office Technology', 'hnd2'),
(360, 1717330998, 'Odion', 'Patience', 'female', 'ICT/2212290071', 'Office Technology', 'hnd2'),
(361, 1717331033, 'Ojo', 'Ruth', 'female', 'ICT/2212290087', 'Office Technology', 'hnd2'),
(362, 1717331066, 'Emmanuel', 'Lucky', 'male', 'ICT/2212290340', 'Office Technology', 'hnd2'),
(363, 1717331095, 'Paul', 'Blessing', 'female', 'ICT/2212290256', 'Office Technology', 'hnd2'),
(364, 1717331142, 'Umoru', 'Kadijat', 'female', 'ICT/2212290177', 'Office Technology', 'hnd2'),
(365, 1717331174, 'Yusuf', 'Fatimah', 'female', 'ICT/2212290881', 'Office Technology', 'hnd2'),
(366, 1717331220, 'Okoye', 'Mary', 'female', 'ICT/2212290149', 'Office Technology', 'hnd2'),
(367, 1717331246, 'Maka', 'Endurance', 'female', 'ICT/2212290318', 'Office Technology', 'hnd2'),
(368, 1717331334, 'Adams', 'Justice', 'male', 'ICT/122230109', 'statistics', 'nd1'),
(369, 1717331375, 'Ahmed', 'Jessica', 'female', 'ICT/122230108', 'statistics', 'nd1'),
(370, 1717331405, 'David', 'Elizabeth', 'female', 'ICT/122230080', 'statistics', 'nd1'),
(371, 1717331442, 'Agene', 'Priscilla', 'female', 'ICT/122230099', 'statistics', 'nd1'),
(372, 1717331469, 'Clement', 'Emmanuel', 'male', 'ICT/122230077', 'statistics', 'nd1'),
(373, 1717331503, 'Edafe', 'Cynthia', 'female', 'ICT/122230103', 'statistics', 'nd1'),
(374, 1717331553, 'Ehimen', 'Favour', 'female', 'ICT/122230071', 'statistics', 'nd1'),
(375, 1717331585, 'Ejaye', 'Faith', 'female', 'ICT/122230073', 'statistics', 'nd1'),
(376, 1717331614, 'Sado', 'Jeremiah', 'male', 'ICT/122230117', 'statistics', 'nd1'),
(377, 1717331649, 'Salawu', 'gift', 'female', 'ICT/122230112', 'statistics', 'nd1'),
(378, 1717331689, 'Ezike', 'Divine', 'female', 'ICT/122230038', 'statistics', 'nd1'),
(379, 1717331838, 'Afuaman', 'Success', 'male', 'ICT/122230092', 'statistics', 'nd1'),
(380, 1717331889, 'Amodu', 'Success', 'female', 'ICT/122230098', 'statistics', 'nd1'),
(381, 1717331934, 'Durojaye', 'Godswill', 'male', 'ICT/122230018', 'statistics', 'nd1'),
(382, 1717332011, 'Chibuogwu', 'Praise', 'female', 'ICT/122230084', 'statistics', 'nd1'),
(383, 1717332081, 'Edijala', 'Benedicta', 'female', 'ICT/122230062', 'statistics', 'nd1'),
(384, 1717332192, 'Ebosele', 'Cynthia', 'female', 'ICT/122230111', 'statistics', 'nd1'),
(385, 1717332264, 'Ebhalemen', 'Blessed', 'male', 'ICT/122230102', 'statistics', 'nd1'),
(386, 1717332320, 'Egbuke', 'Henritta', 'female', 'ICT/122230072', 'statistics', 'nd1'),
(387, 1717332378, 'Eghieye', 'Favour', 'female', 'ICT/122230063', 'statistics', 'nd1'),
(388, 1717332412, 'Jonathan', 'Joy', 'female', 'ICT/122230100', 'statistics', 'nd1'),
(389, 1717332458, 'Ogah', 'Silas', 'male', 'ICT/122230110', 'statistics', 'nd1'),
(390, 1717332540, 'Etusi', 'Precious', 'female', 'ICT/122230106', 'statistics', 'nd1'),
(391, 1717332622, 'Ebegbe', 'Blessing', 'female', 'ICT/122220136', 'statistics', 'nd2'),
(392, 1717332657, 'Amedu', 'Khadijat', 'female', 'ICT/122220127', 'statistics', 'nd2'),
(393, 1717332701, 'Arizugo', 'Franklin', 'male', 'ICT/122220117', 'statistics', 'nd2'),
(394, 1717332817, 'Balogun', 'Jennifer', 'female', 'ICT/122220524', 'statistics', 'nd2'),
(395, 1717332853, 'Ibrahim', 'Maruff', 'male', 'ICT/122220115', 'statistics', 'nd2'),
(396, 1717332889, 'Idris', 'Confidence', 'male', 'ICT/122220121', 'statistics', 'nd2'),
(397, 1717332938, 'Martins', 'Shedrack', 'male', 'ICT/122220131', 'statistics', 'nd2'),
(398, 1717332972, 'Nwabueze', 'Promise', 'male', 'ICT/122220522', 'statistics', 'nd2'),
(399, 1717333019, 'Momoh', 'Iyanu', 'female', 'ICT/122220135', 'statistics', 'nd2'),
(400, 1717333056, 'Momoh', 'Kabiru', 'female', 'ICT/122220139', 'statistics', 'nd2'),
(401, 1717333089, 'Monday', 'Favour', 'female', 'ICT/122220134', 'statistics', 'nd2'),
(402, 1717333787, 'Olorunda', 'Peter', 'male', 'ICT/122220002', 'statistics', 'nd2'),
(403, 1717333815, 'Ojo', 'Hope', 'male', 'ICT/122220120', 'statistics', 'nd2'),
(404, 1717333856, 'Odeh', 'Loveth', 'female', 'ICT/122220122', 'statistics', 'nd2'),
(405, 1717333901, 'Okpara', 'Maureen', 'female', 'ICT/122220142', 'statistics', 'nd2'),
(406, 1717333936, 'Okutu', 'Precious', 'female', 'ICT/122220124', 'statistics', 'nd2'),
(407, 1717333973, 'Ojie', 'Evelyn', 'female', 'ICT/122220140', 'statistics', 'nd2'),
(408, 1717334002, 'Obende', 'Michael', 'male', 'ICT/122220129', 'statistics', 'nd2'),
(409, 1717334051, 'Ogweda', 'Faruk', 'male', 'ICT/122220123', 'statistics', 'nd2'),
(410, 1717520721, 'Abdullai', 'Destiny', 'male', 'ICT/2222380341', 'statistics', 'hnd1'),
(411, 1717520760, 'Adeniyi', 'Tunde', 'male', 'ICT/2222380045', 'statistics', 'hnd1'),
(412, 1717520790, 'Ajila', 'Esther', 'female', 'ICT/2222380129', 'statistics', 'hnd1'),
(413, 1717520821, 'Amuta', 'Ngozi', 'female', 'ICT/2222380390', 'statistics', 'hnd1'),
(414, 1717520860, 'Idahosa', 'Faith', 'female', 'ICT/2222380027', 'statistics', 'hnd1'),
(415, 1717520893, 'David', 'Daniel', 'male', 'ICT/2222380229', 'statistics', 'hnd1'),
(416, 1717520925, 'Ebojie', 'Jude', 'male', 'ICT/2222380208', 'statistics', 'hnd1'),
(417, 1717520960, 'John', 'Doris', 'female', 'ICT/2222380026', 'statistics', 'hnd1'),
(418, 1717520997, 'James', 'Gift', 'female', 'ICT/2222380002', 'statistics', 'hnd1'),
(419, 1717521028, 'Paul', 'Josephine', 'female', 'ICT/2222380127', 'statistics', 'hnd1'),
(420, 1717521065, 'Jacob', 'Theophilus', 'male', 'ICT/2222380353', 'statistics', 'hnd1'),
(421, 1717521097, 'Onos', 'Stephen', 'male', 'ICT/2222380506', 'statistics', 'hnd1'),
(422, 1717521152, 'Omorefe', 'Gift', 'female', 'ICT/2222380132', 'statistics', 'hnd1'),
(423, 1717521183, 'Pius', 'Ezekiel', 'male', 'ICT/2222380202', 'statistics', 'hnd1'),
(424, 1717521212, 'Tunde', 'Glory', 'female', 'ICT/2222380126', 'statistics', 'hnd1'),
(425, 1717521264, 'Yusuf', 'Basit', 'male', 'ICT/2222380008', 'statistics', 'hnd1'),
(426, 1717521396, 'Francis', 'Ifeanyi', 'male', 'ICT/2222380218', 'statistics', 'hnd1'),
(427, 1717521432, 'Andrew', 'Anietie', 'male', 'ICT/2222380051', 'statistics', 'hnd1'),
(428, 1717521485, 'Ateka', 'Destiny', 'male', 'ICT/2222380137', 'statistics', 'hnd1'),
(429, 1717521524, 'America', 'Joy', 'female', 'ICT/2222380064', 'statistics', 'hnd1'),
(430, 1717521594, 'Anthony', 'Meshach', 'male', 'ICT/2222380016', 'statistics', 'hnd1'),
(431, 1717521678, 'Abu', 'Prosper', 'male', 'ICT/2222290005', 'statistics', 'hnd2'),
(432, 1717521717, 'Adamu', 'Hamza', 'male', 'ICT/2222290054', 'statistics', 'hnd2'),
(433, 1717521758, 'Alabi', 'Victor', 'male', 'ICT/2222290149', 'statistics', 'hnd2'),
(434, 1717521800, 'Aruna', 'Jemila', 'female', 'ICT/2222290216', 'statistics', 'hnd2'),
(435, 1717521829, 'Ayeni', 'Deborah', 'female', 'ICT/2222290285', 'statistics', 'hnd2'),
(436, 1717521862, 'Asha', 'Gift', 'female', 'ICT/2222290288', 'statistics', 'hnd2'),
(437, 1717521916, 'Jacob', 'Tosin', 'male', 'ICT/2222290011', 'statistics', 'hnd2'),
(438, 1717521946, 'Aiyelangbe', 'David', 'male', 'ICT/2222290002', 'statistics', 'hnd2'),
(439, 1717521971, 'Odikpa', 'Blessing', 'female', 'ICT/2222290017', 'statistics', 'hnd2'),
(440, 1717521994, 'Ndanwa', 'Victor', 'male', 'ICT/2222290111', 'statistics', 'hnd2'),
(441, 1717522021, 'Reis', 'Maria', 'female', 'ICT/2222290103', 'statistics', 'hnd2'),
(442, 1717522051, 'Bode', 'Busayo', 'female', 'ICT/2222290059', 'statistics', 'hnd2'),
(443, 1717522082, 'Adeeko', 'Kunle', 'male', 'ICT/2222290123', 'statistics', 'hnd2'),
(444, 1717522114, 'Oladeji', 'Olanide', 'male', 'ICT/2222290788', 'statistics', 'hnd2'),
(445, 1717522138, 'Giwa', 'Abimbola', 'male', 'ICT/2222290514', 'statistics', 'hnd2'),
(446, 1717522172, 'Arobonosen', 'Beatrice', 'female', 'ICT/2222290444', 'statistics', 'hnd2'),
(447, 1717522202, 'Philip', 'Rachel', 'female', 'ICT/2222290010', 'statistics', 'hnd2'),
(448, 1717522234, 'Ogenyi', 'Patience', 'female', 'ICT/2222290909', 'statistics', 'hnd2'),
(449, 1717522258, 'Okpopo', 'Maxwell', 'male', 'ICT/2222290234', 'statistics', 'hnd2'),
(450, 1717522289, 'Onah', 'Precious', 'female', 'ICT/2222290555', 'statistics', 'hnd2');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(24, 99, 3, 8, 16, '2025-07-20 21:03:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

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
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `candidate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `election_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `vote_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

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
