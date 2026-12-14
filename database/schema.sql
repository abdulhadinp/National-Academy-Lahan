-- ============================================================================
-- National Academy, Lahan - Complete MySQL Database Schema & Seed Script
-- Compatible with: MySQL 8.0+ and MariaDB 10.6+ (Nepal cPanel Shared Hosting)
-- Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `national_academy_lahan`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `national_academy_lahan`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. Laravel Core Tables (users, password_reset_tokens, sessions, cache, jobs)
-- ----------------------------------------------------------------------------

DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

-- Domain Tables
DROP TABLE IF EXISTS `bus_routes`;
DROP TABLE IF EXISTS `gallery_photos`;
DROP TABLE IF EXISTS `contact_inquiries`;
DROP TABLE IF EXISTS `school_notices`;
DROP TABLE IF EXISTS `admission_applications`;
DROP TABLE IF EXISTS `achievers`;

CREATE TABLE `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT NULL,
  `cancelled_at` INT NULL DEFAULT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. National Academy Application Tables
-- ----------------------------------------------------------------------------

CREATE TABLE `achievers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(32) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `achievement_title` VARCHAR(255) NOT NULL,
  `institution` VARCHAR(255) NOT NULL,
  `category` ENUM('MBBS & Medical', 'Engineering & IT', 'SEE & +2 Toppers') NOT NULL,
  `batch_year` VARCHAR(32) NOT NULL,
  `score_or_rank` VARCHAR(80) NOT NULL,
  `quote` TEXT NOT NULL,
  `photo_path` VARCHAR(500) NULL DEFAULT NULL,
  `featured_on_home` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `achievers_code_unique` (`code`),
  KEY `achievers_category_index` (`category`),
  KEY `achievers_featured_index` (`featured_on_home`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `admission_applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_id` VARCHAR(32) NOT NULL,
  `submitted_at_label` VARCHAR(64) NOT NULL,
  `status` ENUM('Pending', 'Interview Scheduled', 'Admitted', 'Rejected') NOT NULL DEFAULT 'Pending',
  `student_name` VARCHAR(150) NOT NULL,
  `dob_bs` VARCHAR(32) NOT NULL,
  `dob_ad` VARCHAR(32) NOT NULL,
  `gender` ENUM('Male', 'Female', 'Other') NOT NULL,
  `photo_path` VARCHAR(500) NULL DEFAULT NULL,
  `applying_grade` VARCHAR(64) NOT NULL,
  `stream` VARCHAR(32) NOT NULL DEFAULT '',
  `previous_school` VARCHAR(255) NOT NULL DEFAULT 'First-Time Enrollment',
  `last_score` VARCHAR(80) NOT NULL DEFAULT 'N/A',
  `guardian_name` VARCHAR(150) NOT NULL,
  `guardian_relation` VARCHAR(64) NOT NULL DEFAULT 'Father',
  `mobile` VARCHAR(32) NOT NULL,
  `address_ward` VARCHAR(255) NOT NULL,
  `bus_required` TINYINT(1) NOT NULL DEFAULT 0,
  `bus_route` VARCHAR(255) NOT NULL DEFAULT '',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admission_applications_reference_id_unique` (`reference_id`),
  KEY `admission_applications_status_index` (`status`),
  KEY `admission_applications_grade_index` (`applying_grade`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `school_notices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(32) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `category` ENUM('Admissions', 'Examinations', 'Scholarships', 'Events') NOT NULL,
  `published_date_bs` VARCHAR(64) NOT NULL,
  `published_date_ad` VARCHAR(64) NOT NULL,
  `summary` TEXT NOT NULL,
  `body` LONGTEXT NOT NULL,
  `pinned_to_ticker` TINYINT(1) NOT NULL DEFAULT 0,
  `attachment_label` VARCHAR(255) NOT NULL DEFAULT 'Official-Circular-2082.pdf',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `school_notices_code_unique` (`code`),
  KEY `school_notices_category_index` (`category`),
  KEY `school_notices_pinned_index` (`pinned_to_ticker`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `contact_inquiries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_id` VARCHAR(32) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(32) NOT NULL,
  `email` VARCHAR(150) NULL DEFAULT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contact_inquiries_reference_id_unique` (`reference_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `gallery_photos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(32) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `category` ENUM('Campus', 'Laboratories', 'Academic Life', 'Events') NOT NULL,
  `caption` TEXT NOT NULL,
  `date_label` VARCHAR(64) NOT NULL,
  `image_path` VARCHAR(500) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gallery_photos_code_unique` (`code`),
  KEY `gallery_photos_category_index` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bus_routes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(32) NOT NULL,
  `corridor` VARCHAR(255) NOT NULL,
  `pickup_time` VARCHAR(64) NOT NULL,
  `stops` VARCHAR(32) NOT NULL,
  `coverage` VARCHAR(255) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bus_routes_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Seed Data
-- ----------------------------------------------------------------------------

-- Record migrations so `php artisan migrate` recognizes existing tables
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_01_01_000001_create_achievers_table', 1),
('2026_01_01_000002_create_admission_applications_table', 1),
('2026_01_01_000003_create_school_notices_table', 1),
('2026_01_01_000004_create_inquiries_gallery_and_bus_routes_tables', 1);

-- Default Admin CMS User
-- Email: admin@nationalacademylahan.edu.np | Password: Admin@2082
INSERT INTO `users` (`name`, `email`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
('Admissions Office Admin', 'admin@nationalacademylahan.edu.np', NOW(), '$2y$10$cyN3QGm38ajFuSrFfQHNtO9aFkb/IuVbzMVSL/rYx.fufC9fb4mYm', NOW(), NOW());

-- Top Achievers (Wall of Fame)
INSERT INTO `achievers` (`code`, `name`, `achievement_title`, `institution`, `category`, `batch_year`, `score_or_rank`, `quote`, `photo_path`, `featured_on_home`) VALUES
('ach-1', 'Anjali Chaudhary', 'MBBS Full Scholarship, IOM Maharajgunj', 'Institute of Medicine (TU), Kathmandu', 'MBBS & Medical', '2080 BS', 'CEE Rank #18', 'The daily biology lab mentorship and weekly entrance drills at National Academy gave me the confidence to compete nationally from Lahan.', 'images/achiever_female_scholar_1796636925347.jpg', 1),
('ach-2', 'Rohan Yadav', 'IOE Pulchowk Engineering Rank #12', 'Pulchowk Campus, Tribhuvan University', 'Engineering & IT', '2080 BS', 'IOE Rank #12', 'Our Physics and Mathematics faculty never rushed conceptual clarity. Solving Olympiad-level problem sets in Class 11–12 made Pulchowk possible.', 'images/achiever_male_engineer_1796636925058.jpg', 1),
('ach-3', 'Sita Mahato', 'Siraha District Topper, SEE 3.95 GPA', 'National Academy +2 Science Scholar', 'SEE & +2 Toppers', '2081 BS', '3.95 GPA', 'Structured revision schedules, personal feedback on every mock paper, and a calm library environment helped me achieve my highest potential.', NULL, 1),
('ach-4', 'Bibek Kumar Sah', 'MBBS Government Scholarship, BPKIHS', 'B.P. Koirala Institute of Health Sciences, Dharan', 'MBBS & Medical', '2079 BS', 'CEE Merit Scholar', 'From Grade 4 through +2 Science, my teachers nurtured disciplined curiosity. Practical chemistry labs here rival Kathmandu colleges.', NULL, 0),
('ach-5', 'Priya Mandal', 'NEB +2 Management Provincial Topper', 'Chartered Accountancy (ICAN) Merit Track', 'SEE & +2 Toppers', '2081 BS', '3.92 GPA', 'Case-study workshops in Accountancy and Business Economics prepared me not just for board exams, but for real financial analysis.', NULL, 0),
('ach-6', 'Aarav Thakur', 'B.E. Computer Engineering Merit Scholarship', 'Kathmandu University, Dhulikhel', 'Engineering & IT', '2080 BS', 'KU Merit #09', 'Building robotics prototypes and coding in our digital computer lab sparked my passion for systems engineering early in Grade 10.', NULL, 0);

-- School Notices
INSERT INTO `school_notices` (`code`, `title`, `category`, `published_date_bs`, `published_date_ad`, `summary`, `body`, `pinned_to_ticker`, `attachment_label`) VALUES
('not-1', 'Admissions Open for Nursery to Class 11 (Science, Management & Humanities) | 2082/83', 'Admissions', 'Chaitra 18, 2081', 'March 31, 2025', 'Online and campus admission forms are now open for academic session 2082/83. Merit Scholarship Entrance Exam is scheduled for Baisakh 12, 2082.', 'National Academy, Lahan invites applications for the upcoming academic session 2082/83 across Pre-Primary (Nursery–UKG), Basic & Secondary (Grades 1–9), and Senior Secondary (+2 Science, Management & Humanities). Up to 100% tuition scholarships are available based on SEE GPA and the National Academy Entrance Examination. Parents may complete the Online Admission Form or contact the Lahan-5 Admissions Desk between 7:00 AM and 4:00 PM (Sun–Fri).', 1, 'Admission-Prospectus-2082.pdf'),
('not-2', 'Scholarship Entrance Examination Schedule for Class 11 (+2 Science & Management)', 'Scholarships', 'Chaitra 24, 2081', 'April 06, 2025', 'Merit scholarship entrance test for incoming Grade 11 scholars will be conducted in two shifts at Block A Examination Hall.', 'All registered applicants for Class 11 (+2 Science, Management & Humanities) are notified that the Scholarship & Placement Entrance Test will be held on Baisakh 12, 2082. Shift I (Science): 8:00 AM – 10:00 AM; Shift II (Management & Humanities): 11:00 AM – 1:00 PM. Students must bring their printed Online Application Reference Slip and SEE Admit Card / Grade Sheet.', 1, 'Entrance-Exam-Guidelines-2082.pdf'),
('not-3', 'Final Terminal Examination Result Distribution & Parent–Teacher Conference', 'Examinations', 'Chaitra 14, 2081', 'March 27, 2025', 'Annual progress reports for Nursery through Grade 9 will be distributed alongside one-on-one faculty academic consultations.', 'Parents and guardians of students from Nursery to Grade 9 are cordially invited to attend the Annual Result Distribution and Parent–Teacher Academic Review on Chaitra 28, 2081 from 8:00 AM to 1:30 PM at respective classroom blocks. Academic counselors will also be available to discuss Grade 9 subject electives and bridge courses.', 0, 'Annual-Result-Schedule-2081.pdf'),
('not-4', 'Siraha Inter-School Science Exhibition & Robotics Showcase 2082', 'Events', 'Falgun 22, 2081', 'March 06, 2025', 'National Academy students secured 1st Prize in Sustainable Irrigation Automation and Applied Physics at the Siraha District Expo.', 'We are proud to announce that our Secondary and +2 Science innovation teams won First Place overall at the Siraha Inter-School Science & Robotics Showcase hosted in Lahan. Demonstrations will remain open to visiting parents in the Senior Physics & Robotics Wing every Friday afternoon.', 0, 'Science-Expo-Winners-2081.pdf'),
('not-5', 'Revised Summer School Bus Route Timings (Lahan, Golbazar & Dhangadhimai)', 'Events', 'Falgun 10, 2081', 'February 22, 2025', 'Updated morning pickup schedules effective from Baisakh 2, 2082 across all five municipal transport corridors.', 'To ensure punctual morning assembly and comfortable travel during warm Terai months, all five GPS-tracked school buses will follow revised summer schedules starting Baisakh 2, 2082. Parents can review stop-by-stop pickup timings in the Facilities section or contact the Transport Coordinator.', 0, 'Transport-Routes-Summer-2082.pdf');

-- Admission Applications
INSERT INTO `admission_applications` (`reference_id`, `submitted_at_label`, `status`, `student_name`, `dob_bs`, `dob_ad`, `gender`, `photo_path`, `applying_grade`, `stream`, `previous_school`, `last_score`, `guardian_name`, `guardian_relation`, `mobile`, `address_ward`, `bus_required`, `bus_route`) VALUES
('NA-2082-1048', '2081-12-24 · 10:14 AM', 'Pending', 'Aayush Kumar Yadav', '2066-05-14', '2009-08-30', 'Male', NULL, 'Class 11 (+2)', 'Science', 'Shree Pashupati Adarsha Secondary School, Lahan', '3.85 GPA (SEE)', 'Ram Narayan Yadav', 'Father', '9842811450', 'Lahan Municipality, Ward 7, Siraha', 1, 'Route A: Lahan Bazar – Hospital Chowk – Padariya – Campus'),
('NA-2082-1047', '2081-12-23 · 02:40 PM', 'Interview Scheduled', 'Shreya Chaudhary', '2066-09-02', '2009-12-17', 'Female', NULL, 'Class 11 (+2)', 'Management', 'Little Star Secondary School, Lahan', '3.70 GPA (SEE)', 'Dipendra Prasad Chaudhary', 'Father', '9852845092', 'Dhangadhimai Municipality, Ward 10, Siraha', 1, 'Route B: Dhangadhimai – Kasaha – Zero Mile – Campus'),
('NA-2082-1046', '2081-12-22 · 11:05 AM', 'Admitted', 'Pranav Sah', '2077-03-19', '2020-07-03', 'Male', NULL, 'Nursery', '', 'First-Time Enrollment', 'N/A', 'Sunita Devi Sah', 'Mother', '9804721988', 'Lahan Municipality, Ward 3, Siraha', 0, ''),
('NA-2082-1045', '2081-12-21 · 04:22 PM', 'Admitted', 'Nisha Kumari Mahato', '2068-11-08', '2012-02-20', 'Female', NULL, 'Grade 8', '', 'Everest English Boarding School, Golbazar', '91.4%', 'Rajeshwor Mahato', 'Father', '9842890312', 'Golbazar Municipality, Ward 4, Siraha', 1, 'Route C: Golbazar – Choharwa – Mirchaiya Highway – Campus'),
('NA-2082-1044', '2081-12-20 · 09:50 AM', 'Interview Scheduled', 'Rishabh Thakur', '2071-07-11', '2014-10-28', 'Male', NULL, 'Grade 5', '', 'Sagarmatha Academy Primary, Mirchaiya', '88.6%', 'Birendra Thakur', 'Father', '9815734219', 'Mirchaiya Municipality, Ward 6, Siraha', 1, 'Route C: Golbazar – Choharwa – Mirchaiya Highway – Campus'),
('NA-2082-1043', '2081-12-19 · 01:15 PM', 'Pending', 'Ananya Mandal', '2066-02-27', '2009-06-10', 'Female', NULL, 'Class 11 (+2)', 'Humanities', 'Janata Secondary School, Rupani', '3.55 GPA (SEE)', 'Kamlesh Mandal', 'Father', '9842866120', 'Rupani Rural Municipality, Ward 2', 1, 'Route D: Rupani – Balan Bihul – Kalyanpur – Lahan East'),
('NA-2082-1042', '2081-12-18 · 03:30 PM', 'Rejected', 'Sujan BK', '2065-04-05', '2008-07-20', 'Male', NULL, 'Class 12 (+2 Transfer)', 'Science', 'External Transfer Request (Incomplete Docs)', '2.45 GPA (Grade 11)', 'Harisharan BK', 'Father', '9807788231', 'Lahan Municipality, Ward 12, Siraha', 0, '');

-- Campus Gallery Photos
INSERT INTO `gallery_photos` (`code`, `title`, `category`, `caption`, `date_label`, `image_path`, `sort_order`) VALUES
('gal-1', 'Main Academic Block & Morning Courtyard', 'Campus', 'Sunlit campus courtyards at the National Academy Lahan-5 campus.', 'Chaitra 2081', 'images/campus_hero_lahan_1796636912852.jpg', 1),
('gal-2', 'Senior Secondary Physics & Chemistry Wing', 'Laboratories', 'Class 12 Science students performing quantitative titration and optical microscopy practicals.', 'Falgun 2081', 'images/science_lab_campus_1796636922491.jpg', 2),
('gal-3', 'Central Reference Library & Digital Learning Hub', 'Academic Life', 'Over 14,500 curated volumes paired with quiet reading tables and high-speed research terminals.', 'Magh 2081', 'images/library_computer_lab_1796636923620.jpg', 3),
('gal-4', 'A Message from the Chairman', 'Academic Life', 'Md. Mustafa Rahmani shares the school’s vision for accessible, inclusive and future-ready education.', 'Poush 2081', 'images/chairman.jpeg', 4),
('gal-5', 'Medical Entrance Felicitation Ceremony', 'Events', 'Honoring alumni who secured full MBBS government scholarships at IOM and BPKIHS.', 'Kartik 2081', 'images/achiever_female_scholar_1796636925347.jpg', 5),
('gal-6', 'IOE Engineering Merit Orientation', 'Events', 'Pulchowk Engineering rank holders sharing preparation strategies with Class 11 scholars.', 'Ashwin 2081', 'images/achiever_male_engineer_1796636925058.jpg', 6);

-- School Bus Routes
INSERT INTO `bus_routes` (`code`, `corridor`, `pickup_time`, `stops`, `coverage`, `sort_order`) VALUES
('Route A', 'Lahan Bazar – Hospital Chowk – Padariya – Campus', '6:15 AM / 9:10 AM', '12 Stops', 'Lahan Wards 1–10', 1),
('Route B', 'Dhangadhimai – Kasaha – Zero Mile – Campus', '6:00 AM / 8:55 AM', '14 Stops', 'Dhangadhimai & Lahan West', 2),
('Route C', 'Golbazar – Choharwa – Mirchaiya Highway – Campus', '5:50 AM / 8:45 AM', '16 Stops', 'Golbazar & Mirchaiya', 3),
('Route D', 'Rupani – Balan Bihul – Kalyanpur – Lahan East', '6:05 AM / 9:00 AM', '11 Stops', 'Eastern Siraha & Saptari Border', 4),
('Route E', 'Sakhuwanankarkatti – Bhagwanpur – Thadi Road – Campus', '6:10 AM / 9:05 AM', '10 Stops', 'Southern Siraha Corridor', 5);

SET FOREIGN_KEY_CHECKS = 1;
