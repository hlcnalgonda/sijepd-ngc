-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 10:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ngc`
--

-- --------------------------------------------------------

--
-- Table structure for table `editorial_team`
--

CREATE TABLE `editorial_team` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `designation` varchar(200) NOT NULL,
  `workplace` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `role_group` enum('editor_in_chief','managing_editor','editorial_board','advisory_board') NOT NULL DEFAULT 'editorial_board',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `editorial_team`
--

INSERT INTO `editorial_team` (`id`, `full_name`, `designation`, `workplace`, `photo_path`, `role_group`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'Senior Prof. B. Sudhakar Reddy', 'Department of Economics', 'Osmania University, Hyderabad, Telangana - 500007', 'uploads/editorial/ed_20261219_030654_2b7f65b0.png', 'editor_in_chief', 1, 1, '2026-12-19 02:06:54'),
(2, 'Prof. P. Arunachalam', 'Emeritus Professor, Department of Applied Economics', 'University of Science and Technology, and Fellow, Indian Institute of Advanced Study (IIAS), RashtrapatiNivas, Shimla', 'uploads/editorial/ed_20261219_030807_f3a923c0.png', 'editorial_board', 2, 1, '2026-12-19 02:08:07'),
(3, 'Prof. Vijay Kumar Varadi', 'Professor of Economics / Finance and Business Analysis,', 'Golden Gate University, San Francisco, United States', 'uploads/editorial/ed_20261219_030855_2b1ff02c.png', 'editorial_board', 3, 1, '2026-12-19 02:08:55'),
(4, 'Dr. D. Muniswamy', 'Associate Professor of Economics', 'Nagarjuna Government College (Autonomous), Nalgonda, Telangana - 508001, India.', 'uploads/editorial/ed_20261219_030934_c775a501.png', 'managing_editor', 4, 1, '2026-12-19 02:09:34'),
(6, 'Prof. R.H. Pavithra', 'Professor, Department of Studies in Economics and Co-operation', 'University of Mysore, Manasagangotri, Mysuru - 570006', NULL, 'editorial_board', 5, 1, '2026-12-19 02:53:25'),
(7, 'Prof. M Aruna', 'Professor, Department of Economics', 'ICFAI Foundation for a Higher Education, Hyderabad', NULL, 'editorial_board', 6, 1, '2026-12-19 02:54:54'),
(8, 'Prof. G. Ravi', 'Professor of Economics and former Head (Retd.,) Department of Economics, Advisor- UGC SAP DRS II Faculty of Arts', 'Annamalai University Annamalai Nagar-608002', NULL, 'advisory_board', 7, 1, '2026-12-19 03:05:31'),
(9, 'Dr S Jeyarani', 'Associate Professor&Head (UG) Department of Economics,', ', The American College, Madurai, Tamil Nadu', NULL, 'editorial_board', 8, 1, '2026-12-19 03:06:08'),
(10, 'Prof. (Dr) Steven Raj Padakandla', 'Associate Professor & Chairperson PGP', 'Institute of Management Technology (IMT), Hyderabad', NULL, 'editorial_board', 9, 1, '2026-12-19 03:06:39'),
(11, 'Dr.Y.Kesava Reddy', 'Associate Professor, Department of Economics', 'Central University of Andhra Pradesh, Ananthapuramu, Andhra Pradesh', NULL, 'editorial_board', 10, 1, '2026-12-19 03:07:03'),
(12, 'Dr.B.N.Rao', 'Assistant Professor, School of Economics', 'University of Hyderabad, Telangana.', NULL, 'editorial_board', 11, 1, '2026-12-19 03:07:28'),
(13, 'Dr. ChandayyaMakeni', 'Assistant Professor, Department of Economics', 'Nagarland University', NULL, 'editorial_board', 12, 1, '2026-12-19 03:08:09');

-- --------------------------------------------------------

--
-- Table structure for table `navbar_items`
--

CREATE TABLE `navbar_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '#',
  `target` enum('_self','_blank') NOT NULL DEFAULT '_self',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_utility` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `navbar_items`
--

INSERT INTO `navbar_items` (`id`, `parent_id`, `title`, `url`, `target`, `sort_order`, `is_active`, `is_utility`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Home', '/', '_self', 1, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(2, NULL, 'About', '#', '_self', 2, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(3, NULL, 'For Authors', '#', '_self', 4, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:31:41'),
(4, NULL, 'Archive', '#', '_self', 5, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:31:33'),
(5, NULL, 'Policies', '#', '_self', 3, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:31:20'),
(6, NULL, 'Download', '#', '_self', 6, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(8, NULL, 'Contact Us', '/contact-us', '_self', 8, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(10, 2, 'About SIJEPD', '/about-sijepd', '_self', 1, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:29:48'),
(11, 2, 'Editorial Board', '/editorial-board', '_self', 2, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(12, 2, 'Advisory Board', '/advisory-board', '_self', 3, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(13, 2, 'Abstracting & Indexing', '/abstracting-indexing', '_self', 4, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(14, 2, 'Call for Papers', '/call-for-papers', '_self', 5, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(15, 2, 'Subject Areas', '/subject-areas', '_self', 6, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(16, 3, 'Reviewers Guidelines', '/reviewers-guidelines', '_self', 1, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(17, 3, 'Paper Preparation Guidelines', '/paper-preparation-guidelines', '_self', 2, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(18, 3, 'Submission Process', '/submission-process', '_self', 3, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(19, 3, 'Article Processing Charges', '/article-processing-charges', '_self', 4, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(20, 3, 'Review Process', '/review-process', '_self', 5, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(21, 3, 'Manuscript Withdrawal', '/manuscript-withdrawal', '_self', 6, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(22, 3, 'Invitation for Reviewer', '/invitation-for-reviewer', '_self', 7, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(23, 4, 'Current Issue', '/current-issue', '_self', 1, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(24, 4, 'Past Issues', '/past-issues', '_self', 2, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(25, 5, 'Open Access Policy', '/open-access-policy', '_self', 1, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(26, 5, 'Review Policy', '/review-policy', '_self', 2, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(27, 5, 'Publication Ethics', '/publication-ethics', '_self', 3, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(28, 5, 'Article Correction Policy', '/article-correction-policy', '_self', 4, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(29, 5, 'Plagiarism Policy', '/plagiarism-policy', '_self', 5, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(30, 5, 'Copyright Policy', '/copyright-policy', '_self', 6, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(31, 5, 'License', '/license', '_self', 7, 1, 0, '2026-12-18 11:20:56', '2026-12-18 11:20:56'),
(32, 6, 'Paper Template', '/downloads/paper-template', '_self', 1, 1, 0, '2026-12-18 11:20:57', '2026-12-18 11:20:57'),
(33, 6, 'Copyright Form', '/downloads/copyright-form', '_self', 2, 1, 0, '2026-12-18 11:20:57', '2026-12-18 11:20:57'),
(34, 6, 'Cover Page', '/downloads/cover-page', '_self', 3, 1, 0, '2026-12-18 11:20:57', '2026-12-18 11:20:57'),
(35, 6, 'AIU Prospectus', '/downloads/aiu-prospectus', '_self', 4, 1, 0, '2026-12-18 11:20:57', '2026-12-18 11:20:57'),
(38, NULL, 'Login', '#', '_self', 9, 1, 0, '2026-12-18 11:33:53', '2026-12-18 15:00:31'),
(39, NULL, 'FAQ', '#', '_self', 7, 1, 0, '2026-12-18 12:04:13', '2026-12-18 12:04:13');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_group` varchar(50) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `field_type` enum('text','textarea','image','color','url','number') DEFAULT 'text',
  `texturl` varchar(250) NOT NULL,
  `label` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` int(5) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `field_type`, `texturl`, `label`, `sort_order`, `is_active`) VALUES
(1, 'topbar', 'topbar_phone', '+91 9703002456', 'text', '', 'Topbar Phone', 1, 1),
(2, 'topbar', 'topbar_email', 'info@sijepd.com', 'text', '', 'Topbar Email', 1, 1),
(3, 'navbar', 'site_brand_name', 'SIJEPD', 'text', '', 'Navbar Brand Name', 1, 1),
(4, 'footer', 'footer_copyright', 'SIJEPD © 2026. All rights reserved.', 'text', '', 'Footer Copyright', 1, 1),
(7, 'topbar', 'topbar_facebook', 'trk@facebook.com', 'text', '', 'Facebook', 1, 1),
(8, 'topbar', 'topbar_instagram', 'trk@instagram.com', 'text', '', 'Instagram', 1, 1),
(9, 'topbar', 'topbar_twitter', 'trk@twitter.com', 'text', '', 'Twitter', 1, 1),
(10, 'topbar', 'topbar_linkedin', 'trk@linkedin.com', 'text', '', 'LinkedIn', 1, 1),
(11, 'header', 'header_tagline', 'A peer-reviewed scholarly journal for research and policy dialogue', 'text', '', 'Tagline', 1, 1),
(12, 'header', 'header_title', 'SIJEPD', 'text', '', 'Title', 1, 1),
(13, 'topbar', 'topbar_youtube', 'www.youtube.com', 'url', '', 'Topbar Youtube', 1, 1),
(14, 'news', 'news_line1', '1 Call for papers – Special issue on regional economic resilience ', 'text', '', 'News', 1, 1),
(16, 'news', 'news_line2', '2  Manuscript submission window is now open', 'url', 'https://srisoultech.com', 'News', 2, 1),
(17, 'news', 'news_line3', '3 Register for the upcoming policy dialogue', 'text', '', 'News', 3, 1),
(18, 'news', 'news_line4', '4 Register for the upcoming policy dialogue', 'text', '', 'News', 4, 1),
(19, 'news', 'news_line5', '5 Register for the upcoming policy dialogue', 'text', '', 'News', 5, 0),
(20, 'indexing', 'indexing_about', 'The South India Journal of Economic Policy and Development publishes original research that advances understanding of economic policy, institutions and development challenges.\r\n\r\nWe welcome interdisciplinary contributions from established scholars, emerging researchers and policy practitioners. Articles undergo a rigorous double-blind peer-review process.', 'textarea', '', 'About', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `editorial_team`
--
ALTER TABLE `editorial_team`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_editorial_active_sort` (`is_active`,`sort_order`,`id`);

--
-- Indexes for table `navbar_items`
--
ALTER TABLE `navbar_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_navbar_parent_sort` (`parent_id`,`sort_order`),
  ADD KEY `idx_navbar_active` (`is_active`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `editorial_team`
--
ALTER TABLE `editorial_team`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `navbar_items`
--
ALTER TABLE `navbar_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `navbar_items`
--
ALTER TABLE `navbar_items`
  ADD CONSTRAINT `fk_navbar_parent` FOREIGN KEY (`parent_id`) REFERENCES `navbar_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
