resource "helm_release" "datadog_operator" {
  name             = "datadog-operator"
  chart            = "datadog-operator"
  repository       = "https://helm.datadoghq.com"
  namespace        = "datadog"
  create_namespace = true
  version          = "2.17.0"

  set {
    name  = "datadog.apiKeyExistingSecret"
    value = "datadog-secret"
  }
}

resource "kubernetes_secret" "datadog_secret" {
  depends_on = [helm_release.datadog_operator]

  metadata {
    namespace = "datadog"
    name      = "datadog-secret"
  }

  data = {
    "api-key" : var.datadog_api_key
  }
}

resource "kubectl_manifest" "datadog_agent" {
  depends_on         = [helm_release.datadog_operator]
  override_namespace = "datadog"

  yaml_body = yamlencode({
    "apiVersion" = "datadoghq.com/v2alpha1"
    "kind"       = "DatadogAgent"
    "metadata" = {
      "name" = "datadog"
    }
    "spec" = {
      "global" = {
        "clusterName" = var.eks_cluster_name
        "registry"    = "public.ecr.aws/datadog"
        "credentials" = {
          "apiSecret" = {
            "keyName"    = "api-key"
            "secretName" = "datadog-secret"
          }
        }
      }
      "features" = {
        "apm" = {
          "enabled" = true
        }
        "npm" = {
          "enabled" = true
        }
        "logCollection" = {
          "enabled"             = true
          "containerCollectAll" = true
        }
        "liveProcessCollection" = {
          "enabled" = true
        },
        "liveContainerCollection" = {
          "enabled" = true
        }
        "orchestratorExplorer" = {
          "enabled" = true
        }
      }
      "override" = {
        "clusterAgent" = {
          "containers" = {
            "cluster-agent" = {
              "env" = [
                {
                  "name"  = "DD_ENV"
                  "value" = var.environment
                },
                {
                  "name"  = "DD_CONTAINER_EXCLUDE"
                  "value" = "kube_namespace:.*"
                },
                {
                  "name"  = "DD_CONTAINER_INCLUDE"
                  "value" = "kube_namespace:nodifi-data.* kube_namespace:gotenberg kube_namespace:leadbridge"
                },
                {
                  "name"  = "DD_APM_FILTER_TAGS_REJECT"
                  "value" = "http.route:up http.route:ping"
                },
                {
                  "name"  = "DD_LOGS_CONFIG_PROCESSING_RULES"
                  "value" = "[{\"type\": \"exclude_at_match\", \"name\": \"exclude_healthcheck\", \"pattern\" : \"kube-probe\"}, {\"type\": \"exclude_at_match\", \"name\": \"exclude_apache_startup\", \"pattern\" : \"(apache2: Could not reliably determine the server|mpm_prefork:notice|core:notice)\"}]"
                },
              ]
            }
          }
        }
        "nodeAgent" = {
          "env" = [
            {
              "name"  = "DD_ENV"
              "value" = var.environment
            },
            {
              "name"  = "DD_CONTAINER_EXCLUDE"
              "value" = "kube_namespace:.*"
            },
            {
              "name"  = "DD_CONTAINER_INCLUDE"
              "value" = "kube_namespace:nodifi-data.* kube_namespace:gotenberg kube_namespace:leadbridge"
            },
            {
              "name"  = "DD_APM_FILTER_TAGS_REJECT"
              "value" = "http.route:up http.route:ping"
            },
            {
              "name"  = "DD_LOGS_CONFIG_PROCESSING_RULES"
              "value" = "[{\"type\": \"exclude_at_match\", \"name\": \"exclude_healthcheck\", \"pattern\" : \"kube-probe\"}, {\"type\": \"exclude_at_match\", \"name\": \"exclude_apache_startup\", \"pattern\" : \"(apache2: Could not reliably determine the server|mpm_prefork:notice|core:notice)\"}]"
            },
          ]
        }
      }
    }
  })
}
