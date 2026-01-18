-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 25 يونيو 2025 الساعة 12:27
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kinder`
--

-- --------------------------------------------------------

--
-- بنية الجدول `children`
--

CREATE TABLE `children` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `mother_name` varchar(255) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `birth_year` int(11) NOT NULL,
  `live` enum('city','countryside') NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `children`
--

INSERT INTO `children` (`id`, `user_id`, `name`, `mother_name`, `gender`, `birth_year`, `live`, `image`, `state_id`, `created_at`, `updated_at`) VALUES
(1, 9, 'Ali Hasan', 'Sara', 'male', 2015, 'city', NULL, 3, '2025-06-16 14:53:10', '2025-06-16 14:53:10');

-- --------------------------------------------------------

--
-- بنية الجدول `child_courses`
--

CREATE TABLE `child_courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `level` enum('1','2','3') NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `child_courses`
--

INSERT INTO `child_courses` (`id`, `child_id`, `course_id`, `level`, `created_at`, `updated_at`) VALUES
(1, 9, 6, '2', '2025-06-18 09:46:46', '2025-06-19 11:57:09');

-- --------------------------------------------------------

--
-- بنية الجدول `child_course_exercises`
--

CREATE TABLE `child_course_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `exercise_id` bigint(20) UNSIGNED NOT NULL,
  `answer` tinyint(1) NOT NULL,
  `repetition` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `child_course_exercises`
--

INSERT INTO `child_course_exercises` (`id`, `child_id`, `exercise_id`, `answer`, `repetition`, `created_at`, `updated_at`) VALUES
(1, 9, 2, 1, 17, '2025-06-19 11:13:12', '2025-06-19 11:57:09');

-- --------------------------------------------------------

--
-- بنية الجدول `child_course_exercise_contents`
--

CREATE TABLE `child_course_exercise_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `ex_con_id` bigint(20) UNSIGNED NOT NULL,
  `answer` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `child_course_exercise_contents`
--

INSERT INTO `child_course_exercise_contents` (`id`, `child_id`, `ex_con_id`, `answer`, `created_at`, `updated_at`) VALUES
(34, 9, 21, 1, '2025-06-19 11:15:46', '2025-06-19 11:15:46'),
(35, 9, 16, 1, '2025-06-19 11:16:03', '2025-06-19 11:16:03'),
(36, 9, 18, 1, '2025-06-19 11:16:09', '2025-06-19 11:16:09'),
(37, 9, 19, 1, '2025-06-19 11:16:15', '2025-06-19 11:16:15'),
(38, 9, 15, 0, '2025-06-19 11:16:26', '2025-06-19 11:16:26'),
(39, 9, 20, 1, '2025-06-19 11:17:36', '2025-06-19 11:17:36'),
(40, 9, 17, 1, '2025-06-19 11:17:44', '2025-06-19 11:17:44'),
(41, 9, 14, 0, '2025-06-19 11:18:33', '2025-06-19 11:18:33');

-- --------------------------------------------------------

--
-- بنية الجدول `child_course_finish_levels`
--

CREATE TABLE `child_course_finish_levels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `level_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `child_course_finish_levels`
--

INSERT INTO `child_course_finish_levels` (`id`, `child_id`, `level_id`, `created_at`, `updated_at`) VALUES
(5, 9, 6, '2025-06-19 11:57:09', '2025-06-19 11:57:09');

-- --------------------------------------------------------

--
-- بنية الجدول `child_episode_exercises`
--

CREATE TABLE `child_episode_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `exercise_id` bigint(20) UNSIGNED NOT NULL,
  `state` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `child_episode_exercises`
--

INSERT INTO `child_episode_exercises` (`id`, `child_id`, `exercise_id`, `state`, `created_at`, `updated_at`) VALUES
(1, 9, 5, 1, '2025-06-10 21:09:00', '2025-06-17 09:34:28'),
(2, 9, 4, 1, '2025-06-17 09:04:08', '2025-06-17 09:10:49'),
(3, 9, 3, 1, '2025-06-17 09:04:19', '2025-06-17 09:13:25');

-- --------------------------------------------------------

--
-- بنية الجدول `child_evaluations`
--

CREATE TABLE `child_evaluations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `probability` enum('low','medium','high') NOT NULL,
  `desc` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `child_programs`
--

CREATE TABLE `child_programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `program_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `child_programs`
--

