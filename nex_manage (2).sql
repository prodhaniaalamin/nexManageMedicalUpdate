-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2026 at 09:35 PM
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
-- Database: `nex_manage`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_me`
--

CREATE TABLE `about_me` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_description` text DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `head_title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `education_heading` varchar(255) DEFAULT NULL,
  `experience_heading` varchar(255) DEFAULT NULL,
  `skill_heading` varchar(255) DEFAULT NULL,
  `awards_heading` varchar(255) DEFAULT NULL,
  `educations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`educations`)),
  `experiences` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`experiences`)),
  `skills` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`skills`)),
  `awards` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`awards`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_me`
--

INSERT INTO `about_me` (`id`, `page_header`, `page_description`, `seo_title`, `seo_meta_description`, `head_title`, `description`, `image`, `education_heading`, `experience_heading`, `skill_heading`, `awards_heading`, `educations`, `experiences`, `skills`, `awards`, `created_at`, `updated_at`) VALUES
(1, 'About Me', 'Get to know me better and understand my journey in the world of development', 'About me | Learn More About Our Story & Mission', 'Discover who we are, our mission, and the values that drive us. Learn more about our journey, vision, and commitment to delivering the best services for our clients.', 'Who I Am', '<p><strong>I\'m a passionate full-stack</strong> developer with over <strong>5 years</strong> of experience in creating digital solutions that make a difference. My journey in technology started when I built my first website, and since then, I\'ve been constantly learning and evolving.&nbsp;</p><p>I specialize in modern web technologies including <i><strong>React, Laravel, Node.js</strong>, and Python</i>. I believe in writing clean, maintainable code and creating user experiences that are both beautiful and functional. When I\'m not coding, you can find me exploring new technologies, contributing to open-source projects, or sharing my knowledge through blog posts and tutorials.</p><p><strong>Nex Manage</strong> is a multipurpose website designed to provide a wide range of services and resources in one place. From technology and business to education and creative solutions, it helps users save time and discover everything they need with a seamless experience.</p><p>&nbsp;</p>', 'aboutme/ApEAqZTUZqo2pcVfAsi5q84CyuEAdxJL6Mhb3eKJ.jpg', 'Education', 'Experience', 'My Skills kk', 'Awards x', '[{\"id\":\"6898e063a7a47\",\"title\":\"Graduation\",\"titlep\":\"Stanford University\",\"year\":\"2013 - 2015\",\"description\":\"Specialized in Artificial Intelligence and Machine Learning with a focus on neural networks and deep learning algorithms.\"},{\"id\":\"689a3cab90657\",\"title\":\"Master\'s\",\"titlep\":\"Oxford Unversity\",\"year\":\"2015-2017\",\"description\":\"Specialized in Artificial Intelligence and Machine Learning with a focus on neural networks and deep learning algorithms.\"},{\"id\":\"68a62a918b2e2\",\"title\":\"Special Course\",\"titlep\":\"Oxford Unversity\",\"year\":\"2027-2021\",\"description\":\"Specialized in Artificial Intelligence and Machine Learning with a focus on neural networks and deep learning algorithms.\"}]', '[{\"id\":\"6898e0c39b269\",\"title\":\"Senior Full Stack Developer\",\"titlep\":\"Tech Innovations Inc.\",\"year\":\"2020 - 2021\",\"description\":\"Lead developer for enterprise-level web applications. Managed a team of 5 developers and implemented CI\\/CD pipelines that reduced deployment time by 40%.\"},{\"id\":\"6898e48491310\",\"title\":\"Web Developer\",\"titlep\":\"Tech Innovations Inc.\",\"year\":\"2021-2022\",\"description\":\"Lead developer for enterprise-level web applications. Managed a team of 5 developers and implemented CI\\/CD pipelines that reduced deployment time by 40%.\"}]', '[{\"id\":\"6898e0ea20f3c\",\"icon\":\"fas fa-star\",\"title\":\"Frontend Development\",\"description\":\"xHTML5, CSS3, JavaScript, React, Vue.js, Bootstrap, Tailwind CSS\",\"progressbar\":\"70\"},{\"id\":\"6898e4e3e45c0\",\"icon\":\"fa-solid fa-heart\",\"title\":\"Web Designer\",\"description\":\"xHTML5, CSS3, JavaScript, React, Vue.js, Bootstrap, Tailwind CSS\",\"progressbar\":\"60\"},{\"id\":\"68a62b28a55ad\",\"icon\":\"fas fa-star\",\"title\":\"Animation\",\"description\":\"xHTML5, CSS3, JavaScript, React, Vue.js, Bootstrap, Tailwind CSS\",\"progressbar\":\"90\"},{\"id\":\"68a62b3cdebfc\",\"icon\":\"fas fa-star\",\"title\":\"Laravel\",\"description\":\"xHTML5, CSS3, JavaScript, React, Vue.js, Bootstrap, Tailwind CSS\",\"progressbar\":\"100\"}]', '[{\"id\":\"6898e2bd16a9b\",\"icon\":\"fa solid fa-image\",\"title\":\"Best Web Application\",\"titlep\":\"Tech Innovation Awards\",\"year\":\"2022\",\"description\":\"Recognized for creating an innovative e-commerce platform with AI-powered recommendations.\"},{\"id\":\"689a3f6ff22ee\",\"icon\":\"fas fa-trophy\",\"title\":\"Design\",\"titlep\":\"Tech Innovations Inc.\",\"year\":\"2023\",\"description\":\"Recognized for creating an innovative e-commerce platform with AI-powered recommendations.\"},{\"id\":\"68a62ba33d8b1\",\"icon\":\"fas fa-star\",\"title\":\"Laravel\",\"titlep\":\"Tech Innovation Awards\",\"year\":\"2024\",\"description\":\"Recognized for creating an innovative e-commerce platform with AI-powered recommendations.\"}]', '2025-08-10 11:54:20', '2025-08-20 14:10:11');

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_description` text DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `achievement_heading` varchar(255) DEFAULT NULL,
  `achievement_image` varchar(255) DEFAULT NULL,
  `team_heading` varchar(255) DEFAULT NULL,
  `journey_heading` varchar(255) DEFAULT NULL,
  `journeysubhed_description` text DEFAULT NULL,
  `company_title` varchar(255) DEFAULT NULL,
  `company_description` text DEFAULT NULL,
  `company_image` varchar(255) DEFAULT NULL,
  `about_cards` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`about_cards`)),
  `achievements` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`achievements`)),
  `teams` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`teams`)),
  `journeys` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`journeys`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `page_header`, `page_description`, `seo_title`, `seo_meta_description`, `achievement_heading`, `achievement_image`, `team_heading`, `journey_heading`, `journeysubhed_description`, `company_title`, `company_description`, `company_image`, `about_cards`, `achievements`, `teams`, `journeys`, `created_at`, `updated_at`) VALUES
(1, 'About Our Company', 'Discover NexManage\'s journey and our commitment to delivering innovative business solutions', 'About Us | Get in Touch for Support & Inquiries', 'Discover NexManage\'s journey and our commitment to delivering innovative business solutions', 'Our Impact', 'achievements/9qeBoGU97Ymg1lIBXXc9txCSkOSkey3VRkqcH1Bf.jpg', 'Our Leadership Team', 'Our Journey', 'From humble beginnings to global recognition - discover the milestones that shaped our success story', 'Who We Are', '<p><strong>NexManage</strong> is a leading technology company specializing in comprehensive business management solutions.<strong> Founded in 2015</strong>, we have been at the forefront of<i> digital transformation</i>, helping businesses streamline their operations and achieve sustainable growth.&nbsp;</p><p><strong>NexManage</strong> is a leading technology company specializing in comprehensive business management solutions. Founded in <strong>2015</strong>, we have been at the forefront of digital transformation, helping businesses streamline their operations and achieve sustainable growth.</p><p><strong>Nex Manage</strong> is a multipurpose website designed to provide a wide range of services and resources in one place. From technology and business to education and creative solutions, it helps users save time and discover everything they need with a seamless experience.</p>', 'about-company/eG8gqX6qJoMkE54jx6gvv57mziMUo8vROjHUyRNv.jpg', '[{\"id\":\"689786b1e3085\",\"icon\":\"fa fa-bullseye\",\"heading\":\"Our Mission\",\"description\":\"To empower businesses with innovative technology solutions that simplify complex processes, enhance productivity, and drive sustainable growth in an ever-evolving digital landscape.\"},{\"id\":\"68979437570ab\",\"icon\":\"fa fa-eye\",\"heading\":\"Our Vision\",\"description\":\"To empower businesses with innovative technology solutions that simplify complex processes, enhance productivity, and drive sustainable growth in an ever-evolving digital landscape.\"},{\"id\":\"6897953a120a7\",\"icon\":\"fa fa-history\",\"heading\":\"Our Future\",\"description\":\"To empower businesses with innovative technology solutions that simplify complex processes, enhance productivity, and drive sustainable growth in an ever-evolving digital landscape.\"},{\"id\":\"68a62351281f6\",\"icon\":\"fa fa-plus\",\"heading\":\"Core Values\",\"description\":\"To empower businesses with innovative technology solutions that simplify complex processes, enhance productivity, and drive sustainable growth in an ever-evolving digital landscape.\"},{\"id\":\"68a623a9a551e\",\"icon\":\"fa fa-check\",\"heading\":\"Why Choose Us\",\"description\":\"To empower businesses with innovative technology solutions that simplify complex processes, enhance productivity, and drive sustainable growth in an ever-evolving digital landscape.\"}]', '[{\"id\":\"68978bc29544e\",\"heading\":\"Our Missionx\",\"number\":\"1000\",\"title\":\"Happy Clients\",\"image\":\"achievements\\/CfVnAonhcTlvYpRAoh9GwGnpAtb7jQKr1sCzssls.jpg\"},{\"id\":\"68979a4e92bd9\",\"number\":\"800\",\"title\":\"Complete Project\"},{\"id\":\"689a3f3f54e7d\",\"number\":\"550\",\"title\":\"Review\"},{\"id\":\"68a0c90561d2f\",\"number\":\"100\",\"title\":\"Clients\"}]', '[{\"id\":\"6897879890096\",\"heading\":\"xOur Leadership Team\",\"name\":\"Emily Johnson\",\"post\":\"Marketing Manager\",\"description\":\"With over 20 years of experience in technology and business strategy, John leads NexManage\'s vision and growth initiatives.\",\"image\":\"teams\\/JB5lBPSc3Y9oEKGDlbIyCX1Tkq3rmlz9R6KwNq8h.jpg\"},{\"id\":2,\"image\":\"teams\\/wSm2l34rxyDabeJ6ceQnjnSdTNQwFRtHdBTHz8vZ.jpg\",\"name\":\"James Anderson\",\"post\":\"Chief Executive Officer\",\"description\":\"With over 20 years of experience in technology and business strategy, John leads NexManage\'s vision and growth initiatives.\"},{\"id\":3,\"image\":\"teams\\/HLAHN26QhIIvbSqRw0gpGEt4zC3H3TUEfakfQEK1.png\",\"name\":\"David Miller\",\"post\":\"Head of Technology\",\"description\":\"With over 20 years of experience in technology and business strategy, John leads NexManage\'s vision and growth initiatives.\"},{\"id\":4,\"image\":\"teams\\/uRNn9NLvVemgEKtxHRJ8kUtpZD4PzLAM0v5iAIuc.jpg\",\"name\":\"Michael Smith\",\"post\":\"Business Development Lead\",\"description\":\"With over 20 years of experience in technology and business strategy, John leads NexManage\'s vision and growth initiatives.\"}]', '[{\"id\":\"68978c2f8b57f\",\"heading\":\"xOur Journey\",\"description\":\"xFrom humble beginnings to global recognition - discover the milestones that shaped our success story\",\"icon\":\"fas fa-star\",\"year\":\"2015\",\"title1\":\"Company Founded\",\"title2\":\"NexManage Established\",\"journey_description\":\"Started as a small team of 5 passionate developers with a vision to revolutionize business management solutions.\"},{\"id\":\"6897abeb275f7\",\"icon\":\"fas fa-star\",\"year\":\"2017\",\"title1\":\"Company Founded\",\"title2\":\"Established\",\"journey_description\":\"Started as a small team of 5 passionate developers with a vision to revolutionize business management solutions.\"},{\"id\":\"68a628273e202\",\"icon\":\"fas fa-star\",\"year\":\"2019\",\"title1\":\"Company Founded\",\"title2\":\"NexManage Established\",\"journey_description\":\"Started as a small team of 5 passionate developers with a vision to revolutionize business management solutions.\"},{\"id\":\"68a628379862a\",\"icon\":\"fas fa-star\",\"year\":\"2021\",\"title1\":\"Company Founded\",\"title2\":\"NexManage Established\",\"journey_description\":\"Started as a small team of 5 passionate developers with a vision to revolutionize business management solutions.\"}]', '2025-08-09 11:32:02', '2025-08-20 13:56:52');

