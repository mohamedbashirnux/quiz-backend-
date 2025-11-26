-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 07:06 PM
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
-- Database: `quiz`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'quiz', '$2y$10$pjuMm.fwIJSl5CuWI0A/ru29cOGCM5w1Pht.MU9xKTSvDE8CNy7sW', '2025-06-22 17:13:30'),
(2, 'hi@fsfsf', '$2y$10$F76A..yevmU.iYiWQUopQuRNldNgFqUsFcmP3QFzkYcHfOqGjoqdu', '2025-06-24 09:04:49'),
(3, 'Abdulaahi27', '$2y$10$zYGKUh25s6Rsz46BNC7HT.5RhZajWyxJpHw3T.XfvSFPgx4Z.iFy.', '2025-06-28 04:52:46'),
(4, 'bakeeri', '$2y$10$t54hJgmBPofRKuMkDmvJkeExYk5Zz/rdZw.ovXa2RILm1NE4eKe1m', '2025-06-30 07:49:54');

-- --------------------------------------------------------

--
-- Table structure for table `allocate_teacher_subject`
--

CREATE TABLE `allocate_teacher_subject` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `allocate_teacher_subject`
--

INSERT INTO `allocate_teacher_subject` (`id`, `teacher_id`, `subject_id`, `created_at`) VALUES
(6, 6, 3, '2025-07-05 17:17:32'),
(7, 7, 1, '2025-07-05 17:17:56'),
(8, 8, 4, '2025-08-06 13:19:54');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `education_level` enum('Primary','Middle','High') NOT NULL,
  `class_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `education_level`, `class_name`) VALUES
(1, 'Primary', 'Grade 1'),
(2, 'High', 'Grade 12'),
(3, 'Primary', 'mls19');

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `option_text` varchar(255) NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `question_id`, `option_text`, `is_correct`, `created_at`) VALUES
(12, 8, 'True', 1, '2025-07-05 17:19:47'),
(13, 8, 'False', 0, '2025-07-05 17:19:47'),
(18, 10, '1', 0, '2025-07-05 17:31:33'),
(19, 10, '4', 0, '2025-07-05 17:31:33'),
(20, 10, '6', 1, '2025-07-05 17:31:33'),
(21, 10, '8', 0, '2025-07-05 17:31:33'),
(22, 11, '6', 1, '2025-07-05 17:34:39'),
(23, 11, '1', 0, '2025-07-05 17:34:39'),
(24, 11, '3', 0, '2025-07-05 17:34:39'),
(25, 11, '1', 0, '2025-07-05 17:34:39'),
(26, 12, 'he is home', 0, '2025-07-05 17:39:04'),
(27, 12, 'univerity', 1, '2025-07-05 17:39:04'),
(28, 12, 'school', 0, '2025-07-05 17:39:04'),
(29, 12, 'date', 0, '2025-07-05 17:39:04'),
(30, 13, 'True', 1, '2025-07-05 17:39:40'),
(31, 13, 'False', 0, '2025-07-05 17:39:40'),
(32, 14, 'True', 1, '2025-08-06 13:21:03'),
(33, 14, 'False', 0, '2025-08-06 13:21:03'),
(34, 15, '5', 0, '2025-08-06 13:21:34'),
(35, 15, '6', 0, '2025-08-06 13:21:34'),
(36, 15, '0', 1, '2025-08-06 13:21:34'),
(37, 15, '1', 0, '2025-08-06 13:21:34');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `question_type` enum('short_answer','multiple_choice','true_false') NOT NULL DEFAULT 'short_answer',
  `marks` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `created_at`, `question_type`, `marks`) VALUES
(8, 5, '2+2 is 4', '2025-07-05 17:19:47', 'true_false', 2),
(10, 5, 'what is 3+3', '2025-07-05 17:31:33', 'multiple_choice', 4),
(11, 5, '3+3 is', '2025-07-05 17:34:39', 'multiple_choice', 4),
(12, 5, 'whre is ali', '2025-07-05 17:39:04', 'multiple_choice', 4),
(13, 5, 'aisha is female', '2025-07-05 17:39:40', 'true_false', 1),
(14, 6, '2+2 waa 4', '2025-08-06 13:21:03', 'true_false', 1),
(15, 6, '2-2 is', '2025-08-06 13:21:34', 'multiple_choice', 5);

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `time_duration` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `title`, `time_duration`, `teacher_id`, `subject_id`, `created_at`) VALUES
(5, 'Biology midterm quiz', 20, 6, 3, '2025-07-05 17:19:07'),
(6, 'mid termm quiz', 10, 8, 4, '2025-08-06 13:20:22');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `parent_phone` varchar(50) DEFAULT NULL,
  `class_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `full_name`, `username`, `password`, `gender`, `date_of_birth`, `parent_phone`, `class_id`, `created_at`, `updated_at`) VALUES
