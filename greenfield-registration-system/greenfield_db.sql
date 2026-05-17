-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 17, 2026 at 08:49 PM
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
-- Database: `greenfield_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password_hash`, `created_at`) VALUES
(1, 'Dr. Grace Wanjiku', 'grace.wanjiku@greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 01:08:37'),
(2, 'Mr. Samuel Otieno', 'samuel.otieno@greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 01:08:37');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `student_id`, `unit_id`, `registered_at`) VALUES
(1, 1, 1, '2026-05-17 01:08:37'),
(2, 1, 2, '2026-05-17 01:08:37'),
(3, 1, 4, '2026-05-17 01:08:37'),
(4, 1, 5, '2026-05-17 01:08:37'),
(5, 2, 9, '2026-05-17 01:08:37'),
(6, 2, 11, '2026-05-17 01:08:37'),
(7, 2, 12, '2026-05-17 01:08:37'),
(8, 2, 13, '2026-05-17 01:08:37'),
(9, 2, 14, '2026-05-17 01:08:37'),
(10, 3, 17, '2026-05-17 01:08:37'),
(11, 3, 18, '2026-05-17 01:08:37'),
(12, 3, 19, '2026-05-17 01:08:37'),
(13, 3, 20, '2026-05-17 01:08:37'),
(14, 4, 25, '2026-05-17 01:08:37'),
(15, 4, 26, '2026-05-17 01:08:37'),
(16, 4, 27, '2026-05-17 01:08:37'),
(17, 4, 28, '2026-05-17 01:08:37'),
(18, 4, 29, '2026-05-17 01:08:37'),
(19, 4, 31, '2026-05-17 01:08:37'),
(20, 5, 33, '2026-05-17 01:08:37'),
(21, 5, 34, '2026-05-17 01:08:37'),
(22, 5, 36, '2026-05-17 01:08:37'),
(23, 6, 41, '2026-05-17 01:08:37'),
(24, 6, 43, '2026-05-17 01:08:37'),
(25, 6, 45, '2026-05-17 01:08:37'),
(26, 6, 46, '2026-05-17 01:08:37'),
(27, 7, 49, '2026-05-17 01:08:37'),
(28, 7, 50, '2026-05-17 01:08:37'),
(29, 7, 51, '2026-05-17 01:08:37'),
(30, 7, 53, '2026-05-17 01:08:37'),
(31, 7, 54, '2026-05-17 01:08:37'),
(32, 7, 55, '2026-05-17 01:08:37'),
(33, 7, 56, '2026-05-17 01:08:37'),
(34, 8, 57, '2026-05-17 01:08:37'),
(35, 8, 58, '2026-05-17 01:08:37'),
(36, 8, 59, '2026-05-17 01:08:37'),
(37, 8, 60, '2026-05-17 01:08:37'),
(38, 8, 61, '2026-05-17 01:08:37'),
(39, 8, 62, '2026-05-17 01:08:37'),
(40, 8, 63, '2026-05-17 01:08:37'),
(41, 8, 64, '2026-05-17 01:08:37');

-- --------------------------------------------------------

--
-- Table structure for table `registration_settings`
--