-- --------------------------------------------------------

--
-- Table structure for table `announcement_popups`
--

CREATE TABLE `announcement_popups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `h1title` varchar(255) NOT NULL,
  `ptitle` varchar(255) NOT NULL,
  `btntext` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcement_popups`
--

INSERT INTO `announcement_popups` (`id`, `image`, `h1title`, `ptitle`, `btntext`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'announcement-popups/ueqfWAKol5CsFLCPnMaGdqwPnFu7Yot6AGIQaJ7i.jpg', 'Hurry, Sale Ends This Friday', 'This is your last chance to save 30%', 'Yes, I Want to Save 30%', 1, '2025-08-16 10:12:27', '2025-08-20 13:13:12');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `appointment_at` datetime NOT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `doctor_id`, `name`, `mobile`, `appointment_at`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, 'saara', '0555667788', '2026-02-25 18:30:00', 'test msg', 1, '2026-02-21 12:26:32', '2026-02-21 12:27:53'),
(2, 1, 'jhon doe', '055557788', '2026-02-24 13:28:00', 'ttttt', 0, '2026-02-21 12:27:43', '2026-02-21 12:27:43'),
(3, 4, 'সায়েরা', '0755667709', '2026-02-26 14:36:00', 'lorem', 0, '2026-02-21 12:34:23', '2026-02-21 12:34:23'),
(4, 1, 'Imran Ahmad', '0555667700', '2026-02-24 00:42:00', 'riyadh', 0, '2026-02-21 12:42:34', '2026-02-21 12:42:34'),
(5, 2, 'Asian Health Complex', '0550667788', '2026-02-23 04:55:00', 'fever', 0, '2026-02-21 16:56:05', '2026-02-21 16:56:05'),
(6, 4, 'Asian Health r', '0115667709', '2026-02-24 04:56:00', 'hey', 0, '2026-02-21 16:56:57', '2026-02-21 16:56:57');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `user` varchar(255) DEFAULT NULL,
  `comment` int(11) DEFAULT NULL,
  `h3title` varchar(255) DEFAULT NULL,
  `h1title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `page_header`, `page_title`, `seo_title`, `seo_meta_description`, `category_id`, `image`, `date`, `user`, `comment`, `h3title`, `h1title`, `description`, `slug`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'Our Blog', 'Latest News & Updates', 'Blog - Latest News & Updates', 'Stay updated with our latest news, insights, and updates through our blog.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', 1, '2025-08-13 04:59:16', '2025-08-20 14:13:39'),
(11, NULL, NULL, NULL, NULL, NULL, 'blog/mpCAaUYxLLxgOAeJM4JOgtPha1QHZO6jNs2nq7Eo.jpg', '2025-08-08', 'Admin', 1, 'Laravel 10: A Complete Guide', 'What\'s New in Laravel 10?', 'What\'s New in Laravel 10?What\'s New in Laravel 10?What\'s New in Laravel 10?What\'s New in Laravel 10?What\'s New in Laravel 10?What\'s New in Laravel 10?', 'whats-new-in-laravel-10', 1, '2025-08-13 05:13:53', '2025-08-20 14:23:34'),
(12, NULL, NULL, NULL, NULL, NULL, 'blog/67SE1BjjIzy6wOaHc4KASmonCK0Hg929oxy3gjP8.jpg', '2025-08-09', 'Admin', 2, 'App Getting Started with Laravel 10: A Complete Guide', 'App Getting Started with Laravel 10: A Complete Guide', 'App Getting Started with Laravel 10: A Complete GuideApp Getting Started with Laravel 10: A Complete GuideApp Getting Started with Laravel 10: A Complete GuideApp Getting Started with Laravel 10: A Complete Guide', 'app-getting-started-with-laravel-10-a-complete-guide', 1, '2025-08-13 05:14:31', '2025-08-13 07:13:12'),
(18, NULL, NULL, NULL, NULL, NULL, 'blog/VxdHOKAdZklrFQcyc8OoGU82FFQNVT2cDEREF5JL.jpg', '2025-08-12', 'Admin', 1, 'Web Getting Started with Laravel 10: A Complete Guide', 'What\'s New in Laravel 10?', '<p><i><strong>Web Getting Star</strong></i>ted with <strong>Lar 10: A Com</strong>plete GuideWeb Getting Started with Laravel 10: A Complete GuideWeb Getting Started with Larave</p><p>l 10: A Complete GuideWeb Getting Started with Laravel 10: A Complete Guide</p>', 'whats-new-in-laravel-10-1', 1, '2025-08-13 06:28:41', '2025-08-20 14:47:29'),
(19, NULL, NULL, NULL, NULL, NULL, 'blog/4I7EkJ10aoZNoHhEYcTgIMcXWRYW91XMRb8Rkqqa.jpg', '2025-08-15', 'Test User', 2, 'Amination Started with Laravel 10: A Complete Guide', 'AminaWhat\'s New in Laravel 10?', '<p>Amination Started with Laravel 10: A <i><strong>Complete GuideAmination Started with Laravel 10</strong></i>: A Complete GuideAmination Started with Laravel 10: A Complete Guide</p>', 'aminawhats-new-in-laravel-10', 1, '2025-08-13 07:35:48', '2025-08-20 14:54:50'),
(20, NULL, NULL, NULL, NULL, NULL, 'blog/uNPNkaT6KbCMlSn96WSx8OslG6UU6xrOZFiw6DT3.jpg', '2025-08-02', 'Admin', 0, 'Web Development Tutorial', 'What\'s New in Laravel 10?', '<p><strong>Nex Manage</strong> is a multipurpose website designed to provide a wide range of services and resources in one place. From technology and business to education and creative solutions, it helps users save time and discover everything they need with a seamless experience.</p>', 'whats-new-in-laravel-10-2', 1, '2025-08-20 14:23:06', '2025-08-20 14:23:06'),
(21, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'digital-marketing-category-1755722247', 1, '2025-08-20 14:37:27', '2025-08-20 14:37:27'),
(22, NULL, NULL, NULL, NULL, 1, 'blog/EtWtM8skOLSXEr7mpJvBIu13gSHkJPXuV86S8Xby.jpg', '2025-08-09', 'Admin', 0, 'Web Getting Started with Laravel 10: A Complete Guide', 'What\'s New in Laravel 10?', '<p>Web Getting Started with Laravel 10: A Complete Guide</p>', 'whats-new-in-laravel-10-3', 1, '2025-08-20 15:37:57', '2025-08-20 15:37:57'),
(23, NULL, NULL, NULL, NULL, 5, 'blog/1KELVEP46l35hjL4OEm1cEsJ5SIsZbe2FcEKIsc2.jpg', '2025-08-08', 'Admin', 0, 'Web Getting Started with Laravel 10: A Complete Guide', 'Getting Started with Laravel 10: A Complete Guide', '<p>Web Getting Started with Laravel 10: A Complete GuideWeb Getting Started with Laravel 10: A Complete Guide</p>', 'getting-started-with-laravel-10-a-complete-guide', 1, '2025-08-20 15:40:24', '2025-08-20 15:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(7) NOT NULL DEFAULT '#007bff',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Categorya', 'categorya', NULL, '#3B82F6', 1, 1, '2025-08-20 15:37:26', '2025-08-20 15:39:41'),
(3, 'Categoryc', 'categoryc', NULL, '#3B82F6', 1, 2, '2025-08-20 15:38:51', '2025-08-20 15:38:51'),
(5, 'Categoryb', 'categoryb', NULL, '#3B82F6', 1, 3, '2025-08-20 15:40:00', '2025-08-20 15:40:00');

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
-- Table structure for table `case_studies`
--

CREATE TABLE `case_studies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `h3title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `case_studies`
--

INSERT INTO `case_studies` (`id`, `image`, `category`, `h3title`, `description`, `page_header`, `page_title`, `seo_title`, `seo_meta_description`, `created_at`, `updated_at`) VALUES
(1, 'default.jpg', 'page-info', 'Page Info', 'Page information record', 'Case Studies', 'Success Stories & Projects', 'Case Studies - Success Stories & Projects', 'Explore our successful projects and case studies showcasing our expertise and achievements.', '2025-08-14 04:43:23', '2025-08-20 15:54:01'),
(2, 'case-studies/k0cwvucsLaIKMJHtSWflt1N4zPVRk8HBWTWNYmaR.jpg', 'Web Design & Dev', 'xWeb Getting Started with Laravel 10: A Complete Guide', '<p><strong>\"I am genuinely impressed by</strong> the exce<i>ptional service and su</i>pport I received. Every step of the process was handled with care, precision, and a strong focus on my satisfaction. The team went out of their way to ensure I was informed and comfortable with each decision. Their expertise, friendly approach, and commitment to delivering the highest quality results have left a lasting impression on me. I highly recommend them to anyone seeking reliable service.\"</p>', NULL, NULL, NULL, NULL, '2025-08-14 05:28:40', '2025-08-14 05:40:51'),
(3, 'case-studies/jQp6MPL0OadRaserbrQGlsXo5WmtOWrMcUdpD1GX.jpg', 'Web Development', 'Web Development Tutorial', '<p><i><strong>\"Working with this tea</strong>m was an absolute pleasure. From the very first consultation to the final delivery, they listened to my needs carefully and made sure every detail was perfect. Their communication was clear, deadlines were always m<strong>et, and the quality of the work went</strong> beyond my expectations. I truly appreciate their dedication and professionalism, and I wouldn’t hesitate to work with them again in the future.\"</i></p>', NULL, NULL, NULL, NULL, '2025-08-14 05:38:56', '2025-08-14 05:38:56');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
(8, 'Our Clients', NULL, '2025-08-16 11:17:45', '2025-08-20 13:23:48'),
(9, 'Our Clients', 'clients/ShxSCTuKg7VuZU96nycaEUv1D0TUZ093khqqjKBC.png', '2025-08-16 11:17:57', '2025-08-20 13:23:48'),
(10, 'Our Clients', 'clients/vFdpucRLGRY78VnWlGwNVoj3RM1KPoMyXx2gBF4P.png', '2025-08-16 11:18:06', '2025-08-20 13:23:48'),
(11, 'Our Clients', 'clients/cVrKZ9EGPjTmT49XT35qLr8m9QvJjHGv0ff6meLK.png', '2025-08-16 11:18:11', '2025-08-20 13:23:48'),
(12, 'Our Clients', 'clients/fY0jinWEJVzWlhwDjAcEeIavX7mvaMVA0gGxNDBv.png', '2025-08-16 11:18:45', '2025-08-20 13:23:48'),
(13, 'Our Clients', 'clients/UdplZBXAQhCN5WdqaLn66v5Nyv4Q4EMRHd7UIDEn.png', '2025-08-16 11:18:52', '2025-08-20 13:23:48'),
(14, 'Our Clients', 'clients/eNxiZl9KupGiCnOzmVprkPSTRLzPMVusmS5t1wh6.png', '2025-08-16 11:19:04', '2025-08-20 13:23:48'),
(15, 'Our Clients', 'clients/EMmWlRoJY5qkn3HXPuc40lBYD06JkiS5gSoQ4egr.png', '2025-08-16 11:19:11', '2025-08-20 13:23:48'),
(16, 'Our Clients', 'clients/MUmz81lgxTy0OLtHvnV5UjCkHKDXq52SjecR7Xwi.png', '2025-08-16 11:19:24', '2025-08-20 13:23:48'),
(17, 'Our Clients', 'clients/4cjFQt9BZOpGClekQpmjTkBP66BCNCfawr3yhpmx.png', '2025-08-16 11:19:32', '2025-08-20 13:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `blog_id`, `name`, `comment`, `is_approved`, `created_at`, `updated_at`) VALUES
(2, 12, 'Redwan Ali Ali', 'this is fast', 1, '2025-08-13 07:02:57', '2025-08-13 07:02:57'),
(3, 12, 'Mohammad', 'bangladesh', 1, '2025-08-13 07:13:12', '2025-08-13 07:13:12'),
(4, 18, 'John Anderson', 'los angel', 1, '2025-08-13 07:13:49', '2025-08-13 07:13:49'),
(5, 19, 'mike mike', 'this is mike commetn', 1, '2025-08-13 07:36:29', '2025-08-13 07:36:29'),
(6, 19, 'Redwan Ali Khan', '\"I had a wonderful experience! Everything was handled smoothly and efficiently', 1, '2025-08-14 03:53:03', '2025-08-14 03:53:03'),
(7, 11, 'Jhon Jhon', 'nice', 1, '2025-08-20 14:23:34', '2025-08-20 14:23:34');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(4, 'Redwan Ali Ali', 'redwankhan@gmail.com', '017617706471', 'helloo bangladesh chand', 1, '2025-08-11 13:58:36', '2025-08-14 04:10:00'),
(10, 'John Anderson', 'jhon@yahoo.com', '01717706999', '\"I am genuinely impressed by the exceptional service and support I received. Every step of the process was handled with care, precision, and a strong focus on my satisfaction. The team went out of their way to ensure I was informed and comfortable with each decision. Their expertise, friendly approach, and commitment to delivering the highest quality results have left a lasting impression on me. I highly recommend them to anyone seeking reliable service.\"\"I am genuinely impressed by the exceptional service and support I received. Every step of the process was handled with care, precision, and a strong focus on my satisfaction. The team went out of their way to ensure I was informed and comfortable with each decision. Their expertise, friendly approach, and commitment to delivering the highest quality results have left a lasting impression on me. I highly recommend them to anyone seeking reliable service.\"\"I am genuinely impressed by the exceptional service and support I received. Every', 0, '2025-08-14 04:10:40', '2025-08-14 04:10:40');

-- --------------------------------------------------------

--
-- Table structure for table `contact_settings`
--

CREATE TABLE `contact_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `header_title` varchar(255) DEFAULT NULL,
  `header_description` text DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `working_hour` text DEFAULT NULL,
  `location` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_settings`
--

INSERT INTO `contact_settings` (`id`, `header_title`, `header_description`, `seo_title`, `seo_meta_description`, `description`, `email`, `phone`, `working_hour`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Contact Us', 'Get in touch with us', 'Nex Manage | Multi-purpose CMS & Portfolio Platform', 'Multi-purpose CMS & Portfolio Platform', 'We would love to hear from you', 'dmagencybd24@gmail.com', '+8801617706471', 'Mon - Fri: 9:00 AM - 6:00 PM', '56/57 Motijheel, Dhaka, Bangladesh.', '2025-08-08 14:23:57', '2025-08-20 13:22:56');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `duty_time` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_links`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `department_id`, `photo`, `name`, `designation`, `duty_time`, `description`, `social_links`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 3, 'doctors/ZCfgBcugzcUNojO6bmPOuqN6c1sOhcTLFsoLN6B3.png', 'Dr. Mohammad Tariq', 'Senior General Physician - M.B.B.S (Bangladesh) Diabetic Trained Physician Trained in skin, VD & Sex', '4 pm - 12 am', 'Dr. Mohammad Tariq: A Senior General Physician offers expert care, managing a wide range of adult health issues.', '{\"facebook\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\",\"twitter\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\",\"linkedin\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\"}', 1, 0, '2026-02-20 23:17:17', '2026-02-22 12:44:13'),
(2, 2, 'doctors/erJ1DGS1y3ANtnujXWH0r7bN9czC9BdJ0mOkJZYE.png', 'Dr. Afroza Khanum', 'Specialist Obs- Gynae - MBBS (Bangladesh) Diploma in Obs & Gyne (Ireland), MRCPI (Ireland), MRCOG, Part 1 & 2 (UK)', NULL, 'Dr. Afroza Khanum: A registrar in obstetrics and gynecology provides critical care for women\'s reproductive health.', '{\"facebook\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\",\"twitter\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\",\"linkedin\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\"}', 1, 0, '2026-02-20 23:18:52', '2026-02-21 00:40:24'),
(3, 1, 'doctors/IQf4Pzv6F4pfOxkat0nsPZdEDIYSe1VykaQlivKx.png', 'Dr. Imran Ahmad x', 'Ophthalmologist - M.B.B.S (India) MS (Ophthalmology)', '8 am - 4 pm | Sunday Off | 4 pm - 12 am', 'Dr. Imran Ahmad: Regular eye exams are essential for maintaining vision health and detecting early issues.x', '{\"facebook\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\",\"twitter\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\",\"linkedin\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\"}', 1, 0, '2026-02-20 23:19:34', '2026-02-21 01:08:42'),
(4, 2, 'doctors/oR0bQXYpvHCtH1Uv1lbCx3BJe2rXdPvPzvWBkaut.png', 'Dr. Ranna Ismaeel', 'Specialist Obs- Gynae - M.B.B.S (Pakistan) MCPS (Pakistan), PLAB 1 & 2 (UK), MRCOG 1 2 (UK)', 'Duty Time: 12 am - 12 pm | Thursday Off | 4 pm - 12 am', 'Dr. Ranna Ismaeel: Compassionate care in obs- and gynecology for every stage of womanhood', '{\"facebook\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\",\"twitter\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\",\"linkedin\":\"https:\\/\\/web.facebook.com\\/asianhealthcomplex\"}', 1, 0, '2026-02-21 01:10:06', '2026-02-21 01:11:58');