INSERT INTO `child_programs` (`id`, `child_id`, `program_id`, `created_at`, `updated_at`) VALUES
(1, 9, 2, '2025-06-16 17:52:01', '2025-06-16 17:52:01');

-- --------------------------------------------------------

--
-- بنية الجدول `child_program_episodes`
--

CREATE TABLE `child_program_episodes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `episode_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `child_program_episodes`
--

INSERT INTO `child_program_episodes` (`id`, `child_id`, `episode_id`, `created_at`, `updated_at`) VALUES
(1, 9, 2, '2025-06-16 18:30:07', '2025-06-16 18:30:07'),
(2, 9, 3, '2025-06-17 09:34:10', '2025-06-17 09:34:10'),
(3, 9, 5, '2025-06-17 09:50:40', '2025-06-17 09:50:40');

-- --------------------------------------------------------

--
-- بنية الجدول `child_question_answers`
--

CREATE TABLE `child_question_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED DEFAULT NULL,
  `answer` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `child_question_keywords`
--

CREATE TABLE `child_question_keywords` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `key_id` bigint(20) UNSIGNED NOT NULL,
  `percent` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `choice_exercises`
--

CREATE TABLE `choice_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `choice_types` enum('text','images') NOT NULL,
  `choices` text NOT NULL,
  `correct_answer` varchar(255) NOT NULL,
  `level` enum('1','2','3') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `choice_exercises`
--

INSERT INTO `choice_exercises` (`id`, `question`, `image`, `choice_types`, `choices`, `correct_answer`, `level`, `created_at`, `updated_at`) VALUES
(7, '1 + 1 = ?', 'AkCH0kBa8gV8lfm8fROt-classes-6.jpg', 'text', '2&3&1&4', '2', '1', '2025-06-18 10:37:12', '2025-06-18 10:37:12'),
(8, 'with pic contain red color?', '5pG1viDfNsAF6wPjCYvk-classes-2.jpg', 'images', '5pG1viDfNsAF6wPjCYvk-classes-3.jpg&5pG1viDfNsAF6wPjCYvk-classes-4.jpg&5pG1viDfNsAF6wPjCYvk-classes-5.jpg&5pG1viDfNsAF6wPjCYvk-testimonial-1.jpg', '5pG1viDfNsAF6wPjCYvk-classes-3.jpg', '2', '2025-06-18 10:38:15', '2025-06-18 10:38:15');

-- --------------------------------------------------------

--
-- بنية الجدول `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trainer_id` bigint(20) UNSIGNED NOT NULL,
  `child_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `conversations`
--

INSERT INTO `conversations` (`id`, `trainer_id`, `child_id`, `created_at`, `updated_at`) VALUES
(1, 1, 6, '2025-06-15 16:22:57', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `trainer_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `duration_per_day` varchar(255) NOT NULL,
  `desc` varchar(255) NOT NULL,
  `features` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `courses`
--

