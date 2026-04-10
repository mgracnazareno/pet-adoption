-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Apr 09, 2026 at 05:45 PM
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
-- Database: `meq6petadoption`
--

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `species` varchar(100) NOT NULL,
  `age_group` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `age_num` int(11) NOT NULL,
  `status` varchar(120) NOT NULL,
  `traits` varchar(255) NOT NULL,
  `image_url` text NOT NULL,
  `description` text NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `name`, `species`, `age_group`, `gender`, `age_num`, `status`, `traits`, `image_url`, `description`, `create_at`) VALUES
(1, 'Buddy', 'Dog', 'Adult', 'Male', 3, 'available', 'Friendly, Playful, Vaccinated', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=400', 'Buddy is an energetic golden retriever who loves fetch and long walks.', '2026-04-09 15:42:36'),
(2, 'Luna', 'Cat', 'Young', 'Female', 1, 'available', 'Friendly, Calm, House-trained', 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=400', 'Luna is a gentle tabby who loves to cuddle and sit by the window.', '2026-04-09 15:42:36'),
(3, 'Max', 'Dog', 'Senior', 'Male', 8, 'available', 'Calm, House-trained, Vaccinated', 'https://images.unsplash.com/photo-1558788353-f76d92427f16?w=400', 'Max is a wise old beagle who enjoys quiet evenings and belly rubs.', '2026-04-09 15:42:36'),
(4, 'Mochi', 'Cat', 'Baby', 'Female', 0, 'available', 'Friendly, Playful, Good with kids', 'https://images.unsplash.com/photo-1592194996308-7b43878e84a6?w=400', 'Mochi is a tiny kitten full of energy and curiosity.', '2026-04-09 15:42:36'),
(5, 'Rocky', 'Dog', 'Young', 'Male', 2, 'reserved', 'Friendly, Playful, Good with kids', 'https://images.unsplash.com/photo-1568572933382-74d440642117?w=400', 'Rocky is a playful husky pup who loves the snow and open spaces.', '2026-04-09 15:42:36'),
(6, 'Cleo', 'Rabbit', 'Young', 'Female', 1, 'available', 'Calm, House-trained, Friendly', 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?w=400', 'Cleo is a fluffy white rabbit who loves to hop around and explore.', '2026-04-09 15:42:36'),
(7, 'Oliver', 'Cat', 'Adult', 'Male', 4, 'available', 'Friendly, Calm, Vaccinated', 'https://images.unsplash.com/photo-1526336024174-e58f5cdd8e13?w=400', 'Oliver is a laid-back orange tabby who gets along with everyone.', '2026-04-09 15:42:36'),
(8, 'Bella', 'Dog', 'Adult', 'Female', 5, 'adopted', 'Friendly, House-trained, Vaccinated', 'https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?w=400', 'Bella is a sweet labrador who has already found her forever home.', '2026-04-09 15:42:36'),
(9, 'Pip', 'Bird', 'Young', 'Male', 1, 'available', 'Friendly, Playful', 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=400', 'Pip is a cheerful parakeet who loves to sing and mimic sounds.', '2026-04-09 15:42:36'),
(10, 'Daisy', 'Dog', 'Baby', 'Female', 0, 'available', 'Friendly, Playful, Good with kids', 'https://images.unsplash.com/photo-1601979031925-424e53b6caaa?w=400', 'Daisy is an adorable poodle puppy looking for a loving family.', '2026-04-09 15:42:36'),
(11, 'Shadow', 'Cat', 'Senior', 'Male', 10, 'available', 'Calm, House-trained, Vaccinated', 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=400', 'Shadow is a dignified black cat who enjoys quiet companionship.', '2026-04-09 15:42:36'),
(12, 'Thumper', 'Rabbit', 'Baby', 'Male', 0, 'available', 'Friendly, Playful, Good with kids', 'https://images.unsplash.com/photo-1559214369-a6b1d7919865?w=400', 'Thumper is a tiny bunny who loves to binky and play.', '2026-04-09 15:42:36'),
(13, 'Nala', 'Dog', 'Young', 'Female', 2, 'available', 'Friendly, Vaccinated, Good with kids', 'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?w=400', 'Nala is a sweet shepherd mix who loves kids and outdoor adventures.', '2026-04-09 15:42:36'),
(14, 'Milo', 'Cat', 'Young', 'Male', 2, 'reserved', 'Playful, Friendly, House-trained', 'https://images.unsplash.com/photo-1555685812-4b943f1cb0eb?w=400', 'Milo is a curious tabby who loves chasing toys and climbing shelves.', '2026-04-09 15:42:36'),
(16, 'Bear', 'Dog', 'Adult', 'Male', 6, 'available', 'Calm, House-trained, Vaccinated', 'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?w=400', 'Bear is a gentle giant who loves lounging and slow morning walks.', '2026-04-09 15:42:36'),
(17, 'Pearl', 'Cat', 'Adult', 'Female', 3, 'available', 'Calm, Friendly, Vaccinated', 'https://images.unsplash.com/photo-1561948955-570b270e7c36?w=400', 'Pearl is an elegant white cat who loves being brushed and pampered.', '2026-04-09 15:42:36'),
(18, 'Gizmo', 'Rabbit', 'Adult', 'Male', 2, 'available', 'Calm, House-trained, Friendly', 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?w=400', 'Gizmo is a relaxed Holland Lop who enjoys being held and petted.', '2026-04-09 15:42:36'),
(19, 'Zoe', 'Dog', 'Senior', 'Female', 9, 'available', 'Calm, House-trained, Vaccinated', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=400', 'Zoe is a sweet senior poodle who still has plenty of love to give.', '2026-04-09 15:42:36'),
(20, 'Simba', 'Cat', 'Baby', 'Male', 0, 'available', 'Friendly, Playful, Good with kids', 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=400', 'Simba is a tiny lion-hearted kitten ready for his forever family.', '2026-04-09 15:42:36'),
(21, 'Charlie', 'Dog', 'Young', 'Male', 3, 'available', 'Friendly, Playful, Vaccinated', 'https://images.unsplash.com/photo-1568572933382-74d440642117?w=400', 'Charlie is a bouncy beagle mix who loves sniffing and exploring.', '2026-04-09 15:42:36'),
(22, 'Lily', 'Rabbit', 'Young', 'Female', 1, 'reserved', 'Friendly, Calm, Good with kids', 'https://images.unsplash.com/photo-1559214369-a6b1d7919865?w=400', 'Lily is a gentle mini rex rabbit who loves cuddles and fresh greens.', '2026-04-09 15:42:36'),
(23, 'Oreo', 'Cat', 'Adult', 'Male', 5, 'available', 'Calm, House-trained, Vaccinated', 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=400', 'Oreo is a black and white cat with a calm and loving personality.', '2026-04-09 15:42:36'),
(24, 'Rex', 'Dog', 'Adult', 'Male', 4, 'adopted', 'Friendly, House-trained, Good with kids', 'https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?w=400', 'Rex is a loyal german shepherd who has found his forever home.', '2026-04-09 15:42:36'),
(25, 'Sunny', 'Bird', 'Young', 'Female', 1, 'available', 'Friendly, Playful, Vaccinated', 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=400', 'Sunny is a bright yellow canary who fills the room with beautiful songs.', '2026-04-09 15:42:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
