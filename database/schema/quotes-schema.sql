/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `afs_allowable_residual_2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `afs_allowable_residual_2` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `row` varchar(255) NOT NULL,
  `column` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `afs_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `afs_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `age` int NOT NULL,
  `program` varchar(255) NOT NULL,
  `residual` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `afs_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `afs_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `column` varchar(255) NOT NULL DEFAULT '',
  `rate` decimal(4,2) NOT NULL,
  `naf` decimal(4,2) NOT NULL,
  `chart_type` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `afs_commercial_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `afs_commercial_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `row` varchar(255) NOT NULL,
  `data` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `afs_consumer_tractors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `afs_consumer_tractors` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `row` varchar(255) NOT NULL,
  `column` varchar(255) NOT NULL,
  `rate` decimal(4,4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `afs_goldclub_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `afs_goldclub_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `row` varchar(255) NOT NULL,
  `column` varchar(255) NOT NULL,
  `rate` decimal(4,4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `afs_no_adverse_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `afs_no_adverse_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `credit_score_range` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `row` varchar(255) NOT NULL,
  `employment_type` varchar(255) NOT NULL,
  `short_code` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `afs_special_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `afs_special_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `program` varchar(255) NOT NULL,
  `apr` decimal(4,2) NOT NULL,
  `naf` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `alex_bank_auto_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alex_bank_auto_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `comprehensive_credit_score` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ammf_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ammf_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ammf_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ammf_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `asset_type` varchar(255) NOT NULL,
  `criteria` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL DEFAULT '',
  `rate` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `angle_allowable_residual`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `angle_allowable_residual` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `residual` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `angle_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `angle_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `asset_category` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `anz_edge_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anz_edge_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `age` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `anz_edge_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anz_edge_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `condition` varchar(255) NOT NULL,
  `condition_value` varchar(255) NOT NULL,
  `ltv_condition` varchar(255) NOT NULL,
  `base_rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `anz_other_wheels_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anz_other_wheels_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `age` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `anz_other_wheels_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anz_other_wheels_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `amount_financed_from` varchar(255) NOT NULL,
  `amount_financed_to` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `anz_other_wheels_brokerage_loading`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anz_other_wheels_brokerage_loading` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `rate` double NOT NULL,
  `lender_add` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `autopay_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `autopay_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `years` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `autopay_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `autopay_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `loan_type` varchar(255) DEFAULT NULL,
  `broker_type` varchar(255) DEFAULT NULL,
  `credit_score` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `lvr` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `azora_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `azora_base_rates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `asset_type` varchar(255) DEFAULT NULL,
  `residence_type` varchar(255) DEFAULT NULL,
  `age_range` varchar(255) DEFAULT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `capital_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `capital_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `asset_age` text,
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `capital_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `capital_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `amount_financed_from` varchar(255) NOT NULL,
  `amount_financed_to` varchar(255) DEFAULT NULL,
  `term` varchar(255) NOT NULL,
  `rate` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `capital_brokerage_loading`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `capital_brokerage_loading` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `earn_rate` varchar(255) NOT NULL,
  `lender_rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dynamoney_allowable_balloon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dynamoney_allowable_balloon` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `row` varchar(255) NOT NULL,
  `column` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `finance_one_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `finance_one_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `firstmac_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `firstmac_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `firstmac_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `firstmac_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `amount_financed_from` varchar(255) NOT NULL,
  `amount_financed_to` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `rate` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `firstmac_brokerage_loading`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `firstmac_brokerage_loading` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `earn_rate` varchar(255) NOT NULL,
  `lender_rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `firstmac_green_car`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `firstmac_green_car` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nvic` varchar(255) NOT NULL,
  `manufacturer_name` varchar(255) NOT NULL,
  `model_name` varchar(255) NOT NULL,
  `variant_name` varchar(255) NOT NULL,
  `engine_capacity` varchar(255) NOT NULL,
  `fuel_name` varchar(255) NOT NULL,
  `transmission_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `flexicomm_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flexicomm_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `amount_financed_range` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `grow_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `grow_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `term` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `latitude_allowable_residual`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `latitude_allowable_residual` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `residual` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `latitude_apr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `latitude_apr` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `asset_type` varchar(255) DEFAULT NULL,
  `commission` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `latitude_base_rate`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `latitude_base_rate` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `tier` varchar(255) DEFAULT NULL,
  `credit_score` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `latitude_criteria_score_card`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `latitude_criteria_score_card` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `criteria` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `score` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `latitude_gemstone_score_card`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `latitude_gemstone_score_card` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lower_bound` varchar(255) NOT NULL,
  `gemstone` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `liberty_balloon_guidelines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liberty_balloon_guidelines` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `row` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `balloon_rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `liberty_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liberty_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `row` varchar(255) NOT NULL,
  `risk_grade` varchar(255) NOT NULL,
  `rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `liberty_commercial_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liberty_commercial_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `tier` varchar(255) NOT NULL,
  `max_ltv` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `liberty_commercial_max_naf_fees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liberty_commercial_max_naf_fees` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `tier` varchar(255) NOT NULL,
  `loan_size` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `liberty_commission_scaling`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liberty_commission_scaling` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `term` varchar(255) NOT NULL,
  `risk_grade` varchar(255) NOT NULL,
  `commission_scaling` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `liberty_loan_size`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liberty_loan_size` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `applicable_row` varchar(255) NOT NULL,
  `risk_grade` varchar(255) NOT NULL,
  `loan_size` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `metro_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metro_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL DEFAULT '',
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `metro_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metro_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `amount_financed_from` varchar(255) NOT NULL,
  `amount_financed_to` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL DEFAULT '',
  `rate` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `metro_brokerage_loading`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metro_brokerage_loading` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `earn_rate` varchar(255) NOT NULL,
  `lender_rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `metro_consumer_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metro_consumer_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `tier` varchar(255) NOT NULL,
  `credit_score` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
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
DROP TABLE IF EXISTS `morris_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `morris_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `product` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `now_finance_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `now_finance_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `tier` varchar(255) NOT NULL,
  `vehicle_age` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pepper_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pepper_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `age` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `notes` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pepper_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pepper_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `tier` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pepper_consumer_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pepper_consumer_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `age` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `asset_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pepper_consumer_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pepper_consumer_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `tier` char(1) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pepper_residual_guidelines_commercial_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pepper_residual_guidelines_commercial_assets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `age` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `residual` varchar(255) NOT NULL,
  `notes` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `plenti_auto_mortgage_allowable_residuals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plenti_auto_mortgage_allowable_residuals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `residual` decimal(4,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `plenti_auto_mortgage_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plenti_auto_mortgage_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `tier` varchar(255) NOT NULL,
  `vehicle_age` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `category` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `plenti_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plenti_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `tier` varchar(255) NOT NULL,
  `vehicle_age` varchar(255) NOT NULL,
  `rate` varchar(255) NOT NULL,
  `asset_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `quote_lender_variables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quote_lender_variables` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `quote_lender_id` int NOT NULL,
  `variable_name` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `quote_lenders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quote_lenders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `logo_class` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sf_lender_name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `resimac_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resimac_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `loan_size` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `resimac_residual_guidelines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resimac_residual_guidelines` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `row` int NOT NULL,
  `term` int NOT NULL,
  `percentage` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `selfco_age_chart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `selfco_age_chart` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `age` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `selfco_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `selfco_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `asset_type` varchar(255) NOT NULL,
  `naf_range` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `westpac_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `westpac_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `asset_type` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `column` varchar(255) NOT NULL,
  `rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `westpac_residuals_amount`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `westpac_residuals_amount` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `wisrauto_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wisrauto_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `comprehensive` int NOT NULL,
  `credit_score` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `max_lend` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `wisrpl_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wisrpl_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `comprehensive` varchar(255) NOT NULL,
  `credit_score` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `naf_fee` decimal(8,2) NOT NULL,
  `rate` decimal(4,2) NOT NULL,
  `max_naf` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `yamaha_finance_base_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `yamaha_finance_base_rates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `asset_type` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `criteria` varchar(255) NOT NULL,
  `rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `vendor_type` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2017_09_04_144311_create_anz_edge_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'2017_09_04_144311_create_anz_edge_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'2017_09_04_144311_create_anz_other_wheels_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2017_09_04_144311_create_anz_other_wheels_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2017_09_04_144311_create_anz_other_wheels_brokerage_loading_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2017_09_04_144311_create_capital_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2017_09_04_144311_create_capital_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2017_09_04_144311_create_capital_brokerage_loading_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2017_09_04_144311_create_firstmac_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2017_09_04_144311_create_firstmac_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2017_09_04_144311_create_firstmac_brokerage_loading_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2017_09_04_144311_create_metro_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2017_09_04_144311_create_metro_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2017_09_04_144311_create_metro_brokerage_loading_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2017_09_04_144311_create_pepper_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2017_09_04_144311_create_pepper_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2017_09_04_144311_create_quote_lender_variables_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2017_09_04_144311_create_quote_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2017_10_04_150144_create_yamaha_finance_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2017_10_23_094308_add_sfLenderName_to_quote_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2017_10_25_160308_create_liberty_loan_size_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2017_10_26_100140_create_liberty_balloon_guidelines_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2017_10_26_103255_create_liberty_commission_scaling_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2017_10_26_105951_create_liberty_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2017_11_02_104343_updated_sales_type_to_yamaha_finance_base_rate_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2018_02_05_094822_create_westpac_base_rate_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2018_02_05_115242_create_westpac_residual_amount_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2018_05_29_143038_rename_term_to_rate_pepperBaseRate_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2018_06_07_153437_create_rate_setter_base_rate_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2018_10_16_104830_create_pepper_consumer_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2018_10_16_110948_create_pepper_consumer_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32,'2019_07_27_095139_ammf_base_rates',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33,'2019_07_29_145352_create_afs_base_rates',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34,'2019_07_30_115311_create_afs_special_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35,'2019_07_30_154059_create_afs_allowable_residuals',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36,'2019_07_30_155110_create_afs_no_adverse_rate',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37,'2019_10_08_155357_create_afs_goldclub_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38,'2019_10_08_155428_create_afs_commercial_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (39,'2019_10_10_111132_create_afs_allowable_residual_2_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (40,'2020_03_20_203925_create_ammf_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (41,'2020_03_24_133438_create_latitude_base_rate_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (42,'2020_03_24_134332_create_latitude_allowable_residual_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (43,'2020_03_24_134355_create_latitude_gemstone_score_card_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (44,'2020_03_24_134439_create_latitude_criteria_score_card_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (45,'2020_04_28_123934_add_category_column_to_rate_setter_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (46,'2020_08_20_153118_rename_rate_setter_base_rates_table_to_plenti_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (47,'2020_08_27_144923_create_wisrauto_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (48,'2020_11_08_231727_create_afs_consumer_tractors_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (49,'2020_11_09_203823_create_firstmac_green_car_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (50,'2021_05_09_165052_create_resimac_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (51,'2021_08_03_152734_create_latitude_apr_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (52,'2021_10_27_162224_create_wisrpl_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (53,'2022_02_07_154822_add_asset_type_plenti_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (54,'2022_02_08_090944_update_pepper_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (55,'2022_02_09_202636_create_angle_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (56,'2022_02_10_114216_create_morris_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (57,'2022_02_10_125128_create_angle_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (58,'2022_05_26_153203_create_liberty_commercial_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (59,'2022_06_28_130756_create_grow_lender_table_rates',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (60,'2022_06_29_200239_create_flexicomm_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (61,'2022_06_30_133546_create_selfco_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (62,'2022_09_20_084549_update_afs_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (63,'2022_09_23_101557_drop_column_sub_category_and_term',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (64,'2022_10_14_121233_add_asset_type_column_in_latitude_apr',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (65,'2022_11_28_132223_create_finance_one_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (66,'2022_12_19_135304_create_resimac_residual_guidelines_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (67,'2023_03_15_094242_create_plenti_auto_mortgage_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (68,'2023_03_16_125338_create_plenti_auto_mortgage_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (69,'2023_07_19_112332_create_alex_bank_auto_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (70,'2023_08_10_150257_add_column_max_naf_in_wisrpl_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (71,'2023_08_10_160602_add_asset_type_in_selfco_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (72,'2023_08_14_130505_alter_column_names_in_latitude_base_rate_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (73,'2023_09_18_092227_create_metro_consumer_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (74,'2023_11_03_131304_create_now_finance_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (75,'2024_01_17_152036_add_asset_type_column_in_pepper_consumer_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (76,'2024_01_29_123205_create_pepper_residual_guidelines_commercial_assets_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (77,'2024_05_23_102633_add_max_lend_column_in_wisrauto_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (78,'2024_09_16_115526_create_dynamoney_allowable_balloon_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (79,'2024_10_29_130337_create_autopay_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (80,'2024_10_29_130621_create_autopay_allowable_residuals_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (81,'2025_03_25_110432_alter_selfco_base_rates',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (82,'2025_04_09_032147_add_column_loan_type_autopay_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (83,'2025_04_16_003655_add_broker_type_column_in_autopay_base_rate_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (84,'2025_04_30_070851_create_azora_base_rates_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (85,'2025_06_17_103047_update_lender_logo_to_quote_lenders_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (86,'2025_06_24_234122_update_lender_name_and_logo_name',1);
