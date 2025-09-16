-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 16, 2025 at 01:03 PM
-- Server version: 10.6.23-MariaDB-log
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e054cb5_careconnect_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(100) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `appointment_id` varchar(20) NOT NULL,
  `client_id` int(11) NOT NULL,
  `caregiver_id` int(11) NOT NULL,
  `service_type_id` int(11) NOT NULL,
  `scheduled_date` date NOT NULL,
  `scheduled_start_time` time NOT NULL,
  `scheduled_end_time` time NOT NULL,
  `scheduled_duration_minutes` int(11) NOT NULL,
  `actual_start_time` datetime DEFAULT NULL,
  `actual_end_time` datetime DEFAULT NULL,
  `actual_duration_minutes` int(11) DEFAULT NULL,
  `visit_address` text DEFAULT NULL,
  `status` enum('scheduled','confirmed','in_progress','completed','cancelled','no_show') DEFAULT 'scheduled',
  `visit_notes` text DEFAULT NULL,
  `caregiver_notes` text DEFAULT NULL,
  `supervisor_notes` text DEFAULT NULL,
  `billable_hours` decimal(4,2) DEFAULT NULL,
  `hourly_rate` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `is_billed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancelled_by` int(11) DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `authorization_id` int(11) DEFAULT NULL,
  `payer_type_id` int(11) DEFAULT NULL,
  `billing_code` varchar(20) DEFAULT NULL,
  `requires_documentation` tinyint(1) DEFAULT 0,
  `documentation_completed` tinyint(1) DEFAULT 0,
  `claim_submission_date` date DEFAULT NULL,
  `claim_status` enum('not_submitted','submitted','processing','paid','denied','appealed') DEFAULT 'not_submitted',
  `claim_number` varchar(100) DEFAULT NULL,
  `reimbursement_amount` decimal(10,2) DEFAULT NULL,
  `patient_copay` decimal(10,2) DEFAULT 0.00,
  `check_in_time` datetime DEFAULT NULL,
  `check_out_time` datetime DEFAULT NULL,
  `actual_hours` decimal(5,2) DEFAULT NULL,
  `mileage` decimal(10,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `appointment_id`, `client_id`, `caregiver_id`, `service_type_id`, `scheduled_date`, `scheduled_start_time`, `scheduled_end_time`, `scheduled_duration_minutes`, `actual_start_time`, `actual_end_time`, `actual_duration_minutes`, `visit_address`, `status`, `visit_notes`, `caregiver_notes`, `supervisor_notes`, `billable_hours`, `hourly_rate`, `total_amount`, `is_billed`, `created_at`, `updated_at`, `cancelled_at`, `cancelled_by`, `cancellation_reason`, `authorization_id`, `payer_type_id`, `billing_code`, `requires_documentation`, `documentation_completed`, `claim_submission_date`, `claim_status`, `claim_number`, `reimbursement_amount`, `patient_copay`, `check_in_time`, `check_out_time`, `actual_hours`, `mileage`) VALUES