-- --------------------------------------------------------

--
-- Table structure for table `doctors_settings`
--

CREATE TABLE `doctors_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_description` text DEFAULT NULL,
  `section_heading` varchar(255) DEFAULT NULL,
  `section_title` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors_settings`
--

INSERT INTO `doctors_settings` (`id`, `page_header`, `page_description`, `section_heading`, `section_title`, `seo_title`, `seo_meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Our Doctorsxx', 'Meet our experienced and compassionate medical teamxx', 'Our Doctors', 'Meet our experienced and compassionate medical teamxx', 'Doctors - NexManagexx', 'Find specialists by department and explore doctor profiles.xx', '2026-02-20 23:11:25', '2026-02-21 17:44:57');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_departments`
--

CREATE TABLE `doctor_departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_departments`
--

INSERT INTO `doctor_departments` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Ophthalmology', 1, '2026-02-20 23:12:52', '2026-02-20 23:12:52'),
(2, 'Gynecology', 1, '2026-02-20 23:13:06', '2026-02-20 23:13:06'),
(3, 'Dialectologyx', 1, '2026-02-20 23:13:15', '2026-02-20 23:13:40');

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
-- Table structure for table `hero_sliders`
--

CREATE TABLE `hero_sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('static','carousel','video') NOT NULL DEFAULT 'static',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `button_text_1` varchar(255) DEFAULT NULL,
  `button_text_2` varchar(255) DEFAULT NULL,
  `button_url_1` varchar(255) DEFAULT NULL,
  `button_url_2` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `order_index` int(11) NOT NULL DEFAULT 0,
  `carousel_limit` int(11) NOT NULL DEFAULT 3,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_sliders`
