/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `hem_family_situations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hem_family_situations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `dependants` tinyint unsigned NOT NULL,
  `relationship_status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hem_family_situations_relationship_status_dependants_unique` (`relationship_status`,`dependants`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `hem_lender_family_situations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hem_lender_family_situations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lender_id` bigint unsigned NOT NULL,
  `hem_family_situation_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lender_family_unique` (`lender_id`,`hem_family_situation_id`),
  KEY `hem_lender_family_situations_hem_family_situation_id_foreign` (`hem_family_situation_id`),
  CONSTRAINT `hem_lender_family_situations_hem_family_situation_id_foreign` FOREIGN KEY (`hem_family_situation_id`) REFERENCES `hem_family_situations` (`id`),
  CONSTRAINT `hem_lender_family_situations_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `hem_lender_scale_criterias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hem_lender_scale_criterias` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lender_id` bigint unsigned NOT NULL,
  `hem_scale_category_id` bigint unsigned NOT NULL,
  `criteria` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hem_lender_scale_criterias_lender_id_foreign` (`lender_id`),
  KEY `hem_lender_scale_criterias_hem_scale_category_id_foreign` (`hem_scale_category_id`),
  CONSTRAINT `hem_lender_scale_criterias_hem_scale_category_id_foreign` FOREIGN KEY (`hem_scale_category_id`) REFERENCES `hem_scale_categories` (`id`),
  CONSTRAINT `hem_lender_scale_criterias_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `hem_scale_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hem_scale_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `hem_serviceabilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hem_serviceabilities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lender_id` bigint unsigned NOT NULL,
  `hem_lender_family_situation_id` bigint unsigned NOT NULL,
  `hem_lender_scale_criteria_id` bigint unsigned NOT NULL,
  `applicable_hems` decimal(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lender_family_scale_unique` (`lender_id`,`hem_lender_family_situation_id`,`hem_lender_scale_criteria_id`),
  KEY `hem_serviceabilities_hem_lender_family_situation_id_foreign` (`hem_lender_family_situation_id`),
  KEY `hem_serviceabilities_hem_lender_scale_criteria_id_foreign` (`hem_lender_scale_criteria_id`),
  CONSTRAINT `hem_serviceabilities_hem_lender_family_situation_id_foreign` FOREIGN KEY (`hem_lender_family_situation_id`) REFERENCES `hem_lender_family_situations` (`id`),
  CONSTRAINT `hem_serviceabilities_hem_lender_scale_criteria_id_foreign` FOREIGN KEY (`hem_lender_scale_criteria_id`) REFERENCES `hem_lender_scale_criterias` (`id`),
  CONSTRAINT `hem_serviceabilities_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lender_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lender_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lender_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `state` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lender_contacts_email_type_state_unique` (`email`,`type`,`state`),
  KEY `lender_contacts_lender_id_foreign` (`lender_id`),
  CONSTRAINT `lender_contacts_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lender_facets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lender_facets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lender_id` bigint unsigned DEFAULT NULL,
  `applicant_type` varchar(255) DEFAULT NULL,
  `loan_type` varchar(255) DEFAULT NULL,
  `classification` varchar(255) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `label` varchar(255) DEFAULT NULL,
  `summary` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lender_facets_type_index` (`type`),
  KEY `lender_facets_lender_id_foreign` (`lender_id`),
  CONSTRAINT `lender_facets_lender_id_foreign` FOREIGN KEY (`lender_id`) REFERENCES `lenders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lenders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lenders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `categories` text,
  `applicant_types` text,
  `loan_types` text,
  `centrelink_only` tinyint(1) NOT NULL DEFAULT '0',
  `show_in_knowledge` tinyint(1) NOT NULL DEFAULT '0',
  `show_in_lender_hub` tinyint(1) NOT NULL DEFAULT '0',
  `active_from` datetime DEFAULT NULL,
  `active_to` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `box_folder_id` varchar(255) DEFAULT NULL,
  `lmg_vertical` json DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lenders_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2022_08_09_034339_create_central_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'2022_08_09_045134_create_central_lender_facets_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'2022_11_16_234947_create_hem_family_situations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2022_11_16_235547_create_hem_scale_categories_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2022_11_17_001200_create_hem_lender_scale_criterias_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2022_11_17_012009_create_hem_lender_family_situations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2022_11_17_013626_create_hem_serviceabilities_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2022_11_28_024738_add_name_to_lender_facets_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2023_03_16_060551_add_box_folder_id_to_lenders',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2023_03_16_095620_create_central_lender_contacts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2023_08_30_041343_add_show_flags_to_lenders',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2023_12_08_050624_augment_lender_facets',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2023_12_12_051853_add_lmg_vertical_to_lenders',1);
