resource "helm_release" "metabase" {
  count = var.environment == "prod" ? 1 : 0

  depends_on = [
    kubernetes_secret.metabase_secret
  ]

  name       = "metabase"
  chart      = "metabase"
  repository = "https://pmint93.github.io/helm-charts"
  namespace  = "metabase"

  set {
    name  = "database.existingSecret"
    value = "metabase-secrets"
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
    name  = "database.port"
    value = "3306"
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
    name  = "replicaCount"
    value = 1
  }

  set {
    name  = "timeZone"
    value = "Australia/Adelaide"
  }

  set {
    name  = "siteUrl"
    value = "https://metabase.nodifi.cloud"
  }

  set {
    name  = "envFrom[0].type"
    value = "secret"
  }

  set {
    name  = "envFrom[0].name"
    value = "metabase-secrets"
  }

  set {
    name  = "envFrom[0].name"
    value = "metabase-secrets"
  }
}

resource "kubernetes_namespace" "metabase" {
  count = var.environment == "prod" ? 1 : 0

  metadata {
    name = "metabase"
  }
}

resource "kubectl_manifest" "metabase_istio_virtual_service" {
  count = var.environment == "prod" ? 1 : 0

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
  - metabase.nodifi.cloud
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

resource "kubernetes_secret" "metabase_secret" {
  count = var.environment == "prod" ? 1 : 0

  depends_on = [
    kubernetes_namespace.metabase
  ]

  metadata {
    name      = "metabase-secrets"
    namespace = "metabase"
  }
}
