-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2025 at 02:39 AM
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
-- Database: `equiz_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `quizId` int(11) NOT NULL,
  `questionIdInQuiz` varchar(50) NOT NULL,
  `text` text NOT NULL,
  `type` enum('multiple','truefalse','essay') NOT NULL,
  `options` text DEFAULT NULL,
  `correctAnswer` varchar(255) DEFAULT NULL,
  `points` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `quizId`, `questionIdInQuiz`, `text`, `type`, `options`, `correctAnswer`, `points`) VALUES
(60, 12, '12-q1', 'aaa', 'multiple', '[\"aaa\",\"aa\",\"a\",\" \"]', 'A', 10),
(61, 12, '12-q2', 'q', 'multiple', '[\"qqq\",\"qq\",\"q\",\" \"]', 'A', 10),
(62, 12, '12-q3', 'a', 'truefalse', '', 'True', 10),
(63, 12, '12-q4', 'b', 'truefalse', '', 'True', 10),
(64, 12, '12-q5', 'c', 'truefalse', '', 'True', 10),
(65, 12, '12-q6', 'w', 'multiple', '[\"www\",\"ww\",\"wwww\",\"w\"]', 'A', 10),
(72, 15, '15-q1', 'w', 'truefalse', '', 'True', 10),
(73, 15, '15-q2', 'w', 'multiple', '[\"w\",\"Option B\",\"Option C\",\"Option D\"]', 'A', 10),
(74, 15, '15-q3', 'w', 'essay', '', '', 10);

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `instructorId` int(11) NOT NULL,
  `instructorName` varchar(100) NOT NULL,
  `timeType` enum('overall','perQuestion') NOT NULL,
  `timeLimit` int(11) NOT NULL,
  `scoreRelease` enum('instant','manual') NOT NULL,
  `viewAnswers` enum('yes','no') NOT NULL DEFAULT 'no',
  `randomize` enum('yes','no') NOT NULL DEFAULT 'yes',
  `questionsCount` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','active') NOT NULL,
  `createdAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `title`, `description`, `instructorId`, `instructorName`, `timeType`, `timeLimit`, `scoreRelease`, `viewAnswers`, `randomize`, `questionsCount`, `status`, `createdAt`) VALUES
(12, 'Astronomy', 'ww', 6, 'Achel Kaye L. Hidalgo', 'overall', 30, 'instant', 'yes', 'yes', 6, 'draft', '2025-12-18 09:02:12'),
(15, 'Astronomy', 'w', 4, 'Lloyd Instructor', 'overall', 30, 'instant', 'yes', 'yes', 3, 'active', '2025-12-18 09:38:34');

-- --------------------------------------------------------

--
-- Table structure for table `scores`
--

CREATE TABLE `scores` (
  `id` int(11) NOT NULL,
  `studentId` int(11) NOT NULL,
  `quizId` int(11) NOT NULL,
  `quizTitle` varchar(255) NOT NULL,
  `score` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `submittedAt` datetime DEFAULT current_timestamp(),
  `releaseStatus` enum('pending','released') NOT NULL,
  `studentAnswers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`studentAnswers`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scores`
--

INSERT INTO `scores` (`id`, `studentId`, `quizId`, `quizTitle`, `score`, `total`, `submittedAt`, `releaseStatus`, `studentAnswers`) VALUES
(33, 4, 15, 'Astronomy', 20, 30, '2025-12-18 09:38:59', 'pending', '{\"15-q1\":\"True\",\"15-q2\":\"A\",\"15-q3\":\"w\"}');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `uid` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `displayName` varchar(100) NOT NULL,
  `role` enum('student','instructor') NOT NULL,
  `createdAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `email`, `password`, `displayName`, `role`, `createdAt`) VALUES
(4, 'Ins@gmail.com', 'ins123', 'Lloyd Instructor', 'instructor', '2025-12-18 06:57:06'),
(5, 'Stu@gmail.com', 'stu123', 'John Lloyd L. Cartin', 'student', '2025-12-18 06:58:02'),
(6, 'Stu1@gmail.com', 'stu123', 'Achel Kaye L. Hidalgo', 'student', '2025-12-18 06:58:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scores`
--
ALTER TABLE `scores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`uid`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `scores`
--
ALTER TABLE `scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