--

INSERT INTO `hero_sliders` (`id`, `type`, `is_active`, `title`, `description`, `button_text_1`, `button_text_2`, `button_url_1`, `button_url_2`, `image_path`, `video_path`, `order_index`, `carousel_limit`, `created_at`, `updated_at`) VALUES
(1, 'static', 0, 'Welcome to Our Amazing Website', 'Trusted to help guide entrepreneurs make better financial decisions.', 'Get Started', 'Learn More', 'http://127.0.0.1:8000/portfolio', 'http://127.0.0.1:8000/contact', 'hero-sliders/images/pqJrGNBrez7QOwnC5skFKToND80rmCnmsx3J60Yw.jpg', NULL, 1, 3, '2025-08-07 13:49:56', '2025-08-21 12:04:58'),
(5, 'video', 1, 'Financial Planning For Life', 'Trusted to help guide entrepreneurs make better financial decisions.', 'Our Doctors', 'Get Started', 'http://127.0.0.1:8000/doctors', 'http://127.0.0.1:8000/contact', NULL, 'hero-sliders/videos/Klu7RFAgLSQJulKuyshiGEfMv9pot9hplBljOLPY.mp4', 1, 3, '2025-08-07 13:49:56', '2026-02-23 08:56:05');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_sections`
--

CREATE TABLE `homepage_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homepage_sections`
--

INSERT INTO `homepage_sections` (`id`, `name`, `display_name`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'hero', 'Hero Section', 1, 1, '2025-08-19 12:23:49', '2025-08-21 12:07:07'),
(2, 'about', 'Who We Are Section', 1, 2, '2025-08-19 12:27:38', '2025-08-21 12:07:07'),
(3, 'clients', 'Clients Section', 1, 3, '2025-08-19 12:27:38', '2025-08-21 12:07:07'),
(4, 'services', 'Services Section', 1, 4, '2025-08-19 12:27:38', '2025-08-21 12:07:07'),
(5, 'achievements', 'Achievements Section', 1, 5, '2025-08-19 12:27:38', '2025-08-21 12:07:07'),
(6, 'portfolio', 'Portfolio Section', 0, 6, '2025-08-19 12:27:38', '2026-02-22 12:38:36'),
(7, 'team', 'Team Section', 1, 7, '2025-08-19 12:27:38', '2025-08-21 12:07:07'),
(8, 'testimonial', 'Testimonial Section', 1, 8, '2025-08-19 12:27:38', '2025-08-21 12:07:07'),
(9, 'pricing', 'Pricing Section', 1, 9, '2025-08-19 12:27:38', '2025-08-21 12:07:07'),
(10, 'blog', 'Blog Section', 1, 10, '2025-08-19 12:27:38', '2025-08-21 12:07:07'),
(11, 'doctors', 'Doctors Section', 1, 5, '2026-02-21 18:03:18', '2026-02-21 18:03:54');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `h3title` varchar(255) DEFAULT NULL,
  `ptitle` text DEFAULT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `image`, `h3title`, `ptitle`, `page_header`, `page_title`, `seo_title`, `seo_meta_description`, `created_at`, `updated_at`) VALUES
(3, 'images/PcoNPGIi5AZzmC1Z6p1zxzeMTTXp5fEpghI4BE86.jpg', 'xWeb Getting Started with Laravel 10: A Complete Guide', 'xWeb Getting Started with Laravel 10: A Complete Guide', 'Image Gallery', 'Explore our collection of stunning visuals', 'Image Gallery | Explore our collection of stunning visuals', 'Explore our collection of stunning visuals', '2025-08-13 10:54:58', '2025-08-20 14:20:29'),
(4, 'images/wcnQmO1ByFjAOBuWX4XHG1mJSwD74lGoJQDWSY2Z.jpg', 'App Getting Started with', 'Laravel 10: A Complete Guide', NULL, NULL, NULL, NULL, '2025-08-13 12:04:28', '2025-08-13 12:04:28'),
(5, 'images/bZznE5VyDLUq2AHS5454s77xI4wl8ivb5jXslRO1.jpg', 'Web Development Tutorial', 'dfsssssssssssssssssssssssssssssssssssssssssss', NULL, NULL, NULL, NULL, '2025-08-13 12:05:27', '2025-08-13 12:05:27'),
(6, 'images/inLz9T290Od59FyzToWQyCz3aGL8DkH43raTO7Iw.jpg', 'fdfsf', 'fsdfsd', NULL, NULL, NULL, NULL, '2025-08-13 12:05:46', '2025-08-13 12:05:46');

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
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `parent_id`, `name`, `url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Home', '/', 1, 1, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(2, NULL, 'About Us', '/aboutus', 1, 2, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(3, NULL, 'About Me', '/aboutme', 0, 3, '2025-08-19 13:04:57', '2026-02-20 15:53:57'),
(4, NULL, 'Portfolio', '/portfolio', 0, 5, '2025-08-19 13:04:57', '2026-02-20 15:53:25'),
(5, NULL, 'Services', '/service', 1, 6, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(6, NULL, 'Pages', '#', 1, 7, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(7, 6, 'Blog', '/blog', 1, 8, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(8, 6, 'Video', '/video', 1, 9, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(9, 6, 'Image Gallery', '/gallery', 1, 10, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(10, 6, 'Testimonial', '/testimonial', 1, 11, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(11, 6, 'Case Study', '/case-study', 1, 12, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(12, 6, 'Pricing', '/pricing', 1, 13, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(13, 6, 'Product', '/product', 1, 14, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(14, NULL, 'Contact', '/contact', 1, 15, '2025-08-19 13:04:57', '2026-02-20 15:47:04'),
(16, NULL, 'Doctors', '/doctors', 1, 4, '2026-02-20 15:44:25', '2026-02-20 15:53:24');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_04_183723_create_website_settings_table', 2),
(5, '2025_08_04_210444_add_facebook_tiktok_pixels_to_website_settings_table', 3),
(6, '2025_08_07_150937_add_color_scheme_to_website_settings_table', 4),
(7, '2025_08_07_194120_create_hero_sliders_table', 5),
(8, '2025_08_08_200735_create_contact_settings_table', 6),
(9, '2025_08_08_200803_create_contact_messages_table', 6),
(10, '2025_01_01_000000_create_about_us_table', 7),
(11, '2025_08_09_190302_add_achievement_fields_to_about_us_table', 8),
(12, '2025_08_09_192232_add_team_fields_to_about_us_table', 9),
(13, '2025_08_09_195631_add_journey_fields_to_about_us_table', 10),
(14, '2025_08_10_173259_create_about_me_table', 11),
(15, '2025_08_10_204055_add_profile_image_to_users_table', 12),
(16, '2025_08_11_141944_add_layout_fields_to_website_settings_table', 13),
(17, '2025_08_11_174421_create_services_table', 14),
(18, '2025_08_12_181923_create_portfolio_settings_table', 15),
(19, '2025_08_12_181953_create_portfolio_categories_table', 15),
(20, '2025_08_12_182045_create_portfolio_items_table', 15),
(21, '2025_08_13_103635_create_blogs_table', 16),
(22, '2025_08_13_105431_make_category_nullable_in_blogs_table', 17),
(23, '2025_08_13_105724_make_date_nullable_in_blogs_table', 18),
(24, '2025_08_13_105801_make_blog_fields_nullable', 19),
(25, '2025_08_13_125117_create_comments_table', 20),
(26, '2025_08_13_130041_remove_email_from_comments_table', 21),
(27, '2025_08_13_143806_create_videos_table', 22),
(28, '2025_08_13_154116_create_images_table', 23),
(29, '2025_08_14_091723_create_testimonials_table', 24),
(30, '2025_08_14_103524_create_case_studies_table', 25),
(31, '2025_08_14_140203_create_pricings_table', 26),
(32, '2025_08_14_160613_create_products_table', 27),
(33, '2025_01_15_000000_create_product_categories_table', 28),
(34, '2025_08_14_173640_add_product_category_id_to_products_table', 29),
(35, '2025_08_14_174209_remove_category_name_from_products_table', 30),
(36, '2025_08_15_183306_create_announcement_popups_table', 31),
(37, '2025_08_16_155846_create_announcement_popups_table', 32),
(38, '2025_08_16_164701_create_clients_table', 33),
(39, '2025_08_16_171349_make_title_nullable_in_clients_table', 34),
(40, '2025_08_17_195802_create_languages_table', 35),
(41, '2025_08_17_212310_drop_languages_table', 36),
(42, '2025_08_18_153715_create_site_policies_table', 37),
(43, '2025_08_18_170657_create_quotes_table', 38),
(44, '2025_08_18_174918_add_completed_status_to_quotes_table', 39),
(45, '2025_08_18_192807_add_status_to_users_table', 40),
(46, '2025_08_19_175917_create_homepage_sections_table', 41),
(47, '2025_08_19_175937_create_menu_items_table', 41),
(48, '2025_08_19_184113_add_parent_id_to_menu_items_table', 42),
(49, '2025_08_20_211133_create_blog_categories_table', 43),
(50, '2025_08_20_211517_add_category_id_to_blogs_table', 44),
(51, '2026_02_21_000001_create_doctor_departments_table', 45),
(52, '2026_02_21_000002_create_doctors_table', 45),
(53, '2026_02_21_000003_create_doctors_settings_table', 45),
(54, '2026_02_21_000004_add_duty_time_to_doctors_table', 46),
(55, '2026_02_22_000100_create_appointments_table', 47),
(56, '2026_02_22_000210_add_section_fields_to_doctors_settings_table', 48),
(57, '2026_02_23_000001_create_roles_table', 49),
(58, '2026_02_23_000002_add_role_permissions_to_users_table', 49);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('prodhaniaalamin@gmail.com', '$2y$12$P15AcgoQS2ZCcE.mJmdvM.P6n93lqlmFidiQkNACGPzIxzI.2BF76', '2025-08-18 12:44:58');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_categories`
--

CREATE TABLE `portfolio_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolio_categories`
--

INSERT INTO `portfolio_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Web Design', 'xweb-design', NULL, 1, '2025-08-12 12:29:14', '2025-08-20 14:12:38'),
(2, 'Motion Design', 'xmotion-design', NULL, 1, '2025-08-12 12:29:45', '2025-08-20 14:12:45'),
(3, 'Web Development', 'web-development', NULL, 1, '2025-08-12 12:30:04', '2025-08-12 12:30:04'),
(4, 'App Development', 'app-development', NULL, 1, '2025-08-12 12:30:16', '2025-08-12 12:30:16');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_items`
--

CREATE TABLE `portfolio_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `h2_heading` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `thumbnail_img` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `client` varchar(255) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolio_items`
--

INSERT INTO `portfolio_items` (`id`, `h2_heading`, `description`, `thumbnail_img`, `icon`, `date`, `client`, `website`, `location`, `category_id`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Web Design xyz ‍amin', '<p>xThis comprehensive e-commerce<i><strong> platform was designed and</strong></i> developed to provide a seamless online shopping experience. The project involved creating a modern, responsive web application with advanced features including user authentication, product catalog management, shopping cart functionality, and secure payment processing.ওওওওওওওওও</p>', 'portfolio/1755026044_thumbnail_M3SNFEvg5Q.jpg', 'fa-solid fa-heart', '2025-08-01', 'Jhonxyz amin', 'https://digitalmarketingagencybd.com/', 'New York, USAxyz amin', 3, 1, 1, '2025-08-12 13:05:02', '2025-08-16 12:24:39'),
(3, 'Web Design bdx', '<p>This comprehensive e-commerce<strong> platform was designed</strong> and developed to provide a seamless online shopping experience. The project involved creating a modern, responsive web application with advanced features including user authentication, product catalog management, <i>shopping cart functionality, </i>and secure payment processing.</p>', 'portfolio/1755026116_thumbnail_teISe9oPkD.jpg', 'fas fa-laptop-code', '2025-07-01', 'Mike', 'https://digitalmarketingagencybd.com/', 'Dhaka York, USAxx', 1, 1, 2, '2025-08-12 13:15:16', '2025-08-12 13:15:16'),
(4, 'Appp Deeee App', '<p><strong>This comprehensive e-commerce platform </strong>was designed and develop<i>ed to provide a seamless online shopping experience. The project involved creating a modern, responsive web application with advanced features including user authentication, product catalog management, shopping cart functionality, and s</i>ecure payment processing.</p>', 'portfolio/1755026175_thumbnail_wYsqd6kwLQ.jpg', 'fa solid fa-image', '2025-08-02', 'Jhon Jhon', 'https://digitalmarketingagencybd.com/', 'Dhaka York Barisal', 4, 1, 3, '2025-08-12 13:16:15', '2025-08-12 13:16:15'),
(5, 'Motion Design', '<p>Since January 1, 2023, I have been managing Google Ads campaigns<i><strong> for Suncity Polyclinic, a leading healthc</strong></i>are provider in Riyadh, Saudi Arabia. My role includes planning</p>', 'portfolio/1755026482_thumbnail_WbpK5uDpkj.jpg', 'fas fa-lightbulb', '2025-08-01', 'Mike Jhon', 'https://digitalmarketingagencybd.com/', 'Dhaka York Barisal', 2, 1, 4, '2025-08-12 13:21:22', '2025-08-20 14:13:10'),
(6, 'Graphic Design', '<p>Since January 1, 2023, I have been managing Google Ads campaigns for Suncity Polyclinic, a leading healthc<i>are provider in Riyadh, Saudi Arabia. My role includes planning</i></p>', 'portfolio/1755026524_thumbnail_rPOFaysK4C.jpg', 'fas fa-laptop-code', '2025-08-08', 'Mike Jhon Mike', 'https://digitalmarketingagencybd.com/', 'Dhaka York, USAxx', NULL, 1, 5, '2025-08-12 13:22:04', '2025-08-20 14:55:28');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_settings`
--

CREATE TABLE `portfolio_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_description` text DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolio_settings`
--

INSERT INTO `portfolio_settings` (`id`, `page_header`, `page_description`, `seo_title`, `seo_meta_description`, `created_at`, `updated_at`) VALUES
(1, 'My Portfoliox', 'Explore my latest projects and creative work', 'Portfolio - NexManage', 'Explore my latest projects and creative work in web development and design.', '2025-08-12 12:28:20', '2025-08-20 14:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `pricings`
--

CREATE TABLE `pricings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `h3_title` varchar(255) NOT NULL,
  `p_title` varchar(255) DEFAULT NULL,
  `monthly_price` decimal(10,2) NOT NULL,
  `yearly_price` decimal(10,2) DEFAULT NULL,
  `offer_percentage` int(11) DEFAULT NULL,
  `description_list` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description_list`)),
  `is_most_popular` tinyint(1) NOT NULL DEFAULT 0,
  `category` varchar(255) NOT NULL DEFAULT 'pricing',
  `page_header` text DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pricings`
--

INSERT INTO `pricings` (`id`, `h3_title`, `p_title`, `monthly_price`, `yearly_price`, `offer_percentage`, `description_list`, `is_most_popular`, `category`, `page_header`, `page_title`, `seo_title`, `seo_meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Page Info', NULL, 0.00, NULL, NULL, NULL, 0, 'page-info', 'Pricing Plans', 'Choose the perfect plan for your business needs', 'Pricing Plans | Affordable Pricing Plans for Every Business', 'Check out our affordable monthly and yearly pricing plans with special discounts.', '2025-08-14 08:16:42', '2025-08-20 14:21:45'),
(5, 'Professional', 'Perfect for small projects', 40.00, 384.00, 20, '[\"Content Integration & Upload\",\"SEO Setup for Website\",\"Website Maintenance\",\"Website Speed Optimization\",\"Responsive Design Optimization\",\"Responsive Design Optimization\",\"E-commerce Website Setup\",\"E-commerce Website Setup\",\"Basic Landing Page Design\"]', 0, 'pricing', NULL, NULL, NULL, NULL, '2025-08-14 08:45:31', '2025-08-20 14:32:00'),
(6, 'Starter', 'Perfect for small projects', 50.00, 450.00, 25, '[\"Basic Landing Page Design\",\"Single Page Website\",\"Multi-Page Website\",\"E-commerce Website Setup\",\"Custom Web Application\",\"Responsive Design Optimization\",\"Website Maintenance\",\"Website Speed Optimization\",\"SEO Setup for Website\",\"Content Integration & Upload\"]', 1, 'pricing', NULL, NULL, NULL, NULL, '2025-08-14 08:46:58', '2025-08-20 14:30:36'),
(7, 'Premium', 'Perfect for small projects', 45.00, 432.00, 20, '[\"Basic Landing Page Design\",\"Single Page Website\",\"Multi-Page Website\",\"E-commerce Website Setup\",\"Custom Web Application\",\"Responsive Design Optimization\",\"Website Speed Optimization\",\"SEO Setup for Website\",\"Content Integration & Upload\"]', 0, 'pricing', NULL, NULL, NULL, NULL, '2025-08-20 14:33:44', '2025-08-20 14:33:44');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `h3title` varchar(255) NOT NULL,
  `ptitle` varchar(255) NOT NULL,
  `small_thumb_image` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`small_thumb_image`)),
  `h1title` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `service_detail` text NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `product_category_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `page_header`, `page_title`, `seo_title`, `seo_meta_description`, `image`, `h3title`, `ptitle`, `small_thumb_image`, `h1title`, `price`, `service_detail`, `phone`, `email`, `created_at`, `updated_at`, `product_category_id`) VALUES
(4, 'Our Products', 'Discover our innovative solutions and services', 'Our Products | Discover our innovative solutions and services', 'Discover our innovative solutions and services', 'products/xhCug1UKDHiiNRxxIA6yVRziBAyfElEJ7jxoQq0t.jpg', 'Web Getting Started with Laravel 10: A Complete Guide', 'Laravel 10: A Complete Guide', '[\"products\\/thumbs\\/KEGnbk020WsZLFDTItqSyWT6DRZuNdFu9hZg34da.jpg\",\"products\\/thumbs\\/PLQhO7o7vJqtsFrEOtDcVuYw58MVTRHgq3y4qHO4.jpg\",\"products\\/thumbs\\/OTo4ZD67DQKrHlouFfvrNY5kQPRykZkz873ZYfow.jpg\"]', 'What\'s New in Laravel 10?', 444.00, 'xxI am genuinely impressed by the exceptional service and support I received. Every step of the process was handled with care, precision, and a strong focus on my satisfaction. The team went out of their way to ensure I was informed and comfortable with each decision. Their expertise, friendly approach, and commitment to delivering the highest quality results have left a lasting impression on me. I highly recommend them to anyone seeking reliable service.\"', '01717706666', 'asabchanpur@yahoo.com', '2025-08-14 11:43:42', '2025-08-21 11:19:30', 3),
(5, NULL, NULL, NULL, NULL, 'products/fHdosePqppOu7n7MkqQNOceNmJl6j5vHZYhDIcqQ.jpg', 'Laravel 10: A Complete Guide', 'xxLaravel 10: A Complete Guide', '[]', 'What\'s New in Laravel 10?', 555.00, '\"Working with this team was an absolute pleasure. From the very first consultation to the final delivery, they listened to my needs carefully and made sure every detail was perfect. Their communication was clear, deadlines were always met, and the quality of the work went beyond my expectations. I truly appreciate their dedication and professionalism, and I wouldn’t hesitate to work with them again in the future.\"', '01616666471', 'dmagencybd24@gmail.com', '2025-08-14 11:55:18', '2025-08-14 11:55:18', 1),
(6, NULL, NULL, NULL, NULL, 'products/WTUxE1rS5AIowAaen19Yaej6tFPOKB3uAaPtnZYx.jpg', 'Web Development Tutorial ntntnt', 'Laravel 10: A Complete Guide', '[\"products\\/thumbs\\/Xh1yEDjFVDeuenINFNBrN7vhcN2BIXElZNhAN0X2.jpg\",\"products\\/thumbs\\/5C3JHuTO05zPN4ss6xRdzJGyK2QTgeaFlmboM0PC.jpg\",\"products\\/thumbs\\/pMoLHPoG47zgR04mxc9XMGDZmZmFtOGYfiTBlPM6.jpg\",\"products\\/thumbs\\/PdqfDzEQNPLzjifH9lW9wWK2K8gCOCoQk9I525N3.jpg\"]', 'What\'s New in Laravel 10?', 666.00, '\"Working with this team was an absolute pleasure. From the very first consultation to the final delivery, they listened to my needs carefully and made sure every detail was perfect. Their communication was clear, deadlines were always met, and the quality of the work went beyond my expectations. I truly appreciate their dedication and professionalism, and I wouldn’t hesitate to work with them again in the future.\"', '01617706412', 'dhaka@gmail.com', '2025-08-14 12:35:54', '2025-08-14 12:35:54', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Web Development', 'web-development', 'Product category: Web Developmenttttt', '2025-08-14 10:54:11', '2025-08-20 14:25:31'),
(3, 'Web Design', 'web-design', 'Product category: Web Designnnnnnn', '2025-08-14 10:54:45', '2025-08-20 14:25:44'),
(4, 'Motion Design', 'motion-design', 'Product category: Motion Design', '2025-08-14 11:04:03', '2025-08-14 11:04:03'),
(5, 'Animation', 'animation', 'Product category: Animation', '2025-08-14 11:55:38', '2025-08-14 11:55:38'),
(6, 'Digital Marketing', 'digital-marketing', 'Product category: Digital Marketing', '2025-08-20 14:26:03', '2025-08-20 14:26:03');

-- --------------------------------------------------------

--
-- Table structure for table `quotes`
--

CREATE TABLE `quotes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','reviewed','responded','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotes`
--

INSERT INTO `quotes` (`id`, `name`, `email`, `message`, `file_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Redwan Ali Ali', 'asabchanpur@yahoo.com', 'this is first quote', 'quotes/1755538977_DRD-AUGIST 2025.pdf', 'completed', '2025-08-18 11:42:57', '2025-08-18 11:50:57'),
(2, 'Mamun', 'user2@example.com', 'hhhhhhhhhhhhhhhhhh', 'quotes/1755539604_abc.txt', 'reviewed', '2025-08-18 11:53:24', '2025-08-18 11:53:43'),
(3, 'John Anderson', 'dmagencybd24@gmail.com', 'hashfashfhasfhashf', 'quotes/1755540925_১২০৬ভূমি উন্নয়ন কর.pdf', 'pending', '2025-08-18 12:15:25', '2025-08-18 12:15:25'),
(4, 'user jhan', 'userjhan@gmail.com', 'ghfhfghfghfghfghfghfghfghfghfhfghfgh', 'quotes/1755549404_abrc.txt', 'pending', '2025-08-18 14:36:44', '2025-08-18 14:36:44'),
(5, 'ahmad', 'amhadrg@gmail.com', 'helooo hfhr jsdsj herehw', 'quotes/1755549529_abdrc.txt', 'pending', '2025-08-18 14:38:49', '2025-08-18 14:38:49');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `is_system`, `created_at`, `updated_at`) VALUES
(1, 'Manager', NULL, 0, '2026-02-23 07:55:59', '2026-02-23 07:55:59'),
(2, 'Receptionist', NULL, 0, '2026-02-23 07:56:22', '2026-02-23 07:56:22'),
(3, 'ceo', NULL, 0, '2026-02-23 07:56:32', '2026-02-23 07:56:32'),
(4, 'hr', NULL, 0, '2026-02-23 07:56:48', '2026-02-23 07:56:48');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_header` text DEFAULT NULL,
  `page_description` text DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `services_heading` varchar(255) DEFAULT NULL,
  `services_head_title` varchar(255) DEFAULT NULL,
  `services_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`services_data`)),
  `process_heading` varchar(255) DEFAULT NULL,
  `process_head_title` varchar(255) DEFAULT NULL,
  `process_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`process_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `page_header`, `page_description`, `seo_title`, `seo_meta_description`, `services_heading`, `services_head_title`, `services_data`, `process_heading`, `process_head_title`, `process_data`, `created_at`, `updated_at`) VALUES
(1, 'Our Services', 'Professional solutions tailored to your needs', 'Our Services – Professional Solutions Tailored to Your Needs', 'Discover our range of professional services designed to meet your unique requirements.', 'What We Offer', 'Comprehensive services to help you achieve your goals', '[{\"id\":\"689a377cb864c\",\"icon\":\"fas fa-laptop-code\",\"title\":\"Web Development\",\"description\":\"Custom web applications built with modern technologies. From responsive websites to complex web platforms, we deliver scalable solutions that meet your business requirements.\"},{\"id\":\"689a37a6ee619\",\"icon\":\"fas fa-laptop-code\",\"title\":\"Mobile App Development\",\"description\":\"Native and cross-platform mobile applications for iOS and Android. User-friendly interfaces with seamless performance and engaging user experiences.\"},{\"id\":\"689a383267d8c\",\"icon\":\"fas fa-star\",\"title\":\"SEO Optimization\",\"description\":\"Improve your website\'s visibility on search engines. Comprehensive SEO strategies to increase organic traffic and boost your online presence.\"}]', 'Our Process', 'How we work to deliver exceptional results', '[{\"id\":\"689a37d0eef83\",\"icon\":\"fas fa-star\",\"title\":\"Discovery\",\"description\":\"Understanding your requirements and goals\"},{\"id\":\"689a37e32f40e\",\"icon\":\"fa-solid fa-heart\",\"title\":\"Planning\",\"description\":\"Creating detailed project roadmap and timeline\"},{\"id\":\"689a37f356384\",\"icon\":\"fas fa-laptop-code\",\"title\":\"Development\",\"description\":\"Building your solution with best practices\"}]', '2025-08-11 12:32:38', '2025-08-20 14:12:10');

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
('ajY42zQsncQ6irRDIZzHrPel0U3ytEMyaRV2jtCI', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicGZsZzdjQktUOThFamVYR0hUMHFmSXJBS0hWTzVUQlhsenpQcjFVUSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1771859652),
('fhspEDAiNZEbbq05wB6HB9g0kzoV4qzp58codmhx', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV3g5ZVB0NG1NQXRZNnR2M1VvNFlCZkx3QWtsS1lYSWhMMTNNbG9MRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771852127),
('WGiJWSwuSg0wUibI3kCo1GPJ6dgKxaj12BWJolct', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibWEyYUtxZ3NSWjJZTDBnSEJZbk1BbGdZazc3V1NIZno2TXZRSEVldCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1772038907);

-- --------------------------------------------------------

--
-- Table structure for table `site_policies`
--

CREATE TABLE `site_policies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('terms_of_service','privacy_policy','cookie_policy','legal_disclaimer') NOT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `page_header` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_policies`
--

INSERT INTO `site_policies` (`id`, `type`, `seo_title`, `seo_meta_description`, `page_header`, `page_title`, `description`, `created_at`, `updated_at`) VALUES
(1, 'terms_of_service', 'Terms of Service', 'Please read these terms and conditions carefully before using our service', 'Terms of Service', 'Please read these terms and conditions carefully before using our service', '<p>Welcome to [Your Company Name]! By accessing and using this website, you agree to comply with and be bound by the following Terms of Service. Please read them carefully.</p><h3>1. Acceptance of Terms</h3><p>By accessing and using this website, you accept and agree to be bound by the terms and provisions of this agreement.</p><h3>2. Use License</h3><p>Permission is granted to temporarily download one copy of the materials on our website for personal, non-commercial, transitory viewing only.<br>This is the grant of a license, not a transfer of title. Under this license, you may not:</p><p>Modify or copy the materials.</p><p>Use the materials for any commercial purpose or for any public display (commercial or non-commercial).</p><p>Attempt to decompile or reverse engineer any software contained on our website.</p><p>Remove any copyright or other proprietary notations from the materials.</p><h3>3. Disclaimer</h3><p>The materials on our website are provided on an <strong>\"as is\"</strong> basis. We make no warranties, expressed or implied, and hereby disclaim and negate all other warranties, including but not limited to:</p><p>Implied warranties or conditions of merchantability.</p><p>Fitness for a particular purpose.</p><p>Non-infringement of intellectual property or other violation of rights.</p><h3>4. Limitations</h3><p>In no event shall [Your Company Name] or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or business interruption) arising out of the use or inability to use the materials on our website, even if we or an authorized representative have been notified orally or in writing of the possibility of such damage.</p><h3>5. Privacy Policy</h3><p>Your privacy is important to us. Please review our [Privacy Policy], which also governs your use of the website, to understand our practices.</p><h3>6. Governing Law</h3><p>These terms and conditions are governed by and construed in accordance with applicable laws. You irrevocably submit to the exclusive jurisdiction of the courts in that state or location.</p><h3>7. Changes to Terms</h3><p>We reserve the right to revise these Terms of Service at any time without notice. By using this website, you agree to be bound by the then-current version of these Terms of Service.</p><h3>Contact Us</h3><p>If you have any questions about these Terms of Service, please contact us at:<br>📧 [Your Email Address]<br>📍 [Your Company Address]</p>', '2025-08-18 09:47:26', '2025-08-20 13:24:06'),
(2, 'privacy_policy', 'Privacy Policy', 'Your privacy is important to us. This policy explains how we handle your information.', 'Privacy Policy', 'Your privacy is important to us. This policy explains how we handle your information.', '<p>At [Your Company Name], we value your privacy. This Privacy Policy explains how we collect, use, and protect your information.</p><h3>1. Information We Collect</h3><p>Personal information (name, email, phone number, etc.) when you register or contact us.</p><p>Non-personal data (browser type, IP address, cookies).</p><h3>2. How We Use Your Information</h3><p>To provide and improve our services.</p><p>To communicate with you.</p><p>To comply with legal obligations.</p><h3>3. Data Protection</h3><p>We implement security measures to protect your data. However, no method of transmission over the internet is 100% secure.</p><h3>4. Third-Party Sharing</h3><p>We do not sell or rent your personal data. Limited sharing may occur with trusted service providers.</p><h3>5. Your Rights</h3><p>You can request access, correction, or deletion of your personal data at any time.</p>', '2025-08-18 09:47:26', '2025-08-20 13:24:16'),
(3, 'cookie_policy', 'Cookie Policy', 'Learn about how we use cookies to enhance your experience on our website', 'Cookie Policy', 'Learn about how we use cookies to enhance your experience on our website', '<p>This Cookie Policy explains how [Your Company Name] uses cookies and similar technologies.</p><h3>1. What Are Cookies?</h3><p>Cookies are small text files placed on your device when you visit our website.</p><h3>2. How We Use Cookies</h3><p>To improve site performance.</p><p>To remember your preferences.</p><p>To analyze website traffic.</p><h3>3. Types of Cookies We Use</h3><p><strong>Essential Cookies</strong> – Required for the website to function.</p><p><strong>Performance Cookies</strong> – Help us understand how visitors use the site.</p><p><strong>Advertising Cookies</strong> – Used to show relevant ads.</p><h3>4. Managing Cookies</h3><p>You can manage or disable cookies through your browser settings. However, some features of the site may not work properly</p>', '2025-08-18 09:47:26', '2025-08-20 13:24:25'),
(4, 'legal_disclaimer', 'Legal Disclaimer', 'Important legal information regarding the use of our website and services', 'Legal Disclaimer', 'Important legal information regarding the use of our website and services', '<p>The information provided on [Your Company Name]’s website is for general informational purposes only.</p><h3>1. No Warranties</h3><p>We make no guarantees about the accuracy, completeness, or reliability of the information on this site.</p><h3>2. External Links</h3><p>Our website may contain links to third-party websites. We are not responsible for their content or privacy practices.</p><h3>3. Limitation of Liability</h3><p>[Your Company Name] shall not be held liable for any loss or damage arising from the use of this website.</p><h3>4. Changes to Disclaimer</h3><p>We may update this disclaimer from time to time without prior notice.</p>', '2025-08-18 09:47:26', '2025-08-20 13:24:36');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `post` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `page_header` varchar(255) DEFAULT NULL,
  `page_title` text DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `post`, `message`, `image`, `rating`, `status`, `page_header`, `page_title`, `seo_title`, `seo_meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Page Settings', 'Admin', 'Page settings record', NULL, 5, 'approved', 'Client Testimonials', 'What our clients say about our work', 'Testimonials | What our clients say about our work', 'Read what our satisfied clients have to say about our services.', '2025-08-14 03:29:54', '2025-08-20 14:20:42'),
(2, 'Redwan Ali Ali', 'Chief Executive Officer', 'Working with digital marketin gagency bd has been a great experience. Their creative social media designs and marketing strategies have significantly boosted G Bangla News\' online presence. Highly recommended!', 'testimonials/1755163956_vecteezy_man-suit-png-man-formal-suit-man-formal-suit-png-black_29283845.png', 4, 'approved', NULL, NULL, NULL, NULL, '2025-08-14 03:32:36', '2025-08-14 03:33:24'),
(4, 'John Anderson', 'Proprietor', 'I had a wonderful experience! Everything was handled smoothly and efficiently, and I’m extremely happy with the outcome.', 'testimonials/1755164313_dummy-man-570x570-1.png', 5, 'approved', NULL, NULL, NULL, NULL, '2025-08-14 03:38:33', '2025-08-14 03:38:54'),
(5, 'John Anderson', 'Chief Executive Officer', 'with digital marketin gagency bd has been a great experience. Their creative social media desig', 'testimonials/1755439089_images.png', 5, 'approved', NULL, NULL, NULL, NULL, '2025-08-17 07:58:10', '2025-08-17 08:02:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `profile_image`, `status`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `permissions`) VALUES
(1, 'Admin', 'admin@nexmanage.com', 'profile-images/kKyxggV10nhPuWLdfBAuESmjxglbhKtmIVd2kzuR.png', 1, '2025-08-03 11:13:56', '$2y$12$mxOJ28BE9rOXpjHEA/OF5uDuofZLL/sBnhkqHVpJFALGoOsneRbjC', NULL, '2025-08-03 11:13:56', '2026-02-20 15:56:04', NULL, NULL),
(2, 'Test User', 'prodhaniaalamin@gmail.com', 'profile-images/6GUoG0nBq4KxtWmCksvgMMINsuh9vU180WD3QVTi.png', 0, NULL, '$2y$12$mxOJ28BE9rOXpjHEA/OF5uDuofZLL/sBnhkqHVpJFALGoOsneRbjC', NULL, '2025-08-03 11:19:10', '2025-08-18 14:07:16', NULL, NULL),
(3, 'jemms', 'jemms@gmail.com', 'profile_images/1755544850_anika.jpg', 1, NULL, '$2y$12$oxjkfdSkBTxbL765Fai4LedTTBlqSemTr7g4l7TKmL.KEKKLCuQKW', NULL, '2025-08-18 13:20:50', '2025-08-18 13:20:50', NULL, NULL),
(4, 'manager', 'manager@gmaill.com', 'profile_images/1771855202_m.png', 1, NULL, '$2y$12$mwadKtyOvZMwTPStxyI3F.EDwwH1zd2MOXBlOQdaZPZEaFs4TOQ7u', NULL, '2026-02-23 07:18:44', '2026-02-23 08:02:03', 1, '[\"dashboard\",\"about-me\",\"doctors\"]');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `video_link_view` varchar(255) DEFAULT NULL,
  `h3title` varchar(255) DEFAULT NULL,
  `ptitle` varchar(255) DEFAULT NULL,
  `viewcount` int(11) NOT NULL DEFAULT 0,
  `page_header` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `video_link_view`, `h3title`, `ptitle`, `viewcount`, `page_header`, `page_title`, `seo_title`, `seo_meta_description`, `created_at`, `updated_at`) VALUES
(2, 'https://youtu.be/Tp4qd9j6MYA?si=pj8gFwk9uTkFG_3F', 'xWeb Development Tutorial', 'xLearn modern web development techniques', 3, 'Video Gallery', 'Watch our latest creative works and tutorials', 'Video Gallery | Watch our latest creative works and tutorials', 'Watch our latest creative works and tutorials', '2025-08-13 08:50:58', '2025-08-21 11:45:03'),
(3, 'https://www.youtube.com/watch?v=R1-0r7IgaZw&list=PLpGaY8xeA9Vn5vKgBzsWLKwQu7vwrneHY&index=160', 'Product Ads in After Effect & Figma', 'প্রোডাক্ট এড - Product Ads in After Effect & Figma #motiongraphics', 1, NULL, NULL, NULL, NULL, '2025-08-13 09:03:33', '2025-08-13 09:04:48'),
(4, 'https://www.youtube.com/watch?v=4OdbYBPngks&list=PLpGaY8xeA9Vn5vKgBzsWLKwQu7vwrneHY&index=21', 'Somoy TV logo title Animation', 'Somoy TV logo title Animation', 2, NULL, NULL, NULL, NULL, '2025-08-13 09:04:36', '2025-08-13 12:16:40');

-- --------------------------------------------------------

--
-- Table structure for table `website_settings`
--

CREATE TABLE `website_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `error_404_image` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `social_media_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_media_links`)),
  `footer_about` text DEFAULT NULL,
  `footer_address` text DEFAULT NULL,
  `footer_phone` varchar(255) DEFAULT NULL,
  `footer_email` varchar(255) DEFAULT NULL,
  `footer_copyright` text DEFAULT NULL,
  `map_embed_code` text DEFAULT NULL,
  `cookie_consent_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `cookie_consent_message` text DEFAULT NULL,
  `cookie_consent_button_text` varchar(255) DEFAULT NULL,
  `google_analytics_id` text DEFAULT NULL,
  `google_tag_manager_id` text DEFAULT NULL,
  `google_recaptcha_site_key` varchar(255) DEFAULT NULL,
  `google_recaptcha_secret_key` varchar(255) DEFAULT NULL,
  `tawk_chat_code` text DEFAULT NULL,
  `tawk_chat_enable` tinyint(1) NOT NULL DEFAULT 0,
  `preloader_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `preloader_image` varchar(255) DEFAULT NULL,
  `layout_direction` enum('ltr','rtl') NOT NULL DEFAULT 'ltr',
  `theme_color` varchar(255) NOT NULL DEFAULT '#4f46e5',
  `primary_color` varchar(7) DEFAULT NULL,
  `secondary_color` varchar(7) DEFAULT NULL,
  `light_color` varchar(7) DEFAULT NULL,
  `dark_color` varchar(7) DEFAULT NULL,
  `accent_color` varchar(7) DEFAULT NULL,
  `max_width` int(11) NOT NULL DEFAULT 100,
  `container_type` enum('fluid','fixed','boxed') NOT NULL DEFAULT 'fluid',
  `content_padding` int(11) NOT NULL DEFAULT 20,
  `section_spacing` int(11) NOT NULL DEFAULT 60,
  `currency_symbol` varchar(255) NOT NULL DEFAULT '$',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `facebook_pixel` text DEFAULT NULL,
  `tiktok_pixel` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_settings`
--

INSERT INTO `website_settings` (`id`, `logo`, `favicon`, `error_404_image`, `banner_image`, `seo_title`, `seo_meta_description`, `phone`, `email`, `social_media_links`, `footer_about`, `footer_address`, `footer_phone`, `footer_email`, `footer_copyright`, `map_embed_code`, `cookie_consent_enabled`, `cookie_consent_message`, `cookie_consent_button_text`, `google_analytics_id`, `google_tag_manager_id`, `google_recaptcha_site_key`, `google_recaptcha_secret_key`, `tawk_chat_code`, `tawk_chat_enable`, `preloader_enabled`, `preloader_image`, `layout_direction`, `theme_color`, `primary_color`, `secondary_color`, `light_color`, `dark_color`, `accent_color`, `max_width`, `container_type`, `content_padding`, `section_spacing`, `currency_symbol`, `created_at`, `updated_at`, `facebook_pixel`, `tiktok_pixel`) VALUES
(1, 'website-settings/97cBYOEvStkHWsVksjt1E8ZDItcdc1m0WQc7hP4R.png', 'website-settings/FOhNNo3eDJv9jN727XY4viMGaJPYViP1nTzcOT1j.png', 'website-settings/ZZl0NmeK22SEuEMY8CHBpVAZzCy5ghBxsaJBayQ8.jpg', 'website-settings/E6rMEtaW4biNmCchXUTqMNzc9FY2Rop1iZvVLi5w.jpg', 'Nex Manage | Multi-purpose CMS & Portfolio Platform', 'Multi-purpose CMS & Portfolio Platform', '+8801617706471', 'admin@example.com', '{\"Twitter\":\"https:\\/\\/web.facebook.com\\/suncitypolyclinic\",\"Instagram\":\"https:\\/\\/web.facebook.com\\/suncitypolyclinic\",\"YouTube\":\"https:\\/\\/web.facebook.com\\/suncitypolyclinic\",\"WhatsApp\":\"https:\\/\\/wa.me\\/8801617706471\",\"Facebook\":\"https:\\/\\/web.facebook.com\\/suncitypolyclinic\"}', 'NexManage is a multipurpose website designed to provide a wide range of services and resources in one place. From technology and business to education and creative solutions, it helps users save time and discover everything they need with a seamless experience.', '56/57 Motijheel, Dhaka, Bangladesh.', '+8801617706471', 'dmagencybd24@gmail.com', '© 2025 Portfolio. All rights reserved. | NexManage ❤️', '<iframe \r\n                src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3648.933557764921!2d90.4048960749964!3d23.864883478606614!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c4ad60d5ff99%3A0x2e4d8b1dfd750a4b!2sUttara%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1690887261416!5m2!1sen!2sbd\" \r\n                width=\"100%\" \r\n                height=\"400\" \r\n                style=\"border:0; border-radius: 10px;\" \r\n                allowfullscreen=\"\" \r\n                loading=\"lazy\" \r\n                referrerpolicy=\"no-referrer-when-downgrade\">\r\n            </iframe>', 1, 'This website uses cookies to ensure you get the best experience on our website.', 'Accept Cookie', '<!-- Google Analytics -->\r\n<script async src=\"https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX\"></script>\r\n<script>\r\n  window.dataLayer = window.dataLayer || [];\r\n  function gtag(){dataLayer.push(arguments);}\r\n  gtag(\'js\', new Date());\r\n  gtag(\'config\', \'G-XXXXXXXXXX\');\r\n</script>', '<!-- Google Tag Manager -->\r\n<script>\r\n(function(w,d,s,l,i){\r\n  w[l]=w[l]||[];\r\n  w[l].push({\'gtm.start\': new Date().getTime(),event:\'gtm.js\'});\r\n  var f=d.getElementsByTagName(s)[0],\r\n      j=d.createElement(s), dl=l!=\'dataLayer\'?\'&l=\'+l:\'\';\r\n  j.async=true;\r\n  j.src=\'https://www.googletagmanager.com/gtm.js?id=\'+i+dl;\r\n  f.parentNode.insertBefore(j,f);\r\n})(window,document,\'script\',\'dataLayer\',\'GTM-XXXXXXX\');\r\n</script>\r\n<!-- End Google Tag Manager -->', '6LdBs4IrAAAAANUCcPzybxLPYbaUgJIENg1IBaqz', '6Lc_aXcUAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWexx', '<!--Start of Tawk.to Script-->\r\n<script type=\"text/javascript\">\r\nvar Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();\r\n(function(){\r\nvar s1=document.createElement(\"script\"),s0=document.getElementsByTagName(\"script\")[0];\r\ns1.async=true;\r\ns1.src=\'https://embed.tawk.to/67269d4e4304e3196adc67fd/1ibndcvns\';\r\ns1.charset=\'UTF-8\';\r\ns1.setAttribute(\'crossorigin\',\'*\');\r\ns0.parentNode.insertBefore(s1,s0);\r\n})();\r\n</script>\r\n<!--End of Tawk.to Script-->', 0, 1, 'website-settings/0eRXCs98LX7obDzHmGpN0cXOnPvmS0KwqrmLv6LB.gif', 'ltr', '#f43f5e', '#f43f5e', '#e11d48', '#fff1f2', '#1f1f23', '#06b6d4', 80, 'fluid', 0, 20, '$', '2025-08-04 13:03:25', '2026-02-23 09:02:53', '<!-- Meta Pixel Code -->\r\n<script>\r\n  !function(f,b,e,v,n,t,s)\r\n  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?\r\n  n.callMethod.apply(n,arguments):n.queue.push(arguments)};\r\n  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version=\'2.0\';\r\n  n.queue=[];t=b.createElement(e);t.async=!0;\r\n  t.src=v;s=b.getElementsByTagName(e)[0];\r\n  s.parentNode.insertBefore(t,s)}(window, document,\'script\',\r\n  \'https://connect.facebook.net/en_US/fbevents.js\');\r\n  \r\n  fbq(\'init\', \'YOUR_PIXEL_ID\'); // এখানে তোমার Pixel ID বসাও\r\n  fbq(\'track\', \'PageView\'); // এটা পেইজ ভিউ ট্র্যাক করে\r\n</script>\r\n<noscript>\r\n  <img height=\"1\" width=\"1\" style=\"display:none\"\r\n  src=\"https://www.facebook.com/tr?id=YOUR_PIXEL_ID&ev=PageView&noscript=1\"/>\r\n</noscript>\r\n<!-- End Meta Pixel Code -->', '<!-- TikTok Pixel Code Start -->\r\n<script>\r\n!function (w, d, t) {\r\n  w.TiktokAnalyticsObject = t;\r\n  var ttq = w[t] = w[t] || [];\r\n  ttq.methods = [\"page\", \"track\", \"identify\", \"instances\", \"debug\", \"on\", \"off\", \"once\", \"ready\", \"alias\", \"group\", \"enableCookie\"];\r\n  ttq.setAndDefer = function (t, e) {\r\n    t[e] = function () {\r\n      t.push([e].concat(Array.prototype.slice.call(arguments, 0)))\r\n    }\r\n  };\r\n  for (var i = 0; i < ttq.methods.length; i++) {\r\n    ttq.setAndDefer(ttq, ttq.methods[i])\r\n  }\r\n  ttq.instance = function (t) {\r\n    var e = ttq._i[t] || [];\r\n    for (var n = 0; n < ttq.methods.length; n++) {\r\n      ttq.setAndDefer(e, ttq.methods[n])\r\n    }\r\n    return e\r\n  };\r\n  ttq.load = function (e, n) {\r\n    var i = \"https://analytics.tiktok.com/i18n/pixel/events.js\";\r\n    ttq._i = ttq._i || {};\r\n    ttq._i[e] = [];\r\n    ttq._i[e]._u = i;\r\n    ttq._t = ttq._t || {};\r\n    ttq._t[e] = +new Date;\r\n    ttq._o = ttq._o || {};\r\n    ttq._o[e] = n || {};\r\n    var o = document.createElement(\"script\");\r\n    o.type = \"text/javascript\";\r\n    o.async = !0;\r\n    o.src = i + \"?sdkid=\" + e + \"&lib=\" + t;\r\n    var a = document.getElementsByTagName(\"script\")[0];\r\n    a.parentNode.insertBefore(o, a)\r\n  };\r\n\r\n  ttq.load(\'YOUR_PIXEL_ID\'); // এখানে তোমার TikTok Pixel ID বসাও\r\n  ttq.page(); // এটি default page view event\r\n}(window, document, \'ttq\');\r\n</script>\r\n<!-- TikTok Pixel Code End -->');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_me`
--
ALTER TABLE `about_me`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcement_popups`
--
ALTER TABLE `announcement_popups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`),
  ADD KEY `blogs_category_id_foreign` (`category_id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_categories_slug_unique` (`slug`);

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
-- Indexes for table `case_studies`
--
ALTER TABLE `case_studies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_blog_id_foreign` (`blog_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_settings`
--
ALTER TABLE `contact_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctors_department_id_foreign` (`department_id`);

--
-- Indexes for table `doctors_settings`
--
ALTER TABLE `doctors_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_departments`
--
ALTER TABLE `doctor_departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `hero_sliders`
--
ALTER TABLE `hero_sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_sections`
--
ALTER TABLE `homepage_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_parent_id_foreign` (`parent_id`);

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
-- Indexes for table `portfolio_categories`
--
ALTER TABLE `portfolio_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `portfolio_categories_slug_unique` (`slug`);

--
-- Indexes for table `portfolio_items`
--
ALTER TABLE `portfolio_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `portfolio_items_category_id_foreign` (`category_id`);

--
-- Indexes for table `portfolio_settings`
--
ALTER TABLE `portfolio_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pricings`
--
ALTER TABLE `pricings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_product_category_id_foreign` (`product_category_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_categories_slug_unique` (`slug`);

--
-- Indexes for table `quotes`
--
ALTER TABLE `quotes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_policies`
--
ALTER TABLE `site_policies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_policies_type_unique` (`type`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_settings`
--
ALTER TABLE `website_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_me`
--
ALTER TABLE `about_me`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcement_popups`
--
ALTER TABLE `announcement_popups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `case_studies`
--
ALTER TABLE `case_studies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_settings`
--
ALTER TABLE `contact_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctors_settings`
--
ALTER TABLE `doctors_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctor_departments`
--
ALTER TABLE `doctor_departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hero_sliders`
--
ALTER TABLE `hero_sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `homepage_sections`
--
ALTER TABLE `homepage_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `portfolio_categories`
--
ALTER TABLE `portfolio_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `portfolio_items`
--
ALTER TABLE `portfolio_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `portfolio_settings`
--
ALTER TABLE `portfolio_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pricings`
--
ALTER TABLE `pricings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `quotes`
--
ALTER TABLE `quotes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `site_policies`
--
ALTER TABLE `site_policies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `website_settings`
--
ALTER TABLE `website_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `doctor_departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portfolio_items`
--
ALTER TABLE `portfolio_items`
  ADD CONSTRAINT `portfolio_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `portfolio_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_product_category_id_foreign` FOREIGN KEY (`product_category_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