(5, '3920', 'mohamed Bashir nuh', 'mohamed', '$2y$10$NwQjrYwGmIldiDUi.klWq.O3Yioha5Rh.S.7LmTWlkCuMxwheR//m', 'Male', '2010-01-01', '613121212', 2, '2025-07-05 17:01:08', '2025-07-05 17:01:08'),
(6, '1212', 'munasar', 'munasar', '$2y$10$/S.BnVOM/OWnt.IEglhW6O8hqyK3vWGK67unyHQB10TQ63Te5QtKK', 'Male', '2010-01-01', '614445555', 1, '2025-07-05 17:16:03', '2025-07-05 17:16:03'),
(7, '9979', 'abdi nasir', 'abdi09', '$2y$10$bDwqGuEg5id2At4vSjWCc.7iEkYW8gsOiPuWORmIWdyOVz42sR5ea', 'Male', '2010-01-08', '211212', 3, '2025-08-06 13:19:00', '2025-08-06 13:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `student_answers`
--

CREATE TABLE `student_answers` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `option_id` int(11) DEFAULT NULL,
  `answer_text` text DEFAULT NULL,
  `answered_at` datetime DEFAULT current_timestamp(),
  `marks_earned` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_answers`
--

INSERT INTO `student_answers` (`id`, `student_id`, `quiz_id`, `question_id`, `option_id`, `answer_text`, `answered_at`, `marks_earned`) VALUES
(38, 5, 5, 8, 12, NULL, '2025-07-06 09:01:14', 2),
(39, 5, 5, 10, 20, NULL, '2025-07-06 09:01:14', 4),
(40, 5, 5, 11, 22, NULL, '2025-07-06 09:01:14', 4),
(41, 5, 5, 12, 26, NULL, '2025-07-06 09:01:14', 0),
(42, 5, 5, 13, 31, NULL, '2025-07-06 09:01:14', 0),
(43, 7, 6, 14, 33, NULL, '2025-08-06 16:22:26', 0),
(44, 7, 6, 15, 36, NULL, '2025-08-06 16:22:26', 5);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `class_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `class_id`) VALUES
(1, 'math', 1),
(2, 'English', 1),
(3, 'Biology', 2),
(4, 'biology', 3);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `full_name`, `username`, `password`, `phone_number`, `created_at`) VALUES
(6, 'najib abdi farah', 'najiib', '$2y$10$aFI7IRwtwSQuN7rS7ywGpO1PQLfMA4Si04H3bOF47AlQyo5Jcntvy', '614555555', '2025-07-05 17:16:31'),
(7, 'naasir farah', 'naasir', '$2y$10$xwlAUJoC6EVDtFMwDXiv9Oi2k1GdX4Da48fiq581.lqYC2Z.H1xEO', '61555555', '2025-07-05 17:16:55'),
(8, 'xawo farah', 'xaawo', '$2y$10$Q3tJjoEgKmEwz2ZAAH02OOMblXqdas96Zy.SnNlwFWwkh8OvevH6q', '121212', '2025-08-06 13:19:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `allocate_teacher_subject`
--
ALTER TABLE `allocate_teacher_subject`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_allocation` (`teacher_id`,`subject_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `student_answers`
--
ALTER TABLE `student_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `option_id` (`option_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `allocate_teacher_subject`
--
ALTER TABLE `allocate_teacher_subject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `student_answers`
--
ALTER TABLE `student_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `allocate_teacher_subject`
--
ALTER TABLE `allocate_teacher_subject`
  ADD CONSTRAINT `allocate_teacher_subject_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `allocate_teacher_subject_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `options`
--
ALTER TABLE `options`
  ADD CONSTRAINT `options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quizzes_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_answers`
--
ALTER TABLE `student_answers`
  ADD CONSTRAINT `student_answers_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `student_answers_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`),
  ADD CONSTRAINT `student_answers_ibfk_3` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`),
  ADD CONSTRAINT `student_answers_ibfk_4` FOREIGN KEY (`option_id`) REFERENCES `options` (`id`);

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
