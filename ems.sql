-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 08, 2025 at 04:33 AM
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
-- Database: `ems`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `course_name` varchar(255) NOT NULL,
  `shortcut` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `created_at`, `updated_at`, `course_name`, `shortcut`) VALUES
(1, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Bachelor of Science in Computer Science', 'BSCS'),
(2, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Bachelor of Science in Civil Engineering', 'BSCE'),
(3, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Bachelor of Science in Business Administration', 'BSBA'),
(4, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Bachelor of Arts in Psychology', 'AB Psych'),
(5, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Bachelor of Elementary Education', 'BEEd'),
(6, '2025-11-07 18:07:58', '2025-11-07 18:07:58', 'Bachelor of science in information technology', 'BSIT'),
(7, '2025-11-07 19:08:56', '2025-11-07 19:08:56', 'HOSPITALITY MANAGEMENT', 'HM');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `department_name` varchar(255) NOT NULL,
  `shortcut` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `created_at`, `updated_at`, `department_name`, `shortcut`) VALUES
(1, '2025-10-11 15:49:05', '2025-11-07 18:07:26', 'College of Computer Studies', 'CCS'),
(2, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'College of Engineering', 'COE'),
(3, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'College of Business Administration', 'CBA'),
(4, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'College of Arts and Sciences', 'CAS'),
(5, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'College of Education', 'COEd'),
(6, '2025-11-07 19:07:55', '2025-11-07 19:07:55', 'HOSPITALITY MANAGEMENT', 'HM');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ay` varchar(255) NOT NULL,
  `semester` varchar(255) NOT NULL,
  `term` enum('midterm','final') NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `created_at`, `updated_at`, `ay`, `semester`, `term`, `status`) VALUES
(1, '2025-10-11 15:50:27', '2025-11-07 19:19:19', '2025-2026', '1st', 'midterm', 'published');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(22, '0001_01_01_000000_create_users_table', 1),
(23, '0001_01_01_000001_create_cache_table', 1),
(24, '0001_01_01_000002_create_jobs_table', 1),
(25, '2025_10_10_010928_create_departments_table', 1),
(26, '2025_10_10_021136_create_courses_table', 1),
(27, '2025_10_10_023635_create_sections_table', 1),
(28, '2025_10_10_062246_create_rooms_table', 1),
(29, '2025_10_10_062654_create_proctors_table', 1),
(30, '2025_10_10_080641_create_exams_table', 2),
(31, '2025_10_11_135819_create_subjects_table', 2),
(32, '2025_10_11_181414_create_schedules_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proctors`
--

CREATE TABLE `proctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `proctor_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proctors`
--

INSERT INTO `proctors` (`id`, `created_at`, `updated_at`, `proctor_name`) VALUES
(1, '2025-10-11 15:49:05', '2025-11-07 18:18:35', 'John Smiths'),
(2, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Maria Garcia'),
(3, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'David Johnson'),
(4, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Sarah Wilson'),
(5, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Michael Brown'),
(6, '2025-11-07 19:12:11', '2025-11-07 19:12:11', 'MICHELLE DE ASIS');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `room_number` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `created_at`, `updated_at`, `room_number`, `location`) VALUES
(1, '2025-10-11 15:49:05', '2025-10-11 15:49:05', '101', 'Main Building First Floor'),
(2, '2025-10-11 15:49:05', '2025-10-11 15:49:05', '201', 'Main Building Second Floor'),
(3, '2025-10-11 15:49:05', '2025-10-11 15:49:05', '301', 'IT Building Third Floor'),
(4, '2025-10-11 15:49:05', '2025-10-11 15:49:05', '401', 'Engineering Building Fourth Floor'),
(5, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'LAB-1', 'Computer Laboratory Building'),
(6, '2025-10-11 16:43:42', '2025-10-11 16:43:42', '103', 'Testt'),
(7, '2025-11-07 19:11:41', '2025-11-07 19:11:41', '23', 'EDUCATION');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `proctor_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `exam_date` date NOT NULL,
  `year_level` varchar(255) DEFAULT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `created_at`, `updated_at`, `exam_id`, `proctor_id`, `room_id`, `subject_id`, `section_id`, `exam_date`, `year_level`, `start_time`, `end_time`) VALUES
(5, '2025-10-11 17:07:20', '2025-10-11 17:07:20', 1, 1, 1, 1, 6, '2025-10-13', '1', '2025-10-13 09:00:00', '2025-10-13 11:00:00'),
(6, '2025-10-11 17:07:43', '2025-10-11 17:07:43', 1, 2, 3, 2, 6, '2025-10-13', '1', '2025-10-13 07:00:00', '2025-10-13 08:00:00'),
(7, '2025-11-07 18:26:40', '2025-11-07 18:26:40', 1, 1, 1, 1, 1, '2025-11-13', '1', '2025-11-13 07:00:00', '2025-11-13 08:30:00'),
(8, '2025-11-07 18:31:26', '2025-11-07 18:31:26', 1, 1, 1, 2, 1, '2025-11-13', '1', '2025-11-13 08:30:00', '2025-11-13 10:30:00'),
(9, '2025-11-07 18:35:01', '2025-11-07 18:35:01', 1, 2, 2, 1, 2, '2025-11-13', '2', '2025-11-13 07:00:00', '2025-11-13 08:00:00'),
(10, '2025-11-07 19:18:25', '2025-11-07 19:18:25', 1, 6, 7, 8, 7, '2025-11-19', '1', '2025-11-19 07:00:00', '2025-11-19 08:02:00');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `yearlvl` varchar(255) NOT NULL,
  `section_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `created_at`, `updated_at`, `course_id`, `yearlvl`, `section_name`) VALUES
(1, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 1, '1', 'BSCS-1A'),
(2, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 1, '2', 'BSCS-2A'),
(3, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 2, '1', 'BSCE-1A'),
(4, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 3, '1', 'BSBA-1A'),
(5, '2025-10-11 15:49:05', '2025-10-11 15:49:05', 3, '2', 'BSBA-2A'),
(6, '2025-10-11 15:50:05', '2025-10-11 15:50:05', 1, '1', 'BSCS-1B'),
(7, '2025-11-07 19:15:34', '2025-11-07 19:15:34', 7, '1', 'BSHM 1A'),
(8, '2025-11-07 19:15:58', '2025-11-07 19:15:58', 7, '1', 'BSHM 1B');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Wu3EOY28EdMUs3MS6Nbof9dq7nEhigtZolmckhvc', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibEZxYVdzWWpCTWlCVmNSNzZXdzlQbmg3R3BmSnJTYmxTblVIS1dyMyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1762571994);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `subject_code` varchar(255) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `created_at`, `updated_at`, `subject_code`, `subject_name`, `course_id`) VALUES
(1, '2025-10-11 15:49:05', '2025-10-11 17:16:43', 'CS101', 'Introduction to Programming', 1),
(2, '2025-10-11 15:49:05', '2025-10-11 17:16:43', 'CS102', 'Data Structures and Algorithms', 1),
(3, '2025-10-11 15:49:05', '2025-10-11 17:16:43', 'CE101', 'Engineering Mathematics', 2),
(4, '2025-10-11 15:49:05', '2025-10-11 17:16:43', 'BA101', 'Principles of Management', 3),
(5, '2025-10-11 15:49:05', '2025-10-11 17:16:43', 'BA102', 'Financial Accounting', 3),
(6, '2025-11-07 18:15:32', '2025-11-07 18:15:32', '001programming', 'programming1', 6),
(7, '2025-11-07 18:17:14', '2025-11-07 18:17:14', 'stc011', 'statistic', 6),
(8, '2025-11-07 19:10:16', '2025-11-07 19:10:16', '201', 'CLEANING', 7);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `remember_token`, `created_at`, `updated_at`, `name`, `email`, `email_verified_at`, `password`, `role`, `department`, `status`) VALUES
(1, '9OqD6OaNe1jyiPpEiVYGXQ1aSQjT8Z7CgzlMCo44IcfbX80xmfkP0pv8xH7D', '2025-10-11 15:49:05', '2025-10-11 15:49:05', 'Administrator', 'admin@gmail.com', '2025-10-11 15:49:05', '$2y$12$npJ6kdgDsyhmCLyCi8DTSeo4ehEo6p.a2JnFwQR86pOBr296bjpGS', 'admin', 'General', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `proctors`
--
ALTER TABLE `proctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_exam_id_foreign` (`exam_id`),
  ADD KEY `schedules_proctor_id_foreign` (`proctor_id`),
  ADD KEY `schedules_room_id_foreign` (`room_id`),
  ADD KEY `schedules_subject_id_foreign` (`subject_id`),
  ADD KEY `schedules_section_id_foreign` (`section_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sections_course_id_foreign` (`course_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subjects_course_id_foreign` (`course_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `proctors`
--
ALTER TABLE `proctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_proctor_id_foreign` FOREIGN KEY (`proctor_id`) REFERENCES `proctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
