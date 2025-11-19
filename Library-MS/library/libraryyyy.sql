-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2024 at 08:17 AM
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
-- Database: `library`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `AdminId` int(11) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`AdminId`, `UserName`, `Password`) VALUES
(1, 'admin', 'pwd123');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `AuthorId` int(11) NOT NULL,
  `AuthorName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`AuthorId`, `AuthorName`) VALUES
(1, 'Dennis Ritchie'),
(2, 'Joshua Bloch'),
(3, 'Robert Lafore'),
(4, 'Mark Lutz'),
(5, 'David Flanagan'),
(6, 'Jon Duckett'),
(7, 'Paul Samuelson'),
(8, 'Charles T. Horngren'),
(9, 'John F. Wakerly'),
(10, 'Raymond Murphy'),
(11, 'John D. Cook'),
(12, 'Andrew S. Tanenbaum'),
(13, 'Elmasri Navathe'),
(14, 'Forouzan Behrouz');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `BookId` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `AuthorId` int(11) DEFAULT NULL,
  `ISBN` varchar(20) DEFAULT NULL,
  `PublicationYear` year(4) DEFAULT NULL,
  `CopiesAvailable` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`BookId`, `Title`, `AuthorId`, `ISBN`, `PublicationYear`, `CopiesAvailable`) VALUES
(29, 'C Programming', 1, '9780131103627', '2003', 15),
(30, 'Java Programming', 2, '9780134685991', '2020', 10),
(31, 'DSA', 3, '9780134484143', '2021', 8),
(32, 'Python', 4, '9781593279288', '2022', 12),
(33, 'JavaScript', 5, '9781491952023', '2023', 9),
(34, 'HTML and CSS', 6, '9781491918050', '2023', 14),
(35, 'Economics', 7, '9780134514550', '2021', 7),
(36, 'Accounting', 8, '9780134461634', '2020', 11),
(37, 'Digital Logic', 9, '9780132114678', '2022', 10),
(38, 'English', 10, '9780194201111', '2021', 15),
(39, 'Mathematics', 11, '9780130461957', '2019', 8),
(40, 'Operating System', 12, '9780133805914', '2023', 6),
(41, 'Database', 13, '9780134856981', '2022', 9),
(42, 'Fundamentals of Information Technology', 14, '9780137002368', '2023', 10),
(43, 'Database System', 13, '3463647', '1999', 12);

-- --------------------------------------------------------

--
-- Table structure for table `book_requests`
--

CREATE TABLE `book_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `book_author` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `request_date` datetime NOT NULL,
  `issue_date` datetime DEFAULT NULL,
  `return_date` datetime DEFAULT NULL,
  `fine` decimal(10,2) DEFAULT NULL,
  `approved` tinyint(1) DEFAULT 0,
  `book_title` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_requests`
--

INSERT INTO `book_requests` (`id`, `user_id`, `book_name`, `book_author`, `price`, `request_date`, `issue_date`, `return_date`, `fine`, `approved`, `book_title`, `author`, `reason`) VALUES
(1, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 1, 'Java', 'Joshua Bloch', 'to study'),
(2, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 0, 'Harry Potter', 'J.K Rowling', 'to read'),
(3, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 0, 'C Programming', '1', 'to study'),
(4, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 0, 'C Programming', 'Jon Duckett', 'To learn coding\r\n'),
(5, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 0, 'Mathematics', 'John D. Cook', 'to practice'),
(6, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 0, 'Python', 'Mark Lutz', 'to learn'),
(7, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 1, 'HTML and CSS', 'Jon Duckett', 'to learn'),
(8, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 1, 'English', 'Raymond Murphy', 'to do exercise'),
(9, 1, '', '', 0.00, '0000-00-00 00:00:00', NULL, NULL, NULL, 0, 'Accounting', 'Charles T. Horngren', 'vjvkjvlj');

-- --------------------------------------------------------

--
-- Table structure for table `issued_books`
--

CREATE TABLE `issued_books` (
  `IssueId` int(11) NOT NULL,
  `BookId` int(11) DEFAULT NULL,
  `StudentId` int(11) DEFAULT NULL,
  `IssueDate` date DEFAULT NULL,
  `ReturnDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issued_books`
--

INSERT INTO `issued_books` (`IssueId`, `BookId`, `StudentId`, `IssueDate`, `ReturnDate`) VALUES
(4, 29, 1, '2024-02-22', '2024-03-03');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `StudentId` int(11) NOT NULL,
  `Name` varchar(255) DEFAULT NULL,
  `Class` varchar(50) DEFAULT NULL,
  `ContactInfo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`StudentId`, `Name`, `Class`, `ContactInfo`) VALUES
(1, 'Rima Dhakal', 'B-2', '9845679043'),
(2, 'Susma Giri', '3B', '98494305436');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `account_type` varchar(50) DEFAULT NULL,
  `username` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `account_type`, `username`) VALUES
(1, 'Rita Basnet', 'rita@gmail.com', 'pwd123', 'Student', 'rita12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`AdminId`),
  ADD UNIQUE KEY `UserName` (`UserName`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`AuthorId`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`BookId`),
  ADD UNIQUE KEY `ISBN` (`ISBN`),
  ADD KEY `AuthorId` (`AuthorId`);

--
-- Indexes for table `book_requests`
--
ALTER TABLE `book_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `issued_books`
--
ALTER TABLE `issued_books`
  ADD PRIMARY KEY (`IssueId`),
  ADD KEY `BookId` (`BookId`),
  ADD KEY `StudentId` (`StudentId`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`StudentId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `AdminId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `AuthorId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `BookId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `book_requests`
--
ALTER TABLE `book_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `issued_books`
--
ALTER TABLE `issued_books`
  MODIFY `IssueId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `StudentId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`AuthorId`) REFERENCES `authors` (`AuthorId`);

--
-- Constraints for table `book_requests`
--
ALTER TABLE `book_requests`
  ADD CONSTRAINT `book_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `issued_books`
--
ALTER TABLE `issued_books`
  ADD CONSTRAINT `issued_books_ibfk_1` FOREIGN KEY (`BookId`) REFERENCES `books` (`BookId`),
  ADD CONSTRAINT `issued_books_ibfk_2` FOREIGN KEY (`StudentId`) REFERENCES `students` (`StudentId`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
