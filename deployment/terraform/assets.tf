module "acm_request_certificate" {
  source  = "cloudposse/acm-request-certificate/aws"
  version = "0.18.0"
  count   = contains(["dev", "prod"], var.environment) ? 1 : 0

  providers = {
    aws = aws.us-east-1
  }
  namespace   = "nodifi-data"
  stage       = var.environment
  name        = "assets"
  domain_name = var.assets_domain_name
  zone_id     = var.domain_zone_id
}

module "cdn" {
  source  = "cloudposse/cloudfront-s3-cdn/aws"
  version = "0.94.0"
  count   = contains(["dev", "prod"], var.environment) ? 1 : 0

  namespace         = "nodifi-data"
  stage             = var.environment
  name              = "assets"
  aliases           = [var.assets_domain_name]
  dns_alias_enabled = true
  parent_zone_id    = var.domain_zone_id
  # The default value of `PriceClass_100` is not available in `ap-southeast-2`
  price_class = "PriceClass_All"

  acm_certificate_arn = module.acm_request_certificate[0].arn

  depends_on = [module.acm_request_certificate]
}
