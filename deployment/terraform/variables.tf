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

variable "eks_cluster_name" {
  type        = string
  description = "The name of the existing EKS cluster"
}

variable "argocd_provision" {
  type        = bool
  description = "Provisions ArgoCD into the cluster"
  default     = false
}

variable "argocd_version" {
  type        = string
  description = "The ArgoCD version to install e.g. `v2.11.0`"
  default     = "v2.11.0"
}

variable "assets_domain_name" {
  type        = string
  description = "The name of the domain to provision for the assets CloudFront distribution"
}
