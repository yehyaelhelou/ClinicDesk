-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for clinicdesk_db
CREATE DATABASE IF NOT EXISTS `clinicdesk_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `clinicdesk_db`;

-- Dumping structure for table clinicdesk_db.appointments
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `patient_id` int unsigned NOT NULL,
  `doctor_id` int unsigned NOT NULL,
  `appt_date` date NOT NULL,
  `appt_time` time NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `reason` varchar(255) DEFAULT NULL,
  `doctor_notes` text,
  `cancelled_by` int unsigned DEFAULT NULL,
  `cancellation_reason` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_double_booking` (`doctor_id`,`appt_date`,`appt_time`),
  KEY `patient_id` (`patient_id`),
  KEY `cancelled_by` (`cancelled_by`),
  CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table clinicdesk_db.appointments: ~4 rows (approximately)
INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appt_date`, `appt_time`, `status`, `reason`, `doctor_notes`, `cancelled_by`, `cancellation_reason`, `created_at`) VALUES
	(1, 4, 1, '2026-06-03', '10:00:00', 'completed', 'سبب الزيارة', '', NULL, '', '2026-06-03 07:58:12'),
	(2, 4, 1, '2026-06-03', '09:00:00', 'completed', '', '', NULL, '', '2026-06-03 08:06:29'),
	(3, 4, 1, '2026-06-03', '11:00:00', 'completed', '', '', NULL, '', '2026-06-03 08:18:09'),
	(4, 4, 1, '2026-06-03', '12:00:00', 'pending', '', NULL, NULL, NULL, '2026-06-03 08:21:16'),
	(5, 4, 1, '2026-06-16', '12:00:00', 'completed', 'اي سبب', '', NULL, '', '2026-06-07 06:44:14'),
	(6, 4, 1, '2026-06-07', '10:00:00', 'pending', 'test', NULL, NULL, NULL, '2026-06-07 07:36:50');

-- Dumping structure for table clinicdesk_db.appointment_logs
CREATE TABLE IF NOT EXISTS `appointment_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` int unsigned NOT NULL,
  `changed_by_user_id` int unsigned NOT NULL,
  `old_status` varchar(50) NOT NULL,
  `new_status` varchar(50) NOT NULL,
  `note` text,
  `changed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `appointment_id` (`appointment_id`),
  KEY `changed_by_user_id` (`changed_by_user_id`),
  CONSTRAINT `appointment_logs_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointment_logs_ibfk_2` FOREIGN KEY (`changed_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table clinicdesk_db.appointment_logs: ~0 rows (approximately)

-- Dumping structure for table clinicdesk_db.doctors
CREATE TABLE IF NOT EXISTS `doctors` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `specialization_id` int unsigned NOT NULL,
  `bio` text,
  `consultation_fee` decimal(8,2) NOT NULL DEFAULT '0.00',
  `available_days` varchar(50) NOT NULL DEFAULT 'Sun,Mon,Tue,Wed,Thu',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `specialization_id` (`specialization_id`),
  CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table clinicdesk_db.doctors: ~0 rows (approximately)
INSERT INTO `doctors` (`id`, `user_id`, `specialization_id`, `bio`, `consultation_fee`, `available_days`) VALUES
	(1, 5, 2, 'ss', 0.00, 'Sun,Mon,Tue,Wed,Thu');

-- Dumping structure for table clinicdesk_db.pending_registrations
CREATE TABLE IF NOT EXISTS `pending_registrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `reason` text,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table clinicdesk_db.pending_registrations: ~0 rows (approximately)

-- Dumping structure for table clinicdesk_db.prescriptions
CREATE TABLE IF NOT EXISTS `prescriptions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` int unsigned NOT NULL,
  `diagnosis` text NOT NULL,
  `medications` text NOT NULL,
  `notes` text,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `appointment_id` (`appointment_id`),
  CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table clinicdesk_db.prescriptions: ~4 rows (approximately)
INSERT INTO `prescriptions` (`id`, `appointment_id`, `diagnosis`, `medications`, `notes`, `file_path`, `created_at`) VALUES
	(1, 2, '123', '123', '123', NULL, '2026-06-03 08:12:57'),
	(2, 1, '123', '1233', '123', NULL, '2026-06-03 08:14:15'),
	(3, 3, 'asd', 'asd', 'asd', 'prescription_3_1780474715.pdf', '2026-06-03 08:18:35'),
	(4, 5, 'Sed voluptatum et pe', 'Dolores ducimus por', 'Exercitation dolores', 'prescription_5_1780814715.pdf', '2026-06-07 06:45:15');

-- Dumping structure for table clinicdesk_db.specializations
CREATE TABLE IF NOT EXISTS `specializations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table clinicdesk_db.specializations: ~9 rows (approximately)
INSERT INTO `specializations` (`id`, `name`) VALUES
	(2, 'Cardiology'),
	(3, 'Dermatology'),
	(8, 'ENT'),
	(1, 'General Practice'),
	(6, 'Neurology'),
	(7, 'Ophthalmology'),
	(5, 'Orthopedics'),
	(4, 'Pediatrics'),
	(9, 'Psychiatry'),
	(10, 'sahty-app');

-- Dumping structure for table clinicdesk_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','patient') NOT NULL DEFAULT 'patient',
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `first_login` tinyint(1) NOT NULL DEFAULT '1',
  `api_token` varchar(32) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table clinicdesk_db.users: ~8 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `avatar`, `is_active`, `first_login`, `api_token`, `created_at`) VALUES
	(1, 'Admin', 'admin@clinic.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, 1, 0, NULL, '2026-06-02 18:31:49'),
	(4, 'Ahmed Ali', 'patient@clinic.local', '$2y$10$JW9orAxaRnhmOh7PHSXAHuRol4jPUAqb8r.JCHIP5AEoOzVqJiI3i', 'patient', NULL, NULL, 1, 0, NULL, '2026-06-02 19:13:41'),
	(5, 'Josiah Terrell', 'sewyzihij@mailinator.com', '$2y$10$iEZGnqF8GUBnj/fIh8oixu4E5TKd.IcRseXh58ILmU4rE/PCPaJpK', 'doctor', '+1 (869) 199-6976', 'avatar_doc_1_1780819427.jpeg', 1, 0, NULL, '2026-06-03 07:54:49'),
	(6, 'خالد محمد أحمد', 'patient1@clinic.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient', '0599123456', NULL, 1, 1, NULL, '2026-06-07 08:08:46'),
	(7, 'سارة علي محمود', 'patient2@clinic.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient', '0599654321', NULL, 1, 1, NULL, '2026-06-07 08:08:46'),
	(8, 'عمر يوسف حسن', 'patient3@clinic.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient', '0598778899', NULL, 1, 1, NULL, '2026-06-07 08:08:46'),
	(9, 'د. سمير كمال', 'doctor1@clinic.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor', '0599111222', NULL, 1, 1, NULL, '2026-06-07 08:08:46'),
	(10, 'د. ليلى فؤاد', 'doctor2@clinic.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor', '0599333444', NULL, 1, 1, NULL, '2026-06-07 08:08:46');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
