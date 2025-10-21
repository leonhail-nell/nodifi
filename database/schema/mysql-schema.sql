/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `action_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `action_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actionable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actionable_id` bigint unsigned NOT NULL,
  `target_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned DEFAULT NULL,
  `fields` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'running',
  `exception` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `original` mediumtext COLLATE utf8mb4_unicode_ci,
  `changes` mediumtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `action_events_actionable_type_actionable_id_index` (`actionable_type`,`actionable_id`),
  KEY `action_events_target_type_target_id_index` (`target_type`,`target_id`),
  KEY `action_events_batch_id_model_type_model_id_index` (`batch_id`,`model_type`,`model_id`),
  KEY `action_events_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `addressables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addressables` (
  `address_id` bigint unsigned NOT NULL,
  `addressable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `addressable_id` bigint unsigned NOT NULL,
  KEY `addressables_addressable_type_addressable_id_index` (`addressable_type`,`addressable_id`),
  KEY `addressables_address_id_foreign` (`address_id`),
  CONSTRAINT `addressables_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `street_number` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `street_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `street_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `suburb` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postcode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_id` bigint unsigned DEFAULT NULL,
  `lender` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_application_id_foreign` (`application_id`),
  KEY `addresses_location_id_foreign` (`location_id`),
  CONSTRAINT `addresses_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `addresses_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `amortisation_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `amortisation_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `loan_id` bigint unsigned DEFAULT NULL,
  `calculator_id` bigint unsigned DEFAULT NULL,
  `payment_date` date NOT NULL,
  `period` int unsigned NOT NULL,
  `principal` double NOT NULL DEFAULT '0',
  `interest` double NOT NULL DEFAULT '0',
  `remaining_principal` double NOT NULL DEFAULT '0',
  `running_balance` double NOT NULL DEFAULT '0',
  `amount` double NOT NULL DEFAULT '0',
  `additional_payment_amount` double NOT NULL DEFAULT '0',
  `additional_payment_includes_regular` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `amortisation_schedules_calculator_id_foreign` (`calculator_id`),
  KEY `amortisation_schedules_loan_id_foreign` (`loan_id`),
  CONSTRAINT `amortisation_schedules_calculator_id_foreign` FOREIGN KEY (`calculator_id`) REFERENCES `calculators` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `amortisation_schedules_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `create` tinyint NOT NULL DEFAULT '0',
  `read` tinyint NOT NULL DEFAULT '0',
  `update` tinyint NOT NULL DEFAULT '0',
  `delete` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_permissions_application_id_foreign` (`application_id`),
  KEY `application_permissions_user_id_foreign` (`user_id`),
  CONSTRAINT `application_permissions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `application_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_quotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_quotes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `loan_calculator_id` bigint unsigned DEFAULT NULL,
  `lender_comparison_id` bigint unsigned DEFAULT NULL,
  `lender_id` bigint unsigned DEFAULT NULL,
  `lender_other` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_quotes_loan_calculator_id_foreign` (`loan_calculator_id`),
  KEY `application_quotes_lender_comparison_id_foreign` (`lender_comparison_id`),
  KEY `application_quotes_lender_id_foreign` (`lender_id`),
  KEY `application_quotes_application_id_foreign` (`application_id`),
  CONSTRAINT `application_quotes_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `application_quotes_lender_comparison_id_foreign` FOREIGN KEY (`lender_comparison_id`) REFERENCES `quote_settings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `application_quotes_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `application_quotes_loan_calculator_id_foreign` FOREIGN KEY (`loan_calculator_id`) REFERENCES `calculators` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `application_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_user` (
  `application_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `person_id` bigint unsigned DEFAULT NULL,
  `fact_find_enabled` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `application_user_application_id_foreign` (`application_id`),
  KEY `application_user_user_id_foreign` (`user_id`),
  KEY `application_user_people_id_foreign` (`person_id`),
  CONSTRAINT `application_user_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `application_user_people_id_foreign` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`),
  CONSTRAINT `application_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `group_id` bigint unsigned DEFAULT NULL,
  `owner_user_id` bigint unsigned DEFAULT NULL,
  `clone` tinyint NOT NULL DEFAULT '0',
  `source_application_id` bigint unsigned DEFAULT NULL,
  `meta_data` text COLLATE utf8mb4_unicode_ci,
  `tnf` tinyint(1) DEFAULT NULL,
  `hybrid_tnf` tinyint(1) DEFAULT NULL,
  `source_external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `engagement_external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `edited` tinyint NOT NULL DEFAULT '0',
  `locked` tinyint NOT NULL DEFAULT '0',
  `fact_find_locked` tinyint(1) NOT NULL DEFAULT '0',
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stage` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `credit_officer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `settlement_officer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `settlement_date` date DEFAULT NULL,
  `approval_date` date DEFAULT NULL,
  `closed_date` date DEFAULT NULL,
  `submitted_to_assister_date` date DEFAULT NULL,
  `submitted_to_lender_date` date DEFAULT NULL,
  `approval_condition` text COLLATE utf8mb4_unicode_ci,
  `settlement_docs_req` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `archived_at` timestamp NULL DEFAULT NULL,
  `credit_officer_user_id` bigint unsigned DEFAULT NULL,
  `closed_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender` json DEFAULT NULL,
  `notes` longtext COLLATE utf8mb4_unicode_ci,
  `referred_by_id` bigint unsigned DEFAULT NULL,
  `referred_to_id` bigint unsigned DEFAULT NULL,
  `actual_early_payout_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applications_guid_unique` (`guid`),
  KEY `applications_group_id_foreign` (`group_id`),
  KEY `applications_owner_user_id_foreign` (`owner_user_id`),
  KEY `applications_credit_officer_user_id_foreign` (`credit_officer_user_id`),
  KEY `applications_referred_by_id_foreign` (`referred_by_id`),
  KEY `applications_referred_to_id_foreign` (`referred_to_id`),
  CONSTRAINT `applications_credit_officer_user_id_foreign` FOREIGN KEY (`credit_officer_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `applications_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `applications_owner_user_id_foreign` FOREIGN KEY (`owner_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `applications_referred_by_id_foreign` FOREIGN KEY (`referred_by_id`) REFERENCES `users` (`id`),
  CONSTRAINT `applications_referred_to_id_foreign` FOREIGN KEY (`referred_to_id`) REFERENCES `referral_hubs` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `assetables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assetables` (
  `asset_id` bigint unsigned NOT NULL,
  `assetable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `assetable_id` bigint unsigned NOT NULL,
  KEY `assetables_assetable_type_assetable_id_index` (`assetable_type`,`assetable_id`),
  KEY `assetables_asset_id_foreign` (`asset_id`),
  CONSTRAINT `assetables_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `asset_description` text COLLATE utf8mb4_unicode_ci,
  `asset_value` double DEFAULT NULL,
  `bank_account_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_number` varchar(18) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bsb_number` varchar(18) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `being_refinanced` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `being_sold_traded` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `covered_by_insurance` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_other` text COLLATE utf8mb4_unicode_ci,
  `financial_institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `make` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year_of_manufacture` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assets_application_id_foreign` (`application_id`),
  KEY `assets_address_id_foreign` (`address_id`),
  CONSTRAINT `assets_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `assets_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `assister_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assister_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `assister_id` bigint unsigned NOT NULL,
  `active` tinyint DEFAULT '0',
  `external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assister_submissions_application_id_foreign` (`application_id`),
  KEY `assister_submissions_assister_id_foreign` (`assister_id`),
  CONSTRAINT `assister_submissions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `assister_submissions_assister_id_foreign` FOREIGN KEY (`assister_id`) REFERENCES `assisters` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `assisters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assisters` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `assisters_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bank_statement_callbacks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_statement_callbacks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bank_statement_request_id` bigint unsigned DEFAULT NULL,
  `referral_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `raw_data` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bank_statement_callbacks_bank_statement_request_id_foreign` (`bank_statement_request_id`),
  CONSTRAINT `bank_statement_callbacks_bank_statement_request_id_foreign` FOREIGN KEY (`bank_statement_request_id`) REFERENCES `bank_statement_requests` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bank_statement_request_business_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_statement_request_business_subjects` (
  `bank_statement_request_id` bigint unsigned NOT NULL,
  `business_id` bigint unsigned NOT NULL,
  KEY `bank_statement_business_subject_foreign_key_to_request` (`bank_statement_request_id`),
  KEY `bank_statement_business_subject_foreign_key_to_business` (`business_id`),
  CONSTRAINT `bank_statement_business_subject_foreign_key_to_business` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `bank_statement_business_subject_foreign_key_to_request` FOREIGN KEY (`bank_statement_request_id`) REFERENCES `bank_statement_requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bank_statement_request_individual_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_statement_request_individual_subjects` (
  `bank_statement_request_id` bigint unsigned NOT NULL,
  `person_id` bigint unsigned NOT NULL,
  KEY `bank_statement_individual_subject_foreign_key_to_request` (`bank_statement_request_id`),
  KEY `bank_statement_individual_subject_foreign_key_to_people` (`person_id`),
  CONSTRAINT `bank_statement_individual_subject_foreign_key_to_people` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `bank_statement_individual_subject_foreign_key_to_request` FOREIGN KEY (`bank_statement_request_id`) REFERENCES `bank_statement_requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bank_statement_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_statement_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `recipient_id` bigint unsigned NOT NULL,
  `is_revoked` tinyint(1) NOT NULL DEFAULT '0',
  `via_sms` tinyint(1) NOT NULL DEFAULT '0',
  `expires_at` timestamp NOT NULL,
  `statement_period` int NOT NULL DEFAULT '90',
  `request_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Individual',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bank_statement_requests_application_id_foreign` (`application_id`),
  KEY `bank_statement_requests_recipient_id_foreign` (`recipient_id`),
  CONSTRAINT `bank_statement_requests_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `bank_statement_requests_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `people` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bid_lenders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bid_lenders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bid_id` bigint unsigned NOT NULL,
  `lender_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_logo_class` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_term` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_frequency` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Monthly',
  `loan_term_months` int DEFAULT NULL,
  `balloon_amount` decimal(10,2) DEFAULT NULL,
  `rate_range_from` decimal(10,2) DEFAULT NULL,
  `rate_range_to` decimal(10,2) DEFAULT NULL,
  `payment_range_from` decimal(10,2) DEFAULT NULL,
  `payment_range_to` decimal(10,2) DEFAULT NULL,
  `required_loan_amount` decimal(10,2) DEFAULT NULL,
  `loan_fees_amount` decimal(10,2) DEFAULT NULL,
  `total_loan_amount` decimal(10,2) DEFAULT NULL,
  `total_cost_range_from` decimal(10,2) DEFAULT NULL,
  `total_cost_range_to` decimal(10,2) DEFAULT NULL,
  `brokerage_commission_from` decimal(10,2) DEFAULT NULL,
  `brokerage_commission_to` decimal(10,2) DEFAULT NULL,
  `origination_fee` decimal(10,2) DEFAULT NULL,
  `establishment_fee` decimal(10,2) DEFAULT NULL,
  `risk_fee` decimal(10,2) DEFAULT NULL,
  `ppsr_fee` decimal(10,2) DEFAULT NULL,
  `monthly_account_fee` decimal(10,2) DEFAULT NULL,
  `payment_terms` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_rate` decimal(4,2) DEFAULT NULL,
  `customer_rate` decimal(4,2) DEFAULT NULL,
  `brokerage_commission` decimal(10,2) DEFAULT NULL,
  `total_commission` decimal(10,2) DEFAULT NULL,
  `monthly_payment` decimal(10,2) DEFAULT NULL,
  `regular_repayment` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bid_lenders_bid_id_foreign` (`bid_id`),
  CONSTRAINT `bid_lenders_bid_id_foreign` FOREIGN KEY (`bid_id`) REFERENCES `bids` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bids`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bids` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `application_id` bigint unsigned DEFAULT NULL,
  `document_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recommendation_cost` text COLLATE utf8mb4_unicode_ci,
  `recommendation_priorities` text COLLATE utf8mb4_unicode_ci,
  `recommendation_needs_objectives` text COLLATE utf8mb4_unicode_ci,
  `recommendation_circumstances` text COLLATE utf8mb4_unicode_ci,
  `recommendation_other` text COLLATE utf8mb4_unicode_ci,
  `alternative_summary` text COLLATE utf8mb4_unicode_ci,
  `client_lender_preference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `why_this_lender` text COLLATE utf8mb4_unicode_ci,
  `client_budgeted_monthly_repayment` int unsigned DEFAULT NULL,
  `client_additional_payments` text COLLATE utf8mb4_unicode_ci,
  `client_settlement` text COLLATE utf8mb4_unicode_ci,
  `customer_priorities_ratings` text COLLATE utf8mb4_unicode_ci,
  `other_priorities` text COLLATE utf8mb4_unicode_ci,
  `referral_fee_payment` tinyint(1) DEFAULT NULL,
  `referral_partner_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referral_fee_estimate` decimal(10,2) DEFAULT NULL,
  `referral_fee_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_found_asset` tinyint unsigned DEFAULT NULL,
  `asset_preference_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tmd_client_fit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tmd_client_recommendation_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tmd_client_recommendation_reason_other` text COLLATE utf8mb4_unicode_ci,
  `has_changing_circumstances` tinyint(1) DEFAULT NULL COMMENT 'Does any party to this application expect any changes to their financial circumstances in the foreseeable future that may affect their ability to repay this loan?',
  `changing_circumstances_details` text COLLATE utf8mb4_unicode_ci,
  `document_sent_at` datetime DEFAULT NULL,
  `document_signed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bids_application_id_foreign` (`application_id`),
  CONSTRAINT `bids_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `boxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `boxes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `folder` bigint DEFAULT NULL,
  `b2c_folder` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `boxes_application_id_foreign` (`application_id`),
  CONSTRAINT `boxes_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `broker_acknowledgements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `broker_acknowledgements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `person_id` bigint unsigned NOT NULL,
  `lender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Current',
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `signed_at` datetime DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `business_commercial_scenario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `business_commercial_scenario` (
  `commercial_scenario_id` bigint unsigned NOT NULL,
  `business_id` bigint unsigned NOT NULL,
  UNIQUE KEY `commercial_scenario_business_unique_constraint` (`commercial_scenario_id`,`business_id`),
  KEY `business_commercial_scenario_business_id_foreign` (`business_id`),
  CONSTRAINT `business_commercial_scenario_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `business_commercial_scenario_commercial_scenario_id_foreign` FOREIGN KEY (`commercial_scenario_id`) REFERENCES `commercial_scenarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `businesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `businesses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_legal_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `abn_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_abn` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acn_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_acn` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registered_business_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nature_of_business` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_registered_abn` date DEFAULT NULL,
  `date_registered_gst` date DEFAULT NULL,
  `gst_registered` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deposit_available` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_tax_return_available` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cash_flow_forecast_available` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender` json DEFAULT NULL,
  `anzsic_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `trust_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `businesses_application_id_foreign` (`application_id`),
  KEY `businesses_external_reference_index` (`external_reference`),
  CONSTRAINT `businesses_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `calculatables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `calculatables` (
  `calculator_id` bigint unsigned NOT NULL,
  `calculatable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `calculatable_id` bigint unsigned NOT NULL,
  KEY `calculatables_calculatable_type_calculatable_id_index` (`calculatable_type`,`calculatable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `calculations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `calculations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `application_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `application_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_loan_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_amount` double DEFAULT NULL,
  `primary_applicant_id` bigint unsigned DEFAULT NULL,
  `primary_applicant_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `calculations_application_id_foreign` (`application_id`),
  KEY `calculations_primary_applicant_type_primary_applicant_id_index` (`primary_applicant_type`,`primary_applicant_id`),
  CONSTRAINT `calculations_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `calculators`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `calculators` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aggregate_children` json DEFAULT NULL,
  `input` json DEFAULT NULL,
  `data_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `calculators_application_id_foreign` (`application_id`),
  KEY `calculators_user_id_foreign` (`user_id`),
  CONSTRAINT `calculators_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`),
  CONSTRAINT `calculators_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `client_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client_group` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `group_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_enquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `primary_bank_id` bigint unsigned DEFAULT NULL,
  `initial_requirements` text COLLATE utf8mb4_unicode_ci,
  `customer_background` text COLLATE utf8mb4_unicode_ci,
  `business_strategy` text COLLATE utf8mb4_unicode_ci,
  `management_experience` text COLLATE utf8mb4_unicode_ci,
  `number_of_employees` int DEFAULT NULL,
  `tenure_with_primary_bank` int DEFAULT NULL,
  `other_bank` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_lenders` text COLLATE utf8mb4_unicode_ci,
  `ato_conduct` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `financial_conduct` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commercial_enquiries_application_id_foreign` (`application_id`),
  KEY `commercial_enquiries_primary_bank_id_foreign` (`primary_bank_id`),
  CONSTRAINT `commercial_enquiries_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `commercial_enquiries_primary_bank_id_foreign` FOREIGN KEY (`primary_bank_id`) REFERENCES `lenders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_enquiry_lender`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_enquiry_lender` (
  `lender_id` bigint unsigned NOT NULL,
  `commercial_enquiry_id` bigint unsigned NOT NULL,
  KEY `commercial_enquiry_lender_commercial_enquiry_id_foreign` (`commercial_enquiry_id`),
  KEY `commercial_enquiry_lender_lender_id_foreign` (`lender_id`),
  CONSTRAINT `commercial_enquiry_lender_commercial_enquiry_id_foreign` FOREIGN KEY (`commercial_enquiry_id`) REFERENCES `commercial_enquiries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commercial_enquiry_lender_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_scenario_entities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_scenario_entities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `commercial_scenario_id` bigint unsigned NOT NULL,
  `business_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commercial_scenario_entities_commercial_scenario_id_foreign` (`commercial_scenario_id`),
  KEY `commercial_scenario_entities_business_id_foreign` (`business_id`),
  CONSTRAINT `commercial_scenario_entities_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commercial_scenario_entities_commercial_scenario_id_foreign` FOREIGN KEY (`commercial_scenario_id`) REFERENCES `commercial_scenarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_scenario_facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_scenario_facilities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `commercial_scenario_entity_id` bigint unsigned NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'New',
  `use_of_funds` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `existing_lender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'other',
  `proposed_lender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'other',
  `existing_product` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Other',
  `proposed_product` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Other',
  `existing_amount_financed` double NOT NULL DEFAULT '0',
  `proposed_amount_financed` double NOT NULL DEFAULT '0',
  `existing_term` int NOT NULL DEFAULT '60',
  `proposed_term` int NOT NULL DEFAULT '60',
  `existing_repayment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Interest Only',
  `proposed_repayment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Interest Only',
  `existing_interest_rate` double NOT NULL DEFAULT '0',
  `proposed_interest_rate` double NOT NULL DEFAULT '0',
  `existing_interest_rate_buffer` double NOT NULL DEFAULT '0',
  `proposed_interest_rate_buffer` double NOT NULL DEFAULT '0',
  `existing_loan_reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `existing_has_manual_repayments_calculation` tinyint(1) NOT NULL DEFAULT '0',
  `proposed_has_manual_repayments_calculation` tinyint(1) NOT NULL DEFAULT '0',
  `existing_manual_monthly_repayment` double NOT NULL DEFAULT '0',
  `proposed_manual_monthly_repayment` double NOT NULL DEFAULT '0',
  `existing_manual_annual_repayment` double NOT NULL DEFAULT '0',
  `proposed_manual_annual_repayment` double NOT NULL DEFAULT '0',
  `existing_manual_buffered_monthly_repayment` double NOT NULL DEFAULT '0',
  `proposed_manual_buffered_monthly_repayment` double NOT NULL DEFAULT '0',
  `existing_manual_buffered_annual_repayment` double NOT NULL DEFAULT '0',
  `proposed_manual_buffered_annual_repayment` double NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `facilities_entity` (`commercial_scenario_entity_id`),
  CONSTRAINT `facilities_entity` FOREIGN KEY (`commercial_scenario_entity_id`) REFERENCES `commercial_scenario_entities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_scenario_facilities_securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_scenario_facilities_securities` (
  `commercial_scenario_facility_id` bigint unsigned NOT NULL,
  `commercial_scenario_security_id` bigint unsigned NOT NULL,
  KEY `facilities_securities_facility` (`commercial_scenario_facility_id`),
  KEY `facilities_securities_security` (`commercial_scenario_security_id`),
  CONSTRAINT `facilities_securities_facility` FOREIGN KEY (`commercial_scenario_facility_id`) REFERENCES `commercial_scenario_facilities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `facilities_securities_security` FOREIGN KEY (`commercial_scenario_security_id`) REFERENCES `commercial_scenario_securities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_scenario_securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_scenario_securities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `commercial_scenario_id` bigint unsigned NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `comments` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commercial_scenario_securities_commercial_scenario_id_foreign` (`commercial_scenario_id`),
  CONSTRAINT `commercial_scenario_securities_commercial_scenario_id_foreign` FOREIGN KEY (`commercial_scenario_id`) REFERENCES `commercial_scenarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_scenario_securities_owners_businesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_scenario_securities_owners_businesses` (
  `commercial_scenario_security_id` bigint unsigned NOT NULL,
  `business_id` bigint unsigned NOT NULL,
  KEY `businesses_foreign_key_to_scenario` (`commercial_scenario_security_id`),
  KEY `foreign_key_to_business` (`business_id`),
  CONSTRAINT `businesses_foreign_key_to_scenario` FOREIGN KEY (`commercial_scenario_security_id`) REFERENCES `commercial_scenario_securities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `foreign_key_to_business` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_scenario_securities_owners_people`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_scenario_securities_owners_people` (
  `commercial_scenario_security_id` bigint unsigned NOT NULL,
  `person_id` bigint unsigned NOT NULL,
  KEY `people_foreign_key_to_scenario` (`commercial_scenario_security_id`),
  KEY `foreign_key_to_people` (`person_id`),
  CONSTRAINT `foreign_key_to_people` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `people_foreign_key_to_scenario` FOREIGN KEY (`commercial_scenario_security_id`) REFERENCES `commercial_scenario_securities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commercial_scenarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commercial_scenarios` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` text COLLATE utf8mb4_unicode_ci,
  `security_comments` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposed_credit_conditions` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposed_pricing` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `recommendations` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `debt_servicing_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Select Businesses',
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commercial_scenarios_application_id_foreign` (`application_id`),
  CONSTRAINT `commercial_scenarios_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commitment_term`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commitment_term` (
  `commitment_id` bigint unsigned NOT NULL,
  `term_id` bigint unsigned NOT NULL,
  KEY `commitment_term_commitment_id_foreign` (`commitment_id`),
  KEY `commitment_term_term_id_foreign` (`term_id`),
  CONSTRAINT `commitment_term_commitment_id_foreign` FOREIGN KEY (`commitment_id`) REFERENCES `commitments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commitment_term_term_id_foreign` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commitmentables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commitmentables` (
  `commitment_id` bigint unsigned NOT NULL,
  `commitmentable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `commitmentable_id` bigint unsigned NOT NULL,
  KEY `commitmentables_commitmentable_type_commitmentable_id_index` (`commitmentable_type`,`commitmentable_id`),
  KEY `commitmentables_commitment_id_foreign` (`commitment_id`),
  CONSTRAINT `commitmentables_commitment_id_foreign` FOREIGN KEY (`commitment_id`) REFERENCES `commitments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `commitments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commitments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `committer_user_id` bigint unsigned DEFAULT NULL,
  `application_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commitments_application_id_foreign` (`application_id`),
  KEY `commitments_committer_user_id_foreign` (`committer_user_id`),
  CONSTRAINT `commitments_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commitments_committer_user_id_foreign` FOREIGN KEY (`committer_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `connector_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `connector_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lender_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_submission_flow_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `features` int unsigned DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `connector_types_slug_unique` (`slug`),
  KEY `connector_types_lender_submission_flow_slug_index` (`lender_submission_flow_slug`),
  KEY `connector_types_lender_id_foreign` (`lender_id`),
  CONSTRAINT `connector_types_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `connectors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `connectors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `owner_user_id` bigint unsigned DEFAULT NULL,
  `connector_type_id` bigint unsigned DEFAULT NULL,
  `settings` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `connectors_deleted_at_index` (`deleted_at`),
  KEY `connectors_owner_user_id_foreign` (`owner_user_id`),
  KEY `connectors_connector_type_id_foreign` (`connector_type_id`),
  CONSTRAINT `connectors_connector_type_id_foreign` FOREIGN KEY (`connector_type_id`) REFERENCES `connector_types` (`id`) ON UPDATE RESTRICT,
  CONSTRAINT `connectors_owner_user_id_foreign` FOREIGN KEY (`owner_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `credit_papers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `credit_papers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `report_data` json DEFAULT NULL,
  `report_uri` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `generated_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `credit_papers_application_id_foreign` (`application_id`),
  KEY `credit_papers_user_id_foreign` (`user_id`),
  CONSTRAINT `credit_papers_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `credit_papers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `credit_proposal_disclosures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `credit_proposal_disclosures` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `lender_id` bigint unsigned DEFAULT NULL,
  `lender_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `document_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Current',
  `fingerprint` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tmd_client_fit` tinyint(1) DEFAULT NULL,
  `tmd_client_recommendation_reason` text COLLATE utf8mb4_unicode_ci,
  `tmd_client_recommendation_reason_other` text COLLATE utf8mb4_unicode_ci,
  `has_changing_circumstances` tinyint(1) DEFAULT NULL COMMENT 'Does any party to this application expect any changes to their financial circumstances in the foreseeable future that may affect their ability to repay this loan?',
  `changing_circumstances_details` text COLLATE utf8mb4_unicode_ci,
  `referral_payment` tinyint(1) DEFAULT NULL,
  `referral_partner_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referral_fee_estimate` decimal(10,2) DEFAULT NULL,
  `referral_fee_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_lender_preference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `why_this_lender` text COLLATE utf8mb4_unicode_ci,
  `priorities` text COLLATE utf8mb4_unicode_ci,
  `other_priorities` text COLLATE utf8mb4_unicode_ci,
  `needs_objectives` text COLLATE utf8mb4_unicode_ci,
  `client_budgeted_monthly_repayment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_additional_payments` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_settlement` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `credit_proposal_disclosures_application_id_foreign` (`application_id`),
  KEY `credit_proposal_disclosures_lender_id_foreign` (`lender_id`),
  CONSTRAINT `credit_proposal_disclosures_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `credit_proposal_disclosures_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `document_collection_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_collection_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_collection_subject_id` bigint unsigned NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_collection_document_to_document_collection_subjects` (`document_collection_subject_id`),
  CONSTRAINT `document_collection_document_to_document_collection_subjects` FOREIGN KEY (`document_collection_subject_id`) REFERENCES `document_collection_subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `document_collection_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_collection_files` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_collection_request_id` bigint unsigned NOT NULL,
  `person_id` bigint unsigned DEFAULT NULL,
  `business_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `custom_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `box_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_collection_file_to_document_collection_requests` (`document_collection_request_id`),
  KEY `document_collection_file_to_people` (`person_id`),
  KEY `document_collection_file_to_businesses` (`business_id`),
  CONSTRAINT `document_collection_file_to_businesses` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  CONSTRAINT `document_collection_file_to_document_collection_requests` FOREIGN KEY (`document_collection_request_id`) REFERENCES `document_collection_requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `document_collection_file_to_people` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE SET NULL ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `document_collection_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_collection_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `recipient_id` bigint unsigned DEFAULT NULL,
  `recipient_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `via_phone` tinyint(1) DEFAULT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_collection_requests_application_id_foreign` (`application_id`),
  KEY `document_collection_requests_recipient_id_foreign` (`recipient_id`),
  CONSTRAINT `document_collection_requests_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `document_collection_requests_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `people` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `document_collection_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_collection_subjects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_collection_request_id` bigint unsigned NOT NULL,
  `person_id` bigint unsigned DEFAULT NULL,
  `business_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_collection_subject_to_document_collection_requests` (`document_collection_request_id`),
  KEY `document_collection_subject_to_people` (`person_id`),
  KEY `document_collection_subject_to_businesses` (`business_id`),
  CONSTRAINT `document_collection_subject_to_businesses` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `document_collection_subject_to_document_collection_requests` FOREIGN KEY (`document_collection_request_id`) REFERENCES `document_collection_requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `document_collection_subject_to_people` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `equifax_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equifax_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `group_id` bigint unsigned NOT NULL,
  `equifax_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `report_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `request` longtext COLLATE utf8mb4_unicode_ci,
  `response` longtext COLLATE utf8mb4_unicode_ci,
  `pdf_path` longtext COLLATE utf8mb4_unicode_ci,
  `form_request` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `billed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `equifax_reports_user_id_foreign` (`user_id`),
  KEY `equifax_reports_group_id_foreign` (`group_id`),
  KEY `equifax_reports_application_id_foreign` (`application_id`),
  CONSTRAINT `equifax_reports_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`),
  CONSTRAINT `equifax_reports_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `equifax_reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `equifax_reports_businesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equifax_reports_businesses` (
  `equifax_report_id` bigint unsigned NOT NULL,
  `business_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`equifax_report_id`,`business_id`),
  KEY `equifax_reports_businesses_business_id_foreign` (`business_id`),
  CONSTRAINT `equifax_reports_businesses_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `equifax_reports_businesses_equifax_report_id_foreign` FOREIGN KEY (`equifax_report_id`) REFERENCES `equifax_reports` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `equifax_reports_people`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equifax_reports_people` (
  `equifax_report_id` bigint unsigned NOT NULL,
  `person_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`equifax_report_id`,`person_id`),
  KEY `equifax_reports_people_person_id_foreign` (`person_id`),
  CONSTRAINT `equifax_reports_people_equifax_report_id_foreign` FOREIGN KEY (`equifax_report_id`) REFERENCES `equifax_reports` (`id`) ON DELETE CASCADE,
  CONSTRAINT `equifax_reports_people_person_id_foreign` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `equifax_reports_purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equifax_reports_purchases` (
  `equifax_report_id` bigint unsigned NOT NULL,
  `purchase_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`equifax_report_id`,`purchase_id`),
  KEY `equifax_reports_purchases_purchase_id_foreign` (`purchase_id`),
  CONSTRAINT `equifax_reports_purchases_equifax_report_id_foreign` FOREIGN KEY (`equifax_report_id`) REFERENCES `equifax_reports` (`id`) ON DELETE CASCADE,
  CONSTRAINT `equifax_reports_purchases_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `event_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `token_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `application_id` bigint unsigned DEFAULT NULL,
  `flow_id` bigint unsigned DEFAULT NULL,
  `event_id` bigint unsigned DEFAULT NULL,
  `group_id` bigint unsigned DEFAULT NULL,
  `ip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_logs_client_id_foreign` (`client_id`),
  KEY `event_logs_user_id_foreign` (`user_id`),
  KEY `event_logs_application_id_foreign` (`application_id`),
  KEY `event_logs_flow_id_foreign` (`flow_id`),
  KEY `event_logs_event_id_foreign` (`event_id`),
  KEY `event_logs_group_id_foreign` (`group_id`),
  CONSTRAINT `event_logs_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `event_logs_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `oauth_clients` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `event_logs_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `event_logs_flow_id_foreign` FOREIGN KEY (`flow_id`) REFERENCES `flx1_flows` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `event_logs_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `event_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `event_webhook_subscription`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_webhook_subscription` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `webhook_subscription_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_webhook_subscription_event_id_foreign` (`event_id`),
  KEY `event_webhook_subscription_webhook_subscription_id_foreign` (`webhook_subscription_id`),
  CONSTRAINT `event_webhook_subscription_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `event_webhook_subscription_webhook_subscription_id_foreign` FOREIGN KEY (`webhook_subscription_id`) REFERENCES `webhook_subscriptions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `expenseables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expenseables` (
  `expense_id` bigint unsigned NOT NULL,
  `expenseable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expenseable_id` bigint unsigned NOT NULL,
  KEY `expenseables_expenseable_type_expenseable_id_index` (`expenseable_type`,`expenseable_id`),
  KEY `expenseables_expense_id_foreign` (`expense_id`),
  CONSTRAINT `expenseables_expense_id_foreign` FOREIGN KEY (`expense_id`) REFERENCES `expenses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expense_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_amount` double DEFAULT NULL,
  `payment_frequency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `financial_institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_be_paid_out` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `living_food_and_clothing` double DEFAULT NULL,
  `living_transport` double DEFAULT NULL,
  `living_utilities_and_rates` double DEFAULT NULL,
  `living_lifestyle` double DEFAULT NULL,
  `living_tv_and_communications` double DEFAULT NULL,
  `living_child_care_fees` double DEFAULT NULL,
  `living_family_maintenance` double DEFAULT NULL,
  `living_insurance` double DEFAULT NULL,
  `living_education` double DEFAULT NULL,
  `living_other_living_expenses` double DEFAULT NULL,
  `lender` json DEFAULT NULL,
  `lender_now_finance_accommodations_payed_by_partner` double DEFAULT NULL,
  `lender_now_finance_living_expenses_payed_by_partner` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `lender_pepper_living_basic` double DEFAULT NULL,
  `lender_pepper_living_clothing` double DEFAULT NULL,
  `lender_pepper_living_household` double DEFAULT NULL,
  `lender_pepper_living_travel` double DEFAULT NULL,
  `lender_pepper_living_additional_vehicle` double DEFAULT NULL,
  `lender_pepper_living_utilities` double DEFAULT NULL,
  `lender_pepper_living_owner_occupied` double DEFAULT NULL,
  `lender_pepper_living_investment` double DEFAULT NULL,
  `lender_pepper_living_home_insurance` double DEFAULT NULL,
  `lender_pepper_living_vehicle_insurance` double DEFAULT NULL,
  `lender_pepper_living_life_insurance` double DEFAULT NULL,
  `lender_pepper_living_medical` double DEFAULT NULL,
  `lender_pepper_living_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_wisr_living_car_home_insurance` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_car_motorbike_registration` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_clothing` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_council_rates` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_entertainment` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_basic` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_household` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_health_insurance` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_petrol_maintenance` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_phone_internet` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_second_car_motorbike` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_transportation_other` decimal(10,2) DEFAULT NULL,
  `lender_wisr_living_utilities` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_application_id_foreign` (`application_id`),
  KEY `expenses_address_id_foreign` (`address_id`),
  CONSTRAINT `expenses_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `expenses_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `features` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scope` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `features_name_scope_unique` (`name`,`scope`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `field_flx1_flow`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `field_flx1_flow` (
  `flow_id` bigint unsigned DEFAULT NULL,
  `field_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  KEY `field_flx1_flow_field_id_foreign` (`field_id`),
  KEY `field_flx1_flow_flow_id_foreign` (`flow_id`),
  CONSTRAINT `field_flx1_flow_field_id_foreign` FOREIGN KEY (`field_id`) REFERENCES `fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `field_flx1_flow_flow_id_foreign` FOREIGN KEY (`flow_id`) REFERENCES `flx1_flows` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fields` (
  `id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint NOT NULL,
  `resource` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `file_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `file_notes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `sf_comment_body` text COLLATE utf8mb4_unicode_ci,
  `sf_file_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_lead` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_opportunity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_is_published` tinyint DEFAULT NULL,
  `sf_created_date` datetime DEFAULT NULL,
  `sf_last_modified_date` datetime DEFAULT NULL,
  `sf_created_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_creator_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_last_modified_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_last_modified_by_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `file_notes_application_id_foreign` (`application_id`),
  CONSTRAINT `file_notes_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `financial_analyses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `financial_analyses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `calculator_id` bigint unsigned NOT NULL,
  `profitability_charts` json DEFAULT NULL,
  `profitability_comments` text COLLATE utf8mb4_unicode_ci,
  `cash_flow_charts` json DEFAULT NULL,
  `cash_flow_comments` text COLLATE utf8mb4_unicode_ci,
  `funding_and_servicing_charts` json DEFAULT NULL,
  `funding_and_servicing_comments` text COLLATE utf8mb4_unicode_ci,
  `business_value` text COLLATE utf8mb4_unicode_ci,
  `industry_analysis` text COLLATE utf8mb4_unicode_ci,
  `observations` text COLLATE utf8mb4_unicode_ci,
  `earnings_multiple` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `financial_analyses_calculator_id_foreign` (`calculator_id`),
  CONSTRAINT `financial_analyses_calculator_id_foreign` FOREIGN KEY (`calculator_id`) REFERENCES `calculators` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `financial_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `financial_logs` (
  `id` bigint unsigned NOT NULL,
  `reference` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `kind_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expected_value_ex_gst` double DEFAULT NULL,
  `date_paid` datetime DEFAULT NULL,
  `paid_value_inc_gst` double DEFAULT NULL,
  `variance_inc_gst` double DEFAULT NULL,
  `created_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `last_updated_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_updated_date` datetime DEFAULT NULL,
  `exported_date` datetime DEFAULT NULL,
  `external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdf_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `commissions_id_unique` (`id`),
  KEY `commissions_kind_id_foreign` (`kind_id`),
  KEY `commissions_application_id_foreign` (`application_id`),
  KEY `commissions_reference_index` (`reference`),
  CONSTRAINT `commissions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`),
  CONSTRAINT `commissions_kind_id_foreign` FOREIGN KEY (`kind_id`) REFERENCES `kinds` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_block_flx1_subscription`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_block_flx1_subscription` (
  `block_id` bigint unsigned DEFAULT NULL,
  `subscription_id` bigint unsigned DEFAULT NULL,
  KEY `flx1_block_flx1_subscription_block_id_foreign` (`block_id`),
  KEY `flx1_block_flx1_subscription_subscription_id_foreign` (`subscription_id`),
  CONSTRAINT `flx1_block_flx1_subscription_block_id_foreign` FOREIGN KEY (`block_id`) REFERENCES `flx1_blocks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_block_flx1_subscription_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `flx1_subscriptions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_blocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `step_id` bigint unsigned DEFAULT NULL,
  `component_id` bigint unsigned DEFAULT NULL,
  `space_id` bigint unsigned DEFAULT NULL,
  `order` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_blocks_step_id_foreign` (`step_id`),
  KEY `flx1_blocks_component_id_foreign` (`component_id`),
  KEY `flx1_blocks_space_id_foreign` (`space_id`),
  CONSTRAINT `flx1_blocks_component_id_foreign` FOREIGN KEY (`component_id`) REFERENCES `flx1_components` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_blocks_space_id_foreign` FOREIGN KEY (`space_id`) REFERENCES `flx1_spaces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_blocks_step_id_foreign` FOREIGN KEY (`step_id`) REFERENCES `flx1_steps` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_components`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_components` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `flx1_components_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_flow_flx1_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_flow_flx1_tag` (
  `flow_id` bigint unsigned DEFAULT NULL,
  `tag_id` bigint unsigned DEFAULT NULL,
  KEY `flx1_flow_flx1_tag_flow_id_foreign` (`flow_id`),
  KEY `flx1_flow_flx1_tag_tag_id_foreign` (`tag_id`),
  CONSTRAINT `flx1_flow_flx1_tag_flow_id_foreign` FOREIGN KEY (`flow_id`) REFERENCES `flx1_flows` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_flow_flx1_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `flx1_tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_flow_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_flow_statuses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `flow_id` bigint unsigned DEFAULT NULL,
  `entity_id` bigint unsigned DEFAULT NULL,
  `entity_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_step` int DEFAULT NULL,
  `highest_step` int DEFAULT NULL,
  `completed` tinyint NOT NULL DEFAULT '0',
  `data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_flow_statuses_application_id_foreign` (`application_id`),
  KEY `flx1_flow_statuses_flow_id_foreign` (`flow_id`),
  KEY `flx1_flow_statuses_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  CONSTRAINT `flx1_flow_statuses_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_flow_statuses_flow_id_foreign` FOREIGN KEY (`flow_id`) REFERENCES `flx1_flows` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_flow_validation_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_flow_validation_rule` (
  `flow_id` bigint unsigned DEFAULT NULL,
  `validation_rule_id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  KEY `flx1_flow_validation_rule_flow_id_foreign` (`flow_id`),
  KEY `flx1_flow_validation_rule_validation_rule_id_foreign` (`validation_rule_id`),
  CONSTRAINT `flx1_flow_validation_rule_flow_id_foreign` FOREIGN KEY (`flow_id`) REFERENCES `flx1_flows` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_flow_validation_rule_validation_rule_id_foreign` FOREIGN KEY (`validation_rule_id`) REFERENCES `validation_rules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_flows`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_flows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `parent_flow_id` bigint unsigned DEFAULT NULL,
  `controller` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `config` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `flx1_flows_slug_unique` (`slug`),
  KEY `flx1_flows_parent_flow_id_foreign` (`parent_flow_id`),
  CONSTRAINT `flx1_flows_parent_flow_id_foreign` FOREIGN KEY (`parent_flow_id`) REFERENCES `flx1_flows` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_layout_space`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_layout_space` (
  `layout_id` bigint unsigned DEFAULT NULL,
  `space_id` bigint unsigned DEFAULT NULL,
  KEY `flx1_layout_space_layout_id_foreign` (`layout_id`),
  KEY `flx1_layout_space_space_id_foreign` (`space_id`),
  CONSTRAINT `flx1_layout_space_layout_id_foreign` FOREIGN KEY (`layout_id`) REFERENCES `flx1_layouts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_layout_space_space_id_foreign` FOREIGN KEY (`space_id`) REFERENCES `flx1_spaces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_layouts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_layouts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `flx1_layouts_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_listeners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_listeners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `listenerable_id` bigint unsigned NOT NULL,
  `listenerable_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_id` bigint unsigned DEFAULT NULL,
  `method_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_listeners_event_id_foreign` (`event_id`),
  KEY `flx1_listeners_method_id_foreign` (`method_id`),
  KEY `flx1_listeners_listenerable_type_listenerable_id_index` (`listenerable_type`,`listenerable_id`),
  CONSTRAINT `flx1_listeners_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_listeners_method_id_foreign` FOREIGN KEY (`method_id`) REFERENCES `flx1_methods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_method_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_method_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `side` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_methods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `methodable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `methodable_id` bigint unsigned NOT NULL,
  `method_type_id` bigint unsigned NOT NULL,
  `arguments` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_methods_methodable_type_methodable_id_index` (`methodable_type`,`methodable_id`),
  KEY `flx1_methods_method_type_id_foreign` (`method_type_id`),
  CONSTRAINT `flx1_methods_method_type_id_foreign` FOREIGN KEY (`method_type_id`) REFERENCES `flx1_method_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_redirects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_redirects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `flow_id` bigint unsigned DEFAULT NULL,
  `on_event_flow` json DEFAULT NULL,
  `on_complete_flow` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `on_request_completed_flow` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_redirects_flow_id_foreign` (`flow_id`),
  CONSTRAINT `flx1_redirects_flow_id_foreign` FOREIGN KEY (`flow_id`) REFERENCES `flx1_flows` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `block_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `context` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_settings_block_id_foreign` (`block_id`),
  CONSTRAINT `flx1_settings_block_id_foreign` FOREIGN KEY (`block_id`) REFERENCES `flx1_blocks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_spaces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_spaces` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `flx1_spaces_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_state_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_state_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_states` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `step_id` bigint unsigned NOT NULL,
  `state_type_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_states_step_id_foreign` (`step_id`),
  KEY `flx1_states_state_type_id_foreign` (`state_type_id`),
  CONSTRAINT `flx1_states_state_type_id_foreign` FOREIGN KEY (`state_type_id`) REFERENCES `flx1_state_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_states_step_id_foreign` FOREIGN KEY (`step_id`) REFERENCES `flx1_steps` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_step_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_step_statuses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `flow_status_id` bigint unsigned DEFAULT NULL,
  `step_id` bigint unsigned DEFAULT NULL,
  `value` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `included` tinyint NOT NULL,
  `enabled` tinyint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_step_statuses_flow_status_id_foreign` (`flow_status_id`),
  KEY `flx1_step_statuses_step_id_foreign` (`step_id`),
  CONSTRAINT `flx1_step_statuses_flow_status_id_foreign` FOREIGN KEY (`flow_status_id`) REFERENCES `flx1_flow_statuses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_step_statuses_step_id_foreign` FOREIGN KEY (`step_id`) REFERENCES `flx1_steps` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_steps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_steps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `flow_id` bigint unsigned DEFAULT NULL,
  `layout_id` bigint unsigned DEFAULT NULL,
  `index` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `css_class` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `can_bypass` tinyint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flx1_steps_flow_id_foreign` (`flow_id`),
  KEY `flx1_steps_layout_id_foreign` (`layout_id`),
  CONSTRAINT `flx1_steps_flow_id_foreign` FOREIGN KEY (`flow_id`) REFERENCES `flx1_flows` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `flx1_steps_layout_id_foreign` FOREIGN KEY (`layout_id`) REFERENCES `flx1_layouts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `flx1_subscriptions_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flx1_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flx1_tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `formulas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `formulas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` text COLLATE utf8mb4_unicode_ci,
  `formula` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `group_lender`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_lender` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_id` bigint unsigned NOT NULL,
  `lender_id` bigint unsigned NOT NULL,
  `show_on_privacy` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `group_lender_group_id_lender_id_unique` (`group_id`,`lender_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `group_theme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_theme` (
  `group_id` bigint unsigned NOT NULL,
  `theme_id` bigint unsigned NOT NULL,
  KEY `group_theme_group_id_foreign` (`group_id`),
  KEY `group_theme_theme_id_foreign` (`theme_id`),
  CONSTRAINT `group_theme_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `group_theme_theme_id_foreign` FOREIGN KEY (`theme_id`) REFERENCES `themes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `group_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_user` (
  `group_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  KEY `group_user_group_id_foreign` (`group_id`),
  KEY `group_user_user_id_foreign` (`user_id`),
  CONSTRAINT `group_user_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `group_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `legal_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `group_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `broker_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Other',
  `can_own_applications` tinyint NOT NULL DEFAULT '0',
  `parent_id` bigint unsigned DEFAULT NULL,
  `organisation_id` bigint unsigned DEFAULT NULL,
  `destination_group_id` bigint unsigned DEFAULT NULL COMMENT 'Introducer group that this group refers to',
  `active_theme_id` bigint unsigned DEFAULT NULL,
  `active_email_theme_id` bigint unsigned DEFAULT NULL,
  `settings` json DEFAULT NULL,
  `crm` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'mycrm',
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Nodifi',
  `nodificrm_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mycrm_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enterprise_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `original_tenant_id` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms_from_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `suburb` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `abn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bsb_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_plan_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_plan_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `credit_license_source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Default',
  `aggregator_upfront_split` int DEFAULT NULL,
  `review_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `groups_slug_active_unique` (`slug`,`active`),
  KEY `groups_organisation_id_foreign` (`organisation_id`),
  KEY `groups_active_theme_id_foreign` (`active_theme_id`),
  KEY `groups_active_email_theme_id_foreign` (`active_email_theme_id`),
  KEY `groups_original_tenant_id_index` (`original_tenant_id`),
  KEY `groups_destination_group_id_foreign` (`destination_group_id`),
  KEY `groups_platform_index` (`platform`),
  CONSTRAINT `groups_active_email_theme_id_foreign` FOREIGN KEY (`active_email_theme_id`) REFERENCES `themes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `groups_active_theme_id_foreign` FOREIGN KEY (`active_theme_id`) REFERENCES `themes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `groups_destination_group_id_foreign` FOREIGN KEY (`destination_group_id`) REFERENCES `groups` (`id`),
  CONSTRAINT `groups_organisation_id_foreign` FOREIGN KEY (`organisation_id`) REFERENCES `organisations` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `incomeables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `incomeables` (
  `income_id` bigint unsigned NOT NULL,
  `incomeable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `incomeable_id` bigint unsigned NOT NULL,
  KEY `incomeables_incomeable_type_incomeable_id_index` (`incomeable_type`,`incomeable_id`),
  KEY `incomeables_income_id_foreign` (`income_id`),
  CONSTRAINT `incomeables_income_id_foreign` FOREIGN KEY (`income_id`) REFERENCES `incomes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `incomes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `incomes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `abn` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_notes` text COLLATE utf8mb4_unicode_ci,
  `benefit_amount` double DEFAULT NULL,
  `bonus_monthly_net` double DEFAULT NULL,
  `business_name` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commission_monthly_net` double DEFAULT NULL,
  `contact_person_direct_mobile` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `depreciation` double DEFAULT NULL,
  `employer_name` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_contact_person` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_job_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_on_probation` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `gross_annual_income` double DEFAULT NULL,
  `income_additional_comments` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `income_period` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `income_situation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `situation_casual_under_20_hours` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `income_verification_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `investment_income` double DEFAULT NULL,
  `job_title` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nature_of_business` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `net_income` double DEFAULT NULL,
  `net_monthly_amount` double DEFAULT NULL,
  `net_standard_pay` double DEFAULT NULL,
  `no_income_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_benefit_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overtime_pay_monthly_net` double DEFAULT NULL,
  `profit_before_tax_annual` double DEFAULT NULL,
  `reporting_period` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revenue` double DEFAULT NULL,
  `same_industry` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `self_employed_date_registered_abn` date DEFAULT NULL,
  `self_employed_date_registered_gst` date DEFAULT NULL,
  `self_employed_gst_registered` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `estimated_term_in_months` int DEFAULT NULL,
  `estimated_gap_before_in_weeks` int DEFAULT NULL,
  `work_allowance_net_monthly` double DEFAULT NULL,
  `lender` json DEFAULT NULL,
  `lender_plenti_industry` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_plenti_occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_now_finance_partner_employed` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_society_one_occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_industry` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_wisr_occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_wisr_industry` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_income_split` int NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incomes_application_id_foreign` (`application_id`),
  KEY `incomes_address_id_foreign` (`address_id`),
  CONSTRAINT `incomes_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `incomes_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `insights`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `insights` (
  `id` bigint unsigned NOT NULL,
  `application_id` bigint unsigned NOT NULL,
  `for_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `for_id` bigint unsigned NOT NULL DEFAULT '0',
  `data_source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `is_applied` tinyint(1) NOT NULL DEFAULT '0',
  `data` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `insights_to_application` (`application_id`),
  KEY `insights_for_type_for_id_index` (`for_type`,`for_id`),
  CONSTRAINT `insights_to_application` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `insights_interaction_message_feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `insights_interaction_message_feedback` (
  `id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `insights_interaction_message_id` bigint unsigned NOT NULL,
  `rating` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_message_feedback` (`user_id`,`insights_interaction_message_id`),
  KEY `fk_feedback_message` (`insights_interaction_message_id`),
  CONSTRAINT `fk_feedback_message` FOREIGN KEY (`insights_interaction_message_id`) REFERENCES `insights_interaction_messages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `insights_interaction_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `insights_interaction_messages` (
  `id` bigint unsigned NOT NULL,
  `interaction_id` bigint unsigned NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `input_token_count` int unsigned DEFAULT NULL,
  `output_token_count` int unsigned DEFAULT NULL,
  `request` json DEFAULT NULL,
  `response` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `insights_interaction_messages_to_insights_interactions` (`interaction_id`),
  CONSTRAINT `insights_interaction_messages_to_insights_interactions` FOREIGN KEY (`interaction_id`) REFERENCES `insights_interactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `insights_interactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `insights_interactions` (
  `id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `insight` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `llm_model` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `knowledge_base` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` text COLLATE utf8mb4_unicode_ci,
  `system_role` text COLLATE utf8mb4_unicode_ci,
  `task_prompt` text COLLATE utf8mb4_unicode_ci,
  `pinned` tinyint(1) DEFAULT NULL,
  `session_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `insights_interactions_session_id_unique` (`session_id`),
  KEY `insights_interactions_to_users` (`user_id`),
  CONSTRAINT `insights_interactions_to_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `insights_knowledge_base_changes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `insights_knowledge_base_changes` (
  `hash_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lender` text COLLATE utf8mb4_unicode_ci,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_type` text COLLATE utf8mb4_unicode_ci,
  `loan_type` text COLLATE utf8mb4_unicode_ci,
  `classification` text COLLATE utf8mb4_unicode_ci,
  `industry` text COLLATE utf8mb4_unicode_ci,
  `name` text COLLATE utf8mb4_unicode_ci,
  `type` text COLLATE utf8mb4_unicode_ci,
  `label` text COLLATE utf8mb4_unicode_ci,
  `summary` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`hash_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `insights_knowledge_base_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `insights_knowledge_base_documents` (
  `hash_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lender` text COLLATE utf8mb4_unicode_ci,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_type` text COLLATE utf8mb4_unicode_ci,
  `loan_type` text COLLATE utf8mb4_unicode_ci,
  `classification` text COLLATE utf8mb4_unicode_ci,
  `industry` text COLLATE utf8mb4_unicode_ci,
  `type` text COLLATE utf8mb4_unicode_ci,
  `content` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`hash_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `kinds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kinds` (
  `id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint NOT NULL,
  `resource` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deactivated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `kyc_lookups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kyc_lookups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guid` char(26) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `entity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `abn` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acn` varchar(9) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kyc_lookups_guid_unique` (`guid`),
  KEY `kyc_lookups_user_id_foreign` (`user_id`),
  CONSTRAINT `kyc_lookups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `nodifi_crm_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `application_type` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_type` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lead_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `client_permission_given` tinyint(1) NOT NULL DEFAULT '0',
  `form` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `form_version` tinyint unsigned DEFAULT NULL,
  `expanded` tinyint unsigned DEFAULT NULL,
  `finance_for_business_purposes` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `financials_available` longtext COLLATE utf8mb4_unicode_ci,
  `person_1_first_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_middle_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_last_name` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_email` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_mobile` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_other_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_address_1_street_number` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_address_1_street_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_address_1_street_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_address_1_suburb` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_address_1_state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_address_1_postcode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_1_address_1_country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_1_abn_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_1_gst_registered` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_1_purchase_price` decimal(10,2) DEFAULT NULL,
  `purchase_1_nvic` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_1_year_of_manufacture` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_1_make` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_1_model` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_1_variant` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_1_kind` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `strengths` text COLLATE utf8mb4_unicode_ci,
  `concerns` text COLLATE utf8mb4_unicode_ci,
  `introducer_business_abn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `introducer_business_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `introducer_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `introducer_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `introducer_last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `introducer_first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `utm_content` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `utm_term` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `utm_campaign` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `utm_medium` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `utm_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_1_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `person_1_part` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `should_expand` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `leads_application_id_foreign` (`application_id`),
  CONSTRAINT `leads_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lender_quote_algorithms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lender_quote_algorithms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lender_id` bigint unsigned NOT NULL,
  `lender_submission_connector_type_id` bigint unsigned DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lender_quote_algorithms_slug_unique` (`slug`),
  KEY `lender_quote_algorithms_lender_id_foreign` (`lender_id`),
  KEY `lqa_lender_submission_connector_type_fk` (`lender_submission_connector_type_id`),
  CONSTRAINT `lender_quote_algorithms_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `lqa_lender_submission_connector_type_fk` FOREIGN KEY (`lender_submission_connector_type_id`) REFERENCES `connector_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lender_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lender_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `lender_id` bigint unsigned NOT NULL,
  `connector_id` bigint unsigned DEFAULT NULL,
  `submitted_by` bigint unsigned DEFAULT NULL,
  `lender_quote_algorithm_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_lender_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_data` json DEFAULT NULL,
  `failure_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lender_submissions_lender_quote_algorithm_slug_index` (`lender_quote_algorithm_slug`),
  KEY `lender_submissions_application_id_foreign` (`application_id`),
  KEY `lender_submissions_lender_id_foreign` (`lender_id`),
  KEY `lender_submissions_connector_id_foreign` (`connector_id`),
  CONSTRAINT `lender_submissions_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `lender_submissions_connector_id_foreign` FOREIGN KEY (`connector_id`) REFERENCES `connectors` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `lender_submissions_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lenders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lenders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `address_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `website_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `features` int unsigned DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `on_panel` tinyint(1) NOT NULL DEFAULT '0',
  `group_id` bigint DEFAULT NULL,
  `invoice_to_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coc_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lenders_slug_unique` (`slug`),
  KEY `lenders_address_id_foreign` (`address_id`),
  CONSTRAINT `lenders_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `liabilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liabilities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount_financed` double DEFAULT NULL,
  `amount_owing` double DEFAULT NULL,
  `credit_limit` double DEFAULT NULL,
  `description_other` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `financial_institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interest_rate` double DEFAULT NULL,
  `liability_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_account_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mortgage_structure` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_be_paid_out` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender` json DEFAULT NULL,
  `lender_wisr_close_account` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `liabilities_application_id_foreign` (`application_id`),
  CONSTRAINT `liabilities_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `liabilityables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liabilityables` (
  `liability_id` bigint unsigned NOT NULL,
  `liabilityable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `liabilityable_id` bigint unsigned NOT NULL,
  KEY `liabilityables_liabilityable_type_liabilityable_id_index` (`liabilityable_type`,`liabilityable_id`),
  KEY `liabilityables_liability_id_foreign` (`liability_id`),
  CONSTRAINT `liabilityables_liability_id_foreign` FOREIGN KEY (`liability_id`) REFERENCES `liabilities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `living_expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `living_expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `expense_id` bigint unsigned NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` double NOT NULL,
  `frequency` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `living_expenses_expense_id_type_unique` (`expense_id`,`type`),
  CONSTRAINT `living_expenses_expense_id_foreign` FOREIGN KEY (`expense_id`) REFERENCES `expenses` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `loans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lead_purpose` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lead_loan_amount` double DEFAULT NULL,
  `client_ideal_repayment` double DEFAULT NULL,
  `requested_payment_frequency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `budgeted_payment_amount` double DEFAULT NULL,
  `quoted_lender_selected` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quoted_term_months` int DEFAULT NULL,
  `quoted_monthly_payments` double DEFAULT NULL,
  `quoted_payment_terms` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quoted_naf` double DEFAULT NULL,
  `quoted_balloon` double DEFAULT NULL,
  `quoted_base_rate` double DEFAULT NULL,
  `quoted_customer_rate` double DEFAULT NULL,
  `quoted_broker_commission_inc_gst` double DEFAULT NULL,
  `quoted_bank_fees` double DEFAULT NULL,
  `quoted_broker_fee` double DEFAULT NULL,
  `quoted_account_fee` double DEFAULT NULL,
  `quoted_ppsr_fee` decimal(10,2) DEFAULT NULL,
  `quoted_risk_fee` decimal(10,2) DEFAULT NULL,
  `submission_comments` longtext COLLATE utf8mb4_unicode_ci,
  `sale_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sum_purchase_price` double DEFAULT NULL,
  `bank_bsb_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `personal_loan_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `personal_loan_reason_other` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_broker_fee` double DEFAULT NULL,
  `requested_writing_rate` decimal(4,2) DEFAULT NULL,
  `customer_discount_rate` decimal(4,2) DEFAULT NULL,
  `quoted_results` text COLLATE utf8mb4_unicode_ci,
  `finance_for_business_purposes` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `submit_to_lender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender` json DEFAULT NULL,
  `lender_plenti_customer_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_plenti_customer_reason_explanation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_plenti_customer_paid_method_when_loan_due` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `selected_lender_quote_algorithm_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_required_loan_amount` double DEFAULT NULL,
  `requested_term_months` int DEFAULT NULL,
  `requested_payment_terms` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_balloon` double DEFAULT NULL,
  `actual_lender_id` bigint unsigned DEFAULT NULL,
  `actual_required_loan_amount` double DEFAULT NULL,
  `actual_payment_frequency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actual_term_months` int DEFAULT NULL,
  `actual_term_payments` int DEFAULT NULL,
  `actual_monthly_payments` double DEFAULT NULL,
  `regular_repayment` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_regular_repayment_adjusted` tinyint(1) NOT NULL DEFAULT '0',
  `actual_payment_terms` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actual_balloon` double DEFAULT NULL,
  `balloon_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '$',
  `balloon_percentage` double DEFAULT NULL,
  `actual_base_rate` double DEFAULT NULL,
  `actual_customer_rate` double DEFAULT NULL,
  `is_effective_rate_adjusted` tinyint(1) NOT NULL DEFAULT '0',
  `actual_broker_commission_inc_gst` double DEFAULT NULL,
  `brokerage_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '$',
  `brokerage_gst_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Inc GST',
  `brokerage_percentage` double DEFAULT NULL,
  `itc_applies` tinyint(1) NOT NULL DEFAULT '0',
  `actual_bank_fees` double DEFAULT NULL,
  `actual_broker_fee` double DEFAULT NULL,
  `actual_account_fee` double DEFAULT NULL,
  `actual_writing_rate` double DEFAULT NULL,
  `actual_lender_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_lender_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actual_partner_split` double DEFAULT NULL,
  `actual_total_amount_financed` double DEFAULT NULL,
  `actual_ppsr_fee` decimal(10,2) DEFAULT NULL,
  `actual_risk_fee` decimal(10,2) DEFAULT NULL,
  `structured_payment_amount` double DEFAULT NULL,
  `structured_payment_month` tinyint unsigned DEFAULT NULL,
  `actual_lender_quote_algorithm_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_gst_exempt` tinyint(1) NOT NULL DEFAULT '0',
  `gst_free_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_car_loan` tinyint(1) NOT NULL DEFAULT '0',
  `lct_applies` tinyint(1) NOT NULL DEFAULT '0',
  `is_fuel_efficient` tinyint(1) NOT NULL DEFAULT '0',
  `estimated_settlement` date DEFAULT NULL,
  `lender_morris_business_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_morris_source_of_business` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_morris_loan_purpose` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_morris_credit_history` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_risk_tier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payout_quote` double DEFAULT NULL,
  `payout_expiry` datetime DEFAULT NULL,
  `actual_payout_amount` double DEFAULT NULL,
  `actual_other_bank_fees` double DEFAULT NULL,
  `actual_lender_rebate` double DEFAULT NULL,
  `origination_fee_financed` tinyint(1) NOT NULL DEFAULT '1',
  `risk_fee_financed` tinyint(1) NOT NULL DEFAULT '1',
  `ppsr_fee_financed` tinyint(1) NOT NULL DEFAULT '1',
  `other_bank_fees_financed` tinyint(1) NOT NULL DEFAULT '1',
  `bank_fees_financed` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `loans_application_id_foreign` (`application_id`),
  KEY `loans_actual_lender_id_foreign` (`actual_lender_id`),
  CONSTRAINT `loans_actual_lender_id_foreign` FOREIGN KEY (`actual_lender_id`) REFERENCES `lenders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `loans_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postcode` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `locality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_abr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mapping_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mapping_results` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `mapping_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `output` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mapping_results_application_id_foreign` (`application_id`),
  CONSTRAINT `mapping_results_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mappings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mappings` (
  `id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `software_id` bigint unsigned NOT NULL,
  `method` text COLLATE utf8mb4_unicode_ci,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mappings_software_id_foreign` (`software_id`),
  CONSTRAINT `mappings_software_id_foreign` FOREIGN KEY (`software_id`) REFERENCES `softwares` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notes` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by_id` bigint unsigned NOT NULL,
  `application_id` bigint unsigned NOT NULL,
  `public` tinyint(1) NOT NULL DEFAULT '0',
  `content` text COLLATE utf8mb4_unicode_ci,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notes_created_by_id_foreign` (`created_by_id`),
  KEY `notes_application_id_foreign` (`application_id`),
  CONSTRAINT `notes_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`),
  CONSTRAINT `notes_created_by_id_foreign` FOREIGN KEY (`created_by_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `nova_field_attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nova_field_attachments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `attachable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachable_id` bigint unsigned NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nova_field_attachments_attachable_type_attachable_id_index` (`attachable_type`,`attachable_id`),
  KEY `nova_field_attachments_url_index` (`url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `nova_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nova_notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nova_notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `nova_pending_field_attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nova_pending_field_attachments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `draft_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nova_pending_field_attachments_draft_id_index` (`draft_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `nova_twofa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nova_twofa` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `google2fa_enable` tinyint(1) NOT NULL DEFAULT '0',
  `confirmed` tinyint(1) NOT NULL DEFAULT '0',
  `google2fa_secret` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recovery` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_access_tokens_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_auth_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_auth_codes_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `scopes` json DEFAULT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_personal_access_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_refresh_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `occupancies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `occupancies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `person_id` bigint unsigned DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `residential_situation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `residential_category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupancy_situation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estimated_term_in_months` int DEFAULT NULL,
  `lender_pepper_is_mailing_residential` tinyint DEFAULT '0',
  `lender` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `occupancies_application_id_foreign` (`application_id`),
  KEY `occupancies_address_id_foreign` (`address_id`),
  KEY `occupancies_person_id_foreign` (`person_id`),
  CONSTRAINT `occupancies_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `occupancies_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `occupancies_person_id_foreign` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `organisations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `organisations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `organisations_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `parts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `priority` smallint DEFAULT NULL,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_partable_id` bigint unsigned DEFAULT NULL,
  `parent_partable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `child_partable_id` bigint unsigned DEFAULT NULL,
  `child_partable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parts_application_id_foreign` (`application_id`),
  KEY `parts_parent_partable_type_parent_partable_id_index` (`parent_partable_type`,`parent_partable_id`),
  KEY `parts_child_partable_type_child_partable_id_index` (`child_partable_type`,`child_partable_id`),
  CONSTRAINT `parts_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `people`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `people` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `middle_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_middle_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `marital_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_dependants` tinyint DEFAULT NULL,
  `age_of_dependants` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_country_of_citizenship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_country_of_citizenship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visa_expiry_date` date DEFAULT NULL,
  `previous_bankrupt` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bankruptcy_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bankruptcy_declared_date` date DEFAULT NULL,
  `bankruptcy_discharge_date` date DEFAULT NULL,
  `medicare_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medicare_expiry` date DEFAULT NULL,
  `medicare_colour_of_card` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `drivers_licence_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `drivers_licence_state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `drivers_licence_card_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `drivers_licence_expiry` date DEFAULT NULL,
  `passport_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_expiry` date DEFAULT NULL,
  `passport_issue_date` date DEFAULT NULL,
  `passport_country_of_issue` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proof_of_age_card_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proof_of_age_card_state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commercial_role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `credit_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender` json DEFAULT NULL,
  `lender_plenti_residency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_society_one_visa_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medicare_position_on_card` tinyint DEFAULT NULL,
  `lender_plenti_forsee_repayment` tinyint DEFAULT '0',
  `lender_pepper_residency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_purpose` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_term_suit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_term_suit_details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_loan_looking_for` json DEFAULT NULL,
  `lender_pepper_foreseeable_change` tinyint(1) NOT NULL DEFAULT '0',
  `lender_pepper_change_expected` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_loan_repayment_after_change` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_increase_loan_amount` tinyint(1) NOT NULL DEFAULT '0',
  `lender_pepper_is_balloon_payment` tinyint(1) NOT NULL DEFAULT '0',
  `lender_pepper_balloon_payment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_reduced_payment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_detailed_reason_for_refinance` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_is_planning_to_retire` tinyint(1) NOT NULL DEFAULT '0',
  `lender_wisr_bank_statement_preference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_wisr_illion_document` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_wisr_has_significant_plan` tinyint(1) NOT NULL DEFAULT '0',
  `lender_wisr_expense_increase_short_term` tinyint(1) NOT NULL DEFAULT '0',
  `lender_wisr_expense_increase_long_term` tinyint(1) NOT NULL DEFAULT '0',
  `lender_wisr_income_decrease_short_term` tinyint(1) NOT NULL DEFAULT '0',
  `lender_wisr_income_decrease_long_term` tinyint(1) NOT NULL DEFAULT '0',
  `lender_pepper_response` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender_pepper_relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `comprehensive_credit_score` int DEFAULT NULL,
  `comprehensive_credit_score_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `one_score` int DEFAULT NULL,
  `one_to_one_score` int DEFAULT NULL,
  `negative_data_score` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `people_application_id_foreign` (`application_id`),
  KEY `people_external_reference_index` (`external_reference`),
  CONSTRAINT `people_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_role` (
  `role_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permission_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  KEY `permission_role_role_id_foreign` (`role_id`),
  KEY `permission_role_permission_id_foreign` (`permission_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resource` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `platform_domains`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `platform_domains` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `platform_id` bigint unsigned NOT NULL,
  `group_id` bigint unsigned DEFAULT NULL,
  `domain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `platform_domains_domain_unique` (`domain`),
  KEY `platform_domains_platform_id_foreign` (`platform_id`),
  CONSTRAINT `platform_domains_platform_id_foreign` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `platforms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ppsr_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ppsr_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `equifax_report_id` bigint unsigned NOT NULL,
  `registration_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `search_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `search_certificate_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `restriction_detail` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ppsr_details_equifax_report_id_foreign` (`equifax_report_id`),
  CONSTRAINT `ppsr_details_equifax_report_id_foreign` FOREIGN KEY (`equifax_report_id`) REFERENCES `equifax_reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `privacy_disclosures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `privacy_disclosures` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `person_id` bigint unsigned NOT NULL,
  `loan_writer_id` bigint unsigned DEFAULT NULL,
  `document_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Current',
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `middle_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `signed_at` datetime DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `privacy_disclosures_status_index` (`status`),
  KEY `privacy_disclosures_expires_at_index` (`expires_at`),
  KEY `privacy_disclosures_application_id_foreign` (`application_id`),
  KEY `privacy_disclosures_person_id_foreign` (`person_id`),
  KEY `privacy_disclosures_loan_writer_id_foreign` (`loan_writer_id`),
  CONSTRAINT `privacy_disclosures_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `privacy_disclosures_loan_writer_id_foreign` FOREIGN KEY (`loan_writer_id`) REFERENCES `users` (`id`),
  CONSTRAINT `privacy_disclosures_person_id_foreign` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `purchase_known` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_price` double DEFAULT NULL,
  `cash_deposit` double DEFAULT NULL,
  `trade_in_amount` double DEFAULT NULL,
  `trade_in_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payout_amount` double DEFAULT NULL,
  `payout_to` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `required_loan_amount` double DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `condition` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year_of_manufacture` int DEFAULT NULL,
  `make` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `make_code` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_code` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variant` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variant_code` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vin` varchar(17) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hin` varchar(14) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` text COLLATE utf8mb4_unicode_ci,
  `engine_number` text COLLATE utf8mb4_unicode_ci,
  `registration_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registration_state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nvic` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transmission` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fuel_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `colour` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `odometer` int DEFAULT NULL,
  `hours` int DEFAULT NULL,
  `trade_low` double DEFAULT NULL,
  `trade_value` double DEFAULT NULL,
  `retail_value` double DEFAULT NULL,
  `vehicle_rrp` double DEFAULT NULL,
  `dealer_retail` double DEFAULT NULL,
  `vendor_known` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_name` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_business` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_contact_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `vendor_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `build_date` date DEFAULT NULL,
  `compliance_date` date DEFAULT NULL,
  `is_financed` tinyint(1) NOT NULL DEFAULT '1',
  `lender` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchases_application_id_foreign` (`application_id`),
  KEY `purchases_address_id_foreign` (`address_id`),
  CONSTRAINT `purchases_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `purchases_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `quote_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quote_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guid` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `active` tinyint NOT NULL DEFAULT '1',
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_product` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quote_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Standalone',
  `amount_required` double DEFAULT NULL,
  `term_requested` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `balloon_requested` double DEFAULT NULL,
  `balloon_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '$',
  `balloon_percentage` double DEFAULT NULL,
  `asset_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_asset_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_condition` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_year` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nvic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trade_low` double DEFAULT NULL,
  `trade_in_amount` double DEFAULT NULL,
  `trade_value` double DEFAULT NULL,
  `retail_value` double DEFAULT NULL,
  `applicant_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `residential_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `property_owner` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `credit_history` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_broker_fee` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_writing_rate` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `term_current_employment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_bankrupt` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_purchase_price` double DEFAULT NULL,
  `deposit` double DEFAULT NULL,
  `term_current_residential` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payout_amount` double DEFAULT NULL,
  `business_in_operation_term` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `abn_registered_term` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gst_registered_term` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `term_previous_residential` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `term_previous_employment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gap_between_jobs` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_make` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_variant` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_series` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_transmission` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_fuel_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_body_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_glasses_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_doors` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_gross_mass` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_rrp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_income_verification_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `client_age` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `credit_score_range` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_terms` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_discount_rate` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asset_broker` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `template` tinyint(1) DEFAULT NULL,
  `dealer_retail` double DEFAULT NULL,
  `brokerage_amount` double DEFAULT NULL,
  `brokerage_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `electric_vehicle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quote_settings_user_id_foreign` (`user_id`),
  CONSTRAINT `quote_settings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `quotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quotes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `quoteable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quoteable_id` bigint unsigned NOT NULL,
  `results` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quotes_quoteable_type_quoteable_id_index` (`quoteable_type`,`quoteable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `references`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `references` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `kind_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `name` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_name` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_business` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `references_application_id_foreign` (`application_id`),
  KEY `references_address_id_foreign` (`address_id`),
  CONSTRAINT `references_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `references_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referral_hub_agreement_fees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referral_hub_agreement_fees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `referral_hub_agreement_id` bigint unsigned NOT NULL,
  `loan_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fee_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `flat_fees` json DEFAULT NULL,
  `percentage_fees` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referral_hub_agreement_fees_referral_hub_agreement_id_foreign` (`referral_hub_agreement_id`),
  CONSTRAINT `referral_hub_agreement_fees_referral_hub_agreement_id_foreign` FOREIGN KEY (`referral_hub_agreement_id`) REFERENCES `referral_hub_agreements` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referral_hub_agreement_terms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referral_hub_agreement_terms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `available` tinyint(1) NOT NULL DEFAULT '0',
  `referral_hub_id` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referral_hub_agreement_terms_referral_hub_id_foreign` (`referral_hub_id`),
  CONSTRAINT `referral_hub_agreement_terms_referral_hub_id_foreign` FOREIGN KEY (`referral_hub_id`) REFERENCES `referral_hubs` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referral_hub_agreements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referral_hub_agreements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_id` bigint unsigned NOT NULL,
  `referral_hub_id` bigint unsigned NOT NULL,
  `referral_hub_agreement_terms_id` bigint unsigned NOT NULL,
  `rendered_terms` text COLLATE utf8mb4_unicode_ci,
  `document_path` text COLLATE utf8mb4_unicode_ci,
  `created_by_id` bigint unsigned NOT NULL,
  `executed_by_id` bigint unsigned DEFAULT NULL,
  `executed_at` datetime DEFAULT NULL,
  `terminated_by_id` bigint unsigned DEFAULT NULL,
  `terminated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referral_hubs_agreements_group_id_foreign` (`group_id`),
  KEY `referral_hubs_agreements_referral_hub_id_foreign` (`referral_hub_id`),
  KEY `referral_hubs_agreements_referral_hub_agreement_terms_id_foreign` (`referral_hub_agreement_terms_id`),
  KEY `referral_hubs_agreements_created_by_id_foreign` (`created_by_id`),
  KEY `referral_hubs_agreements_executed_by_id_foreign` (`executed_by_id`),
  KEY `referral_hubs_agreements_terminated_by_id_foreign` (`terminated_by_id`),
  CONSTRAINT `referral_hubs_agreements_created_by_id_foreign` FOREIGN KEY (`created_by_id`) REFERENCES `users` (`id`),
  CONSTRAINT `referral_hubs_agreements_executed_by_id_foreign` FOREIGN KEY (`executed_by_id`) REFERENCES `users` (`id`),
  CONSTRAINT `referral_hubs_agreements_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`),
  CONSTRAINT `referral_hubs_agreements_referral_hub_agreement_terms_id_foreign` FOREIGN KEY (`referral_hub_agreement_terms_id`) REFERENCES `referral_hub_agreement_terms` (`id`),
  CONSTRAINT `referral_hubs_agreements_referral_hub_id_foreign` FOREIGN KEY (`referral_hub_id`) REFERENCES `referral_hubs` (`id`),
  CONSTRAINT `referral_hubs_agreements_terminated_by_id_foreign` FOREIGN KEY (`terminated_by_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referral_hub_fees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referral_hub_fees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `referral_hub_id` bigint unsigned NOT NULL,
  `loan_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fee_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `flat_fees` json DEFAULT NULL,
  `percentage_fees` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referral_hub_fees_referral_hub_id_foreign` (`referral_hub_id`),
  CONSTRAINT `referral_hub_fees_referral_hub_id_foreign` FOREIGN KEY (`referral_hub_id`) REFERENCES `referral_hubs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referral_hubs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referral_hubs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority` int DEFAULT NULL,
  `loan_types` json NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `available` tinyint(1) NOT NULL DEFAULT '0',
  `states` json DEFAULT NULL,
  `enterprise_ids` json DEFAULT NULL,
  `supports_co_pilot` tinyint(1) NOT NULL DEFAULT '0',
  `only_enterprise_accessible` tinyint(1) NOT NULL DEFAULT '0',
  `automatically_create_default_agreement` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `referral_hubs_group_id_foreign` (`group_id`),
  CONSTRAINT `referral_hubs_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `role_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_role` (
  `assigner_role_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `assignee_role_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  KEY `role_role_assigner_role_id_foreign` (`assigner_role_id`),
  KEY `role_role_assignee_role_id_foreign` (`assignee_role_id`),
  CONSTRAINT `role_role_assignee_role_id_foreign` FOREIGN KEY (`assignee_role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_role_assigner_role_id_foreign` FOREIGN KEY (`assigner_role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `role_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  KEY `role_user_role_id_foreign` (`role_id`),
  KEY `role_user_user_id_foreign` (`user_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `scheduled_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `scheduled_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `loan_id` bigint unsigned NOT NULL,
  `period` int NOT NULL,
  `date` date NOT NULL,
  `payment_amount` decimal(10,2) NOT NULL,
  `plus_regular_payment` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `scheduled_payments_loan_id_foreign` (`loan_id`),
  CONSTRAINT `scheduled_payments_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sms_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sms_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `mobile_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `external_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms_from_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivered_on` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `application_id` bigint unsigned NOT NULL,
  `recipient_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sms_messages_application_id_foreign` (`application_id`),
  KEY `sms_messages_recipient_id_foreign` (`recipient_id`),
  CONSTRAINT `sms_messages_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`),
  CONSTRAINT `sms_messages_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `people` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `softwares`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `softwares` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `splits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `splits` (
  `id` bigint unsigned NOT NULL,
  `kind_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group_id` bigint unsigned NOT NULL,
  `split_percentage` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  UNIQUE KEY `splits_kind_id_group_id_unique` (`kind_id`,`group_id`),
  UNIQUE KEY `splits_id_unique` (`id`),
  KEY `splits_group_id_foreign` (`group_id`),
  CONSTRAINT `splits_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`),
  CONSTRAINT `splits_kind_id_foreign` FOREIGN KEY (`kind_id`) REFERENCES `kinds` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `subs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned DEFAULT NULL,
  `primary_applicant_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `application_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stage` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `required_loan_amount` double DEFAULT NULL,
  `application_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_lead` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_scenario` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sf_opportunity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `credit_officer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `settlement_officer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sale_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_condition` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year_of_manufacture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `make` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variant` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nvic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `deposit` decimal(10,2) DEFAULT NULL,
  `trade_in_value` decimal(10,2) DEFAULT NULL,
  `purchase_sub_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_product` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_term` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_used` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_purchase_price` int DEFAULT NULL,
  `cash_deposit` int DEFAULT NULL,
  `trade_in_amount` int DEFAULT NULL,
  `payout_amount` int DEFAULT NULL,
  `quoted_bank_fees` double DEFAULT NULL,
  `balloon` decimal(10,2) DEFAULT NULL,
  `origination_fee` double DEFAULT NULL,
  `regular_monthly_payment` double DEFAULT NULL,
  `payment_frequency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_terms` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unsecured_loan_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_amount_financed` double DEFAULT NULL,
  `total_bank_fees` decimal(10,2) DEFAULT NULL,
  `base_rate` decimal(4,2) DEFAULT NULL,
  `loan_rate` decimal(4,2) DEFAULT NULL,
  `brokerage_inc_gst` double DEFAULT NULL,
  `settlement_date` date DEFAULT NULL,
  `application_created_date` date DEFAULT NULL,
  `approval_date` date DEFAULT NULL,
  `closed_date` date DEFAULT NULL,
  `total_income` double DEFAULT NULL,
  `total_expenses` double DEFAULT NULL,
  `total_surplus` double DEFAULT NULL,
  `total_assets` double DEFAULT NULL,
  `total_liabilities` double DEFAULT NULL,
  `total_net_position` double DEFAULT NULL,
  `approval_conditions` text COLLATE utf8mb4_unicode_ci,
  `settlement_docs_req` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subs_application_id_foreign` (`application_id`),
  CONSTRAINT `subs_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `term_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `term_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `term_groups_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `term_term_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `term_term_group` (
  `term_id` bigint unsigned NOT NULL,
  `term_group_id` bigint unsigned NOT NULL,
  KEY `term_term_group_term_id_foreign` (`term_id`),
  KEY `term_term_group_term_group_id_foreign` (`term_group_id`),
  CONSTRAINT `term_term_group_term_group_id_foreign` FOREIGN KEY (`term_group_id`) REFERENCES `term_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `term_term_group_term_id_foreign` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `terms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `terms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `terms_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `themes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `themes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organisation_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mail_config` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `themes_slug_unique` (`slug`),
  KEY `themes_organisation_id_foreign` (`organisation_id`),
  CONSTRAINT `themes_organisation_id_foreign` FOREIGN KEY (`organisation_id`) REFERENCES `organisations` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_preferences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `active_group_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_preferences_user_id_foreign` (`user_id`),
  KEY `user_preferences_active_group_id_foreign` (`active_group_id`),
  CONSTRAINT `user_preferences_active_group_id_foreign` FOREIGN KEY (`active_group_id`) REFERENCES `groups` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `user_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `settingable_id` bigint unsigned DEFAULT NULL,
  `settingable_type` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bid` tinyint unsigned DEFAULT NULL,
  `b2b` tinyint unsigned DEFAULT NULL,
  `assister` tinyint DEFAULT '0',
  `locked_rate` tinyint(1) DEFAULT NULL,
  `locked_discount` double DEFAULT NULL,
  `can_submit_app_own` tinyint NOT NULL DEFAULT '0',
  `can_submit_app_others` tinyint NOT NULL DEFAULT '0',
  `can_select_app_owner_own` tinyint NOT NULL DEFAULT '0',
  `can_select_app_owner_others` tinyint NOT NULL DEFAULT '0',
  `attach_to_users_on_applications_created` tinyint NOT NULL DEFAULT '0',
  `attach_to_users_on_applications_updated` tinyint NOT NULL DEFAULT '0',
  `can_select_app_commercial_funding` tinyint(1) NOT NULL DEFAULT '0',
  `can_select_app_commercial_asset` tinyint(1) NOT NULL DEFAULT '0',
  `can_select_app_consumer_personal` tinyint(1) NOT NULL DEFAULT '0',
  `can_select_app_consumer_asset` tinyint(1) NOT NULL DEFAULT '0',
  `can_select_scenario` tinyint(1) NOT NULL DEFAULT '0',
  `can_select_tnf` tinyint(1) NOT NULL DEFAULT '0',
  `can_select_quote` tinyint(1) NOT NULL DEFAULT '0',
  `can_select_application` tinyint(1) NOT NULL DEFAULT '0',
  `can_select_app_inspector` tinyint DEFAULT '0',
  `can_select_integrations` tinyint DEFAULT '0',
  `can_select_credit_papers` tinyint NOT NULL DEFAULT '0',
  `can_use_application_forms` tinyint(1) NOT NULL DEFAULT '0',
  `can_execute_referral_hub_agreement` tinyint(1) NOT NULL DEFAULT '0',
  `asset_broker` tinyint(1) NOT NULL DEFAULT '0',
  `restrict_to_lightning_lenders` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `show_on_website` tinyint(1) NOT NULL DEFAULT '0',
  `introducer` tinyint(1) DEFAULT '0',
  `introducer_support` tinyint(1) DEFAULT '0',
  `can_use_document_data_via_mycrm` tinyint(1) NOT NULL DEFAULT '1',
  `api_rate_limit` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_settings_settingable_type_settingable_id_index` (`settingable_type`,`settingable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by_user_id` bigint unsigned DEFAULT NULL,
  `default_group_id` bigint unsigned DEFAULT NULL,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nodifi',
  `active` tinyint(1) DEFAULT NULL,
  `nodificrm_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mycrm_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferred_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS ((case when ((`preferred_name` is not null) and (`preferred_name` <> _utf8mb4'')) then `preferred_name` when ((`first_name` is not null) and (`first_name` <> _utf8mb4'') and ((`last_name` is null) or (`last_name` = _utf8mb4''))) then `first_name` when ((`last_name` is not null) and (`last_name` <> _utf8mb4'') and ((`first_name` is null) or (`first_name` = _utf8mb4''))) then `last_name` when ((`first_name` is not null) and (`last_name` is not null) and (`first_name` <> _utf8mb4'') and (`last_name` <> _utf8mb4'')) then trim(concat(`first_name`,_utf8mb4' ',`last_name`)) else `username` end)) VIRTUAL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_confirmed` tinyint(1) NOT NULL DEFAULT '0',
  `is_invited_applicant` tinyint(1) NOT NULL DEFAULT '0',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `photo` text COLLATE utf8mb4_unicode_ci,
  `contractor_abn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `broker_manager` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  KEY `users_default_group_id_foreign` (`default_group_id`),
  KEY `users_platform_index` (`platform`),
  CONSTRAINT `users_default_group_id_foreign` FOREIGN KEY (`default_group_id`) REFERENCES `groups` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `validation_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `validation_rules` (
  `id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `field_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint NOT NULL,
  `resource` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strict` tinyint NOT NULL,
  `level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `validator` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `validations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `validations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `field_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `validatable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `validatable_id` bigint unsigned DEFAULT NULL,
  `application_id` bigint unsigned DEFAULT NULL,
  `validation_rule_id` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rule_resource` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rule_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rule_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passed` tinyint(1) NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `validations_validation_rule_id_foreign` (`validation_rule_id`),
  KEY `validations_application_id_foreign` (`application_id`),
  KEY `validations_validatable_type_validatable_id_index` (`validatable_type`,`validatable_id`),
  CONSTRAINT `validations_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `validations_validation_rule_id_foreign` FOREIGN KEY (`validation_rule_id`) REFERENCES `validation_rules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `visas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `visas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `subclass` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `home_affairs_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webhook_calls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webhook_calls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `headers` json DEFAULT NULL,
  `payload` json DEFAULT NULL,
  `exception` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webhook_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webhook_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `subscription_id` bigint unsigned NOT NULL,
  `webhook_url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` json NOT NULL,
  `headers` json NOT NULL,
  `meta` json NOT NULL,
  `tags` json NOT NULL,
  `attempt` int NOT NULL,
  `response` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `error_type` text COLLATE utf8mb4_unicode_ci,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `webhook_notifications_subscription_id_foreign` (`subscription_id`),
  CONSTRAINT `webhook_notifications_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `webhook_subscriptions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `webhook_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `webhook_subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_id` bigint unsigned DEFAULT NULL,
  `events` json DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `signing_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `webhook_subscriptions_group_id_unique` (`group_id`),
  CONSTRAINT `webhook_subscriptions_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2016_06_01_000001_create_oauth_auth_codes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'2016_06_01_000002_create_oauth_access_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'2016_06_01_000003_create_oauth_refresh_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2016_06_01_000004_create_oauth_clients_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2016_06_01_000005_create_oauth_personal_access_clients_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2018_01_01_000000_create_action_events_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2018_12_31_095425_create_nova_twofa_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2019_05_10_000000_add_fields_to_action_events_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2019_08_20_130330_create_fam_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2019_12_14_000001_create_personal_access_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2020_06_03_005423_create_flex_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2020_11_04_064907_create_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2020_11_05_022442_create_failed_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2020_12_17_225016_add_comprehensive_credit_score_in_people_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2021_01_11_061051_update_flx1_steps_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2021_01_17_220511_create_events_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2021_01_17_221320_alter_event_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2021_01_17_223313_add_submission_flow_statuses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2021_01_19_014200_create_sf1_cases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2021_01_19_024313_add_archived_at_in_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2021_01_27_044514_create_role_role_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2021_01_29_001735_add_missing_quote_fields_from_nod_in_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2021_02_04_030923_add_visa_field_to_people_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2021_02_05_051047_add_more_fields_in_sf1_cases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2021_02_09_225619_add_missing_fields_in_sf1_cases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2021_02_10_043436_rename_flow_statuses_submitted_to_completed',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2021_02_12_054823_rename_sf1_cases_table_to_subs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2021_02_17_015214_add_budgeted_payment_amount_field_to_loans',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2021_02_17_020749_created_bids_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2021_02_17_030512_created_bid_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2021_02_23_021030_add_finance_for_business_purposes_in_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32,'2021_03_01_211309_create_calculations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33,'2021_03_05_015845_create_leads_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34,'2021_03_05_044258_add_file_url_in_bids_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35,'2021_03_10_040518_add_loan_type_in_leads_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36,'2021_03_12_014115_add_scenario_fields_to_leads_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37,'2021_03_15_065433_create_user_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38,'2021_03_16_172833_update_boxes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (39,'2021_03_18_231316_add_b2b_field_in_user_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (40,'2021_03_24_021730_add_username_column_password_resets',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (41,'2021_03_24_023532_create_flx1_redirects_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (42,'2021_03_26_043633_add_additional_fields_in_leads_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (43,'2021_03_27_043417_add_active_column_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (44,'2021_03_28_015533_add_can_bypass_column_flx1_steps_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (45,'2021_03_28_034953_create_quote_settings_quotes_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (46,'2021_03_29_222739_flex1_3756',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (47,'2021_03_30_015342_flex1_3778_partner_lead',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (48,'2021_03_30_110030_convert_users_active_field_data_type',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (49,'2021_03_31_201001_change_lead_purchase_1_purchase_price',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (50,'2021_04_06_233932_rename_lead_person_1_parent_part_kind_id_to_person_1_part',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (51,'2021_04_09_002357_add_created_by_user_id_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (52,'2021_04_14_061347_add_loan_type_field_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (53,'2021_04_14_082316_remove_loan_type_from_calculations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (54,'2021_04_20_030344_create_softwares_mappings_mapping_results_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (55,'2021_05_03_074046_add_sf_object_id_column_subs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (56,'2021_05_07_171323_convert_flx1_setting_value_to_string',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (57,'2021_05_10_051311_create_flex_tags_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (58,'2021_05_18_003515_add_b2c_columns_for_boxes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (59,'2021_05_19_230142_update_subs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (60,'2021_05_20_032342_add_meta_data_column_to_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (61,'2021_05_20_060725_create_file_notes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (62,'2021_05_24_025723_add_client_id_to_eventlogs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (63,'2021_05_31_000550_add_highest_step_field_to_flx1_flow_statuses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (64,'2021_05_31_071203_add_comprehensive_credit_score_source_column_to_people',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (65,'2021_06_09_001446_add_new_column_financials_available_to_leads',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (66,'2021_06_09_012747_add_sf_scenario_id_to_subs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (67,'2021_06_17_034821_rename_subs_sf_fields',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (68,'2021_07_01_013318_update_data_type_of_vendor_name_in_purchases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (69,'2021_07_19_025612_add_active_field_to_roles_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (70,'2021_07_21_025531_add_organisation_relationship_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (71,'2021_07_29_020946_add_oll_flows_new_fields',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (72,'2021_08_03_064531_update_data_type_of_value_in_flx1_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (73,'2021_08_06_052027_add_included_enabled_fields_to_step_statuses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (74,'2021_08_10_053058_add_property_owner_to_quote_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (75,'2021_08_12_001811_add_glasses_code_fields_in_purchases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (76,'2021_08_22_234235_add_locked_rate_user_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (77,'2021_08_25_193039_create_nova_notifications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (78,'2021_08_30_011627_flex1_5955',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (79,'2021_09_02_052811_make_applications_group_nullable',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (80,'2021_09_03_062657_convert_application_fk_to_nullable',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (81,'2021_09_07_051932_add_clone_fields_to_applications',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (82,'2021_09_14_013456_update_data_type_of_payout_to_in_purchases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (83,'2021_09_15_012544_add_situation_casual_under_20_hours',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (84,'2021_09_20_004850_update_fields_for_flex_6216',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (85,'2021_09_24_042339_alter_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (86,'2021_09_27_002914_add_slug_organisations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (87,'2021_09_28_013745_new_update_user_tables_6216',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (88,'2021_10_01_050448_alter_token_boxes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (89,'2021_10_01_065913_alter_iframe_url_boxes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (90,'2021_10_06_023948_update_organisation_foreign_keys',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (91,'2021_10_06_045845_add_new_group_fields',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (92,'2021_10_19_032312_create_aux_plenti_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (93,'2021_10_22_025511_update_groups_slug',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (94,'2021_10_22_052651_flex1_6637',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (95,'2021_10_25_004316_add-field-in--usersetting-locked-discount',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (96,'2021_10_26_004911_change_lockedrate_datatype',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (97,'2021_10_26_021704_add_employment_contact_phone_field_to_incomes',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (98,'2021_10_28_065023_add_columns_for_bid_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (99,'2021_10_28_232329_change_lockedrate_datatype_int',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (100,'2021_11_04_021841_remove_fk_groups_eventlogs',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (101,'2021_11_08_010448_add_tmd_fields_in_bids',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (102,'2021_11_11_024233_add_tempate_quote_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (103,'2021_11_16_222650_add_is_tnf_field_subs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (104,'2021_11_19_025622_add_tnf_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (105,'2021_11_22_223221_update_aux_resource_foreign_keys',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (106,'2021_11_23_043759_flex1_7096',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (107,'2021_11_24_165647_make_quote_settings_template_nullable',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (108,'2021_11_29_042710_change_output_datatype_to_longtext',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (109,'2021_11_29_222830_create_lender_subs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (110,'2021_12_22_021844_add_parent_flow_id_in_flx1_flows_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (111,'2021_12_29_044222_add_description_to_term_group',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (112,'2021_12_30_232450_create_aux_now_finance_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (113,'2022_01_11_235608_create_flix1_listeners_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (114,'2022_01_11_235608_create_flx1_listeners_events_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (115,'2022_01_17_050800_add_source_in_term_groups',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (116,'2022_01_25_040901_add_temporary_field_partner_employed',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (117,'2022_01_28_004324_add_lender_fields_and_remove_aux_resources',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (118,'2022_01_31_070615_add_lender_fields_and_remove_aux_now_finance',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (119,'2022_02_01_163315_add_css_class_to_flx1_steps_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (120,'2022_02_06_230448_add_hybrid_tnf_field_in_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (121,'2022_02_08_050813_add_new_access_usersettings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (122,'2022_02_08_075820_add_submit_to_lender_in_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (123,'2022_02_15_045333_add_lender_society_one_fields',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (124,'2022_03_04_011733_add_entity_id_and_entity_type_in_flx1_flow_statuses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (125,'2022_03_08_013248_add_position_on_card_column_people_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (126,'2022_04_26_000000_add_fields_to_nova_notifications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (127,'2022_05_15_230924_add_purchase_kind_in_leads_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (128,'2022_06_28_005758_update_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (129,'2022_06_29_013634_create_assisters_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (130,'2022_06_29_014124_create_assisters_submissions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (131,'2022_07_05_055355_alter_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (132,'2022_07_06_233251_create_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (133,'2022_07_07_045023_create_lender_quote_algorithms_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (134,'2022_07_08_004610_create_lender_submissions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (135,'2022_07_10_225646_add_source_external_field_in_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (136,'2022_07_19_000049_add_on_event_flow_to_flx1_redirects_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (137,'2022_08_01_013625_add_app_loan_type_and_primary_applicant_name_in_calculations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (138,'2022_08_07_164304_add_token_name_to_event_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (139,'2022_08_12_014313_alter_credit_officer_name_column_in_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (140,'2022_08_24_024252_alter_lender_submissions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (141,'2022_08_24_181315_add_submitted_target_date_in_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (142,'2022_09_01_042301_alter_active_email_theme_id_to_groups',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (143,'2022_09_01_183912_add_data_field_to_flx1_flow_statuses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (144,'2022_09_08_032914_create_connector_types_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (145,'2022_09_08_032915_create_connectors_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (146,'2022_09_12_072334_add_actual_fields_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (147,'2022_09_15_233726_add_lender_submission_connector_type_id_to_lender_quote_algorithms',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (148,'2022_09_16_013947_add_lender_plenti_forsee_repayment_column_in_people_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (149,'2022_09_19_120611_add_assister_field_to_user_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (150,'2022_09_28_042329_add_actual_lender_quote_algorithm_slug_column_in_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (151,'2022_10_25_224840_add_lender_pepper_risk_tier_column_in_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (152,'2022_10_25_225241_add_lender_pepper_columns_in_people_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (153,'2022_10_28_053352_add_column_in_incomes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (154,'2022_11_01_000001_create_features_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (155,'2022_11_01_114603_add_lender_pepper_columns_in_occupancies_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (156,'2022_11_04_014225_add_mail_config_to_themes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (157,'2022_11_07_160200_add_lender_pepper_columns_in_expenses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (158,'2022_11_16_001325_add_build_and_compliance_date_to_purchases',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (159,'2022_11_21_061855_update_people_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (160,'2022_11_30_014932_add_morris_related_columns_in_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (161,'2022_12_06_045823_add_asset_broker_field_in_user_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (162,'2022_12_09_000640_add_can_select_app_inspector_field_to_user_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (163,'2022_12_12_011633_add_lender_slug_in_lender_submissions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (164,'2022_12_12_070423_add_asset_broker_in_quote_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (165,'2022_12_13_045854_alter_asset_broker_field_in_quote_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (166,'2022_12_16_051706_add_provider_to_oauth_clients_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (167,'2022_12_19_000000_create_field_attachments_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (168,'2022_12_21_001802_add_actual_lender_in_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (169,'2022_12_21_041729_enable_can_select_app_inspector_field_user_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (170,'2022_12_22_053601_add_lender_wisr_columns',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (171,'2023_01_06_000000_add_uuid_to_failed_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (172,'2023_01_17_215553_add_can_select_integrations_field_in_user_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (173,'2023_02_06_221038_add_name_fields_to_user',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (174,'2023_02_06_221038_add_state_fields_to_user',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (175,'2023_02_07_003433_add_primary_split_to_income',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (176,'2023_02_09_031851_enable_can_select_integrations_field_user_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (177,'2023_02_16_031715_add_credit_officer_id_to_application',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (178,'2023_02_16_162036_add_lead_type_to_leads_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (179,'2023_03_01_093631_update_constraints_cascade_on_delete_on_two_fa',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (180,'2023_03_02_235133_add_meta_column_to_event_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (181,'2023_03_23_025930_create_webhook_subscriptions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (182,'2023_03_23_030408_create_webhook_notifications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (183,'2023_03_27_220137_add_closed_reason_to_application',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (184,'2023_03_29_231916_create_webhook_events_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (185,'2023_04_14_012820_create_kyc_lookups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (186,'2023_04_17_013753_drop_old_box_data',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (187,'2023_04_17_064830_fix_application_meta_data',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (188,'2023_04_21_200000_add_two_factor_columns_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (189,'2023_05_08_030707_add_lender_field_to_businesses',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (190,'2023_05_17_040355_add_lender_field_to_resources',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (191,'2023_05_25_062129_add_new_lender_fields',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (192,'2023_05_30_010311_lender_slug_modifications',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (193,'2023_05_30_063507_update_actual_lender_field',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (194,'2023_05_31_022353_rename_supported_loans_field',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (195,'2023_06_01_054041_rename_connector_type_slugs',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (196,'2023_06_05_011715_add_soft_deletes_to_connectors',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (197,'2023_06_05_233440_add_lender_to_application_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (198,'2023_06_08_011357_add_lender_id_to_connector_types',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (199,'2023_06_12_161037_add_lender_field_to_people_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (200,'2023_06_12_161729_add_lender_field_to_occupancy_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (201,'2023_06_12_235809_pepper_commercial_field_additions',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (202,'2023_06_28_003618_add_default_group_to_user',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (203,'2023_07_04_055231_add_group_settings_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (204,'2023_07_14_110340_alter_colour_purchase_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (205,'2023_07_25_014255_add_two_factor_confirmed',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (206,'2023_08_01_065700_create_privacy_disclosures_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (207,'2023_08_04_005928_additional_privacy_disclosure_fields',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (208,'2023_08_07_053421_add_status_and_application_id_to_privacy_disclosures',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (209,'2023_08_09_023035_add_dealer_retail_in_quote_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (210,'2023_08_09_070916_create_credit_proposal_disclosures_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (211,'2023_08_10_064927_add_cpdd_fields_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (212,'2023_08_25_070002_add_lender_field_to_addresses',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (213,'2023_09_01_005923_add_connector_id_to_lender_submissions',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (214,'2023_09_18_004647_add_notes_to_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (215,'2023_09_23_072445_add_box_sign_request_fields_to_bids_resource',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (216,'2023_10_18_225418_add_business_name_and_address_to_lenders',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (217,'2023_10_19_033816_drop_foreign_keys',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (218,'2023_10_19_033817_normalise_foreign_key_fields',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (219,'2023_10_19_050805_purge_deprecated_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (220,'2023_10_19_050806_purge_orphaned_polymorphic_records',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (221,'2023_10_22_215948_create_webhook_calls_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (222,'2023_10_23_043836_restore_foreign_keys',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (223,'2023_10_24_024754_add_additional_fields_to_cpd',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (224,'2023_11_15_053005_add_brokerage_amount_in_quote_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (225,'2023_11_21_035702_change_asset_description_to_text',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (226,'2023_11_21_124807_alter_slug_terms_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (227,'2023_11_21_125557_alter_slug_term_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (228,'2023_11_23_024822_add_restrict_to_lightning_lenders_column_in_user_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (229,'2023_11_29_050439_add_should_expand_to_lead',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (230,'2023_12_07_011646_add_phone_to_users',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (231,'2023_12_11_215545_add_brokerage_method',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (232,'2023_12_18_052432_add_crm_to_group',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (233,'2024_01_03_221351_add_website_url_to_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (234,'2024_01_15_233846_add_additional_fields_to_user_for_websites',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (235,'2024_01_15_234208_add_additional_fields_to_group_for_websites',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (236,'2024_01_16_002938_add_show_on_website_to_user_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (237,'2024_01_19_003815_add_address_and_photo_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (238,'2024_01_28_215139_modify_varchar_fields_to_test_fields_on_spdd_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (239,'2024_02_06_161736_add_lender_name_to_credit_proposal_disclosures_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (240,'2024_02_14_051824_add_equifax_report_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (241,'2024_02_21_213147_add_credit_information_and_proof_of_age_to_people_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (242,'2024_02_28_012139_add_commercial_enquiry_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (243,'2024_02_28_231833_remove_update_grow_lender_into_dynamoney',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (244,'2024_03_05_053204_remove_looking_for_in_credit_proposal_disclorure',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (245,'2024_03_12_211703_add_metadata_to_parts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (246,'2024_03_18_043334_create_calculators_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (247,'2024_03_19_194947_alter_request_response_equifax_report_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (248,'2024_03_20_043537_add_application_type_to_application_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (249,'2024_03_23_144313_add_form_fields_to_equifax_reports_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (250,'2024_03_24_224334_create_credit_papers_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (251,'2024_03_24_225223_add_name_fields_in_equifax_reports_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (252,'2024_03_28_003438_add_pdf_path_field_in_equifax_reports_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (253,'2024_04_02_005659_create_commercial_scenario_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (254,'2024_04_02_165123_add_mycrm_id_to_users_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (255,'2024_04_04_024608_add_current_address_in_equifax_reports_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (256,'2024_04_10_001719_create_commercial_scenario_business_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (257,'2024_04_11_055243_make_calculator_entity_relationships_many_to_many',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (258,'2024_04_11_235602_create_commissions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (259,'2024_04_11_235614_create_splits_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (260,'2024_04_12_014704_add_additional_fields_in_equifax_reports_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (261,'2024_04_12_42069_alter_commercial_scenario_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (262,'2024_04_15_012646_create_financial_analyses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (263,'2024_04_16_070745_create_activity_log_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (264,'2024_04_17_061626_add_aggregate_children_to_calculators',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (265,'2024_04_23_113507_add_description_equifax_reports_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (266,'2024_04_24_000125_add_select_credit_papers_user_setting',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (267,'2024_04_24_061446_add_earnings_multiple_to_financial_analyses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (268,'2024_04_25_034526_remove_unique_constraint_to_support_soft_deletes',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (269,'2024_05_01_060407_add_price_to_equifax_reports_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (270,'2024_05_02_055458_add_active_column_to_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (271,'2024_05_06_112611_migrate_old_equifax_reports_data_to_form_request',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (272,'2024_05_07_044604_create_referral_hubs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (273,'2024_05_08_055100_create_referral_hubs_agreement_terms_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (274,'2024_05_08_152949_add_can_use_application_forms_to_user_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (275,'2024_05_10_000737_create_ppsr_details_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (276,'2024_05_12_224753_remove_invalid_serialised_statement_of_position_calculators',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (277,'2024_05_13_055914_alter_referral_hub_availability_to_boolean',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (278,'2024_05_13_153425_convert_calculator_inputs_to_keys',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (279,'2024_05_14_013650_create_referral_hubs_agreements_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (280,'2024_05_20_093248_create_living_expenses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (281,'2024_05_21_063138_add_reference_column_to_commissions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (282,'2024_05_23_032705_update_commercial_enquiry_to_have_management_experience_field',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (283,'2024_05_23_133838_constrain_living_expenses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (284,'2024_05_24_012634_rename_referral_hub_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (285,'2024_05_26_232737_add_states_to_referral_hubs',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (286,'2024_05_28_045318_add_referred_by_id_to_application',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (287,'2024_05_28_234457_add_restriction_detail_in_ppsr_details_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (288,'2024_06_04_062506_create_sms_messages_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (289,'2024_06_12_060826_add_original_tenant_to_groups',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (290,'2024_06_20_013648_add_electric_vehicle_in_quote_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (291,'2024_06_24_041653_add_enterprise_id',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (292,'2024_06_24_043523_add_can_execute_referral_hub_agreement',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (293,'2024_06_25_022439_add_referral_fields_to_leads_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (294,'2024_06_25_045325_create_referral_hub_fees_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (295,'2024_06_25_045355_create_referral_hub_agreement_fees_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (296,'2024_06_26_042749_add_external_reference_to_leads',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (297,'2024_06_27_010141_update_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (298,'2024_07_01_000454_add_co_pilot_flag_to_referral_hubs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (299,'2024_07_02_014116_add_loanwriter_to_privacy',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (300,'2024_07_04_065217_update_financial_analysis_earnings_multiple_to_snake_case',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (301,'2024_07_11_062007_make_commission_fields_nullable',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (302,'2024_07_16_035649_add_referred_to_id_to_application',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (303,'2024_07_16_093701_add_phone_email_to_referral_hubs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (304,'2024_07_24_011911_remove_logo_path_from_referral_hubs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (305,'2024_07_25_051847_update_commission_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (306,'2024_07_29_045014_add_actual_final_date_to_application',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (307,'2024_07_29_053051_add_extra_fields_to_loan',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (308,'2024_07_29_235504_add_additional_fields_for_nodifi_provisioning',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (309,'2024_07_30_002538_remove_actual_naf_from_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (310,'2024_08_02_002946_add_enterprise_only_scope_to_referral_hubs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (311,'2024_08_18_021743_add_name_to_applications',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (312,'2024_08_19_033816_save_copy_of_agreement_terms',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (313,'2024_08_22_010749_link_referral_hub_terms_to_a_specific_referral_hub',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (314,'2024_08_22_041656_update_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (315,'2024_08_23_022532_create_amortisation_schedules_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (316,'2024_08_29_103525_add_vendor_fields_to_purchases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (317,'2024_09_02_005923_add_generated_name_column_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (318,'2024_09_03_040121_add_default_agreement_creation_to_referral_hubs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (319,'2024_09_04_010904_add_explicit_postcode_field_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (320,'2024_09_05_003111_update_fees_for_default_agreements_without_them',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (321,'2024_09_10_234849_add_platform_field_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (322,'2024_09_12_002428_update_webhook_calls',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (323,'2024_09_16_102740_add_vendor_type_business_to_purchases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (324,'2024_09_20_011955_create_application_quotes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (325,'2024_09_20_020548_add_application_quote_fields_to_quote_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (326,'2024_09_22_235904_change_purchases_description_to_text',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (327,'2024_09_23_233715_update_serial_number_to_text_on_purchases',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (328,'2024_09_27_144341_add_application_id_to_application_quotes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (329,'2024_09_30_015856_make_engine_number_text',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (330,'2024_10_01_092840_add_soft_deletes_to_application_quotes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (331,'2024_10_20_051238_add_columns_group_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (332,'2024_10_31_123930_add_trade_in_value_to_quote_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (333,'2024_10_31_135936_add_client_age_to_quote_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (334,'2024_11_03_223642_update_cpdd_and_bid_with_referral_fee_method',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (335,'2024_11_06_170551_add_top_six_lenders_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (336,'2024_11_13_002244_remove_top_six_lenders_from_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (337,'2024_11_15_080836_add_is_invited_applicant_field_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (338,'2024_11_18_032709_add_document_data_via_mycrm_to_user_settings',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (339,'2024_11_18_095134_add_has_changing_circumstances_to_bids_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (340,'2024_11_18_110007_add_has_changing_circumstances_to_credit_proposal_disclosures_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (341,'2024_11_19_082353_add_changing_circumstances_details_to_bids_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (342,'2024_11_19_082406_add_changing_circumstances_details_to_credit_proposal_disclosures_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (343,'2024_11_20_045102_add_serviceplan_to_group',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (344,'2024_11_26_042653_alter_column_default_for_document_data_via_mycrm_user_setting',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (345,'2024_12_12_004202_add_type_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (346,'2025_01_06_052753_add_pdf_path_to_referral_hub_agreement',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (347,'2025_01_06_145848_create_securities_and_facilities_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (348,'2025_01_08_055423_create_formulas_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (349,'2025_01_09_014523_add_default_locked_rate_in_user_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (350,'2025_01_09_015525_erase_crazy_historical_migration',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (351,'2025_01_09_033655_change_active_to_boolean_on_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (352,'2025_01_09_051931_change_description_other_field_type_in_assets_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (353,'2025_01_13_000553_add_individual_owner_to_commercial_securities',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (354,'2025_01_15_110726_support_existing_and_proposed_scenario_facilities',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (355,'2025_01_15_115221_add_proposed_scenario_facilities',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (356,'2025_01_15_211603_add_credit_license_source_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (357,'2025_02_05_222605_add_data_source_field_to_calculators_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (358,'2025_02_06_034306_migrate_commercial_scenario_securities_to_have_multiple_owners',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (359,'2025_02_07_003238_add_external_reference_to_entity_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (360,'2025_02_16_220228_remove_unused_scenarios_columns',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (361,'2025_02_16_223812_add_additional_fields_to_lead',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (362,'2025_02_21_003501_add_product_type_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (363,'2025_02_26_040055_add_trust_type_to_businesses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (364,'2025_03_04_225234_add_review_link_to_groups',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (365,'2025_03_11_032839_add_term_payments_to_loan',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (366,'2025_03_11_065055_create_broker_acknowledgements_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (367,'2025_03_12_154938_add_financed_field_to_purchases_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (368,'2025_03_14_004349_add_loan_funding_columns_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (369,'2025_03_16_215222_add_an_other_personal_loan_reason_column_to_loan',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (370,'2025_03_16_223347_add_fields_to_lenders',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (371,'2025_03_17_040843_add_groups_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (372,'2025_03_18_004601_add_balloon_method_and_percentage_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (373,'2025_03_23_220116_add_loan_is_monthly_repayment_adjusted_column_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (374,'2025_03_24_041108_add_index_to_guid_on_applications',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (375,'2025_03_27_004817_add_brokerage_fields_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (376,'2025_03_27_235626_add_lender_and_business_name_to_broker_acknowledgements',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (377,'2025_03_28_040805_create_notes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (378,'2025_03_28_044152_add_group_to_webhook_subscription',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (379,'2025_04_01_234812_create_client_group_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (380,'2025_04_03_024549_add_is_effective_rate_adjusted_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (381,'2025_04_06_231021_add_pdf_url_to_finance_logs',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (382,'2025_04_08_051419_add_scheduled_payments_to_loans',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (383,'2025_04_11_002606_add_loan_id_to_amortisation_schedules',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (384,'2025_04_11_145010_add_engagement_external_reference_to_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (385,'2025_04_14_001226_create_job_batches_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (386,'2025_04_16_062858_add_submitted_by_to_lender_submissions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (387,'2025_04_16_092242_add_middle_name_to_privacy_disclosures_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (388,'2025_04_16_231309_add_estimated_settlement_date_to_loans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (389,'2025_04_22_050901_update_equifax_reports_table_with_application_id_and_clean_up',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (390,'2025_04_23_050133_add_rate_limit_to_user_setting',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (391,'2025_04_30_113551_add_user_change_application_to_nullable_on_calculators_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (392,'2025_05_02_040254_add_new_fields_to_bid_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (393,'2025_05_20_042941_add_error_message_to_lender_submissions',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (394,'2025_05_20_233902_create_bank_statements_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (395,'2025_05_21_022816_add_priority_to_hubs',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (396,'2025_05_22_014431_add_subject_field_to_notes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (397,'2025_05_26_062228_add_is_primary_to_commercial_scenarios_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (398,'2025_05_26_231847_add_balloon_method_and_balloon_percentage_to_quote_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (399,'2025_05_28_062502_create_platform_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (400,'2025_06_03_011105_create_bank_statements_callbacks_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (401,'2025_06_06_070349_add_via_sms_to_bank_statement_requests_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (402,'2025_06_13_043515_add_referral_code_to_bank_statements_callbacks_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (403,'2025_06_16_024052_add_destination_group_id_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (404,'2025_06_18_010946_create_notifications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (405,'2025_06_20_003035_add_introducer_fields_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (406,'2025_06_20_003449_add_introducer_fields_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (407,'2025_06_25_073837_add_index_to_platform_column_on_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (408,'2025_06_26_072619_add_index_to_platform_on_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (409,'2025_06_26_072714_migrate_default_group_platform_to_users_platform',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (410,'2025_07_08_032828_create_document_collection_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (411,'2025_07_14_021205_add_document_signed_at_in_bids_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (412,'2025_07_15_054301_remove_trigger_assister_submission_field_on_referral_hubs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (413,'2025_07_16_021632_add_aggregator_upfront_split_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (414,'2025_07_17_010040_create_document_collection_files_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (415,'2025_07_23_014454_update_application_users_to_have_people_id',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (416,'2025_07_24_005032_create_insights_interaction_and_messages_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (417,'2025_07_31_015051_create_insights_interaction_prompts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (418,'2025_08_03_235955_add_allowed_scopes_to_oauth_clients_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (419,'2025_08_04_123420_update_fact_find_status_to_application_user',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (420,'2025_08_12_014529_add_fact_find_locked_on_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (421,'2025_08_14_044326_create_insights_knowledge_base_changes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (422,'2025_08_21_044038_create_insights_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (423,'2025_08_28_000212_remove_insights_interaction_prompts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (424,'2025_09_03_create_insights_interaction_message_feedback_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (425,'2025_09_08032184_add_task_prompt_and_system_role_to_insights_interactions',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (426,'2025_09_22_031555_create_equifax_relationship_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (427,'2025_09_24_151337_update_unique_slug_active_to_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (428,'2025_09_25_044808_add_pinned_column_to_insights_interactions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (429,'2025_09_26_050821_add_auto_apply_boolean_to_insights',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (430,'2025_09_29_060006_add_purpose_to_insight_knowledge_base_changes_and_documents',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (431,'2025_10_01_001443_add_input_and_output_token_count_to_insights_interaction_message_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (432,'2025_10_01_070450_add_polymorphic_columns_to_insights_table',1);
