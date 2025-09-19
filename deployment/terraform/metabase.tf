resource "helm_release" "metabase" {
  count = contains(["prod"], var.environment) ? 1 : 0

  depends_on = [
    kubernetes_secret.metabase_manual_secrets,
    kubernetes_config_map.metabase_terraform_config
  ]

  name       = "metabase"
  chart      = "metabase"
  repository = "https://pmint93.github.io/helm-charts"
  version    = "2.22.0"
  namespace  = "metabase"

  set {
    name  = "replicaCount"
    value = 1
  }

  set {
    name  = "database.type"
    value = "mysql"
  }

  set {
    name  = "database.host"
    value = var.metabase_database_host
  }

  set {
    name  = "database.dbname"
    value = var.metabase_database_name
  }

  set {
    name  = "password.complexity"
    value = "strong"
  }

  set {
    name  = "password.length"
    value = "20"
  }

  set {
    name  = "timeZone"
    value = "Australia/Adelaide"
  }

  set {
    name  = "envFrom[0].type"
    value = "configMap"
  }

  set {
    name  = "envFrom[0].name"
    value = kubernetes_config_map.metabase_terraform_config[0].metadata[0].name
  }

  set {
    name  = "envFrom[1].type"
    value = "secret"
  }

  set {
    name  = "envFrom[1].name"
    value = kubernetes_secret.metabase_manual_secrets[0].metadata[0].name
  }
}

resource "kubernetes_namespace" "metabase" {
  count = contains(["prod"], var.environment) ? 1 : 0

  metadata {
    name = "metabase"
  }
}

resource "kubectl_manifest" "metabase_istio_virtual_service" {
  count = contains(["prod"], var.environment) ? 1 : 0

  depends_on = [
    kubernetes_namespace.metabase
  ]

  override_namespace = "metabase"
  yaml_body          = <<YAML
apiVersion: networking.istio.io/v1alpha3
kind: VirtualService
metadata:
  name: metabase
spec:
  hosts:
  - ${var.metabase_site_domain}
  gateways:
  - default/default-gateway
  http:
  - route:
    - destination:
        host: metabase.metabase.svc.cluster.local
        port:
          number: 80
YAML
}

resource "kubernetes_config_map" "metabase_terraform_config" {
  count = contains(["prod"], var.environment) ? 1 : 0

  depends_on = [
    kubernetes_namespace.metabase
  ]

  metadata {
    name      = "metabase-terraform-config"
    namespace = "metabase"
  }

  data = {
    MB_ADMIN_EMAIL                    = "stewart.malik@lmg.broker"
    MB_SITE_URL                       = "https://${var.metabase_site_domain}"
    MB_SITE_NAME                      = "LMG Asset Finance"
    MB_REDIRECT_ALL_REQUESTS_TO_HTTPS = "true"
    MB_CUSTOM_HOMEPAGE                = "false"
    MB_ANON_TRACKING_ENABLED          = "false"
    MB_ENABLE_XRAYS                   = "false"
    MB_REPORT_TIMEZONE                = "Australia/Adelaide"
    MB_START_OF_WEEK                  = "monday"
    MB_ENABLE_PUBLIC_SHARING          = "false"
    MB_CHECK_FOR_UPDATES              = "true"
    MB_CUSTOM_GEOJSON_ENABLED         = "false"
    MB_EMAIL_SMTP_HOST                = "email-smtp.ap-southeast-2.amazonaws.com"
    MB_EMAIL_SMTP_PORT                = 587
    MB_EMAIL_SMTP_SECURITY            = "tls"
    MB_EMAIL_FROM_ADDRESS             = "metabase@metabase.nodifi.cloud"
    MB_EMAIL_FROM_NAME                = "Metabase"
    MB_BCC_ENABLED                    = "true"
  }
}

/**
 * Metabase secrets that are not managed by Terraform, needs to be manually updated in the cluster
 */
resource "kubernetes_secret" "metabase_manual_secrets" {
  count = contains(["prod"], var.environment) ? 1 : 0

  depends_on = [
    kubernetes_namespace.metabase
  ]

  metadata {
    name      = "metabase-manual-secrets"
    namespace = "metabase"
  }
}