(1, '', 2, 1, 1, '2025-09-02', '10:54:00', '10:55:00', 0, NULL, NULL, NULL, NULL, 'completed', '', NULL, NULL, NULL, NULL, NULL, 1, '2025-09-08 17:54:31', '2025-09-08 17:55:31', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, 'not_submitted', NULL, NULL, 0.00, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `caregivers`
--

CREATE TABLE `caregivers` (
  `id` int(11) NOT NULL,
  `caregiver_id` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `employee_id` varchar(50) DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `drivers_license_number` varchar(50) DEFAULT NULL,
  `drivers_license_expiry` date DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address_line1` varchar(255) DEFAULT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `employment_status` enum('full_time','part_time','contractor','on_call') DEFAULT 'full_time',
  `hourly_rate` decimal(10,2) DEFAULT NULL,
  `employment_type` enum('full-time','part-time','prn','contract') DEFAULT 'full-time',
  `overtime_rate` decimal(10,2) DEFAULT NULL,
  `certifications` text DEFAULT NULL,
  `specializations` text DEFAULT NULL,
  `languages_spoken` varchar(255) DEFAULT NULL,
  `background_check_date` date DEFAULT NULL,
  `drug_test_date` date DEFAULT NULL,
  `tb_test_date` date DEFAULT NULL,
  `background_check_status` enum('pending','approved','failed','expired') DEFAULT NULL,
  `training_completed_date` date DEFAULT NULL,
  `license_number` varchar(100) DEFAULT NULL,
  `license_expiry_date` date DEFAULT NULL,
  `max_hours_per_week` int(11) DEFAULT 40,
  `preferred_shifts` text DEFAULT NULL,
  `travel_radius_miles` int(11) DEFAULT 25,
  `status` enum('active','inactive','on_leave','terminated') DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `caregivers`
--

INSERT INTO `caregivers` (`id`, `caregiver_id`, `user_id`, `employee_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `phone`, `drivers_license_number`, `drivers_license_expiry`, `email`, `address_line1`, `address_line2`, `city`, `state`, `zip_code`, `hire_date`, `employment_status`, `hourly_rate`, `employment_type`, `overtime_rate`, `certifications`, `specializations`, `languages_spoken`, `background_check_date`, `drug_test_date`, `tb_test_date`, `background_check_status`, `training_completed_date`, `license_number`, `license_expiry_date`, `max_hours_per_week`, `preferred_shifts`, `travel_radius_miles`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, '', 0, NULL, '', '', NULL, NULL, '', NULL, NULL, '', '', '', '', '', '', NULL, 'full_time', NULL, 'full-time', NULL, '', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 40, NULL, 25, 'active', '', '2025-09-08 15:28:05', '2025-09-12 19:09:08');

-- --------------------------------------------------------

--
-- Table structure for table `caregiver_availability`
--

CREATE TABLE `caregiver_availability` (
  `id` int(11) NOT NULL,
  `caregiver_id` int(11) NOT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `care_plans`
--

CREATE TABLE `care_plans` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `plan_name` varchar(200) NOT NULL,
  `created_by` int(11) NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `assessment_date` date DEFAULT NULL,
  `plan_start_date` date DEFAULT NULL,
  `plan_review_date` date DEFAULT NULL,
  `next_review_due` date DEFAULT NULL,
  `primary_diagnosis` text DEFAULT NULL,
  `secondary_diagnoses` text DEFAULT NULL,
  `functional_limitations` text DEFAULT NULL,
  `care_goals` text DEFAULT NULL,
  `interventions` text DEFAULT NULL,
  `recommended_service_frequency` text DEFAULT NULL,
  `safety_concerns` text DEFAULT NULL,
  `emergency_procedures` text DEFAULT NULL,
  `status` enum('draft','active','on_hold','completed','discontinued') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `client_id` varchar(20) NOT NULL,
  `client_account_number` varchar(100) DEFAULT NULL COMMENT 'External account or reference number for the client',
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other','prefer_not_to_say') DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `emergency_contact_name` varchar(200) DEFAULT NULL,
  `emergency_contact_phone` varchar(20) DEFAULT NULL,
  `emergency_contact_relationship` varchar(50) DEFAULT NULL,
  `address_line1` varchar(255) DEFAULT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'United States',
  `preferred_language` varchar(50) DEFAULT 'English',
  `medical_conditions` text DEFAULT NULL,
  `medications` text DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `dietary_restrictions` text DEFAULT NULL,
  `mobility_notes` text DEFAULT NULL,
  `special_instructions` text DEFAULT NULL,
  `insurance_provider` varchar(200) DEFAULT NULL,
  `insurance_policy_number` varchar(100) DEFAULT NULL,
  `insurance_group_number` varchar(100) DEFAULT NULL,
  `physician_name` varchar(100) DEFAULT NULL,
  `physician_phone` varchar(20) DEFAULT NULL,
  `pharmacy_name` varchar(100) DEFAULT NULL,
  `pharmacy_phone` varchar(20) DEFAULT NULL,
  `service_start_date` date DEFAULT NULL,
  `service_end_date` date DEFAULT NULL,
  `status` enum('active','inactive','discharged','on_hold') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `client_id`, `client_account_number`, `user_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `phone`, `email`, `emergency_contact_name`, `emergency_contact_phone`, `emergency_contact_relationship`, `address_line1`, `address_line2`, `city`, `state`, `zip_code`, `country`, `preferred_language`, `medical_conditions`, `medications`, `allergies`, `dietary_restrictions`, `mobility_notes`, `special_instructions`, `insurance_provider`, `insurance_policy_number`, `insurance_group_number`, `physician_name`, `physician_phone`, `pharmacy_name`, `pharmacy_phone`, `service_start_date`, `service_end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'CL001', NULL, NULL, 'Mark', 'test', NULL, NULL, '2082670540', 'netmail@idahosky.com', NULL, NULL, NULL, '739 Curless Rd', NULL, '', '', '', 'United States', 'English', '', '', '', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-09-05 17:10:35', '2025-09-05 17:10:35'),
(2, 'CL002', NULL, NULL, 'Mark2', 'test2', NULL, NULL, '2082670540', 'netmail@idahosky.com', NULL, NULL, NULL, '739 Curless Rd', NULL, '', '', '', 'United States', 'English', 'testing notes', '', '', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-09-05 17:28:24', '2025-09-05 17:28:24'),
(3, 'CL003', NULL, NULL, 'mark', 'mos3', '0000-00-00', NULL, '5555555555', '', '', '', NULL, '23412', '', '`4`4', 'ID', '', 'United States', 'English', '`4`4`4', 'erg', 'ewrg', '', NULL, 'wegewgr', '', '', '', NULL, NULL, NULL, NULL, '0000-00-00', '0000-00-00', 'active', '2025-09-05 18:22:23', '2025-09-08 16:45:22'),
(4, 'CL0004', NULL, NULL, 'mark', 'mos33', '0000-00-00', NULL, '5555555555', '', '', '', NULL, '', NULL, '`4`4', 'ID', '', 'United States', 'English', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-09-08 14:51:04', '2025-09-15 02:06:43'),
(5, 'CL005', '', NULL, 'new test 09102025', 'moseley', NULL, '', '', '', '', '', NULL, '', NULL, '', '', '', 'United States', 'English', '', NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-09-10 23:44:30', '2025-09-10 23:44:30'),
(6, 'CL006', NULL, NULL, 'Test', 'User', NULL, NULL, '555-0000', 'test@example.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'United States', 'English', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-09-11 00:20:29', '2025-09-11 00:20:29'),
(7, 'CL007', NULL, NULL, 'Mark1234', 'Moseley3234', NULL, NULL, '', 'netmail@idahosky.com', '', '', NULL, '739 Curless Rd', '', 'Bonners Ferry', 'ID', '83805', 'United States', 'English', '', '', '', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-09-11 16:29:18', '2025-09-11 23:42:30');

-- --------------------------------------------------------

--
-- Table structure for table `client_assessments`
--

CREATE TABLE `client_assessments` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `assessment_date` date NOT NULL,
  `assessed_by` int(11) DEFAULT NULL,
  `adl_bathing` int(11) DEFAULT NULL,
  `adl_dressing` int(11) DEFAULT NULL,
  `adl_grooming` int(11) DEFAULT NULL,
  `adl_toileting` int(11) DEFAULT NULL,
  `adl_transferring` int(11) DEFAULT NULL,
  `adl_feeding` int(11) DEFAULT NULL,
  `adl_walking` int(11) DEFAULT NULL,
  `fall_risk_score` int(11) DEFAULT NULL,
  `cognitive_status` text DEFAULT NULL,
  `pain_level` int(11) DEFAULT NULL,
  `assessment_notes` text DEFAULT NULL,
  `recommendations` text DEFAULT NULL,
  `next_assessment_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_contacts`
--

CREATE TABLE `client_contacts` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `relationship` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_emergency_contact` tinyint(1) DEFAULT 0,
  `is_authorized_contact` tinyint(1) DEFAULT 1,
  `can_receive_updates` tinyint(1) DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_payers`
--

CREATE TABLE `client_payers` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `payer_type_id` int(11) NOT NULL,
  `contract_number` varchar(100) DEFAULT NULL COMMENT 'Contract or agreement number associated with this payer',
  `va_file_number` varchar(20) DEFAULT NULL,
  `va_regional_office` varchar(100) DEFAULT NULL,
  `va_service_connected_percentage` int(11) DEFAULT NULL,
  `va_priority_group` int(11) DEFAULT NULL,
  `medicaid_id` varchar(50) DEFAULT NULL,
  `medicaid_state` varchar(50) DEFAULT NULL,
  `medicaid_plan_name` varchar(200) DEFAULT NULL,
  `medicaid_case_number` varchar(50) DEFAULT NULL,
  `medicare_id` varchar(20) DEFAULT NULL,
  `medicare_part_a` tinyint(1) DEFAULT 0,
  `medicare_part_b` tinyint(1) DEFAULT 0,
  `medicare_part_c` tinyint(1) DEFAULT 0,
  `medicare_part_d` tinyint(1) DEFAULT 0,
  `insurance_member_id` varchar(100) DEFAULT NULL,
  `insurance_group_number` varchar(100) DEFAULT NULL,
  `insurance_plan_name` varchar(200) DEFAULT NULL,
  `authorized_hours_per_week` decimal(5,2) DEFAULT NULL,
  `authorized_hours_remaining` decimal(5,2) DEFAULT NULL,
  `authorization_start_date` date DEFAULT NULL,
  `authorization_end_date` date DEFAULT NULL,
  `copay_amount` decimal(10,2) DEFAULT 0.00,
  `deductible_amount` decimal(10,2) DEFAULT 0.00,
  `out_of_pocket_max` decimal(10,2) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `effective_date` date DEFAULT NULL,
  `termination_date` date DEFAULT NULL,
  `status` enum('active','inactive','pending','suspended') DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_service_plans`
--

CREATE TABLE `client_service_plans` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `service_type_id` int(11) NOT NULL,
  `authorized_hours_per_week` decimal(5,2) DEFAULT NULL,
  `rate_override` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `compliance_tracking`
--

CREATE TABLE `compliance_tracking` (
  `id` int(11) NOT NULL,
  `compliance_type` enum('state_medicaid','va_community_care','cms_conditions','state_licensing','other') NOT NULL,
  `requirement_name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `regulatory_reference` varchar(100) DEFAULT NULL,
  `compliance_frequency` enum('daily','weekly','monthly','quarterly','annually') NOT NULL,
  `last_compliance_date` date DEFAULT NULL,
  `next_compliance_due` date DEFAULT NULL,
  `current_status` enum('compliant','non_compliant','pending_review','not_applicable') DEFAULT 'pending_review',
  `responsible_person` int(11) DEFAULT NULL,
  `evidence_location` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `related_table` varchar(50) NOT NULL COMMENT 'e.g., clients, caregivers',
  `related_id` int(11) NOT NULL COMMENT 'The ID of the record in the related_table',
  `document_type` varchar(100) NOT NULL COMMENT 'e.g., VA Authorization, Certification, Contract',
  `file_name` varchar(255) NOT NULL COMMENT 'Original name of the uploaded file',
  `file_path` varchar(512) NOT NULL COMMENT 'Path to the file on the server',
  `file_size` int(11) NOT NULL COMMENT 'File size in bytes',
  `file_type` varchar(100) NOT NULL COMMENT 'MIME type of the file, e.g., application/pdf',
  `description` text DEFAULT NULL COMMENT 'Optional notes about the document',
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `expiry_date` date DEFAULT NULL COMMENT 'For documents that expire, like certifications',
  `uploaded_by_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_automation_rules`
--

CREATE TABLE `email_automation_rules` (
  `id` int(11) NOT NULL,
  `rule_name` varchar(200) NOT NULL,
  `trigger_event` enum('appointment_created','appointment_reminder','invoice_created','invoice_due','invoice_overdue','caregiver_assigned','client_registered','payment_received','custom') NOT NULL,
  `template_id` int(11) NOT NULL,
  `recipient_type` enum('client','caregiver','admin','family','custom') NOT NULL,
  `days_before` int(11) DEFAULT NULL COMMENT 'Days before event to send',
  `days_after` int(11) DEFAULT NULL COMMENT 'Days after event to send',
  `time_to_send` time DEFAULT NULL,
  `conditions` text DEFAULT NULL COMMENT 'JSON conditions for sending',
  `is_active` tinyint(1) DEFAULT 1,
  `last_run` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_automation_rules`
--

INSERT INTO `email_automation_rules` (`id`, `rule_name`, `trigger_event`, `template_id`, `recipient_type`, `days_before`, `days_after`, `time_to_send`, `conditions`, `is_active`, `last_run`, `created_at`) VALUES
(1, 'Send Invoice on Creation', 'invoice_created', 1, 'client', NULL, NULL, NULL, NULL, 1, NULL, '2025-09-16 02:00:26'),
(2, 'Invoice Reminder 3 Days Before Due', 'invoice_due', 2, 'client', 3, NULL, NULL, NULL, 1, NULL, '2025-09-16 02:00:26'),
(3, 'Invoice Overdue Notice', 'invoice_overdue', 3, 'client', NULL, NULL, NULL, NULL, 1, NULL, '2025-09-16 02:00:26'),
(4, 'Appointment Confirmation', 'appointment_created', 5, 'client', NULL, NULL, NULL, NULL, 1, NULL, '2025-09-16 02:00:26'),
(5, 'Appointment Reminder - Client', 'appointment_reminder', 6, 'client', 1, NULL, NULL, NULL, 1, NULL, '2025-09-16 02:00:26'),
(6, 'Appointment Reminder - Caregiver', 'appointment_reminder', 7, 'caregiver', 1, NULL, NULL, NULL, 1, NULL, '2025-09-16 02:00:26'),
(7, 'Payment Confirmation', 'payment_received', 4, 'client', NULL, NULL, NULL, NULL, 1, NULL, '2025-09-16 02:00:26');

-- --------------------------------------------------------

--
-- Table structure for table `email_config`
--

CREATE TABLE `email_config` (
  `id` int(11) NOT NULL,
  `config_name` varchar(100) NOT NULL,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_port` int(11) DEFAULT 587,
  `smtp_security` enum('none','ssl','tls') DEFAULT 'tls',
  `smtp_username` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `from_email` varchar(255) NOT NULL,
  `from_name` varchar(255) NOT NULL,
  `reply_to_email` varchar(255) DEFAULT NULL,
  `imap_host` varchar(255) DEFAULT NULL,
  `imap_port` int(11) DEFAULT 993,
  `imap_security` enum('none','ssl','tls') DEFAULT 'ssl',
  `imap_username` varchar(255) DEFAULT NULL,
  `imap_password` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_config`
--

INSERT INTO `email_config` (`id`, `config_name`, `smtp_host`, `smtp_port`, `smtp_security`, `smtp_username`, `smtp_password`, `from_email`, `from_name`, `reply_to_email`, `imap_host`, `imap_port`, `imap_security`, `imap_username`, `imap_password`, `is_active`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 'Default Configuration', 'localhost', 465, 'ssl', 'noreply@idahosky.us', '123qweASD!@#', 'noreply@idahosky.us', 'Idaho Sky In-Home Care', NULL, NULL, 993, 'ssl', NULL, NULL, 1, 1, '2025-09-16 02:00:26', '2025-09-16 02:14:25');

-- --------------------------------------------------------

--
-- Table structure for table `email_logs`
--

CREATE TABLE `email_logs` (
  `id` int(11) NOT NULL,
  `email_queue_id` int(11) DEFAULT NULL,
  `to_email` varchar(255) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `status` enum('sent','failed','bounced','opened','clicked','unsubscribed') DEFAULT 'sent',
  `message_id` varchar(255) DEFAULT NULL,
  `opened_at` timestamp NULL DEFAULT NULL,
  `clicked_at` timestamp NULL DEFAULT NULL,
  `bounced_at` timestamp NULL DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `error_details` text DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `related_table` varchar(50) DEFAULT NULL,
  `related_id` int(11) DEFAULT NULL,
  `recipient_type` enum('client','caregiver','admin','family','other') DEFAULT NULL,
  `recipient_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_preferences`
--

CREATE TABLE `email_preferences` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `caregiver_id` int(11) DEFAULT NULL,
  `email_address` varchar(150) NOT NULL,
  `receive_appointments` tinyint(1) DEFAULT 1,
  `receive_invoices` tinyint(1) DEFAULT 1,
  `receive_reminders` tinyint(1) DEFAULT 1,
  `receive_newsletters` tinyint(1) DEFAULT 1,
  `receive_system_alerts` tinyint(1) DEFAULT 1,
  `appointment_reminder_hours` int(11) DEFAULT 24,
  `invoice_reminder_days` int(11) DEFAULT 3,
  `preferred_time` enum('morning','afternoon','evening','anytime') DEFAULT 'anytime',
  `unsubscribed` tinyint(1) DEFAULT 0,
  `unsubscribe_token` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_queue`
--

CREATE TABLE `email_queue` (
  `id` int(11) NOT NULL,
  `to_email` varchar(255) NOT NULL,
  `to_name` varchar(255) DEFAULT NULL,
  `cc_email` text DEFAULT NULL,
  `bcc_email` text DEFAULT NULL,
  `subject` varchar(500) NOT NULL,
  `body_html` text NOT NULL,
  `body_text` text DEFAULT NULL,
  `attachments` text DEFAULT NULL COMMENT 'JSON array of attachment paths',
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `status` enum('pending','sending','sent','failed','cancelled') DEFAULT 'pending',
  `attempts` int(11) DEFAULT 0,
  `max_attempts` int(11) DEFAULT 3,
  `last_attempt` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `related_table` varchar(50) DEFAULT NULL,
  `related_id` int(11) DEFAULT NULL,
  `recipient_type` enum('client','caregiver','admin','family','other') DEFAULT NULL,
  `recipient_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `scheduled_send_time` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

CREATE TABLE `email_templates` (
  `id` int(11) NOT NULL,
  `template_code` varchar(50) NOT NULL,
  `template_name` varchar(200) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `body_html` text NOT NULL,
  `body_text` text DEFAULT NULL,
  `variables` text DEFAULT NULL COMMENT 'JSON array of available variables',
  `category` enum('appointment','client','caregiver','invoice','payment','system','admin','custom') DEFAULT 'custom',
  `recipient_type` enum('client','caregiver','admin','family','all') DEFAULT 'all',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_templates`
--

INSERT INTO `email_templates` (`id`, `template_code`, `template_name`, `subject`, `body_html`, `body_text`, `variables`, `category`, `recipient_type`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'invoice_new', 'New Invoice', 'Invoice #{{invoice_number}} from Idaho Sky In-Home Care', '<div style=\"font-family: Arial, sans-serif;\">\r\n<h2>Invoice #{{invoice_number}}</h2>\r\n<p>Dear {{client_name}},</p>\r\n<p>Your invoice for services from {{billing_period_start}} to {{billing_period_end}} is ready.</p>\r\n<p><strong>Amount Due: ${{total_amount}}</strong></p>\r\n<p><strong>Due Date: {{due_date}}</strong></p>\r\n<p>{{invoice_link}}</p>\r\n<p>Thank you for choosing Idaho Sky In-Home Care.</p>\r\n</div>', NULL, NULL, 'invoice', 'client', 1, '2025-09-16 02:00:26', '2025-09-16 02:00:26'),
(2, 'invoice_reminder', 'Invoice Payment Reminder', 'Payment Reminder: Invoice #{{invoice_number}}', '<div style=\"font-family: Arial, sans-serif;\">\r\n<p>Dear {{client_name}},</p>\r\n<p>This is a friendly reminder that Invoice #{{invoice_number}} for <strong>${{total_amount}}</strong> is due on <strong>{{due_date}}</strong>.</p>\r\n<p>If you have already sent payment, please disregard this reminder.</p>\r\n<p>{{invoice_link}}</p>\r\n<p>Thank you!</p>\r\n</div>', NULL, NULL, 'invoice', 'client', 1, '2025-09-16 02:00:26', '2025-09-16 02:00:26'),
(3, 'invoice_overdue', 'Overdue Invoice Notice', 'Overdue Notice: Invoice #{{invoice_number}}', '<div style=\"font-family: Arial, sans-serif;\">\r\n<p>Dear {{client_name}},</p>\r\n<p>Invoice #{{invoice_number}} for <strong>${{total_amount}}</strong> is now <strong>{{days_overdue}} days overdue</strong>.</p>\r\n<p>Please make payment as soon as possible to avoid any interruption in services.</p>\r\n<p>{{invoice_link}}</p>\r\n<p>If you have any questions or concerns, please contact us immediately.</p>\r\n<p>Thank you for your prompt attention to this matter.</p>\r\n</div>', NULL, NULL, 'invoice', 'client', 1, '2025-09-16 02:00:26', '2025-09-16 02:00:26'),
(4, 'payment_received', 'Payment Receipt', 'Payment Received for Invoice #{{invoice_number}}', '<div style=\"font-family: Arial, sans-serif;\">\r\n<p>Dear {{client_name}},</p>\r\n<p>We have received your payment of <strong>${{payment_amount}}</strong> for Invoice #{{invoice_number}}.</p>\r\n<p>Thank you for your payment!</p>\r\n<p>If you have any questions, please don\'t hesitate to contact us.</p>\r\n</div>', NULL, NULL, 'payment', 'client', 1, '2025-09-16 02:00:26', '2025-09-16 02:00:26'),
(5, 'appointment_scheduled', 'Appointment Scheduled', 'Your appointment on {{appointment_date}}', '<div style=\"font-family: Arial, sans-serif;\">\r\n<p>Dear {{client_name}},</p>\r\n<p>Your appointment has been scheduled:</p>\r\n<ul>\r\n<li><strong>Date:</strong> {{appointment_date}}</li>\r\n<li><strong>Time:</strong> {{appointment_time}}</li>\r\n<li><strong>Caregiver:</strong> {{caregiver_name}}</li>\r\n<li><strong>Service:</strong> {{service_type}}</li>\r\n</ul>\r\n<p>We look forward to serving you!</p>\r\n</div>', NULL, NULL, 'appointment', 'client', 1, '2025-09-16 02:00:26', '2025-09-16 02:00:26'),
(6, 'appointment_reminder_client', 'Appointment Reminder for Client', 'Reminder: Appointment Tomorrow', '<div style=\"font-family: Arial, sans-serif;\">\r\n<p>Dear {{client_name}},</p>\r\n<p>This is a reminder of your appointment tomorrow:</p>\r\n<ul>\r\n<li><strong>Time:</strong> {{appointment_time}}</li>\r\n<li><strong>Caregiver:</strong> {{caregiver_name}}</li>\r\n<li><strong>Service:</strong> {{service_type}}</li>\r\n</ul>\r\n<p>If you need to reschedule, please contact us as soon as possible.</p>\r\n</div>', NULL, NULL, 'appointment', 'client', 1, '2025-09-16 02:00:26', '2025-09-16 02:00:26'),
(7, 'appointment_reminder_caregiver', 'Appointment Reminder for Caregiver', 'Reminder: Client Visit Tomorrow', '<div style=\"font-family: Arial, sans-serif;\">\r\n<p>Dear {{caregiver_name}},</p>\r\n<p>Reminder: You have an appointment tomorrow:</p>\r\n<ul>\r\n<li><strong>Client:</strong> {{client_name}}</li>\r\n<li><strong>Time:</strong> {{appointment_time}}</li>\r\n<li><strong>Address:</strong> {{visit_address}}</li>\r\n<li><strong>Service:</strong> {{service_type}}</li>\r\n</ul>\r\n<p>Please arrive on time and contact the office if you have any questions.</p>\r\n</div>', NULL, NULL, 'appointment', 'caregiver', 1, '2025-09-16 02:00:26', '2025-09-16 02:00:26');

-- --------------------------------------------------------

--
-- Table structure for table `incident_reports`
--

CREATE TABLE `incident_reports` (
  `id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `caregiver_id` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `incident_date` datetime NOT NULL,
  `incident_type` enum('medical','behavioral','safety','equipment','other') NOT NULL,
  `severity` enum('low','medium','high','critical') NOT NULL,
  `description` text NOT NULL,
  `immediate_action_taken` text DEFAULT NULL,
  `follow_up_required` tinyint(1) DEFAULT 0,
  `follow_up_notes` text DEFAULT NULL,
  `reported_by` int(11) NOT NULL,
  `supervisor_notified` tinyint(1) DEFAULT 0,
  `family_notified` tinyint(1) DEFAULT 0,
  `status` enum('open','investigating','resolved','closed') DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `template_id` int(11) DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `billing_period_start` date NOT NULL,
  `billing_period_end` date NOT NULL,
  `subtotal` decimal(10,2) DEFAULT 0.00,
  `tax_rate` decimal(5,4) DEFAULT 0.0000,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `discount_percentage` decimal(5,2) DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `status` enum('draft','sent','paid','overdue','cancelled') DEFAULT 'draft',
  `due_date` date DEFAULT NULL,
  `sent_date` date DEFAULT NULL,
  `paid_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `payment_terms` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `template_id`, `client_id`, `billing_period_start`, `billing_period_end`, `subtotal`, `tax_rate`, `tax_amount`, `discount_percentage`, `discount_amount`, `total_amount`, `status`, `due_date`, `sent_date`, `paid_date`, `notes`, `payment_terms`, `created_at`, `updated_at`) VALUES
(1, 'INV-1757354130-2', NULL, 2, '2025-09-02', '2025-09-02', 0.00, 0.0000, 0.00, 0.00, 0.00, 0.42, 'sent', '2025-10-02', NULL, NULL, NULL, NULL, '2025-09-08 17:55:30', '2025-09-08 17:55:30');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_emails`
--

CREATE TABLE `invoice_emails` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `email_type` enum('initial','reminder','overdue','receipt','dispute','custom') NOT NULL,
  `sent_to` varchar(255) NOT NULL,
  `sent_by` int(11) DEFAULT NULL,
  `sent_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `email_queue_id` int(11) DEFAULT NULL,
  `opened` tinyint(1) DEFAULT 0,
  `opened_date` timestamp NULL DEFAULT NULL,
  `clicked` tinyint(1) DEFAULT 0,
  `clicked_date` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `service_type_id` int(11) DEFAULT NULL,
  `description` varchar(500) NOT NULL,
  `quantity` decimal(8,2) NOT NULL,
  `unit_rate` decimal(10,2) NOT NULL,
  `line_total` decimal(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `appointment_id`, `service_type_id`, `description`, `quantity`, `unit_rate`, `line_total`) VALUES
(1, 1, 1, NULL, '', 0.02, 25.00, 0.42);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_templates`
--

CREATE TABLE `invoice_templates` (
  `id` int(11) NOT NULL,
  `template_name` varchar(200) NOT NULL,
  `template_type` enum('service_package','recurring','one_time','custom') DEFAULT 'custom',
  `description` text DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL COMMENT 'If null, template is global',
  `payer_type_id` int(11) DEFAULT NULL,
  `payment_terms` text DEFAULT NULL,
  `invoice_notes` text DEFAULT NULL,
  `tax_rate` decimal(5,4) DEFAULT 0.0000,
  `discount_percentage` decimal(5,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `invoice_templates`
--

INSERT INTO `invoice_templates` (`id`, `template_name`, `template_type`, `description`, `client_id`, `payer_type_id`, `payment_terms`, `invoice_notes`, `tax_rate`, `discount_percentage`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Standard Home Care Package', 'service_package', 'Regular home care services package', NULL, NULL, 'Net 30 days', 'Thank you for choosing CareConnect for your home care needs.', 0.0875, 0.00, 1, NULL, '2025-09-15 16:02:55', '2025-09-15 16:02:55'),
(2, 'VA Community Care', 'recurring', 'Template for VA authorized services', NULL, NULL, 'Per VA authorization', 'Services provided under VA Community Care Network authorization.', 0.0000, 0.00, 1, NULL, '2025-09-15 16:02:55', '2025-09-15 16:02:55'),
(3, 'Private Pay Weekly', 'recurring', 'Weekly private pay invoice template', NULL, NULL, 'Due upon receipt', 'Payment accepted via cash, check, or credit card.', 0.0875, 0.00, 1, NULL, '2025-09-15 16:02:55', '2025-09-15 16:02:55'),
(4, 'Medicaid Services', 'recurring', 'Template for Medicaid covered services', NULL, NULL, 'Per Medicaid guidelines', 'Services provided under Medicaid authorization.', 0.0000, 0.00, 1, NULL, '2025-09-15 16:02:55', '2025-09-15 16:02:55');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_template_items`
--

CREATE TABLE `invoice_template_items` (
  `id` int(11) NOT NULL,
  `template_id` int(11) NOT NULL,
  `service_type_id` int(11) DEFAULT NULL,
  `description` varchar(500) NOT NULL,
  `quantity` decimal(8,2) DEFAULT 1.00,
  `unit_rate` decimal(10,2) NOT NULL,
  `item_order` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `invoice_template_items`
--

INSERT INTO `invoice_template_items` (`id`, `template_id`, `service_type_id`, `description`, `quantity`, `unit_rate`, `item_order`) VALUES
(1, 1, NULL, 'Personal Care Services (per hour)', 4.00, 25.00, 0),
(2, 1, NULL, 'Medication Management', 1.00, 30.00, 0),
(3, 1, NULL, 'Light Housekeeping (per hour)', 2.00, 22.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `medications`
--

CREATE TABLE `medications` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `medication_name` varchar(255) NOT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `frequency` varchar(100) DEFAULT NULL,
  `route` enum('oral','topical','injection','inhaled','other') DEFAULT NULL,
  `prescribing_doctor` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `pharmacy` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medication_administration`
--

CREATE TABLE `medication_administration` (
  `id` int(11) NOT NULL,
  `medication_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `caregiver_id` int(11) NOT NULL,
  `scheduled_time` datetime NOT NULL,
  `administered_time` datetime DEFAULT NULL,
  `status` enum('pending','given','refused','missed','held') DEFAULT 'pending',
  `reason_if_not_given` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payer_types`
--

CREATE TABLE `payer_types` (
  `id` int(11) NOT NULL,
  `payer_name` varchar(100) NOT NULL,
  `payer_type` enum('va','medicaid','medicare','private_insurance','private_pay','other') NOT NULL,
  `payer_code` varchar(20) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `billing_address` text DEFAULT NULL,
  `requires_prior_auth` tinyint(1) DEFAULT 0,
  `standard_rate` decimal(10,2) DEFAULT NULL,
  `documentation_requirements` text DEFAULT NULL,
  `billing_cycle_days` int(11) DEFAULT 30,
  `requires_incident_reporting` tinyint(1) DEFAULT 0,
  `max_visit_duration_minutes` int(11) DEFAULT NULL,
  `max_daily_visits` int(11) DEFAULT 1,
  `max_weekly_hours` decimal(5,2) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payer_types`
--

INSERT INTO `payer_types` (`id`, `payer_name`, `payer_type`, `payer_code`, `contact_phone`, `contact_email`, `billing_address`, `requires_prior_auth`, `standard_rate`, `documentation_requirements`, `billing_cycle_days`, `requires_incident_reporting`, `max_visit_duration_minutes`, `max_daily_visits`, `max_weekly_hours`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Department of Veterans Affairs', 'va', NULL, NULL, NULL, NULL, 1, NULL, 'Requires detailed visit notes, care plan updates, and incident reporting', 30, 0, 480, 1, 40.00, 1, '2025-09-03 17:35:04', '2025-09-03 17:35:04'),
(2, 'State Medicaid Program', 'medicaid', NULL, NULL, NULL, NULL, 1, NULL, 'Prior authorization required, detailed documentation of medical necessity', 30, 0, 240, 1, 20.00, 1, '2025-09-03 17:35:04', '2025-09-03 17:35:04'),
(3, 'Medicare', 'medicare', NULL, NULL, NULL, NULL, 1, NULL, 'Physician orders required, homebound status documentation', 30, 0, 240, 1, 28.00, 1, '2025-09-03 17:35:04', '2025-09-03 17:35:04'),
(4, 'Private Insurance', 'private_insurance', NULL, NULL, NULL, NULL, 0, NULL, 'Standard documentation requirements', 30, 0, 180, 1, 30.00, 1, '2025-09-03 17:35:04', '2025-09-03 17:35:04'),
(5, 'Private Pay', 'private_pay', NULL, NULL, NULL, NULL, 0, NULL, 'Basic service documentation', 30, 0, 480, 1, 80.00, 1, '2025-09-03 17:35:04', '2025-09-03 17:35:04'),
(6, 'Department of Veterans Affairs', 'va', NULL, NULL, NULL, NULL, 1, NULL, 'Requires detailed visit notes, care plan updates, and incident reporting', 30, 0, 480, 1, 40.00, 1, '2025-09-03 17:36:57', '2025-09-03 17:36:57'),
(7, 'State Medicaid Program', 'medicaid', NULL, NULL, NULL, NULL, 1, NULL, 'Prior authorization required, detailed documentation of medical necessity', 30, 0, 240, 1, 20.00, 1, '2025-09-03 17:36:57', '2025-09-03 17:36:57'),
(8, 'Medicare', 'medicare', NULL, NULL, NULL, NULL, 1, NULL, 'Physician orders required, homebound status documentation', 30, 0, 240, 1, 28.00, 1, '2025-09-03 17:36:57', '2025-09-03 17:36:57'),
(9, 'Private Insurance', 'private_insurance', NULL, NULL, NULL, NULL, 0, NULL, 'Standard documentation requirements', 30, 0, 180, 1, 30.00, 1, '2025-09-03 17:36:57', '2025-09-03 17:36:57'),
(10, 'Private Pay', 'private_pay', NULL, NULL, NULL, NULL, 0, NULL, 'Basic service documentation', 30, 0, 480, 1, 80.00, 1, '2025-09-03 17:36:57', '2025-09-03 17:36:57'),
(11, 'Self Pay', 'private_pay', NULL, NULL, NULL, NULL, 0, NULL, 'Basic service documentation and payment tracking', 30, 0, 480, 1, 80.00, 1, '2025-09-03 17:40:07', '2025-09-03 17:40:07');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `payment_id` varchar(50) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','check','credit_card','bank_transfer','insurance','other') NOT NULL,
  `payment_date` date NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quality_assurance`
--

CREATE TABLE `quality_assurance` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `caregiver_id` int(11) NOT NULL,
  `supervisor_id` int(11) NOT NULL,
  `qa_type` enum('initial','routine','complaint_followup','random') NOT NULL,
  `visit_date` date NOT NULL,
  `service_quality_score` int(11) DEFAULT NULL,
  `client_satisfaction_score` int(11) DEFAULT NULL,
  `caregiver_performance_score` int(11) DEFAULT NULL,
  `documentation_compliance_score` int(11) DEFAULT NULL,
  `strengths_noted` text DEFAULT NULL,
  `areas_for_improvement` text DEFAULT NULL,
  `corrective_actions_required` text DEFAULT NULL,
  `follow_up_required` tinyint(1) DEFAULT 0,
  `follow_up_date` date DEFAULT NULL,
  `status` enum('completed','pending_followup','corrective_action_pending','closed') DEFAULT 'completed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_authorizations`
--

CREATE TABLE `service_authorizations` (
  `id` int(11) NOT NULL,
  `authorization_number` varchar(100) NOT NULL,
  `client_id` int(11) NOT NULL,
  `payer_type_id` int(11) NOT NULL,
  `service_type_id` int(11) NOT NULL,
  `authorized_by` varchar(200) DEFAULT NULL,
  `authorization_date` date NOT NULL,
  `effective_start_date` date NOT NULL,
  `effective_end_date` date NOT NULL,
  `authorized_visits_total` int(11) DEFAULT NULL,
  `authorized_visits_remaining` int(11) DEFAULT NULL,
  `authorized_hours_total` decimal(8,2) DEFAULT NULL,
  `authorized_hours_remaining` decimal(8,2) DEFAULT NULL,
  `max_visits_per_day` int(11) DEFAULT 1,
  `max_visits_per_week` int(11) DEFAULT NULL,
  `max_hours_per_visit` decimal(4,2) DEFAULT NULL,
  `max_hours_per_day` decimal(4,2) DEFAULT NULL,
  `max_hours_per_week` decimal(4,2) DEFAULT NULL,
  `allowed_days_of_week` varchar(20) DEFAULT NULL,
  `allowed_time_start` time DEFAULT NULL,
  `allowed_time_end` time DEFAULT NULL,
  `specific_caregiver_required` tinyint(1) DEFAULT 0,
  `required_caregiver_certifications` text DEFAULT NULL,
  `status` enum('pending','approved','denied','expired','cancelled') DEFAULT 'pending',
  `denial_reason` text DEFAULT NULL,
  `special_instructions` text DEFAULT NULL,
  `renewal_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_payer_rates`
--

CREATE TABLE `service_payer_rates` (
  `id` int(11) NOT NULL,
  `service_type_id` int(11) NOT NULL,
  `payer_type_id` int(11) NOT NULL,
  `rate_per_hour` decimal(10,2) NOT NULL,
  `rate_per_visit` decimal(10,2) DEFAULT NULL,
  `minimum_visit_minutes` int(11) DEFAULT 15,
  `maximum_visit_minutes` int(11) DEFAULT NULL,
  `billing_code` varchar(20) DEFAULT NULL,
  `billing_modifier` varchar(10) DEFAULT NULL,
  `billing_description` varchar(500) DEFAULT NULL,
  `requires_prior_auth` tinyint(1) DEFAULT 0,
  `requires_physician_order` tinyint(1) DEFAULT 0,
  `requires_care_plan` tinyint(1) DEFAULT 0,
  `effective_date` date DEFAULT NULL,
  `expiration_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `service_payer_rates`
--

INSERT INTO `service_payer_rates` (`id`, `service_type_id`, `payer_type_id`, `rate_per_hour`, `rate_per_visit`, `minimum_visit_minutes`, `maximum_visit_minutes`, `billing_code`, `billing_modifier`, `billing_description`, `requires_prior_auth`, `requires_physician_order`, `requires_care_plan`, `effective_date`, `expiration_date`, `is_active`, `created_at`) VALUES
(1, 1, 1, 22.50, NULL, 15, NULL, 'T1019', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(2, 2, 1, 18.00, NULL, 15, NULL, 'T1020', NULL, NULL, 0, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(3, 3, 1, 28.00, NULL, 15, NULL, 'T1999', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(4, 4, 1, 20.00, NULL, 15, NULL, 'T1021', NULL, NULL, 0, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(5, 5, 1, 25.00, NULL, 15, NULL, 'T2003', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(6, 6, 1, 42.00, NULL, 15, NULL, 'G0151', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(7, 7, 1, 52.00, NULL, 15, NULL, 'G0162', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(8, 1, 2, 19.75, NULL, 15, NULL, 'T1019', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(9, 2, 2, 16.50, NULL, 15, NULL, 'T1020', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(10, 3, 2, 24.00, NULL, 15, NULL, 'T1999', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(11, 4, 2, 18.50, NULL, 15, NULL, 'T1021', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(12, 5, 2, 22.50, NULL, 15, NULL, 'T2003', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(13, 6, 2, 38.00, NULL, 15, NULL, 'G0151', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(14, 7, 2, 48.00, NULL, 15, NULL, 'G0162', NULL, NULL, 1, 1, 0, NULL, NULL, 1, '2025-09-03 17:36:57'),
(15, 1, 6, 35.00, NULL, 60, NULL, 'SELF001', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:40:07'),
(16, 2, 6, 28.00, NULL, 60, NULL, 'SELF002', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:40:07'),
(17, 3, 6, 40.00, NULL, 30, NULL, 'SELF003', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:40:07'),
(18, 4, 6, 30.00, NULL, 60, NULL, 'SELF004', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:40:07'),
(19, 5, 6, 35.00, NULL, 30, NULL, 'SELF005', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:40:07'),
(20, 6, 6, 60.00, NULL, 45, NULL, 'SELF006', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:40:07'),
(21, 7, 6, 75.00, NULL, 45, NULL, 'SELF007', NULL, NULL, 0, 0, 0, NULL, NULL, 1, '2025-09-03 17:40:07');

-- --------------------------------------------------------

--
-- Table structure for table `service_types`
--

CREATE TABLE `service_types` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `base_rate` decimal(10,2) DEFAULT NULL,
  `billing_increment_minutes` int(11) DEFAULT 15,
  `requires_certification` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `service_types`
--

INSERT INTO `service_types` (`id`, `name`, `description`, `base_rate`, `billing_increment_minutes`, `requires_certification`, `is_active`, `created_at`) VALUES
(1, 'Personal Care', 'Assistance with daily living activities, bathing, dressing, grooming', 25.00, 15, 0, 1, '2025-09-03 17:27:12'),
(2, 'Companionship', 'Social interaction, conversation, light activities', 20.00, 30, 0, 1, '2025-09-03 17:27:12'),
(3, 'Medication Management', 'Medication reminders and administration assistance', 30.00, 15, 0, 1, '2025-09-03 17:27:12'),
(4, 'Light Housekeeping', 'Light cleaning, laundry, meal preparation', 22.00, 30, 0, 1, '2025-09-03 17:27:12'),
(5, 'Transportation', 'Medical appointments, grocery shopping, errands', 28.00, 30, 0, 1, '2025-09-03 17:27:12'),
(6, 'Physical Therapy', 'Therapeutic exercises and mobility assistance', 45.00, 15, 0, 1, '2025-09-03 17:27:12'),
(7, 'Nursing Care', 'Medical care, wound care, health monitoring', 55.00, 15, 0, 1, '2025-09-03 17:27:12');

-- --------------------------------------------------------

--
-- Table structure for table `sms_agency_numbers`
--

CREATE TABLE `sms_agency_numbers` (
  `id` int(11) NOT NULL,
  `agency_id` int(11) DEFAULT NULL,
  `phone_e164` varchar(20) NOT NULL,
  `label` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sms_agency_numbers`
--

INSERT INTO `sms_agency_numbers` (`id`, `agency_id`, `phone_e164`, `label`, `created_at`) VALUES
(1, NULL, '+18555723497', 'Idaho Sky main line', '2025-09-15 20:26:21'),
(2, NULL, '12089133007', 'Main Idaho Sky SMS Local Number', '2025-09-16 00:32:33');

-- --------------------------------------------------------

--
-- Table structure for table `sms_messages`
--

CREATE TABLE `sms_messages` (
  `id` bigint(20) NOT NULL,
  `caregiver_id` int(11) DEFAULT NULL,
  `from_number` varchar(20) NOT NULL,
  `to_number` varchar(20) NOT NULL,
  `direction` enum('outbound','inbound') NOT NULL,
  `body` text NOT NULL,
  `provider_sid` varchar(64) DEFAULT NULL,
  `status` varchar(32) DEFAULT NULL,
  `error_code` varchar(16) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sms_messages`
--

INSERT INTO `sms_messages` (`id`, `caregiver_id`, `from_number`, `to_number`, `direction`, `body`, `provider_sid`, `status`, `error_code`, `created_at`) VALUES
(1, NULL, '+18555723497', '+12089201405', 'outbound', 'Test message from CareConnect', 'SM411e25132c92ca9fd5c6dccc8c54646f', 'undelivered', '30032', '2025-09-15 20:58:23'),
(2, NULL, '+12089201405', '+12089133007', 'inbound', 'this is a test first message from my cell to the system', NULL, 'received', NULL, '2025-09-15 21:48:15'),
(3, NULL, '+12089201405', '+12089133007', 'inbound', 'this is message 2', NULL, 'received', NULL, '2025-09-15 21:49:27');

-- --------------------------------------------------------

--
-- Table structure for table `sms_opt_outs`
--

CREATE TABLE `sms_opt_outs` (
  `id` bigint(20) NOT NULL,
  `phone_e164` varchar(20) NOT NULL,
  `reason` varchar(64) DEFAULT 'STOP',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sms_whitelist`
--

CREATE TABLE `sms_whitelist` (
  `id` bigint(20) NOT NULL,
  `phone_e164` varchar(20) NOT NULL,
  `label` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sms_whitelist`
--

INSERT INTO `sms_whitelist` (`id`, `phone_e164`, `label`, `created_at`) VALUES
(1, '12082670540', NULL, '2025-09-16 00:20:47'),
(2, '19724396853', NULL, '2025-09-16 00:21:03'),
(4, '12084080079', NULL, '2025-09-16 00:21:37');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('string','number','boolean','json') DEFAULT 'string',
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`, `updated_at`, `updated_by`) VALUES
(1, 'company_name', 'Idaho Sky In-Home Care', 'string', 'Company name for invoices and reports', 1, '2025-09-15 17:25:13', NULL),
(2, 'company_address', '739 Curless Rd, Bonners Ferry, ID 83805', 'string', 'Company address', 1, '2025-09-15 17:25:13', NULL),
(3, 'company_phone', '208.408.0079', 'string', 'Main company phone number', 1, '2025-09-15 17:25:13', NULL),
(4, 'company_email', 'inhomecare@idahosky.com', 'string', 'Main company email', 1, '2025-09-15 17:25:13', NULL),
(5, 'default_tax_rate', '0', 'number', 'Default tax rate for invoices', 0, '2025-09-15 17:25:13', NULL),
(6, 'invoice_due_days', 'Net 30 days', 'number', 'Default days until invoice is due', 0, '2025-09-15 17:25:13', NULL),
(7, 'max_daily_hours', '12', 'number', 'Maximum hours a caregiver can work per day', 0, '2025-09-03 17:27:12', NULL),
(8, 'notification_emails', 'admin@careconnect.com', 'string', 'Email addresses for system notifications', 0, '2025-09-03 17:27:12', NULL),
(9, 'self_pay_discount_percentage', '0', 'number', 'Discount percentage for self-pay clients', 0, '2025-09-03 17:40:07', NULL),
(10, 'self_pay_payment_terms', 'Payment due upon service completion', 'string', 'Payment terms for self-pay clients', 1, '2025-09-03 17:40:07', NULL),
(11, 'self_pay_late_fee', '25.00', 'number', 'Late fee for overdue self-pay invoices', 0, '2025-09-03 17:40:07', NULL),
(12, 'self_pay_payment_methods', 'Cash, Check, Credit Card, Bank Transfer', 'string', 'Accepted payment methods for self-pay', 1, '2025-09-03 17:40:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `time_clock`
--

CREATE TABLE `time_clock` (
  `id` int(11) NOT NULL,
  `caregiver_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `clock_in` datetime NOT NULL,
  `clock_out` datetime DEFAULT NULL,
  `total_hours` decimal(5,2) DEFAULT NULL,
  `overtime_hours` decimal(5,2) DEFAULT NULL,
  `status` enum('clocked_in','clocked_out','approved') DEFAULT 'clocked_in',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','caregiver','client','family') NOT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  `failed_login_attempts` int(11) DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `first_name`, `last_name`, `phone`, `password`, `role`, `status`, `created_at`, `updated_at`, `last_login`, `failed_login_attempts`, `locked_until`) VALUES
(1, 'admin', 'inhomecare@idahosky.com', NULL, NULL, NULL, 'xnickolasx1', 'admin', 'active', '2025-09-03 17:27:12', '2025-09-14 23:12:27', '2025-09-12 16:11:37', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `visit_documentation`
--

CREATE TABLE `visit_documentation` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `vitals_taken` tinyint(1) DEFAULT 0,
  `vitals_blood_pressure` varchar(20) DEFAULT NULL,
  `vitals_pulse` int(11) DEFAULT NULL,
  `vitals_temperature` decimal(4,1) DEFAULT NULL,
  `vitals_weight` decimal(5,1) DEFAULT NULL,
  `personal_care_provided` text DEFAULT NULL,
  `medication_assistance` text DEFAULT NULL,
  `mobility_assistance` text DEFAULT NULL,
  `safety_concerns_noted` text DEFAULT NULL,
  `client_mood` varchar(100) DEFAULT NULL,
  `client_mobility` varchar(100) DEFAULT NULL,
  `client_cognitive_status` varchar(100) DEFAULT NULL,
  `pain_level_1_to_10` int(11) DEFAULT NULL,
  `family_notified` tinyint(1) DEFAULT 0,
  `family_concerns` text DEFAULT NULL,
  `infection_control_followed` tinyint(1) DEFAULT 1,
  `safety_protocols_followed` tinyint(1) DEFAULT 1,
  `privacy_maintained` tinyint(1) DEFAULT 1,
  `reviewed_by` int(11) DEFAULT NULL,
  `review_date` datetime DEFAULT NULL,
  `review_notes` text DEFAULT NULL,
  `approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `visit_tasks`
--

CREATE TABLE `visit_tasks` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `task_name` varchar(200) NOT NULL,
  `task_description` text DEFAULT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `completion_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_user` (`user_id`),
  ADD KEY `idx_activity_date` (`created_at`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointment_id` (`appointment_id`),
  ADD KEY `service_type_id` (`service_type_id`),
  ADD KEY `cancelled_by` (`cancelled_by`),
  ADD KEY `idx_appointment_date` (`scheduled_date`),
  ADD KEY `idx_appointment_status` (`status`),
  ADD KEY `idx_client_appointments` (`client_id`,`scheduled_date`),
  ADD KEY `idx_caregiver_appointments` (`caregiver_id`,`scheduled_date`),
  ADD KEY `idx_appointments_date_status` (`scheduled_date`,`status`),
  ADD KEY `idx_appointment_auth` (`authorization_id`),
  ADD KEY `idx_appointment_payer` (`payer_type_id`),
  ADD KEY `idx_appointment_claim_status` (`claim_status`);

--
-- Indexes for table `caregivers`
--
ALTER TABLE `caregivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `caregiver_id` (`caregiver_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_caregiver_id` (`caregiver_id`),
  ADD KEY `idx_caregiver_status` (`status`),
  ADD KEY `idx_caregiver_name` (`last_name`,`first_name`);

--
-- Indexes for table `caregiver_availability`
--
ALTER TABLE `caregiver_availability`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_caregiver_day` (`caregiver_id`,`day_of_week`);

--
-- Indexes for table `care_plans`
--
ALTER TABLE `care_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_care_plan_client` (`client_id`),
  ADD KEY `idx_care_plan_review` (`next_review_due`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `client_id` (`client_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_client_id` (`client_id`),
  ADD KEY `idx_client_status` (`status`),
  ADD KEY `idx_client_name` (`last_name`,`first_name`);

--
-- Indexes for table `client_assessments`
--
ALTER TABLE `client_assessments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_assessment_client` (`client_id`);

--
-- Indexes for table `client_contacts`
--
ALTER TABLE `client_contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `client_payers`
--
ALTER TABLE `client_payers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payer_type_id` (`payer_type_id`),
  ADD KEY `idx_client_payer` (`client_id`,`payer_type_id`),
  ADD KEY `idx_va_file` (`va_file_number`),
  ADD KEY `idx_medicaid_id` (`medicaid_id`);

--
-- Indexes for table `client_service_plans`
--
ALTER TABLE `client_service_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `service_type_id` (`service_type_id`);

--
-- Indexes for table `compliance_tracking`
--
ALTER TABLE `compliance_tracking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `responsible_person` (`responsible_person`),
  ADD KEY `idx_compliance_type` (`compliance_type`),
  ADD KEY `idx_compliance_due` (`next_compliance_due`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_related_record` (`related_table`,`related_id`),
  ADD KEY `idx_document_type` (`document_type`),
  ADD KEY `idx_expiry_date` (`expiry_date`);

--
-- Indexes for table `email_automation_rules`
--
ALTER TABLE `email_automation_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_automation_trigger` (`trigger_event`),
  ADD KEY `idx_automation_active` (`is_active`);

--
-- Indexes for table `email_config`
--
ALTER TABLE `email_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_email` (`to_email`(250)),
  ADD KEY `idx_log_status` (`status`),
  ADD KEY `idx_log_date` (`sent_at`),
  ADD KEY `idx_log_recipient` (`recipient_type`,`recipient_id`);

--
-- Indexes for table `email_preferences`
--
ALTER TABLE `email_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_user_email` (`user_id`,`email_address`),
  ADD UNIQUE KEY `idx_client_email` (`client_id`,`email_address`),
  ADD UNIQUE KEY `idx_caregiver_email` (`caregiver_id`,`email_address`),
  ADD KEY `idx_unsubscribe_token` (`unsubscribe_token`);

--
-- Indexes for table `email_queue`
--
ALTER TABLE `email_queue`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_queue_status` (`status`),
  ADD KEY `idx_queue_priority` (`priority`),
  ADD KEY `idx_queue_related` (`related_table`,`related_id`),
  ADD KEY `idx_queue_recipient` (`recipient_type`,`recipient_id`);

--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `template_code` (`template_code`);

--
-- Indexes for table `incident_reports`
--
ALTER TABLE `incident_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `caregiver_id` (`caregiver_id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `reported_by` (`reported_by`),
  ADD KEY `idx_incident_client` (`client_id`),
  ADD KEY `idx_incident_date` (`incident_date`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`),
  ADD KEY `idx_invoice_client` (`client_id`),
  ADD KEY `idx_invoice_status` (`status`),
  ADD KEY `idx_invoice_due_date` (`due_date`),
  ADD KEY `idx_invoice_template` (`template_id`);

--
-- Indexes for table `invoice_emails`
--
ALTER TABLE `invoice_emails`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_invoice_email` (`invoice_id`),
  ADD KEY `idx_invoice_email_type` (`email_type`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `service_type_id` (`service_type_id`);

--
-- Indexes for table `invoice_templates`
--
ALTER TABLE `invoice_templates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_template_client` (`client_id`),
  ADD KEY `idx_template_active` (`is_active`);

--
-- Indexes for table `invoice_template_items`
--
ALTER TABLE `invoice_template_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `template_id` (`template_id`);

--
-- Indexes for table `medications`
--
ALTER TABLE `medications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_medication_client` (`client_id`);

--
-- Indexes for table `medication_administration`
--
ALTER TABLE `medication_administration`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medication_id` (`medication_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `caregiver_id` (`caregiver_id`),
  ADD KEY `idx_mar_date` (`scheduled_time`);

--
-- Indexes for table `payer_types`
--
ALTER TABLE `payer_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_id` (`payment_id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_payment_client` (`client_id`),
  ADD KEY `idx_payment_date` (`payment_date`);

--
-- Indexes for table `quality_assurance`
--
ALTER TABLE `quality_assurance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supervisor_id` (`supervisor_id`),
  ADD KEY `idx_qa_client` (`client_id`),
  ADD KEY `idx_qa_caregiver` (`caregiver_id`);

--
-- Indexes for table `service_authorizations`
--
ALTER TABLE `service_authorizations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `authorization_number` (`authorization_number`),
  ADD KEY `payer_type_id` (`payer_type_id`),
  ADD KEY `service_type_id` (`service_type_id`),
  ADD KEY `idx_auth_client` (`client_id`),
  ADD KEY `idx_auth_dates` (`effective_start_date`,`effective_end_date`),
  ADD KEY `idx_auth_status` (`status`);

--
-- Indexes for table `service_payer_rates`
--
ALTER TABLE `service_payer_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_service_payer` (`service_type_id`,`payer_type_id`),
  ADD KEY `payer_type_id` (`payer_type_id`),
  ADD KEY `idx_service_payer_active` (`service_type_id`,`payer_type_id`,`is_active`);

--
-- Indexes for table `service_types`
--
ALTER TABLE `service_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_agency_numbers`
--
ALTER TABLE `sms_agency_numbers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_e164` (`phone_e164`);

--
-- Indexes for table `sms_messages`
--
ALTER TABLE `sms_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_opt_outs`
--
ALTER TABLE `sms_opt_outs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_e164` (`phone_e164`);

--
-- Indexes for table `sms_whitelist`
--
ALTER TABLE `sms_whitelist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_e164` (`phone_e164`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `time_clock`
--
ALTER TABLE `time_clock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `caregiver_id` (`caregiver_id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `idx_time_clock_date` (`clock_in`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visit_documentation`
--
ALTER TABLE `visit_documentation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviewed_by` (`reviewed_by`),
  ADD KEY `idx_visit_doc_appointment` (`appointment_id`);

--
-- Indexes for table `visit_tasks`
--
ALTER TABLE `visit_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `caregivers`
--
ALTER TABLE `caregivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `caregiver_availability`
--
ALTER TABLE `caregiver_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `care_plans`
--
ALTER TABLE `care_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `client_assessments`
--
ALTER TABLE `client_assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_contacts`
--
ALTER TABLE `client_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_payers`
--
ALTER TABLE `client_payers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_service_plans`
--
ALTER TABLE `client_service_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `compliance_tracking`
--
ALTER TABLE `compliance_tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_automation_rules`
--
ALTER TABLE `email_automation_rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `email_config`
--
ALTER TABLE `email_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_preferences`
--
ALTER TABLE `email_preferences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_queue`
--
ALTER TABLE `email_queue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `incident_reports`
--
ALTER TABLE `incident_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `invoice_emails`
--
ALTER TABLE `invoice_emails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `invoice_templates`
--
ALTER TABLE `invoice_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoice_template_items`
--
ALTER TABLE `invoice_template_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `medications`
--
ALTER TABLE `medications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medication_administration`
--
ALTER TABLE `medication_administration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payer_types`
--
ALTER TABLE `payer_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quality_assurance`
--
ALTER TABLE `quality_assurance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_authorizations`
--
ALTER TABLE `service_authorizations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_payer_rates`
--
ALTER TABLE `service_payer_rates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `service_types`
--
ALTER TABLE `service_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sms_agency_numbers`
--
ALTER TABLE `sms_agency_numbers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sms_messages`
--
ALTER TABLE `sms_messages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sms_opt_outs`
--
ALTER TABLE `sms_opt_outs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sms_whitelist`
--
ALTER TABLE `sms_whitelist`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `time_clock`
--
ALTER TABLE `time_clock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `visit_documentation`
--
ALTER TABLE `visit_documentation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `visit_tasks`
--
ALTER TABLE `visit_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
