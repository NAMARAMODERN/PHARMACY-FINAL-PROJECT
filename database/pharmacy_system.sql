-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2026 at 07:26 AM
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
-- Database: `pharmacy_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(60) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `expiry_date` date DEFAULT NULL,
  `supplier` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `name`, `category`, `price`, `stock`, `expiry_date`, `supplier`, `created_at`) VALUES
(1, 'Paracetamol 500mg', 'Painkiller', 500.00, 120, '2027-08-31', 'Cipla Quality Chemicals', '2026-11-09 19:54:38'),
(2, 'Amoxicillin 500mg', 'Antibiotic', 1500.00, 60, '2027-05-15', 'Kampala Pharmaceutical Industries', '2026-11-09 19:54:38'),
(3, 'Coartem 20/120mg', 'Antimalarial', 8000.00, 45, '2027-11-30', 'Novartis', '2026-11-09 19:54:38'),
(4, 'Ibuprofen 400mg', 'Painkiller', 800.00, 80, '2027-03-20', 'Cipla Quality Chemicals', '2026-11-09 19:54:38'),
(5, 'Ciprofloxacin 500mg', 'Antibiotic', 2500.00, 8, '2027-01-31', 'Kampala Pharmaceutical Industries', '2026-11-09 19:54:38'),
(6, 'ORS Sachets', 'Rehydration', 1000.00, 70, '2028-02-28', 'Medipharm Uganda', '2026-11-09 19:54:38'),
(7, 'Metronidazole 400mg', 'Antibiotic', 1200.00, 6, '2027-06-30', 'Medipharm medic Uganda', '2026-11-09 19:54:38'),
(8, 'Vitamin C 500mg', 'Supplement', 3000.00, 90, '2028-01-15', 'Quality Chemicals', '2026-11-09 19:54:38'),
(9, 'Cough Syrup 100ml', 'Cold and Cough', 4500.00, 25, '2027-09-10', 'Medipharm Uganda', '2026-11-09 19:54:38'),
(10, 'Cetirizine 10mg', 'Antihistamine', 1000.00, 9, '2027-07-31', 'Cipla Quality Chemicals', '2026-11-09 19:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'NAMARA Modern', 'namara.modern@stud.umu.ac.ug', '$2y$10$pDdZ/rsh9PyspsUgwD157./9uMpRaiouLXfAmVtBYrVJXcKVBryRe', '2026-11-09 20:36:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
