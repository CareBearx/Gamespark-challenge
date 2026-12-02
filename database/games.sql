-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 02, 2026 at 07:52 PM
-- Server version: 9.7.1
-- PHP Version: 8.4.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gamespark`
--

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `platform` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `genre` varchar(60) NOT NULL,
  `release_year` year NOT NULL,
  `status` varchar(50) NOT NULL,
  `rating` int NOT NULL,
  `note` varchar(280) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `recommended_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `name`, `image`, `platform`, `genre`, `release_year`, `status`, `rating`, `note`, `recommended_by`, `created_at`) VALUES
(1, 'Tombraider', 'nnnn', 'PC', 'Adventure', '2013', 'Uitgespeeld', 5, 'Een fantastische avonturengame met een meeslepend verhaal, prachtige omgevingen en een sterke ontwikkeling van Lara Croft als personage.', 'Sophia', '2026-11-24 18:55:08'),
(2, 'God of war', 'https://static.wikia.nocookie.net/sony-playstation/images/6/62/God_of_War_2018_cover_standard.jpg/revision/latest?cb=20210212104221', 'PC', 'Adventure', '2018', 'Uitgespeeld', 5, 'Gewoon peak', 'Sophia', '2026-11-24 19:35:48'),
(3, 'Ark survival evolved', 'https://image.api.playstation.com/vulcan/img/rnd/202010/0818/HVUPJTyjOslwxbwCC8edPC45.png', 'PC', 'Action', '2017', 'In bezit', 3, 'Gwn niet echt leuk', 'Sophia', '2026-11-24 19:57:21'),
(4, 'Sekiro shadows die twice', 'https://woogar.com/wp-content/uploads/2019/06/shadows_die_twice-4816853.jpg', 'Playstation', 'Action', '2019', 'Uitgespeeld', 2, 'echt ass', 'M', '2026-11-25 13:02:32'),
(5, 'The Last of us', 'https://th.bing.com/th/id/OIP.5c6c7ATPqiZEDuKcQ5uGvgHaD4?w=320&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'Playstation', 'Action', '2013', 'Uitgespeeld', 5, 'Het is echt een goed en leuk spel, echt een aanrader', 'danah', '2026-11-25 17:15:55'),
(7, 'The Last of us', 'https://th.bing.com/th/id/OIP.5c6c7ATPqiZEDuKcQ5uGvgHaD4?w=320&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'Playstation', 'Adventure', '2016', 'Wishlist', 1, '', '', '2026-11-25 17:26:20'),
(8, 'test', 'https://th.bing.com/th/id/OIP.5c6c7ATPqiZEDuKcQ5uGvgHaD4?w=320&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'Playstation', 'Adventure', '2007', 'In bezit', 0, 'test', 'test', '2026-11-27 08:33:15'),
(9, 'test', 'https://static0.gamerantimages.com/wordpress/wp-content/uploads/2026/02/god-of-war-sons-of-sparta-trailer-1.jpg?q=49&fit=contain&w=2560&h=1440&dpr=2', 'Playstation', 'Shooter', '1950', 'Speelt nu', 0, 'test', 'test', '2026-11-27 08:47:12'),
(10, 'test', 'https://static.wikia.nocookie.net/sony-playstation/images/6/62/God_of_War_2018_cover_standard.jpg/revision/latest?cb=20210212104221', 'Playstation', 'RPG', '2013', 'In bezit', 0, 'test', 'test', '2026-11-27 09:05:26'),
(12, 'test', 'https://static.wikia.nocookie.net/sony-playstation/images/6/62/God_of_War_2018_cover_standard.jpg/revision/latest?cb=20210212104221', 'PC', 'Action', '2005', 'Wishlist', 0, 'test validatie rating', 'test', '2026-11-27 09:28:52'),
(15, 'test', 'https://static0.gamerantimages.com/wordpress/wp-content/uploads/2026/02/god-of-war-sons-of-sparta-trailer-1.jpg?q=49&fit=contain&w=2560&h=1440&dpr=2', 'PC', 'Action', '2010', 'Wishlist', 3, 'rating validatie', '', '2026-11-27 09:51:24'),
(16, 'test URL validatie', 'https://static0.gamerantimages.com/wordpress/wp-content/uploads/2026/02/god-of-war-sons-of-sparta-trailer-1.jpg?q=49&fit=contain&w=2560&h=1440&dpr=2', 'PC', 'Action', '2005', 'Wishlist', 3, 'test', 'test', '2026-11-27 12:33:00'),
(18, 'sophia', 'https://tse2.mm.bing.net/th/id/OIP.dNUSMMfKJw-lAAz4sMzETgHaEh?r=0&rs=1&pid=ImgDetMain&o=7&rm=3', 'Playstation', 'RPG', '1999', 'In bezit', 4, '', 'M', '2026-12-01 11:03:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`,`release_year`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
