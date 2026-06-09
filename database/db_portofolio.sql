-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2026 at 01:46 PM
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
-- Database: `db_portofolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `status` enum('Draft','Published') DEFAULT 'Draft',
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `user_id`, `title`, `slug`, `featured_image`, `content`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Belajar Laravel 12', 'belajar-laravel-12', 'inventory.jpg', 'Laravel 12 menghadirkan berbagai fitur baru yang memudahkan pengembangan aplikasi.', 'Published', '2026-06-08 04:53:40', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 1, 'Tips Optimasi MySQL', 'tips-optimasi-mysql', 'inventory.jpg', 'Beberapa teknik optimasi query untuk meningkatkan performa database.', 'Published', '2026-06-08 04:53:40', '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `certificate_name` varchar(200) DEFAULT NULL,
  `issuer` varchar(150) DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `credential_id` varchar(100) DEFAULT NULL,
  `credential_url` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `user_id`, `certificate_name`, `issuer`, `issue_date`, `expiry_date`, `credential_id`, `credential_url`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'Laravel Certified Developer', 'Laravel Certification', '2024-03-10', NULL, 'LAR-2024-001', 'https://certificate.demo.com/laravel', 'inventory.jpg', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 1, 'MySQL Database Administrator', 'Oracle', '2023-08-15', NULL, 'MYSQL-2023-100', 'https://certificate.demo.com/mysql', 'inventory.jpg', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(3, 1, 'MSSQL Database Administrator', 'Oracle', '2023-08-15', NULL, 'MYSQL-2023-100', 'https://certificate.demo.com/mysql', 'inventory.jpg', '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Andi Wijaya', 'andi@gmail.com', 'Penawaran Proyek', 'Saya tertarik menggunakan jasa pembuatan aplikasi ERP.', 0, '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 'Rina Kurnia', 'rina@gmail.com', 'Konsultasi Laravel', 'Apakah tersedia jasa maintenance aplikasi Laravel?', 1, '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `educations`
--

CREATE TABLE `educations` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `institution` varchar(150) DEFAULT NULL,
  `degree` varchar(150) DEFAULT NULL,
  `major` varchar(150) DEFAULT NULL,
  `start_year` year(4) DEFAULT NULL,
  `end_year` year(4) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `educations`
--

INSERT INTO `educations` (`id`, `user_id`, `institution`, `degree`, `major`, `start_year`, `end_year`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Universitas Indonesia', 'Sarjana', 'Teknik Informatika', '2015', '2019', 'Lulus dengan fokus pengembangan perangkat lunak.', '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `experiences`
--

CREATE TABLE `experiences` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `position` varchar(150) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `experiences`
--

INSERT INTO `experiences` (`id`, `user_id`, `company_name`, `position`, `start_date`, `end_date`, `is_current`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'PT Digital Nusantara', 'Junior Web Developer', '2019-01-01', '2021-12-31', 0, 'Mengembangkan aplikasi internal perusahaan menggunakan PHP dan MySQL.', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 1, 'PT Teknologi Indonesia', 'Senior Laravel Developer', '2022-01-01', NULL, 1, 'Membangun sistem ERP dan CRM berbasis Laravel.', '2026-06-07 21:53:40', '2026-06-07 21:53:40');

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
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_profiles`
--

CREATE TABLE `portfolio_profiles` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `profession` varchar(150) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `about_me` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_profiles`
--

INSERT INTO `portfolio_profiles` (`id`, `user_id`, `full_name`, `profession`, `photo`, `about_me`, `address`, `phone`, `slug`, `website`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administrator', 'Full Stack Developer', 'personal.jpg', 'Saya adalah Full Stack Developer dengan pengalaman membangun aplikasi web berbasis Laravel.', 'Cianjur, Jawa Barat', '087880289144', 'abey', 'https://nevadaweb.my.id', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 2, 'Udin', 'Tukang Kebun', 'personal.jpg', 'Saya adalah tukang kebun', 'Jakarta, Indonesia', '087880289144', 'udin', 'https://nevadaweb.my.id', '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `project_type` varchar(100) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `technologies` varchar(255) DEFAULT NULL,
  `project_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('Draft','Published') DEFAULT 'Published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `user_id`, `title`, `slug`, `project_type`, `thumbnail`, `short_description`, `description`, `technologies`, `project_url`, `github_url`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Sistem Inventory', 'sistem-inventory', 'Web Application', 'inventory.jpg', 'Aplikasi inventory gudang.', 'Sistem inventory untuk monitoring stok barang secara realtime.', 'Laravel, MySQL, Bootstrap', 'https://inventory.demo.com', 'https://github.com/abey/inventory', '2023-01-01', '2023-04-30', 'Published', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 1, 'Sistem ERP', 'sistem-erp', 'Enterprise Application', 'inventory.jpg', 'Sistem ERP perusahaan.', 'ERP lengkap meliputi HRD, Purchasing dan Accounting.', 'Laravel, VueJS, MySQL', 'https://erp.demo.com', 'https://github.com/abey/erp', '2024-01-01', '2024-06-30', 'Published', '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `project_images`
