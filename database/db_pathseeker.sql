-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 12:39 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pathseeker`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `ad_id` int(11) NOT NULL,
  `ad_name` varchar(100) NOT NULL,
  `ad_email` varchar(150) NOT NULL,
  `ad_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`ad_id`, `ad_name`, `ad_email`, `ad_password`) VALUES
(1, 'Super Admin', 'admin@pathseeker.com', 'admin123'),
(2, 'Second Admin', 'admin2@pathseeker.com', 'admin456');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_answers`
--

CREATE TABLE `tbl_answers` (
  `an_id` int(11) NOT NULL,
  `an_qe_id` int(11) NOT NULL,
  `an_text` varchar(255) NOT NULL,
  `an_career_tags` text DEFAULT NULL,
  `an_ad_id` int(11) NOT NULL COMMENT 'Admin who added the answer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_answers`
--

INSERT INTO `tbl_answers` (`an_id`, `an_qe_id`, `an_text`, `an_career_tags`, `an_ad_id`) VALUES
(1, 1, 'Analyze it step by step', 'Data Analyst, Financial Analyst', 1),
(2, 1, 'Find a creative solution', 'Graphic Designer, Web Developer', 1),
(3, 2, 'Building websites or apps', 'Web Developer', 1),
(4, 2, 'Promoting products online', 'Digital Marketer', 1),
(5, 3, 'Independently', 'Freelancer, Data Analyst', 1),
(6, 3, 'In a team', 'Project Manager, Nurse', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bookmarks`
--

CREATE TABLE `tbl_bookmarks` (
  `bo_id` int(11) NOT NULL,
  `bo_us_id` int(11) NOT NULL,
  `bo_item_id` int(11) NOT NULL,
  `bo_item_type` enum('career','multimedia','resource') NOT NULL,
  `bo_notes` text DEFAULT NULL,
  `bo_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_careers`
--

CREATE TABLE `tbl_careers` (
  `ca_id` int(11) NOT NULL,
  `ca_title` varchar(255) NOT NULL,
  `ca_description` text NOT NULL,
  `ca_domain` varchar(100) DEFAULT NULL,
  `ca_avg_salary` decimal(10,2) DEFAULT NULL,
  `ca_job_demand` enum('High','Medium','Low') DEFAULT NULL,
  `ca_tags` text DEFAULT NULL,
  `ca_image_path` varchar(255) NOT NULL,
  `ca_ad_id` int(11) NOT NULL COMMENT 'Admin who created this entry'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_careers`
--

INSERT INTO `tbl_careers` (`ca_id`, `ca_title`, `ca_description`, `ca_domain`, `ca_avg_salary`, `ca_job_demand`, `ca_tags`, `ca_image_path`, `ca_ad_id`) VALUES
(1, 'Web Developer', 'Designs, develops, and maintains websites and web applications. Proficient in languages like HTML, CSS, JavaScript, and backend technologies like PHP or Node.js.', 'Information Technology', '75000.00', 'High', 'Technology,Creative,High-Demand', 'uploads/careers/1757759934_Web Developer.png', 1),
(2, 'Digital Marketer', 'Manages online marketing strategies including SEO, SEM, social media, and email marketing to increase brand awareness and lead generation.', 'Marketing & Sales', '60000.00', 'High', 'Marketing,Creative,Business', 'uploads/careers/1757759879_digital-marketer.png', 1),
(3, 'Financial Analyst', 'Analyzes financial data to help companies make business decisions. Prepares reports, models financial trends, and provides recommendations for investments.', 'Finance & Business', '85000.00', 'Medium', 'Finance,Business,Analysis', 'uploads/careers/1757759904_FinancialAnalyst.png', 1),
(4, 'Graphic Designer', 'Creates visual concepts, using computer software or by hand, to communicate ideas that inspire, inform, and captivate consumers.', 'Arts & Design', '55000.00', 'Medium', 'Creative,Art,Technology', 'uploads/careers/1757759908_GD.png', 1),
(5, 'Registered Nurse', 'Provides and coordinates patient care, educates patients and the public about various health conditions, and provides advice and emotional support to patients and their families.', 'Healthcare', '77000.00', 'High', 'Healthcare,High-Demand,Science', 'uploads/careers/1757759923_Registered Nurse.png', 1),
(6, 'Data Analyst', 'Interprets data and turns it into information which can offer ways to improve a business, thus affecting business decisions. Gathers information from various sources and interprets patterns and trends.', 'Information Technology', '70000.00', 'High', 'Technology,Data,Analysis,Business', 'uploads/careers/1757759899_1.png', 1),
(7, 'Project Manager', 'Responsible for planning, overseeing and leading projects from ideation through to completion. This includes managing budgets, resources, and deadlines.', 'Business & Management', '95000.00', 'High', 'Business,Management,High-Demand', 'uploads/careers/1757759914_Project Manager.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_education`
--

CREATE TABLE `tbl_education` (
  `ed_id` int(11) NOT NULL,
  `ed_us_id` int(11) NOT NULL,
  `ed_degree` varchar(100) NOT NULL,
  `ed_institute` varchar(150) NOT NULL,
  `ed_start_year` year(4) DEFAULT NULL,
  `ed_end_year` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_experience`
--

CREATE TABLE `tbl_experience` (
  `ex_id` int(11) NOT NULL,
  `ex_us_id` int(11) NOT NULL,
  `ex_title` varchar(100) NOT NULL,
  `ex_company` varchar(150) DEFAULT NULL,
  `ex_start_date` date DEFAULT NULL,
  `ex_end_date` date DEFAULT NULL,
  `ex_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `fe_id` int(11) NOT NULL,
  `fe_us_id` int(11) DEFAULT NULL,
  `fe_type` enum('bug','suggestion','query') NOT NULL,
  `fe_message` text NOT NULL,
  `fe_status` enum('new','in-progress','resolved') DEFAULT 'new',
  `fe_submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `fe_ad_id` int(11) DEFAULT NULL COMMENT 'Admin who handled the feedback'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`fe_id`, `fe_us_id`, `fe_type`, `fe_message`, `fe_status`, `fe_submitted_at`, `fe_ad_id`) VALUES
(1, 1, 'suggestion', 'It would be great to have a section for interview preparation tips!', 'new', '2025-09-13 10:25:45', NULL),
(2, NULL, 'bug', 'The login button is hard to see on mobile devices.', 'new', '2025-09-13 10:25:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_interests`
--

CREATE TABLE `tbl_interests` (
  `in_id` int(11) NOT NULL,
  `in_us_id` int(11) NOT NULL,
  `in_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_interests`
--

INSERT INTO `tbl_interests` (`in_id`, `in_us_id`, `in_name`) VALUES
(1, 1, 'Web Development'),
(2, 1, 'Marketing');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_multimedia`
--

CREATE TABLE `tbl_multimedia` (
  `mu_id` int(11) NOT NULL,
  `mu_title` varchar(255) NOT NULL,
  `mu_type` enum('video','podcast','animation') NOT NULL,
  `mu_url` varchar(255) NOT NULL,
  `mu_tags` text DEFAULT NULL,
  `mu_ad_id` int(11) NOT NULL COMMENT 'Admin who uploaded this'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_multimedia`
--

INSERT INTO `tbl_multimedia` (`mu_id`, `mu_title`, `mu_type`, `mu_url`, `mu_tags`, `mu_ad_id`) VALUES
(1, 'A Day in the Life of a Software Engineer', 'video', 'https://www.youtube.com/watch?v=e_h_3n18_pE', 'Technology, Engineering', 1),
(2, 'What is Digital Marketing?', 'video', 'https://www.youtube.com/watch?v=n-8CTv0_ysA', 'Marketing, Business', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_multimedia_ratings`
--

CREATE TABLE `tbl_multimedia_ratings` (
  `mr_id` int(11) NOT NULL,
  `mr_mu_id` int(11) NOT NULL,
  `mr_us_id` int(11) NOT NULL,
  `mr_rating` tinyint(4) NOT NULL COMMENT 'e.g., 1 to 5 for a 5-star system',
  `mr_rated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_multimedia_ratings`
--

INSERT INTO `tbl_multimedia_ratings` (`mr_id`, `mr_mu_id`, `mr_us_id`, `mr_rating`, `mr_rated_at`) VALUES
(1, 1, 1, 5, '2025-09-13 10:25:45'),
(2, 2, 1, 4, '2025-09-13 10:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notifications`
--

CREATE TABLE `tbl_notifications` (
  `nt_id` int(11) NOT NULL,
  `nt_us_id` int(11) NOT NULL,
  `nt_message` varchar(255) NOT NULL,
  `nt_link` varchar(255) DEFAULT NULL COMMENT 'Optional link for redirection on click',
  `nt_status` enum('unread','read') DEFAULT 'unread',
  `nt_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_notifications`
--

INSERT INTO `tbl_notifications` (`nt_id`, `nt_us_id`, `nt_message`, `nt_link`, `nt_status`, `nt_created_at`) VALUES
(1, 1, 'Your career quiz results are ready!', 'quiz_results.php', 'unread', '2025-09-13 10:25:45'),
(2, 1, 'New resource available: Resume Guide', 'resources.php', 'unread', '2025-09-13 10:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_projects`
--

CREATE TABLE `tbl_projects` (
  `pj_id` int(11) NOT NULL,
  `pj_us_id` int(11) NOT NULL,
  `pj_title` varchar(150) NOT NULL,
  `pj_description` text DEFAULT NULL,
  `pj_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_questions`
--

CREATE TABLE `tbl_questions` (
  `qe_id` int(11) NOT NULL,
  `qe_qu_id` int(11) NOT NULL,
  `qe_text` text NOT NULL,
  `qe_ad_id` int(11) NOT NULL COMMENT 'Admin who added the question'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_questions`
--

INSERT INTO `tbl_questions` (`qe_id`, `qe_qu_id`, `qe_text`, `qe_ad_id`) VALUES
(1, 1, 'When faced with a problem, you prefer to:', 1),
(2, 1, 'Which of these activities sounds most appealing?', 1),
(3, 1, 'You are most comfortable working:', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_quizzes`
--

CREATE TABLE `tbl_quizzes` (
  `qu_id` int(11) NOT NULL,
  `qu_title` varchar(255) NOT NULL,
  `qu_description` text DEFAULT NULL,
  `qu_ad_id` int(11) NOT NULL COMMENT 'Admin who created the quiz'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_quizzes`
--

INSERT INTO `tbl_quizzes` (`qu_id`, `qu_title`, `qu_description`, `qu_ad_id`) VALUES
(1, 'PathSeeker Interest Quiz', 'Answer a few questions to discover career paths that align with your interests and personality.', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_quiz_attempts`
--

CREATE TABLE `tbl_quiz_attempts` (
  `qa_id` int(11) NOT NULL,
  `qa_us_id` int(11) NOT NULL,
  `qa_qu_id` int(11) NOT NULL,
  `qa_completed_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_resources`
--

CREATE TABLE `tbl_resources` (
  `re_id` int(11) NOT NULL,
  `re_title` varchar(255) NOT NULL,
  `re_type` enum('pdf','checklist','infographic') NOT NULL,
  `re_file_path` varchar(255) NOT NULL,
  `re_tags` text DEFAULT NULL,
  `re_download_count` int(11) DEFAULT 0,
  `re_ad_id` int(11) NOT NULL COMMENT 'Admin who uploaded this'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_resources`
--

INSERT INTO `tbl_resources` (`re_id`, `re_title`, `re_type`, `re_file_path`, `re_tags`, `re_download_count`, `re_ad_id`) VALUES
(1, 'Ultimate Resume Building Guide', 'pdf', '../uploads/resources/sample-resume-guide.pdf', 'resume, guide, beginner', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_skills`
--

CREATE TABLE `tbl_skills` (
  `sk_id` int(11) NOT NULL,
  `sk_us_id` int(11) NOT NULL,
  `sk_name` varchar(100) NOT NULL,
  `sk_level` enum('Beginner','Intermediate','Advanced') DEFAULT 'Beginner'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_success_stories`
--

CREATE TABLE `tbl_success_stories` (
  `ss_id` int(11) NOT NULL,
  `ss_us_id` int(11) NOT NULL,
  `ss_title` varchar(255) NOT NULL,
  `ss_content` text NOT NULL,
  `ss_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `ss_ad_id` int(11) DEFAULT NULL COMMENT 'Admin who reviewed this story'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_success_stories`
--

INSERT INTO `tbl_success_stories` (`ss_id`, `ss_us_id`, `ss_title`, `ss_content`, `ss_status`, `ss_ad_id`) VALUES
(1, 1, 'How PathSeeker Helped Me Land My Dream Job!', 'After graduating, I was unsure which career path to take. The interest quiz on PathSeeker pointed me towards digital marketing. I used the resources here to build my skills and eventually landed a fantastic job as a Digital Marketing Specialist. I couldn\'t have done it without the guidance from this platform!', 'approved', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `us_id` int(11) NOT NULL,
  `us_name` varchar(100) NOT NULL,
  `us_email` varchar(150) NOT NULL,
  `us_password` varchar(255) NOT NULL,
  `us_role` enum('student','graduate','professional') NOT NULL,
  `us_phone` varchar(20) DEFAULT NULL,
  `us_interests` text DEFAULT NULL COMMENT 'Comma-separated list of user interests',
  `us_resume_path` varchar(255) DEFAULT NULL,
  `us_email_verified` tinyint(1) DEFAULT 0,
  `us_otp` varchar(10) DEFAULT NULL COMMENT 'For password reset verification',
  `us_otp_expiry` datetime DEFAULT NULL COMMENT 'Expiry time for the OTP',
  `us_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`us_id`, `us_name`, `us_email`, `us_password`, `us_role`, `us_phone`, `us_interests`, `us_resume_path`, `us_email_verified`, `us_otp`, `us_otp_expiry`, `us_created_at`) VALUES
(1, 'John Doe', 'johndoe@example.com', 'user123', 'student', '1234567890', 'technology, design, business', NULL, 0, NULL, NULL, '2025-09-13 10:25:44'),
(2, 'Jane Smith', 'janesmith@example.com', 'user456', 'graduate', '9876543210', 'finance, marketing', NULL, 0, NULL, NULL, '2025-09-13 10:25:44');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_activity`
--

CREATE TABLE `tbl_user_activity` (
  `ac_id` int(11) NOT NULL,
  `ac_us_id` int(11) NOT NULL,
  `ac_action_type` enum('view','search','bookmark') NOT NULL,
  `ac_item_id` int(11) NOT NULL,
  `ac_item_type` enum('career','multimedia','resource') NOT NULL,
  `ac_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_user_activity`
--

INSERT INTO `tbl_user_activity` (`ac_id`, `ac_us_id`, `ac_action_type`, `ac_item_id`, `ac_item_type`, `ac_timestamp`) VALUES
(1, 1, 'view', 1, 'career', '2025-09-13 10:25:45'),
(2, 1, 'bookmark', 1, 'multimedia', '2025-09-13 10:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_answers`
--

CREATE TABLE `tbl_user_answers` (
  `ua_id` int(11) NOT NULL,
  `ua_qa_id` int(11) NOT NULL,
  `ua_an_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_history`
--

CREATE TABLE `tbl_user_history` (
  `uh_id` int(11) NOT NULL,
  `uh_us_id` int(11) NOT NULL,
  `uh_item_type` varchar(50) NOT NULL,
  `uh_item_id` int(11) NOT NULL,
  `uh_interaction_type` varchar(50) NOT NULL DEFAULT 'view',
  `uh_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_user_history`
--

INSERT INTO `tbl_user_history` (`uh_id`, `uh_us_id`, `uh_item_type`, `uh_item_id`, `uh_interaction_type`, `uh_timestamp`) VALUES
(1, 1, 'career', 1, 'view', '2025-09-13 10:25:45'),
(2, 1, 'multimedia', 2, 'view', '2025-09-13 10:25:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`ad_id`),
  ADD UNIQUE KEY `ad_email` (`ad_email`);

--
-- Indexes for table `tbl_answers`
--
ALTER TABLE `tbl_answers`
  ADD PRIMARY KEY (`an_id`),
  ADD KEY `an_qe_id` (`an_qe_id`),
  ADD KEY `an_ad_id` (`an_ad_id`);

--
-- Indexes for table `tbl_bookmarks`
--
ALTER TABLE `tbl_bookmarks`
  ADD PRIMARY KEY (`bo_id`),
  ADD UNIQUE KEY `unique_bookmark` (`bo_us_id`,`bo_item_id`,`bo_item_type`);

--
-- Indexes for table `tbl_careers`
--
ALTER TABLE `tbl_careers`
  ADD PRIMARY KEY (`ca_id`),
  ADD KEY `ca_ad_id` (`ca_ad_id`);

--
-- Indexes for table `tbl_education`
--
ALTER TABLE `tbl_education`
  ADD PRIMARY KEY (`ed_id`),
  ADD KEY `ed_us_id` (`ed_us_id`);

--
-- Indexes for table `tbl_experience`
--
ALTER TABLE `tbl_experience`
  ADD PRIMARY KEY (`ex_id`),
  ADD KEY `ex_us_id` (`ex_us_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`fe_id`),
  ADD KEY `fe_us_id` (`fe_us_id`),
  ADD KEY `fe_ad_id` (`fe_ad_id`);

--
-- Indexes for table `tbl_interests`
--
ALTER TABLE `tbl_interests`
  ADD PRIMARY KEY (`in_id`),
  ADD KEY `in_us_id` (`in_us_id`);

--
-- Indexes for table `tbl_multimedia`
--
ALTER TABLE `tbl_multimedia`
  ADD PRIMARY KEY (`mu_id`),
  ADD KEY `mu_ad_id` (`mu_ad_id`);

--
-- Indexes for table `tbl_multimedia_ratings`
--
ALTER TABLE `tbl_multimedia_ratings`
  ADD PRIMARY KEY (`mr_id`),
  ADD UNIQUE KEY `unique_rating` (`mr_mu_id`,`mr_us_id`),
  ADD KEY `mr_us_id` (`mr_us_id`);

--
-- Indexes for table `tbl_notifications`
--
ALTER TABLE `tbl_notifications`
  ADD PRIMARY KEY (`nt_id`),
  ADD KEY `nt_us_id` (`nt_us_id`);

--
-- Indexes for table `tbl_projects`
--
ALTER TABLE `tbl_projects`
  ADD PRIMARY KEY (`pj_id`),
  ADD KEY `pj_us_id` (`pj_us_id`);

--
-- Indexes for table `tbl_questions`
--
ALTER TABLE `tbl_questions`
  ADD PRIMARY KEY (`qe_id`),
  ADD KEY `qe_qu_id` (`qe_qu_id`),
  ADD KEY `qe_ad_id` (`qe_ad_id`);

--
-- Indexes for table `tbl_quizzes`
--
ALTER TABLE `tbl_quizzes`
  ADD PRIMARY KEY (`qu_id`),
  ADD KEY `qu_ad_id` (`qu_ad_id`);

--
-- Indexes for table `tbl_quiz_attempts`
--
ALTER TABLE `tbl_quiz_attempts`
  ADD PRIMARY KEY (`qa_id`),
  ADD KEY `qa_us_id` (`qa_us_id`),
  ADD KEY `qa_qu_id` (`qa_qu_id`);

--
-- Indexes for table `tbl_resources`
--
ALTER TABLE `tbl_resources`
  ADD PRIMARY KEY (`re_id`),
  ADD KEY `re_ad_id` (`re_ad_id`);

--
-- Indexes for table `tbl_skills`
--
ALTER TABLE `tbl_skills`
  ADD PRIMARY KEY (`sk_id`),
  ADD KEY `sk_us_id` (`sk_us_id`);

--
-- Indexes for table `tbl_success_stories`
--
ALTER TABLE `tbl_success_stories`
  ADD PRIMARY KEY (`ss_id`),
  ADD KEY `ss_us_id` (`ss_us_id`),
  ADD KEY `ss_ad_id` (`ss_ad_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`us_id`),
  ADD UNIQUE KEY `us_email` (`us_email`);

--
-- Indexes for table `tbl_user_activity`
--
ALTER TABLE `tbl_user_activity`
  ADD PRIMARY KEY (`ac_id`),
  ADD KEY `ac_us_id` (`ac_us_id`);

--
-- Indexes for table `tbl_user_answers`
--
ALTER TABLE `tbl_user_answers`
  ADD PRIMARY KEY (`ua_id`),
  ADD KEY `ua_qa_id` (`ua_qa_id`),
  ADD KEY `ua_an_id` (`ua_an_id`);

--
-- Indexes for table `tbl_user_history`
--
ALTER TABLE `tbl_user_history`
  ADD PRIMARY KEY (`uh_id`),
  ADD KEY `uh_us_id` (`uh_us_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `ad_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_answers`
--
ALTER TABLE `tbl_answers`
  MODIFY `an_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_bookmarks`
--
ALTER TABLE `tbl_bookmarks`
  MODIFY `bo_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_careers`
--
ALTER TABLE `tbl_careers`
  MODIFY `ca_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_education`
--
ALTER TABLE `tbl_education`
  MODIFY `ed_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_experience`
--
ALTER TABLE `tbl_experience`
  MODIFY `ex_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `fe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_interests`
--
ALTER TABLE `tbl_interests`
  MODIFY `in_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_multimedia`
--
ALTER TABLE `tbl_multimedia`
  MODIFY `mu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_multimedia_ratings`
--
ALTER TABLE `tbl_multimedia_ratings`
  MODIFY `mr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_notifications`
--
ALTER TABLE `tbl_notifications`
  MODIFY `nt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_projects`
--
ALTER TABLE `tbl_projects`
  MODIFY `pj_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_questions`
--
ALTER TABLE `tbl_questions`
  MODIFY `qe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_quizzes`
--
ALTER TABLE `tbl_quizzes`
  MODIFY `qu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_quiz_attempts`
--
ALTER TABLE `tbl_quiz_attempts`
  MODIFY `qa_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_resources`
--
ALTER TABLE `tbl_resources`
  MODIFY `re_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_skills`
--
ALTER TABLE `tbl_skills`
  MODIFY `sk_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_success_stories`
--
ALTER TABLE `tbl_success_stories`
  MODIFY `ss_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `us_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_user_activity`
--
ALTER TABLE `tbl_user_activity`
  MODIFY `ac_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_user_answers`
--
ALTER TABLE `tbl_user_answers`
  MODIFY `ua_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_history`
--
ALTER TABLE `tbl_user_history`
  MODIFY `uh_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_answers`
--
ALTER TABLE `tbl_answers`
  ADD CONSTRAINT `tbl_answers_ibfk_1` FOREIGN KEY (`an_qe_id`) REFERENCES `tbl_questions` (`qe_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_answers_ibfk_2` FOREIGN KEY (`an_ad_id`) REFERENCES `tbl_admin` (`ad_id`);

--
-- Constraints for table `tbl_bookmarks`
--
ALTER TABLE `tbl_bookmarks`
  ADD CONSTRAINT `tbl_bookmarks_ibfk_1` FOREIGN KEY (`bo_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_careers`
--
ALTER TABLE `tbl_careers`
  ADD CONSTRAINT `tbl_careers_ibfk_1` FOREIGN KEY (`ca_ad_id`) REFERENCES `tbl_admin` (`ad_id`);

--
-- Constraints for table `tbl_education`
--
ALTER TABLE `tbl_education`
  ADD CONSTRAINT `tbl_education_ibfk_1` FOREIGN KEY (`ed_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_experience`
--
ALTER TABLE `tbl_experience`
  ADD CONSTRAINT `tbl_experience_ibfk_1` FOREIGN KEY (`ex_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD CONSTRAINT `tbl_feedback_ibfk_1` FOREIGN KEY (`fe_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tbl_feedback_ibfk_2` FOREIGN KEY (`fe_ad_id`) REFERENCES `tbl_admin` (`ad_id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_interests`
--
ALTER TABLE `tbl_interests`
  ADD CONSTRAINT `tbl_interests_ibfk_1` FOREIGN KEY (`in_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_multimedia`
--
ALTER TABLE `tbl_multimedia`
  ADD CONSTRAINT `tbl_multimedia_ibfk_1` FOREIGN KEY (`mu_ad_id`) REFERENCES `tbl_admin` (`ad_id`);

--
-- Constraints for table `tbl_multimedia_ratings`
--
ALTER TABLE `tbl_multimedia_ratings`
  ADD CONSTRAINT `tbl_multimedia_ratings_ibfk_1` FOREIGN KEY (`mr_mu_id`) REFERENCES `tbl_multimedia` (`mu_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_multimedia_ratings_ibfk_2` FOREIGN KEY (`mr_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_notifications`
--
ALTER TABLE `tbl_notifications`
  ADD CONSTRAINT `tbl_notifications_ibfk_1` FOREIGN KEY (`nt_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_projects`
--
ALTER TABLE `tbl_projects`
  ADD CONSTRAINT `tbl_projects_ibfk_1` FOREIGN KEY (`pj_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_questions`
--
ALTER TABLE `tbl_questions`
  ADD CONSTRAINT `tbl_questions_ibfk_1` FOREIGN KEY (`qe_qu_id`) REFERENCES `tbl_quizzes` (`qu_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_questions_ibfk_2` FOREIGN KEY (`qe_ad_id`) REFERENCES `tbl_admin` (`ad_id`);

--
-- Constraints for table `tbl_quizzes`
--
ALTER TABLE `tbl_quizzes`
  ADD CONSTRAINT `tbl_quizzes_ibfk_1` FOREIGN KEY (`qu_ad_id`) REFERENCES `tbl_admin` (`ad_id`);

--
-- Constraints for table `tbl_quiz_attempts`
--
ALTER TABLE `tbl_quiz_attempts`
  ADD CONSTRAINT `tbl_quiz_attempts_ibfk_1` FOREIGN KEY (`qa_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_quiz_attempts_ibfk_2` FOREIGN KEY (`qa_qu_id`) REFERENCES `tbl_quizzes` (`qu_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_resources`
--
ALTER TABLE `tbl_resources`
  ADD CONSTRAINT `tbl_resources_ibfk_1` FOREIGN KEY (`re_ad_id`) REFERENCES `tbl_admin` (`ad_id`);

--
-- Constraints for table `tbl_skills`
--
ALTER TABLE `tbl_skills`
  ADD CONSTRAINT `tbl_skills_ibfk_1` FOREIGN KEY (`sk_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_success_stories`
--
ALTER TABLE `tbl_success_stories`
  ADD CONSTRAINT `tbl_success_stories_ibfk_1` FOREIGN KEY (`ss_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_success_stories_ibfk_2` FOREIGN KEY (`ss_ad_id`) REFERENCES `tbl_admin` (`ad_id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_user_activity`
--
ALTER TABLE `tbl_user_activity`
  ADD CONSTRAINT `tbl_user_activity_ibfk_1` FOREIGN KEY (`ac_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_user_answers`
--
ALTER TABLE `tbl_user_answers`
  ADD CONSTRAINT `tbl_user_answers_ibfk_1` FOREIGN KEY (`ua_qa_id`) REFERENCES `tbl_quiz_attempts` (`qa_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_user_answers_ibfk_2` FOREIGN KEY (`ua_an_id`) REFERENCES `tbl_answers` (`an_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_user_history`
--
ALTER TABLE `tbl_user_history`
  ADD CONSTRAINT `tbl_user_history_ibfk_1` FOREIGN KEY (`uh_us_id`) REFERENCES `tbl_users` (`us_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
