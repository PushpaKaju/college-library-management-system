-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 09:42 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `college_library`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(150) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `publisher` varchar(150) DEFAULT NULL,
  `publication_year` year(4) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `available_quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category_id`, `publisher`, `publication_year`, `quantity`, `available_quantity`, `created_at`) VALUES
(1, 'The Alchemist', 'Paulo Coelhoo', '9780061122415', 2, 'HarperOne', '1988', 8, 7, '2026-11-23 02:56:52'),
(2, 'Rich Dad Poor Dad', 'Robert Kiyosaki', '9781612680194', 8, 'Plata Publishing', '1997', 3, 2, '2026-11-23 02:56:52'),
(3, 'Atomic Habits', 'James Clear', '9780735211292', 5, 'Avery', '2018', 4, 2, '2026-11-23 02:56:52'),
(4, 'Clean Code', 'Robert C. Martin', '9780132350884', 1, 'Prentice Hall', '2008', 2, 2, '2026-11-23 02:56:52'),
(5, 'Introduction to Algorithms', 'Thomas H. Cormen', '9780262046305', 3, 'MIT Press', '2022', 10, 10, '2026-11-23 02:56:52'),
(6, 'East of Eden', 'John Steinbeck', '6', 2, 'john', NULL, 10, 9, '2026-11-23 03:16:34'),
(10, 'Eklo', 'budhi sagar', '124325', 5, 'HarperOne', NULL, 4, 4, '2026-11-23 05:21:52'),
(11, 'Fahrenheit 451', 'Ray Bradbury', '978006112241', 3, 'Ballantine Books', NULL, 1, 1, '2026-11-24 02:51:10');

-- --------------------------------------------------------

--
-- Table structure for table `book_issues`
--

CREATE TABLE `book_issues` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('Issued','Returned') NOT NULL DEFAULT 'Issued',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_issues`
--

INSERT INTO `book_issues` (`id`, `member_id`, `book_id`, `issue_date`, `due_date`, `return_date`, `status`, `created_at`) VALUES
(1, 2, 2, '2026-11-24', '2026-11-30', '2026-11-24', 'Returned', '2026-11-24 06:22:12'),
(2, 2, 3, '2026-11-25', '2026-11-25', '2026-11-25', 'Returned', '2026-11-25 02:16:53'),
(3, 3, 10, '2026-11-25', '2026-11-11', '2026-11-25', 'Returned', '2026-11-25 03:11:09'),
(4, 2, 5, '2026-11-25', '2026-11-25', '2026-11-25', 'Returned', '2026-11-25 03:14:09'),
(5, 3, 6, '2026-11-25', '2026-11-26', '2026-11-25', 'Returned', '2026-11-25 03:19:46'),
(6, 3, 1, '2026-11-25', '2026-11-26', '2026-11-25', 'Returned', '2026-11-25 06:19:39'),
(7, 3, 2, '2026-11-25', '2026-11-26', '2026-11-25', 'Returned', '2026-11-25 06:19:39'),
(8, 3, 3, '2026-11-25', '2026-11-26', NULL, 'Issued', '2026-11-25 06:19:39'),
(9, 2, 1, '2026-11-23', '2026-11-24', '2026-11-25', 'Returned', '2026-11-25 07:40:19'),
(10, 3, 1, '2026-11-25', '2026-11-26', NULL, 'Issued', '2026-11-25 07:52:22'),
(11, 3, 2, '2026-11-25', '2026-11-26', NULL, 'Issued', '2026-11-25 07:52:22'),
(12, 3, 3, '2026-11-25', '2026-11-26', NULL, 'Issued', '2026-11-25 07:52:22'),
(13, 4, 6, '2026-11-23', '2026-11-24', NULL, 'Issued', '2026-11-25 08:30:40'),
(14, 4, 10, '2026-11-23', '2026-11-24', '2026-11-27', 'Returned', '2026-11-25 08:30:40'),
(15, 4, 11, '2026-11-23', '2026-11-24', '2026-11-26', 'Returned', '2026-11-25 08:30:40'),
(16, 4, 11, '2026-11-27', '2026-12-01', '2026-11-27', 'Returned', '2026-11-27 06:35:58');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Programming', 'Programming and software development books', '2026-11-23 08:08:05'),
(2, 'Fiction', 'Fiction and story books', '2026-11-23 08:08:05'),
(3, 'Science', 'Science and technology books', '2026-11-23 08:08:05'),
(4, 'Business', 'Business and management books', '2026-11-23 08:08:05'),
(5, 'Personal Development', 'Self-improvement books', '2026-11-23 08:08:05'),
(8, 'Finance', 'Managing personal income, spending, saving, and investing.', '2026-11-24 02:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `fines`
--

CREATE TABLE `fines` (
  `id` int(11) NOT NULL,
  `issue_id` int(11) NOT NULL,
  `overdue_days` int(11) NOT NULL,
  `fine_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid',
  `payment_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fines`
--

INSERT INTO `fines` (`id`, `issue_id`, `overdue_days`, `fine_amount`, `payment_status`, `payment_date`, `created_at`) VALUES
(1, 9, 1, 5.00, 'Unpaid', '2026-11-25', '2026-11-25 07:40:28'),
(2, 15, 2, 10.00, 'Paid', '2026-11-26', '2026-11-26 02:37:27'),
(3, 14, 3, 15.00, 'Paid', '2026-11-27', '2026-11-27 06:38:41');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `member_type` enum('Student','Teacher') NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `full_name`, `member_type`, `email`, `phone`, `address`, `created_at`) VALUES
(2, 'aayusha', 'Teacher', 'aayusah12@gmail.com', '9861695201', 'Bhaktapur', '2026-11-24 05:48:07'),
(3, 'Pragya Chaguthi', 'Student', 'pragya@gmail.com', '9772871987', 'Suryabinayak', '2026-11-25 02:30:04'),
(4, 'era', 'Student', 'era@gmail.com', '9745678765', 'Bhaktapur', '2026-11-25 08:30:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `fk_books_categories` (`category_id`);

--
-- Indexes for table `book_issues`
--
ALTER TABLE `book_issues`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_issues_members` (`member_id`),
  ADD KEY `fk_issues_books` (`book_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fines_issues` (`issue_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `book_issues`
--
ALTER TABLE `book_issues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `fines`
--
ALTER TABLE `fines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `book_issues`
--
ALTER TABLE `book_issues`
  ADD CONSTRAINT `fk_issues_books` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_issues_members` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `fines`
--
ALTER TABLE `fines`
  ADD CONSTRAINT `fk_fines_issues` FOREIGN KEY (`issue_id`) REFERENCES `book_issues` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