--

CREATE TABLE `project_images` (
  `id` bigint(20) NOT NULL,
  `project_id` bigint(20) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_images`
--

INSERT INTO `project_images` (`id`, `project_id`, `image_path`, `caption`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'inventory1.jpg', 'Dashboard Inventory', 1, '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 1, 'inventory2.jpg', 'Master Barang', 2, '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(3, 1, 'inventory3.jpg', 'Laporan Stok', 3, '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(4, 2, 'erp1.jpg', 'Dashboard ERP', 1, '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(5, 2, 'erp2.jpg', 'HR Management', 2, '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(6, 2, 'erp3.jpg', 'Accounting Module', 3, '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `skill_name` varchar(100) NOT NULL,
  `skill_level` int(11) DEFAULT 80,
  `icon` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `user_id`, `skill_name`, `skill_level`, `icon`, `created_at`, `updated_at`) VALUES
(1, 1, 'PHP', 95, 'fab fa-php', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 1, 'Laravel', 95, 'fab fa-laravel', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(3, 1, 'MySQL', 100, 'fas fa-database', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(4, 1, 'JavaScript', 85, 'fab fa-js', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(5, 1, 'Bootstrap', 90, 'fab fa-bootstrap', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(6, 1, 'VueJS', 80, 'fab fa-vuejs', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(7, 1, 'Git', 85, 'fab fa-git-alt', '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `platform` varchar(100) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`id`, `user_id`, `platform`, `icon`, `url`, `created_at`, `updated_at`) VALUES
(1, 1, 'GitHub', 'fab fa-github', '#', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 1, 'LinkedIn', 'fab fa-linkedin', '#', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(3, 1, 'Instagram', 'fab fa-instagram', '#', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(4, 1, 'Facebook', 'fab fa-facebook', '#', '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(5, 1, 'YouTube', 'fab fa-youtube', '#', '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `client_name` varchar(150) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `testimonial` text DEFAULT NULL,
  `rating` int(11) DEFAULT 5,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `user_id`, `client_name`, `company_name`, `photo`, `testimonial`, `rating`, `created_at`, `updated_at`) VALUES
(1, 1, 'Budi Santoso', 'PT Maju Bersama', 'images.png', 'Pengerjaan cepat dan hasil sangat memuaskan.', 5, '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 1, 'Siti Aminah', 'CV Teknologi Hebat', 'images.png', 'Sistem yang dibuat stabil dan mudah digunakan.', 5, '2026-06-07 21:53:40', '2026-06-07 21:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `username`, `password`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@portfolio.com', '087880289144', 'Admin', '$2y$10$PgPpETz6y2CrlepTsE8J8.7uJ9UOhb/unwiRBDcgj.hY/iv0foOqC', '2026-06-08 05:00:00', NULL, '2026-06-07 21:53:40', '2026-06-07 21:53:40'),
(2, 'Udin', 'udin@portfolio.com', '087880289145', 'Udin', '$2y$10$PgPpETz6y2CrlepTsE8J8.7uJ9UOhb/unwiRBDcgj.hY/iv0foOqC', '2026-06-08 05:00:00', NULL, '2026-06-07 21:53:40', '2026-06-07 21:53:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_blog_user` (`user_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_certificate_user` (`user_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `educations`
--
ALTER TABLE `educations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_education_user` (`user_id`);

--
-- Indexes for table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_experience_user` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `portfolio_profiles`
--
ALTER TABLE `portfolio_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_profile_user` (`user_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_project_user` (`user_id`);

--
-- Indexes for table `project_images`
--
ALTER TABLE `project_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_image` (`project_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_skill_user` (`user_id`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_social_user` (`user_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_testimonial_user` (`user_id`);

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
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `educations`
--
ALTER TABLE `educations`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `portfolio_profiles`
--
ALTER TABLE `portfolio_profiles`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `project_images`
--
ALTER TABLE `project_images`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `fk_blog_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `fk_certificate_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `educations`
--
ALTER TABLE `educations`
  ADD CONSTRAINT `fk_education_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `experiences`
--
ALTER TABLE `experiences`
  ADD CONSTRAINT `fk_experience_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portfolio_profiles`
--
ALTER TABLE `portfolio_profiles`
  ADD CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_project_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_images`
--
ALTER TABLE `project_images`
  ADD CONSTRAINT `fk_project_image` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `fk_skill_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `social_links`
--
ALTER TABLE `social_links`
  ADD CONSTRAINT `fk_social_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `fk_testimonial_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