INSERT INTO `courses` (`id`, `state_id`, `trainer_id`, `title`, `image`, `age`, `duration_per_day`, `desc`, `features`, `created_at`, `updated_at`) VALUES
(6, 3, 1, 'test course', 'classes-1.jpg', '1-2', '2', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Lorem ipsum dolor sit amet consectetur adipisicing elit.', 'Lorem ipsum dolor sit amet consectetur adipisicing elit.&Lorem ipsum dolor sit amet consectetur adipisicing elit.&Lorem ipsum dolor sit amet consectetur adipisicing elit.', '2025-06-03 17:20:29', '2025-06-16 13:49:43');

-- --------------------------------------------------------

--
-- بنية الجدول `course_keywords`
--

CREATE TABLE `course_keywords` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `key_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `course_keywords`
--

INSERT INTO `course_keywords` (`id`, `course_id`, `key_id`, `created_at`, `updated_at`) VALUES
(14, 6, 3, '2025-06-16 13:49:43', '2025-06-16 13:49:43');

-- --------------------------------------------------------

--
-- بنية الجدول `course_levels`
--

CREATE TABLE `course_levels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `level` enum('1','2','3') NOT NULL,
  `desc` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `course_levels`
--

INSERT INTO `course_levels` (`id`, `course_id`, `level`, `desc`, `created_at`, `updated_at`) VALUES
(6, 6, '1', 'Lorem ipsum dolor sit, amet consectetur adipisicing elit\n', '2025-06-03 17:20:30', '2025-06-03 17:20:30'),
(7, 6, '2', 'KEWF', '2025-06-03 17:20:30', '2025-06-03 17:20:30');

-- --------------------------------------------------------

--
-- بنية الجدول `course_level_exercises`
--

CREATE TABLE `course_level_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_level_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `number` int(11) NOT NULL,
  `done_percent` int(11) NOT NULL DEFAULT 75,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `course_level_exercises`
--

INSERT INTO `course_level_exercises` (`id`, `course_level_id`, `title`, `number`, `done_percent`, `created_at`, `updated_at`) VALUES
(2, 6, 'Lorem ipsum dolor sit, amet consectetur adipisicing elit', 1, 75, '2025-06-04 18:04:38', '2025-06-04 18:04:38');

-- --------------------------------------------------------

--
-- بنية الجدول `episode_exercises`
--

CREATE TABLE `episode_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `episode_id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `choice_types` enum('text','images') NOT NULL,
  `choices` text NOT NULL,
  `correct_answer` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `episode_exercises`
--

INSERT INTO `episode_exercises` (`id`, `episode_id`, `question`, `image`, `choice_types`, `choices`, `correct_answer`, `created_at`, `updated_at`) VALUES
(3, 2, 'test qs23', '2.classes-1.jpg', 'images', '2.1.png&2.2.jpg&2.3.png&2.جامعة طرطوس.png', '2.جامعة طرطوس.png', '2025-06-16 17:18:55', '2025-06-16 17:18:55'),
(4, 2, 'test qs2355', '2.2.jpg', 'text', 'an1&an2&an3&an4', 'an2', '2025-06-16 17:19:20', '2025-06-16 17:19:20'),
(5, 3, 'test qs', '3.1.jpg', 'text', 'an1&an2&an3&an4', 'an1', '2025-06-16 17:30:57', '2025-06-16 17:30:57');

-- --------------------------------------------------------

--
-- بنية الجدول `exercise_contents`
--

CREATE TABLE `exercise_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exercise_id` bigint(20) UNSIGNED NOT NULL,
  `content_type` varchar(255) NOT NULL,
  `content_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `exercise_contents`
--

INSERT INTO `exercise_contents` (`id`, `exercise_id`, `content_type`, `content_id`, `created_at`, `updated_at`) VALUES
(14, 2, 'App\\Models\\ListenExercise', 1, '2025-06-18 10:39:30', '2025-06-18 10:39:30'),
(15, 2, 'App\\Models\\ListenExercise', 4, '2025-06-18 10:39:30', '2025-06-18 10:39:30'),
(16, 2, 'App\\Models\\ListenExercise', 5, '2025-06-18 10:39:30', '2025-06-18 10:39:30'),
(17, 2, 'App\\Models\\SpeckExercise', 2, '2025-06-18 10:39:30', '2025-06-18 10:39:30'),
(18, 2, 'App\\Models\\SpeckExercise', 3, '2025-06-18 10:39:30', '2025-06-18 10:39:30'),
(19, 2, 'App\\Models\\TextExercise', 3, '2025-06-18 10:39:30', '2025-06-18 10:39:30'),
(20, 2, 'App\\Models\\ChoiceExercise', 7, '2025-06-18 10:39:30', '2025-06-18 10:39:30'),
(21, 2, 'App\\Models\\ChoiceExercise', 8, '2025-06-18 10:39:30', '2025-06-18 10:39:30');

-- --------------------------------------------------------

--
-- بنية الجدول `keywords`
--

CREATE TABLE `keywords` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `keyword` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `keywords`
--

INSERT INTO `keywords` (`id`, `keyword`, `created_at`, `updated_at`) VALUES
(2, 'test2', '2025-06-02 17:22:04', '2025-06-02 17:22:04'),
(3, 'test1', '2025-06-02 17:25:30', '2025-06-02 17:25:30'),
(4, 'test4', '2025-06-02 17:25:30', '2025-06-02 17:25:30'),
(5, 'test3', '2025-06-02 17:25:30', '2025-06-02 17:25:30'),
(7, 'test5', '2025-06-02 17:26:51', '2025-06-02 17:26:51'),
(8, 'test6', '2025-06-05 04:53:56', '2025-06-05 04:53:56'),
(9, 'test7', '2025-06-05 04:53:56', '2025-06-05 04:53:56');

-- --------------------------------------------------------

--
-- بنية الجدول `listen_exercises`
--

CREATE TABLE `listen_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `text` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `level` enum('1','2','3') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `listen_exercises`
--

INSERT INTO `listen_exercises` (`id`, `text`, `image`, `level`, `created_at`, `updated_at`) VALUES
(1, 'car', '8VBrBrImTfTHBlh7JQg9.jpg', '1', '2025-06-03 18:38:02', '2025-06-03 18:38:02'),
(4, 'cat', '9Unw0aKp2cnx7bJh09gA.jpg', '1', '2025-06-18 10:35:10', '2025-06-18 10:35:10'),
(5, 'how are you?', 'H1vovBtdWyh7bDT2K4gU.jpg', '2', '2025-06-18 10:35:58', '2025-06-18 10:35:58');

-- --------------------------------------------------------

--
-- بنية الجدول `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conv_id` bigint(20) UNSIGNED NOT NULL,
  `sender` enum('child','trainer') NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `messages`
--

INSERT INTO `messages` (`id`, `conv_id`, `sender`, `message`, `created_at`, `updated_at`) VALUES
(1, 1, 'child', 'hello, how are you?', '2025-06-16 16:23:36', NULL),
(2, 1, 'trainer', 'Hello, I\'m good and u?', '2025-06-16 13:32:31', '2025-06-16 13:32:31');

-- --------------------------------------------------------

--
-- بنية الجدول `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0000_00_00_000000_create_users_table', 1),
(2, '2025_06_00_120817_create_statuses_table', 1),
(3, '2025_06_00_120840_create_children_table', 1),
(4, '2025_06_00_120852_create_trainers_table', 1),
(5, '2025_06_01_120926_create_programs_table', 1),
(6, '2025_06_01_122505_create_program_episodes_table', 1),
(7, '2025_06_01_122523_create_episode_exercises_table', 1),
(8, '2025_06_01_122544_create_child_programs_table', 1),
(9, '2025_06_01_122559_create_child_program_episodes_table', 1),
(10, '2025_06_01_122641_create_child_episode_exercises_table', 1),
(11, '2025_06_01_122649_create_courses_table', 1),
(12, '2025_06_01_122656_create_course_levels_table', 1),
(13, '2025_06_01_122710_create_course_level_exercises_table', 1),
(14, '2025_06_01_122727_create_keywords_table', 1),
(15, '2025_06_01_122734_create_course_keywords_table', 1),
(16, '2025_06_01_122754_create_listen_exercises_table', 1),
(17, '2025_06_01_122840_create_speck_exercises_table', 1),
(18, '2025_06_01_122851_create_choice_exercises_table', 1),
(19, '2025_06_01_122900_create_text_exercises_table', 1),
(20, '2025_06_01_122924_create_exercise_contents_table', 1),
(21, '2025_06_01_122940_create_child_courses_table', 1),
(22, '2025_06_01_122955_create_child_course_exercises_table', 1),
(23, '2025_06_01_123018_create_child_course_exercise_contents_table', 1),
(24, '2025_06_01_123041_create_child_course_finish_levels_table', 1),
(25, '2025_06_01_123051_create_conversations_table', 1),
(26, '2025_06_01_123058_create_messages_table', 1),
(27, '2025_06_01_123122_create_question_types_table', 1),
(28, '2025_06_01_123128_create_questions_table', 1),
(30, '2025_06_01_123201_create_child_question_answers_table', 1),
(32, '2025_06_01_123223_create_child_evaluations_table', 1),
(33, '2025_06_01_134533_create_status_keywords_table', 1),
(34, '2025_06_01_123139_create_question_keywords_table', 2);

-- --------------------------------------------------------

--
-- بنية الجدول `programs`
--

CREATE TABLE `programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `desc` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `programs`
--

INSERT INTO `programs` (`id`, `state_id`, `title`, `image`, `age`, `desc`, `details`, `created_at`, `updated_at`) VALUES
(2, 3, 'tom&jerry', '6GDW0CWkOxiG167pN1dw.png', 'any', 'tom and jerry child program', 'bla bla bla', '2025-06-03 09:40:58', '2025-06-03 09:40:58'),
(3, 3, 'test', 'lmuK4MjbIEX71WQq0EPM.jpg', '8-12\r\n', 'bla bla bla', 'bla bla bla bla bla bla', '2025-06-16 17:28:59', '2025-06-16 17:28:59');

-- --------------------------------------------------------

--
-- بنية الجدول `program_episodes`
--

CREATE TABLE `program_episodes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `program_id` bigint(20) UNSIGNED NOT NULL,
  `number` int(11) NOT NULL,
  `desc` varchar(255) NOT NULL,
  `type` enum('video','url') NOT NULL,
  `episode` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `program_episodes`
--

INSERT INTO `program_episodes` (`id`, `program_id`, `number`, `desc`, `type`, `episode`, `created_at`, `updated_at`) VALUES
(2, 2, 1, 'fdhbdh', 'video', 'vid1.mp4', '2025-06-03 10:23:24', '2025-06-03 10:23:24'),
(3, 3, 1, 'bla bla bla bla bla bla bla bla bla', 'url', 'https://www.youtube.com/embed/DPRACnusvpw?si=AAn79aWTW7XgGFNJ', '2025-06-16 17:29:51', '2025-06-16 17:29:51'),
(5, 2, 2, 'fdhbdh', 'video', 'vid1.mp4', '2025-06-03 10:23:24', '2025-06-03 10:23:24');

-- --------------------------------------------------------

--
-- بنية الجدول `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('text','choice_img','choice_text') NOT NULL,
  `question` varchar(255) NOT NULL,
  `choices` text DEFAULT NULL,
  `good_answers` text DEFAULT NULL,
  `bad_answers` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `questions`
--

INSERT INTO `questions` (`id`, `type_id`, `type`, `question`, `choices`, `good_answers`, `bad_answers`, `created_at`, `updated_at`) VALUES
(6, 1, 'text', 'test qs', 'bla bla bla', 'bla bla', 'bla bla', '2025-06-15 18:16:00', '2025-06-15 18:16:00');

-- --------------------------------------------------------

--
-- بنية الجدول `question_keywords`
--

CREATE TABLE `question_keywords` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `key_id` bigint(20) UNSIGNED NOT NULL,
  `wieght` enum('0','1','2','3') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `question_keywords`
--

INSERT INTO `question_keywords` (`id`, `question_id`, `key_id`, `wieght`, `created_at`, `updated_at`) VALUES
(1, 6, 2, '2', NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `question_types`
--

CREATE TABLE `question_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `qs_to` enum('child','parent') NOT NULL,
  `age` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `question_types`
--

INSERT INTO `question_types` (`id`, `type`, `state_id`, `qs_to`, `age`, `created_at`, `updated_at`) VALUES
(1, 'Personal information', 3, 'parent', '1-2\r\n', '2025-06-15 13:06:23', '2025-06-15 13:06:23'),
(2, 'Mental question', 3, 'parent', NULL, '2025-06-15 13:06:52', '2025-06-15 13:06:52');

-- --------------------------------------------------------

--
-- بنية الجدول `speck_exercises`
--

CREATE TABLE `speck_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `text` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `level` enum('1','2','3') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `speck_exercises`
--

INSERT INTO `speck_exercises` (`id`, `text`, `image`, `level`, `created_at`, `updated_at`) VALUES
(2, 'good', '7bdRS3ZG7xMnWq7MRz89.png', '2', '2025-06-04 18:30:28', '2025-06-04 18:30:28'),
(3, 'cat', 'IHd2TWjF4zQW14yVrcxP.jpg', '1', '2025-06-18 10:36:22', '2025-06-18 10:36:22');

-- --------------------------------------------------------

--
-- بنية الجدول `statuses`
--

CREATE TABLE `statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `desc` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `statuses`
--

INSERT INTO `statuses` (`id`, `name`, `desc`, `image`, `created_at`, `updated_at`) VALUES
(3, 'normal', 'normal state', 'Cz0w16AtvwbjudWzN2ns.png', '2025-06-02 17:14:41', '2025-06-02 17:14:41');

-- --------------------------------------------------------

--
-- بنية الجدول `status_keywords`
--

CREATE TABLE `status_keywords` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `key_id` bigint(20) UNSIGNED NOT NULL,
  `desc` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `status_keywords`
--

INSERT INTO `status_keywords` (`id`, `state_id`, `key_id`, `desc`, `created_at`, `updated_at`) VALUES
(1, 3, 3, 'hhhh', '2025-06-02 18:10:34', '2025-06-02 18:10:34'),
(2, 3, 5, 'kkn', '2025-06-02 18:10:50', '2025-06-02 18:10:50'),
(3, 3, 4, 'k', '2025-06-05 04:56:40', '2025-06-05 04:56:40');

-- --------------------------------------------------------

--
-- بنية الجدول `text_exercises`
--

CREATE TABLE `text_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `correct_answer` varchar(255) NOT NULL,
  `level` enum('1','2','3') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `text_exercises`
--

INSERT INTO `text_exercises` (`id`, `question`, `image`, `correct_answer`, `level`, `created_at`, `updated_at`) VALUES
(3, '1 + 3 = ?', 'ShlFVowgJfCPbQyIC2Vm-appointment.jpg', '4', '1', '2025-06-18 10:38:52', '2025-06-18 10:38:52');

-- --------------------------------------------------------

--
-- بنية الجدول `trainers`
--

CREATE TABLE `trainers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `desc` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `trainers`
--

INSERT INTO `trainers` (`id`, `user_id`, `desc`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'description about this trainer', 'Bq04o8kjKQQ5bngOnAd2.png', NULL, NULL),
(2, 5, 'وصف الفيلم', 'Q4zaKGOfAEVLcOFxUh4b.png', '2025-06-02 18:38:15', '2025-06-02 18:38:15'),
(3, 6, 'oo0', 'nC78tcd6CxfdOirH3A6F.png', '2025-06-05 04:52:45', '2025-06-05 04:52:45');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `trainer` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `trainer`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'a@gmail.com', '$2y$12$le6emsCyqx463wrOWgr3OefFau83trvhf3Grgr55/ETQ91iDSeI2S', 1, '2025-06-01 10:54:05', '2025-06-01 10:54:05'),
(5, 'تجربة', 'ziad@gmail.com', '$2y$12$vobOs4yN..GvfHSjgNbBi.6bURsoY9Q1l5UKjY82PUzMHyC.dAvQ6', 1, '2025-06-02 18:38:15', '2025-06-02 18:38:15'),
(6, 'test', 'ziad1@gmail.com', '$2y$12$NwIgyWcX42okaWKAHZP8Ye3fqDw.tCuWkUxmI0q8A9MDDfN4EpPXC', 0, '2025-06-05 04:52:44', '2025-06-05 04:52:44'),
(9, 'Ali Hasan', 'a2@gmail.com', '$2y$12$.OqDkiq1t6pg/Fcfp/dLHe3zQKl5z2xLdlC7V.H9H83LyzTKNRiXC', 0, '2025-06-16 14:53:10', '2025-06-16 14:53:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`id`),
  ADD KEY `children_user_id_foreign` (`user_id`),
  ADD KEY `children_state_id_foreign` (`state_id`);

--
-- Indexes for table `child_courses`
--
ALTER TABLE `child_courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_courses_child_id_foreign` (`child_id`),
  ADD KEY `child_courses_course_id_foreign` (`course_id`);

--
-- Indexes for table `child_course_exercises`
--
ALTER TABLE `child_course_exercises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_course_exercises_child_id_foreign` (`child_id`),
  ADD KEY `child_course_exercises_exercise_id_foreign` (`exercise_id`);

--
-- Indexes for table `child_course_exercise_contents`
--
ALTER TABLE `child_course_exercise_contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_course_exercise_contents_child_id_foreign` (`child_id`),
  ADD KEY `child_course_exercise_contents_ex_con_id_foreign` (`ex_con_id`);

--
-- Indexes for table `child_course_finish_levels`
--
ALTER TABLE `child_course_finish_levels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_course_finish_levels_child_id_foreign` (`child_id`),
  ADD KEY `child_course_finish_levels_level_id_foreign` (`level_id`);

--
-- Indexes for table `child_episode_exercises`
--
ALTER TABLE `child_episode_exercises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_episode_exercises_child_id_foreign` (`child_id`),
  ADD KEY `child_episode_exercises_exercise_id_foreign` (`exercise_id`);

--
-- Indexes for table `child_evaluations`
--
ALTER TABLE `child_evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_evaluations_child_id_foreign` (`child_id`),
  ADD KEY `child_evaluations_state_id_foreign` (`state_id`);

--
-- Indexes for table `child_programs`
--
ALTER TABLE `child_programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_programs_child_id_foreign` (`child_id`),
  ADD KEY `child_programs_program_id_foreign` (`program_id`);

--
-- Indexes for table `child_program_episodes`
--
ALTER TABLE `child_program_episodes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_program_episodes_child_id_foreign` (`child_id`),
  ADD KEY `child_program_episodes_episode_id_foreign` (`episode_id`);

--
-- Indexes for table `child_question_answers`
--
ALTER TABLE `child_question_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_question_answers_child_id_foreign` (`child_id`),
  ADD KEY `child_question_answers_question_id_foreign` (`question_id`);

--
-- Indexes for table `child_question_keywords`
--
ALTER TABLE `child_question_keywords`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_question_keywords_child_id_foreign` (`child_id`),
  ADD KEY `child_question_keywords_key_id_foreign` (`key_id`);

--
-- Indexes for table `choice_exercises`
--
ALTER TABLE `choice_exercises`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversations_trainer_id_foreign` (`trainer_id`),
  ADD KEY `conversations_child_id_foreign` (`child_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `courses_state_id_foreign` (`state_id`),
  ADD KEY `courses_trainer_id_foreign` (`trainer_id`);

--
-- Indexes for table `course_keywords`
--
ALTER TABLE `course_keywords`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_keywords_course_id_foreign` (`course_id`),
  ADD KEY `course_keywords_key_id_foreign` (`key_id`);

--
-- Indexes for table `course_levels`
--
ALTER TABLE `course_levels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_levels_course_id_foreign` (`course_id`);

--
-- Indexes for table `course_level_exercises`
--
ALTER TABLE `course_level_exercises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_level_exercises_course_level_id_foreign` (`course_level_id`);

--
-- Indexes for table `episode_exercises`
--
ALTER TABLE `episode_exercises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `episode_exercises_episode_id_foreign` (`episode_id`);

--
-- Indexes for table `exercise_contents`
--
ALTER TABLE `exercise_contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exercise_contents_exercise_id_foreign` (`exercise_id`),
  ADD KEY `exercise_contents_content_type_content_id_index` (`content_type`,`content_id`);

--
-- Indexes for table `keywords`
--
ALTER TABLE `keywords`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `listen_exercises`
--
ALTER TABLE `listen_exercises`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_conv_id_foreign` (`conv_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `programs_state_id_foreign` (`state_id`);

--
-- Indexes for table `program_episodes`
--
ALTER TABLE `program_episodes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `program_episodes_program_id_foreign` (`program_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questions_type_id_foreign` (`type_id`);

--
-- Indexes for table `question_keywords`
--
ALTER TABLE `question_keywords`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_keywords_question_id_foreign` (`question_id`),
  ADD KEY `question_keywords_key_id_foreign` (`key_id`);

--
-- Indexes for table `question_types`
--
ALTER TABLE `question_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_types_state_id_foreign` (`state_id`);

--
-- Indexes for table `speck_exercises`
--
ALTER TABLE `speck_exercises`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `status_keywords`
--
ALTER TABLE `status_keywords`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status_keywords_state_id_foreign` (`state_id`),
  ADD KEY `status_keywords_key_id_foreign` (`key_id`);

--
-- Indexes for table `text_exercises`
--
ALTER TABLE `text_exercises`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trainers_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `child_courses`
--
ALTER TABLE `child_courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `child_course_exercises`
--
ALTER TABLE `child_course_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `child_course_exercise_contents`
--
ALTER TABLE `child_course_exercise_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `child_course_finish_levels`
--
ALTER TABLE `child_course_finish_levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `child_episode_exercises`
--
ALTER TABLE `child_episode_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `child_evaluations`
--
ALTER TABLE `child_evaluations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `child_programs`
--
ALTER TABLE `child_programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `child_program_episodes`
--
ALTER TABLE `child_program_episodes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `child_question_answers`
--
ALTER TABLE `child_question_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `child_question_keywords`
--
ALTER TABLE `child_question_keywords`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `choice_exercises`
--
ALTER TABLE `choice_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `course_keywords`
--
ALTER TABLE `course_keywords`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `course_levels`
--
ALTER TABLE `course_levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `course_level_exercises`
--
ALTER TABLE `course_level_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `episode_exercises`
--
ALTER TABLE `episode_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exercise_contents`
--
ALTER TABLE `exercise_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `keywords`
--
ALTER TABLE `keywords`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `listen_exercises`
--
ALTER TABLE `listen_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `program_episodes`
--
ALTER TABLE `program_episodes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `question_keywords`
--
ALTER TABLE `question_keywords`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `question_types`
--
ALTER TABLE `question_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `speck_exercises`
--
ALTER TABLE `speck_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `status_keywords`
--
ALTER TABLE `status_keywords`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `text_exercises`
--
ALTER TABLE `text_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `children`
--
ALTER TABLE `children`
  ADD CONSTRAINT `children_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `statuses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `children_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_courses`
--
ALTER TABLE `child_courses`
  ADD CONSTRAINT `child_courses_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_courses_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_course_exercises`
--
ALTER TABLE `child_course_exercises`
  ADD CONSTRAINT `child_course_exercises_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_course_exercises_exercise_id_foreign` FOREIGN KEY (`exercise_id`) REFERENCES `course_level_exercises` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_course_exercise_contents`
--
ALTER TABLE `child_course_exercise_contents`
  ADD CONSTRAINT `child_course_exercise_contents_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_course_exercise_contents_ex_con_id_foreign` FOREIGN KEY (`ex_con_id`) REFERENCES `exercise_contents` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_course_finish_levels`
--
ALTER TABLE `child_course_finish_levels`
  ADD CONSTRAINT `child_course_finish_levels_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_course_finish_levels_level_id_foreign` FOREIGN KEY (`level_id`) REFERENCES `course_levels` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_episode_exercises`
--
ALTER TABLE `child_episode_exercises`
  ADD CONSTRAINT `child_episode_exercises_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_episode_exercises_exercise_id_foreign` FOREIGN KEY (`exercise_id`) REFERENCES `episode_exercises` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_evaluations`
--
ALTER TABLE `child_evaluations`
  ADD CONSTRAINT `child_evaluations_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_evaluations_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `statuses` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_programs`
--
ALTER TABLE `child_programs`
  ADD CONSTRAINT `child_programs_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_programs_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_program_episodes`
--
ALTER TABLE `child_program_episodes`
  ADD CONSTRAINT `child_program_episodes_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_program_episodes_episode_id_foreign` FOREIGN KEY (`episode_id`) REFERENCES `program_episodes` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `child_question_answers`
--
ALTER TABLE `child_question_answers`
  ADD CONSTRAINT `child_question_answers_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_question_answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `child_question_keywords`
--
ALTER TABLE `child_question_keywords`
  ADD CONSTRAINT `child_question_keywords_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_question_keywords_key_id_foreign` FOREIGN KEY (`key_id`) REFERENCES `keywords` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_trainer_id_foreign` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `statuses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `courses_trainer_id_foreign` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `course_keywords`
--
ALTER TABLE `course_keywords`
  ADD CONSTRAINT `course_keywords_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_keywords_key_id_foreign` FOREIGN KEY (`key_id`) REFERENCES `keywords` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `course_levels`
--
ALTER TABLE `course_levels`
  ADD CONSTRAINT `course_levels_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `course_level_exercises`
--
ALTER TABLE `course_level_exercises`
  ADD CONSTRAINT `course_level_exercises_course_level_id_foreign` FOREIGN KEY (`course_level_id`) REFERENCES `course_levels` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `episode_exercises`
--
ALTER TABLE `episode_exercises`
  ADD CONSTRAINT `episode_exercises_episode_id_foreign` FOREIGN KEY (`episode_id`) REFERENCES `program_episodes` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `exercise_contents`
--
ALTER TABLE `exercise_contents`
  ADD CONSTRAINT `exercise_contents_exercise_id_foreign` FOREIGN KEY (`exercise_id`) REFERENCES `course_level_exercises` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conv_id_foreign` FOREIGN KEY (`conv_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `programs_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `statuses` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `program_episodes`
--
ALTER TABLE `program_episodes`
  ADD CONSTRAINT `program_episodes_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_type_id_foreign` FOREIGN KEY (`type_id`) REFERENCES `question_types` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `question_keywords`
--
ALTER TABLE `question_keywords`
  ADD CONSTRAINT `question_keywords_key_id_foreign` FOREIGN KEY (`key_id`) REFERENCES `keywords` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `question_keywords_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `question_types`
--
ALTER TABLE `question_types`
  ADD CONSTRAINT `question_types_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `statuses` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `status_keywords`
--
ALTER TABLE `status_keywords`
  ADD CONSTRAINT `status_keywords_key_id_foreign` FOREIGN KEY (`key_id`) REFERENCES `keywords` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `status_keywords_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `statuses` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `trainers`
--
ALTER TABLE `trainers`
  ADD CONSTRAINT `trainers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
