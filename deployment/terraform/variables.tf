variable "environment" {
  type = string

  validation {
    condition     = contains(["dev", "stg", "prod"], var.environment)
    error_message = "Allowed values for input_parameter are \"dev\", \"stg\", or \"prod\"."
  }
}

variable "domain_zone_id" {
  type        = string
  description = "The domain zone ID for the environment, looks like `Z007199530P9MSPHG29NY`"
}

variable "assets_domain_name" {
  type        = string
  description = "The name of the domain to provision for the assets CloudFront distribution"
}

variable "eks_cluster_name" {
  type        = string
  description = "The name of the existing EKS cluster"
}

variable "eks_node_security_group_id" {
  type        = string
  description = "The security group which node instances are deployed in. This is used to add this security group as an inbound rule on RDS"
  default     = ""
}

variable "argocd_version" {
  type        = string
  description = "The ArgoCD version to install e.g. `v2.11.0`"
  default     = "v2.11.0"
}

variable "datadog_api_key" {
  type        = string
  description = "The DataDog API key"
  sensitive   = true
}

variable "onepassword_connect_credentials_base64" {
  type        = string
  description = "The 1password Connect server credentials as base64"
  sensitive   = true
}

variable "onepassword_operator_token" {
  type        = string
  description = "The token 1Password Connect server access"
  sensitive   = true
}

variable "metabase_database_host" {
  type        = string
  description = "The database host for the metabase application database"
  default     = ""
}

variable "metabase_database_name" {
  type        = string
  description = "The database name for the metabase application database"
  default     = ""
}

variable "metabase_site_domain" {
  type        = string
  description = "The domain at which the metabase instance will be hosted, useful for reverse proxies. i.e. metabase.nodifi.cloud (no protocol)"
  default     = ""
}
