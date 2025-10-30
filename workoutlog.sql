-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 05:15 PM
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
-- Database: `workoutlog`
--

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`, `remember_token`) VALUES
(1, 'alfon', 'alfon@gmail.com', '$2y$12$1LcdVCtb3CypPpphVAFKSO9mb35Y34Gy7YU5BRzTEaYtfqkP8/Jvq', '2025-10-25 09:38:37', '2025-10-25 09:38:37', NULL),
(2, 'deren', 'deren@gmail.com', '$2y$12$38PSob1XTGmL6RKrLdcYbecQbm4nTKLbp1Iq2jIRDr/fETleWPpfS', '2025-10-26 03:16:05', '2025-10-26 03:16:05', '9Tbt8U889onyCFxBcTmbhc5ID4u7aGlkiEA7gjSSQpHIWvo9iqzn00jmzx40'),
(3, 'alfon', 'alfonz@gmail.com', '$2y$12$IoAFdDR9pA5FqAXz6jVy2OxQ.L4D066c13WcjpjW3V3xxDxVYSKd6', '2025-10-26 06:44:16', '2025-10-26 06:44:16', NULL),
(4, 'dono', 'dono@gmail.com', '$2y$12$LO2VREdjRlRiorO7k.VNi.Pmd1TotymNrdneGSE1ovNCWmrZoPAJe', '2025-10-30 08:08:18', '2025-10-30 08:08:18', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `workouts`
--

CREATE TABLE `workouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `workout_date` date NOT NULL,
  `type` varchar(100) NOT NULL,
  `duration` int(10) UNSIGNED NOT NULL,
  `intensity` enum('low','medium','high') NOT NULL DEFAULT 'medium',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workouts`
--

INSERT INTO `workouts` (`id`, `user_id`, `workout_date`, `type`, `duration`, `intensity`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-10-25', 'Calisthenics', 30, 'medium', NULL, '2025-10-25 09:38:54', '2025-10-25 09:38:54'),
(2, 2, '2025-10-26', 'Gym', 30, 'medium', 'push day wow', '2025-10-26 03:33:17', '2025-10-30 09:05:48'),
(3, 2, '2025-10-22', 'Calisthenics', 45, 'medium', 'pull day', '2025-10-26 06:34:15', '2025-10-26 06:34:15'),
(4, 2, '2025-10-24', 'Lari', 40, 'high', '10km', '2025-10-26 06:35:48', '2025-10-26 06:36:01'),
(7, 4, '2025-10-30', 'Lari', 30, 'medium', NULL, '2025-10-30 08:08:29', '2025-10-30 08:08:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `workouts`
--
ALTER TABLE `workouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `workouts_user_fk` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `workouts`
--
ALTER TABLE `workouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `workouts`
--
ALTER TABLE `workouts`
  ADD CONSTRAINT `workouts_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
