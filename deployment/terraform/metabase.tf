resource "kubernetes_namespace" "metabase" {
  count = contains(["prod"], var.environment) ? 1 : 0

  metadata {
    name = "metabase"
  }
}

resource "kubernetes_deployment" "metabase" {
  count = contains(["prod"], var.environment) ? 1 : 0

  metadata {
    name      = "metabase"
    namespace = "metabase"
    labels = {
      "app.kubernetes.io/name"     = "metabase"
      "app.kubernetes.io/instance" = "metabase"
    }
  }

  spec {
    replicas = 1

    selector {
      match_labels = {
        "app.kubernetes.io/name" = "metabase"
      }
    }

    template {
      metadata {
        labels = {
          "app.kubernetes.io/name" = "metabase"
        }
      }

      spec {
        container {
          name              = "metabase"
          image             = "metabase/metabase:v0.58.x"
          image_pull_policy = "IfNotPresent"

          port {
            name           = "http"
            container_port = 3000
            protocol       = "TCP"
          }

          resources {
            limits = {
              cpu    = "1000m"
              memory = "2Gi"
            }
            requests = {
              cpu    = "500m"
              memory = "1Gi"
            }
          }

          env {
            name = "MB_DB_PASS"
            value_from {
              secret_key_ref {
                name = kubernetes_secret.metabase_manual_secrets[0].metadata[0].name
                key  = "MB_DB_PASS"
              }
            }
          }

          env {
            name = "MB_DB_USER"
            value_from {
              secret_key_ref {
                name = kubernetes_secret.metabase_manual_secrets[0].metadata[0].name
                key  = "MB_DB_USER"
              }
            }
          }

          env {
            name = "MB_EMAIL_SMTP_PASSWORD"
            value_from {
              secret_key_ref {
                name = kubernetes_secret.metabase_manual_secrets[0].metadata[0].name
                key  = "MB_EMAIL_SMTP_PASSWORD"
              }
            }
          }

          env {
            name = "MB_EMAIL_SMTP_USERNAME"
            value_from {
              secret_key_ref {
                name = kubernetes_secret.metabase_manual_secrets[0].metadata[0].name
                key  = "MB_EMAIL_SMTP_USERNAME"
              }
            }
          }

          env {
            name  = "MB_JETTY_HOST"
            value = "0.0.0.0"
          }

          env {
            name  = "MB_JETTY_PORT"
            value = "3000"
          }

          env {
            name  = "MB_DB_TYPE"
            value = "mysql"
          }

          env {
            name  = "MB_DB_HOST"
            value = var.metabase_database_host
          }

          env {
            name  = "MB_DB_DBNAME"
            value = var.metabase_database_name
          }

          env {
            name  = "JAVA_TIMEZONE"
            value = "Australia/Adelaide"
          }

          env {
            name  = "MB_PASSWORD_COMPLEXITY"
            value = "strong"
          }

          env {
            name  = "MB_PASSWORD_LENGTH"
            value = "20"
          }

          env {
            name  = "MB_EMOJI_IN_LOGS"
            value = "true"
          }

          env {
            name  = "MB_COLORIZE_LOGS"
            value = "true"
          }

          env_from {
            config_map_ref {
              name = "metabase-terraform-config"
            }
          }

          startup_probe {
            http_get {
              path = "/api/health"
              port = "http"
            }
            failure_threshold = 30
            period_seconds    = 10
          }

          liveness_probe {
            http_get {
              path = "/api/health"
              port = "http"
            }
            initial_delay_seconds = 10
            period_seconds        = 20
          }

          readiness_probe {
            http_get {
              path = "/api/health"
              port = "http"
            }
            initial_delay_seconds = 10
            period_seconds        = 10
          }
        }
      }
    }
  }
}

resource "kubernetes_service" "metabase" {
  metadata {
    name      = "metabase"
    namespace = "metabase"
    labels = {
      "app.kubernetes.io/name" = "metabase"
    }
  }

  spec {
    selector = {
      "app.kubernetes.io/name" = "metabase"
    }

    type = "ClusterIP"

    port {
      name        = "http"
      port        = 80
      target_port = 3000
      protocol    = "TCP"
    }
  }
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
