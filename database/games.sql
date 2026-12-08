-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 08, 2026 at 09:46 AM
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
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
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
(2, 'Dying light', 'https://th.bing.com/th/id/R.5bf45fcebfbf5a48eec9077f3762d294?rik=%2fm37FakqRr%2bA%2fg&pid=ImgRaw&r=0', 'PC', 'Horror', '2015', 'Speelt nu', 4, 'Erg leuke zombiegame met veel vrijheid. Vooral het rondrennen door de stad en de combinatie van parkour en combat vind ik vet. In de avond wordt de game een stuk spannender. Ik heb de game nog niet uitgespeeld maar ik geef het voor nu 4 sterren!', 'Jan', '2026-12-03 22:21:31'),
(3, 'Uncharted 4: A Thief\'s End', 'https://tse3.mm.bing.net/th/id/OIP.WjBDCxxqMJY74l2GJ59zRwHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3', 'Playstation', 'Adventure', '2016', 'In bezit', 0, 'Heb deze game al gekocht maar moet er nog aan beginnen. Vooral benieuwd naar het verhaal, de verschillende gebieden en de combinatie van klimmen, ontdekken en actie.', 'Bart', '2026-12-03 22:22:44'),
(4, 'VALORANT', 'https://cdn.gameleap.com/images/articles/art_gFmajVBhdE/feature/0.6x.webp', 'PC', 'Shooter', '2020', 'Speelt nu', 3, 'Redelijk leuke competitive shooter om met vrienden te spelen. Ik vind het vooral leuk dat iedere agent andere abilities heeft, waardoor potjes steeds anders kunnen verlopen.', 'Emma', '2026-12-03 22:24:18'),
(5, 'The Legend of Zelda: Breath of the Wild', 'https://www.newgamenetwork.com/images/uploads/games/1484432106_zeldabreathofwild.jpg', 'Nintendo switch', 'Adventure', '2017', 'Wishlist', 0, '', '', '2026-12-03 22:26:16'),
(7, 'Life is strange', 'https://gaming-cdn.com/images/products/9028/616x353/life-is-strange-remastered-collection-pc-steam-cover.jpg?v=1753275861', 'Playstation', 'Adventure', '2015', 'Uitgespeeld', 5, 'echt een hele goede story game. Ik vond vooral dat je zelf keuzes kunt maken die invloed hebben op hoe het verhaal verdergaat. De sfeer, personages en het terugdraaien van de tijd maken de game heel anders dan andere adventure games.', 'Ariana', '2026-12-03 23:28:46'),
(9, 'The witcher 3: Wild hunt', 'https://sm.ign.com/t/ign_pt/game/t/the-witche/the-witcher-3_942n.600.jpg', 'Xbox', 'RPG', '2015', 'Wishlist', 0, 'Deze game staat al lang op mijn lijstje. Ik hoor vaak dat het verhaal, de missies en de open wereld erg goed zijn. Vooral de hoeveelheid content en keuzes lijken mij interessant.', '', '2026-12-04 08:32:48'),
(10, 'Cyberpunk 2077', 'https://images.igdb.com/igdb/image/upload/t_1080p/coaih8.jpg', 'PC', 'RPG', '2015', 'Wishlist', 0, 'Deze game staat al lang op mijn lijstje. Ik hoor vaak dat het verhaal, de missies en de open wereld erg goed zijn. Vooral de hoeveelheid content en keuzes lijken mij interessant.', 'Akram', '2026-12-04 08:34:27'),
(12, 'forza horizon 5', 'https://image.api.playstation.com/vulcan/ap/rnd/202501/2717/42b3ee6b1b2094212231b0b0a82824f687fc5c4dc9bde31c.png', 'Xbox', 'Racing', '2021', 'Uitgespeeld', 5, 'Een van de mooiste racegames die ik heb gespeeld. Er zijn veel auto\'s beschikbaar en de open wereld maakt het leuk om rond te rijden en uitdagingen te doen.', '', '2026-12-04 08:41:30'),
(14, 'the last of us 2', 'https://juegosedi.com/wp-content/uploads/2024/08/1701965122-the-last-of-us-part-ii-remastered-ps5-pre-orden-0.jpg', 'Playstation', 'Adventure', '2020', 'Uitgespeeld', 4, '', 'Jan', '2026-12-04 10:43:13'),
(15, 'tekken 6', 'https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/78935c04-0688-46df-b8b7-6db849b53e20/dh3xqu9-91c951d2-ac87-4c8e-ba06-9238141fde5b.jpg?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiJcL2ZcLzc4OTM1YzA0LTA2ODgtNDZkZi1iOGI3LTZkYjg0OWI1M2UyMFwvZGgzeHF1OS05MWM5NTFkMi1hYzg3LTRjOGUtYmEwNi05MjM4MTQxZmRlNWIuanBnIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.iYa949sI3aDq9l2I8FFRDXSzcXhPh4DGGkrknFpScLM', 'Playstation', 'Action', '2007', 'Uitgespeeld', 5, 'Tekken 6 is een leuke vechtgame met veel verschillende personages en gevechtsstijlen. De gameplay speelt soepel en biedt genoeg uitdaging voor zowel beginners als ervaren spelers. Vooral de veelzijdige gevechten en leuke multiplayer maken het spel erg vermakelijk.', '', '2026-12-04 15:51:35');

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