CREATE TABLE `registration_settings` (
  `id` int(11) NOT NULL,
  `is_open` tinyint(1) NOT NULL DEFAULT 0,
  `open_date` datetime NOT NULL,
  `close_date` datetime NOT NULL,
  `max_units` tinyint(2) NOT NULL DEFAULT 8,
  `academic_year` varchar(20) NOT NULL DEFAULT '2024/2025',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration_settings`
--

INSERT INTO `registration_settings` (`id`, `is_open`, `open_date`, `close_date`, `max_units`, `academic_year`, `updated_at`) VALUES
(1, 1, '2025-05-01 08:00:00', '2025-05-31 23:59:59', 8, '2024/2025', '2026-05-17 18:27:03');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `student_number` varchar(20) NOT NULL,
  `year` tinyint(1) NOT NULL,
  `semester` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `email`, `password_hash`, `student_number`, `year`, `semester`, `created_at`) VALUES
(1, 'Alice Mwangi', 'alice.mwangi@student.greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GU/2024/001', 1, 1, '2026-05-17 01:08:37'),
(2, 'Brian Kamau', 'brian.kamau@student.greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GU/2024/002', 1, 2, '2026-05-17 01:08:37'),
(3, 'Cynthia Achieng', 'cynthia.achieng@student.greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GU/2024/003', 2, 1, '2026-05-17 01:08:37'),
(4, 'David Njoroge', 'david.njoroge@student.greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GU/2024/004', 2, 2, '2026-05-17 01:08:37'),
(5, 'Esther Chebet', 'esther.chebet@student.greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GU/2024/005', 3, 1, '2026-05-17 01:08:37'),
(6, 'Felix Oduya', 'felix.oduya@student.greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GU/2024/006', 3, 2, '2026-05-17 01:08:37'),
(7, 'Grace Mutua', 'grace.mutua@student.greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GU/2024/007', 4, 1, '2026-05-17 01:08:37'),
(8, 'Hassan Abdi', 'hassan.abdi@student.greenfield.ac.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GU/2024/008', 4, 2, '2026-05-17 01:08:37');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(11) NOT NULL,
  `unit_code` varchar(20) NOT NULL,
  `unit_name` varchar(150) NOT NULL,
  `lecturer` varchar(100) NOT NULL DEFAULT 'TBA',
  `year` tinyint(1) NOT NULL,
  `semester` tinyint(1) NOT NULL,
  `credit_hours` tinyint(2) NOT NULL DEFAULT 3,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `unit_code`, `unit_name`, `lecturer`, `year`, `semester`, `credit_hours`, `description`, `created_at`, `updated_at`) VALUES
(1, 'ICS1101', 'Introduction to Computing', 'Dr. Anne Kariuki', 1, 1, 3, 'Fundamentals of computer science and computing concepts.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(2, 'ICS1102', 'Mathematics for Computing I', 'Mr. Peter Muthoni', 1, 1, 3, 'Sets, logic, number theory and algebraic structures.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(3, 'ICS1103', 'Communication Skills', 'Ms. Lydia Auma', 1, 1, 2, 'Academic writing, presentation and professional communication.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(4, 'ICS1104', 'Introduction to Programming', 'Dr. James Waweru', 1, 1, 3, 'Programming fundamentals using Python.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(5, 'ICS1105', 'Computer Organization', 'Mr. Dennis Kiptoo', 1, 1, 3, 'Hardware components, memory hierarchy and data representation.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(6, 'ICS1106', 'Discrete Mathematics', 'Dr. Fatuma Hassan', 1, 1, 3, 'Graph theory, combinatorics and formal logic.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(7, 'ICS1107', 'Introduction to the Internet', 'Ms. Priscilla Ouma', 1, 1, 2, 'Internet history, protocols, web browsers and basic HTML.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(8, 'ICS1108', 'Study Skills and Ethics', 'Mr. George Maina', 1, 1, 1, 'Academic integrity, time management and study strategies.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(9, 'ICS1201', 'Data Structures and Algorithms I', 'Dr. James Waweru', 1, 2, 3, 'Arrays, linked lists, stacks, queues and algorithm analysis.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(10, 'ICS1202', 'Mathematics for Computing II', 'Mr. Peter Muthoni', 1, 2, 3, 'Calculus, matrices and linear algebra for computing.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(11, 'ICS1203', 'Object-Oriented Programming', 'Dr. Anne Kariuki', 1, 2, 3, 'OOP principles using Java: classes, inheritance, polymorphism.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(12, 'ICS1204', 'Operating Systems I', 'Mr. Dennis Kiptoo', 1, 2, 3, 'Process management, memory management and file systems.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(13, 'ICS1205', 'Computer Networks I', 'Ms. Priscilla Ouma', 1, 2, 3, 'Network models, protocols and data communication.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(14, 'ICS1206', 'Database Systems I', 'Dr. Fatuma Hassan', 1, 2, 3, 'Relational model, SQL and database design.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(15, 'ICS1207', 'Technical Report Writing', 'Ms. Lydia Auma', 1, 2, 2, 'Technical writing, documentation and research reporting.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(16, 'ICS1208', 'Introduction to Cybersecurity', 'Mr. George Maina', 1, 2, 2, 'Basic security concepts, threats and protective measures.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(17, 'ICS2101', 'Data Structures and Algorithms II', 'Dr. James Waweru', 2, 1, 3, 'Trees, graphs, heaps and advanced algorithm design.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(18, 'ICS2102', 'Database Systems II', 'Dr. Fatuma Hassan', 2, 1, 3, 'Advanced SQL, stored procedures, triggers and optimization.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(19, 'ICS2103', 'Web Technologies I', 'Ms. Priscilla Ouma', 2, 1, 3, 'HTML5, CSS3, JavaScript and responsive design.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(20, 'ICS2104', 'Software Engineering I', 'Dr. Anne Kariuki', 2, 1, 3, 'SDLC models, requirements engineering and project planning.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(21, 'ICS2105', 'Computer Networks II', 'Mr. Dennis Kiptoo', 2, 1, 3, 'Routing, switching, TCP/IP and network security.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(22, 'ICS2106', 'Probability and Statistics', 'Mr. Peter Muthoni', 2, 1, 3, 'Statistical methods, probability distributions and inference.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(23, 'ICS2107', 'Systems Analysis and Design', 'Mr. George Maina', 2, 1, 3, 'System modeling, UML diagrams and requirements specification.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(24, 'ICS2108', 'Entrepreneurship & Innovation', 'Ms. Lydia Auma', 2, 1, 2, 'Business models, startup principles and tech entrepreneurship.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(25, 'ICS2201', 'Internet Application Programming', 'Ms. Priscilla Ouma', 2, 2, 3, 'PHP, MySQL, XML and 3-tier web application development.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(26, 'ICS2202', 'Artificial Intelligence I', 'Dr. James Waweru', 2, 2, 3, 'Search algorithms, knowledge representation and expert systems.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(27, 'ICS2203', 'Software Engineering II', 'Dr. Anne Kariuki', 2, 2, 3, 'Design patterns, testing strategies and agile methodologies.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(28, 'ICS2204', 'Computer Graphics', 'Mr. Dennis Kiptoo', 2, 2, 3, '2D/3D graphics, transformations and rendering pipelines.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(29, 'ICS2205', 'Mobile Application Development', 'Mr. George Maina', 2, 2, 3, 'Android development using Kotlin and REST API integration.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(30, 'ICS2206', 'Information Security', 'Dr. Fatuma Hassan', 2, 2, 3, 'Cryptography, PKI, network security and ethical hacking basics.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(31, 'ICS2207', 'Human Computer Interaction', 'Ms. Lydia Auma', 2, 2, 2, 'UX principles, usability testing and interface design.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(32, 'ICS2208', 'Research Methods', 'Mr. Peter Muthoni', 2, 2, 2, 'Research design, data collection methods and academic writing.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(33, 'ICS3101', 'Machine Learning', 'Dr. James Waweru', 3, 1, 3, 'Supervised and unsupervised learning, model evaluation.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(34, 'ICS3102', 'Cloud Computing', 'Mr. Dennis Kiptoo', 3, 1, 3, 'Cloud architectures, AWS/Azure services and deployment.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(35, 'ICS3103', 'Advanced Database Systems', 'Dr. Fatuma Hassan', 3, 1, 3, 'NoSQL, distributed databases and big data technologies.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(36, 'ICS3104', 'Software Project Management', 'Dr. Anne Kariuki', 3, 1, 3, 'Agile, Scrum, project planning and team leadership.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(37, 'ICS3105', 'Computer Vision', 'Mr. Peter Muthoni', 3, 1, 3, 'Image processing, feature extraction and CNN basics.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(38, 'ICS3106', 'Distributed Systems', 'Ms. Priscilla Ouma', 3, 1, 3, 'Concurrency, consistency, CAP theorem and microservices.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(39, 'ICS3107', 'Ethics in ICT', 'Ms. Lydia Auma', 3, 1, 2, 'Professional ethics, data privacy and digital rights.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(40, 'ICS3108', 'Industrial Attachment Preparation', 'Mr. George Maina', 3, 1, 1, 'CV writing, interview skills and workplace readiness.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(41, 'ICS3201', 'Deep Learning', 'Dr. James Waweru', 3, 2, 3, 'Neural networks, CNNs, RNNs and transformer architectures.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(42, 'ICS3202', 'Blockchain Technology', 'Dr. Fatuma Hassan', 3, 2, 3, 'Distributed ledger, smart contracts and DeFi applications.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(43, 'ICS3203', 'DevOps and CI/CD', 'Mr. Dennis Kiptoo', 3, 2, 3, 'Docker, Kubernetes, Jenkins and continuous delivery pipelines.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(44, 'ICS3204', 'Natural Language Processing', 'Mr. Peter Muthoni', 3, 2, 3, 'Text preprocessing, sentiment analysis and language models.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(45, 'ICS3205', 'Advanced Web Development', 'Ms. Priscilla Ouma', 3, 2, 3, 'React, Node.js, REST APIs and full-stack application design.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(46, 'ICS3206', 'Network Security', 'Mr. George Maina', 3, 2, 3, 'Penetration testing, firewalls, VPNs and intrusion detection.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(47, 'ICS3207', 'Numerical Methods', 'Mr. Peter Muthoni', 3, 2, 3, 'Numerical analysis, iterative methods and scientific computing.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(48, 'ICS3208', 'Special Topics in Computing', 'Ms. Lydia Auma', 3, 2, 2, 'Emerging technologies and current trends in ICT.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(49, 'ICS4101', 'Final Year Project I', 'Dr. Anne Kariuki', 4, 1, 6, 'Research proposal, literature review and system design.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(50, 'ICS4102', 'Advanced Software Architecture', 'Dr. James Waweru', 4, 1, 3, 'Microservices, event-driven systems and scalability patterns.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(51, 'ICS4103', 'IoT and Embedded Systems', 'Mr. Dennis Kiptoo', 4, 1, 3, 'Raspberry Pi, Arduino, MQTT and sensor integration.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(52, 'ICS4104', 'Quantum Computing Concepts', 'Mr. Peter Muthoni', 4, 1, 3, 'Quantum gates, superposition, entanglement and Qiskit basics.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(53, 'ICS4105', 'Advanced Cybersecurity', 'Dr. Fatuma Hassan', 4, 1, 3, 'Malware analysis, threat intelligence and incident response.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(54, 'ICS4106', 'Big Data Analytics', 'Ms. Priscilla Ouma', 4, 1, 3, 'Hadoop, Spark, data pipelines and visualization at scale.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(55, 'ICS4107', 'Professional Practice in ICT', 'Ms. Lydia Auma', 4, 1, 2, 'ICT law, licensing, professional bodies and career planning.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(56, 'ICS4108', 'Seminar and Technical Writing', 'Mr. George Maina', 4, 1, 1, 'Research paper writing, presentation and academic seminars.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(57, 'ICS4201', 'Final Year Project II', 'Dr. Anne Kariuki', 4, 2, 6, 'System implementation, testing, documentation and presentation.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(58, 'ICS4202', 'Augmented and Virtual Reality', 'Mr. Dennis Kiptoo', 4, 2, 3, 'AR/VR development, spatial computing and immersive design.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(59, 'ICS4203', 'Advanced Machine Learning', 'Dr. James Waweru', 4, 2, 3, 'Reinforcement learning, GANs and model deployment at scale.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(60, 'ICS4204', 'Digital Forensics', 'Dr. Fatuma Hassan', 4, 2, 3, 'Forensic investigation, evidence collection and legal reporting.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(61, 'ICS4205', 'Technology Management', 'Ms. Lydia Auma', 4, 2, 3, 'IT governance, strategy, budgeting and digital transformation.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(62, 'ICS4206', 'Wireless and Mobile Networks', 'Ms. Priscilla Ouma', 4, 2, 3, '5G, LTE, mobile IP and wireless security protocols.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(63, 'ICS4207', 'Advanced Topics in AI', 'Mr. Peter Muthoni', 4, 2, 3, 'AI ethics, explainability, bias mitigation and policy.', '2026-05-17 01:08:37', '2026-05-17 01:08:37'),
(64, 'ICS4208', 'Cloud Security', 'Mr. George Maina', 4, 2, 3, 'Zero trust, identity management and cloud compliance frameworks.', '2026-05-17 01:08:37', '2026-05-17 01:08:37');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_registration_details`
-- (See below for the actual view)
--
CREATE TABLE `v_registration_details` (
`registration_id` int(11)
,`student_number` varchar(20)
,`student_name` varchar(100)
,`student_email` varchar(150)
,`student_year` tinyint(1)
,`student_semester` tinyint(1)
,`unit_code` varchar(20)
,`unit_name` varchar(150)
,`lecturer` varchar(100)
,`credit_hours` tinyint(2)
,`registered_at` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_student_registration_count`
-- (See below for the actual view)
--
CREATE TABLE `v_student_registration_count` (
`student_id` int(11)
,`student_number` varchar(20)
,`full_name` varchar(100)
,`year` tinyint(1)
,`semester` tinyint(1)
,`units_registered` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_unit_registration_count`
-- (See below for the actual view)
--
CREATE TABLE `v_unit_registration_count` (
`id` int(11)
,`unit_code` varchar(20)
,`unit_name` varchar(150)
,`lecturer` varchar(100)
,`year` tinyint(1)
,`semester` tinyint(1)
,`total_registrations` bigint(21)
);

-- --------------------------------------------------------

--
-- Structure for view `v_registration_details`
--
DROP TABLE IF EXISTS `v_registration_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_registration_details`  AS SELECT `r`.`id` AS `registration_id`, `s`.`student_number` AS `student_number`, `s`.`full_name` AS `student_name`, `s`.`email` AS `student_email`, `s`.`year` AS `student_year`, `s`.`semester` AS `student_semester`, `u`.`unit_code` AS `unit_code`, `u`.`unit_name` AS `unit_name`, `u`.`lecturer` AS `lecturer`, `u`.`credit_hours` AS `credit_hours`, `r`.`registered_at` AS `registered_at` FROM ((`registrations` `r` join `students` `s` on(`r`.`student_id` = `s`.`id`)) join `units` `u` on(`r`.`unit_id` = `u`.`id`)) ORDER BY `s`.`student_number` ASC, `u`.`unit_code` ASC ;

-- --------------------------------------------------------

--
-- Structure for view `v_student_registration_count`
--
DROP TABLE IF EXISTS `v_student_registration_count`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_student_registration_count`  AS SELECT `s`.`id` AS `student_id`, `s`.`student_number` AS `student_number`, `s`.`full_name` AS `full_name`, `s`.`year` AS `year`, `s`.`semester` AS `semester`, count(`r`.`id`) AS `units_registered` FROM (`students` `s` left join `registrations` `r` on(`s`.`id` = `r`.`student_id`)) GROUP BY `s`.`id`, `s`.`student_number`, `s`.`full_name`, `s`.`year`, `s`.`semester` ;

-- --------------------------------------------------------

--
-- Structure for view `v_unit_registration_count`
--
DROP TABLE IF EXISTS `v_unit_registration_count`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_unit_registration_count`  AS SELECT `u`.`id` AS `id`, `u`.`unit_code` AS `unit_code`, `u`.`unit_name` AS `unit_name`, `u`.`lecturer` AS `lecturer`, `u`.`year` AS `year`, `u`.`semester` AS `semester`, count(`r`.`id`) AS `total_registrations` FROM (`units` `u` left join `registrations` `r` on(`u`.`id` = `r`.`unit_id`)) GROUP BY `u`.`id`, `u`.`unit_code`, `u`.`unit_name`, `u`.`lecturer`, `u`.`year`, `u`.`semester` ORDER BY `u`.`year` ASC, `u`.`semester` ASC, `u`.`unit_code` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_unit` (`student_id`,`unit_id`),
  ADD KEY `fk_reg_unit` (`unit_id`);

--
-- Indexes for table `registration_settings`
--
ALTER TABLE `registration_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `student_number` (`student_number`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit_code` (`unit_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `registration_settings`
--
ALTER TABLE `registration_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `fk_reg_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reg_unit` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
