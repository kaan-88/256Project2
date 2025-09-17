-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Jun 07, 2023 at 12:46 AM
-- Server version: 5.7.39
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `deneme`
--

-- --------------------------------------------------------

--
-- Table structure for table `auth`
--

CREATE TABLE `auth` (
  `id` int(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci NOT NULL,
  `birthdate` date DEFAULT NULL,
  `image` varchar(100) CHARACTER SET utf8mb4 NOT NULL,
  `surname` varchar(100) CHARACTER SET utf8mb4 NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `auth`
--

INSERT INTO `auth` (`id`, `email`, `password`, `name`, `birthdate`, `image`, `surname`) VALUES
(1, 'ali@gmail.com', '$2a$10$e5fur6yolFMdD2fICktZBeMGVtwNjtajsoSnGYRiqDfvLj3aJbsG2', 'Ali Gül', NULL, '', ''),
(2, 'avciberker@gmail.com', '$2y$10$uHZ8u47uF0JtWDnCc8xi1ObQ9vJUtrmhKlNa06duHjZPjWwbutNDy', 'Berker', '2000-11-01', 'Berker_AVCI.jpeg', 'Avcı'),
(3, 'asd@gamil.com', '$2y$10$OQL6a2kIWIKCQiZkexDOr.iqiwZE6APtM3ElWTkI9QAEZtmQNdPpu', 'asdasd', NULL, '', ''),
(4, 'ab@gmail.com', '$2y$10$eh.hmbH22rzj1qD9tHK9CO3s2nZgTDUP5z.duQFPNe6NTOHNMgb1a', 'a', NULL, '', ''),
(5, 'b@gmail.com', '$2y$10$4PR5t6rWRyLWF4954rDzM.GoeBqBzXrelLppOQbfS5H89z/zd4Xaq', 'b', NULL, '', ''),
(28, 'test2@gmail.com', '$2y$10$jElEiRm//DDIh1NODX1ZG.o/2CoksboDSTQ6VreHhek9qWE0M./le', 'test2', '2023-05-31', 'barcelona.jpeg', 'test2'),
(8, 'berker@gmail.com', '$2y$10$mpquY55As1tk7/MGPUmNf.i90XZeFxEm.sWt/DLGAZvky.9US5LHS', 'berker', NULL, '', ''),
(11, 'hakanerbey@gmail.com', '$2y$10$jV2nsMfreLPB1vU5bqhScuz6Sh3yl7p5E5K7GQ7Pg7AlB.NdBL4mG', 'Hakan', NULL, '', ''),
(14, 'aasd@gmail.com', '$2y$10$o/7ntWJ8VvJsjZ3BdiqEK.7HpXRamhHbKb/wcy/2.NbqiQZrU3QW6', 'asd', '2023-06-15', 'ex.jpg', 'asd'),
(15, 'avci@gmail.com', '$2y$10$YPpiM7xv7XI2r6/YOSlc.uKCVofGYNWRSQX2hieN.dO8nMYO1SnU6', 'berker', '2023-06-06', '3x.png', 'avcı'),
(17, 'avciberkerrrrrrr@gmail.com', '$2y$10$X.kDxtS4KbTsIcdzyztpv.H9an4J85W3EAtx5LnRB0dMIFnxLEfQ6', 'rrrrr', '2023-06-23', 'Screen Shot 2023-05-27 at 19.03.35.png', 'rrrrrr'),
(18, 'avciberkerqweqwe@gmail.com', '$2y$10$b1029Aoz76/5NEXVn6YOfeSsvquFA/OBm4ytZyHd3bxr6teq3dWpy', 'qwe', '2023-06-29', 'Screen Shot 2023-05-29 at 09.01.58.png', 'qwe'),
(26, 'rty@gmail.com', '$2y$10$h.GCwFUs83VbjfyptQ3vfOgoQe42bwdSwEAKSvvF51DrLpp2/DKuK', 'rty', '2023-06-01', 'pxfuel.jpg', 'rty'),
(27, 'test@gmail.com', '$2y$10$9sWGYBHBGS9wQKYfhCbTueE9eBbnRQHlS7j4uIuSuvPeMCZ3URhq6', 'test', '2023-06-10', 'genoa.jpeg', 'test'),
(20, 'avciberker123@gmail.com', '$2y$10$11tV4Dsgq9WP2O.FNY0ViuOZTK2S1fHzz9yE4VaDriQ/a.lGN4nVm', 'asdasd', '2023-06-14', 'suitcase.png', 'asdasd'),
(21, '12345@gmail.com', '$2y$10$7WZQYGTdJ7fDTYVoCODogehSmlw5ChpoHHq7IIQNaTE17/zteHGJ', 'qwe', NULL, '', 'qwe'),
(22, 'asdasdasd@gmail.com', '$2y$10$ceQ1ePHX4NpQT5a4OnwdPeZqgxNKgdcudfC2P7Rw8QIoik3XS6mS6', 'asdasd', '2023-06-05', '', 'asdasd'),
(23, 'ber@gmail.com', '$2y$10$q2ZeQXfv0CujPRReKMcb/.VxDqn62UDQ5.Xlm7W2I7lAd2DBOduJ2', 'ber', NULL, '', 'ber'),
(24, 'deneme@gmail.com', '$2y$10$wlPObbTc.fieLhc/1XuzY.KHe5GDlLvcpm1sT17S6ZJypcC6wXM9G', 'deneme', NULL, '', 'deneme');

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `id` int(11) NOT NULL,
  `textcontent` varchar(100) NOT NULL,
  `imagecontent` varchar(100) NOT NULL,
  `postsender_id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`id`, `textcontent`, `imagecontent`, `postsender_id`) VALUES
(6, 'hellooo', '', 2),
(7, 'qweqweqweqweqweqwe', 'pxfuel.jpg', 2),
(8, 'sadasdasdasdsadasd', 'hike.jpg', 2),
(9, 'asdasd', '', 11),
(10, 'asdasdasdasd', 'hike.jpg', 11),
(11, '', 'hacker.jpeg', 2),
(12, 'test', 'netherlands.jpeg', 2),
(13, 'deneme', 'genoa.jpeg', 2),
(14, 'test2', 'barcelona.jpeg', 2),
(15, 'test3', 'familytravel.jpeg', 2),
(17, '', 'compuser.png', 2),
(18, '<script>alert(1)</script>', '', 2),
(19, 'alert', '', 2),
(20, 'selam', 'genoa.jpeg', 2);

-- --------------------------------------------------------

--
-- Table structure for table `friend_requests`
--

CREATE TABLE `friend_requests` (
  `id` int(11) NOT NULL,
  `sender_id` int(100) NOT NULL,
  `receiver_id` int(100) NOT NULL,
  `status` enum('pending','accepted','declined','') NOT NULL DEFAULT 'pending',
  `deleterid` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `friend_requests`
--

INSERT INTO `friend_requests` (`id`, `sender_id`, `receiver_id`, `status`, `deleterid`) VALUES
(4, 2, 15, 'pending', 0),
(5, 2, 15, 'pending', 0),
(6, 2, 15, 'pending', 0),
(8, 11, 2, 'accepted', 2),
(9, 2, 19, 'pending', 0),
(10, 2, 22, 'pending', 0),
(11, 23, 2, 'accepted', 0),
(13, 2, 15, 'pending', 0),
(14, 24, 2, 'accepted', 2),
(18, 28, 27, 'pending', 0),
(19, 27, 2, 'accepted', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth`
--
ALTER TABLE `auth`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`) USING BTREE;

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `friend_requests`
--
ALTER TABLE `friend_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth`
--
ALTER TABLE `auth`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `friend_requests`
--
ALTER TABLE `friend_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
