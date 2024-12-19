resource "kubernetes_namespace" "gotenberg" {
  metadata {
    name = "gotenberg"
    labels = {
      istio-injection = "enabled"
      name            = "gotenberg"
    }
  }
}

resource "helm_release" "gotenberg" {
  name       = "gotenberg"
  chart      = "gotenberg"
  repository = "https://maikumori.github.io/helm-charts/"
  namespace  = "gotenberg"

  set {
    name  = "replicaCount"
    value = 2
  }

  set {
    name  = "api.traceHeader"
    value = "X-DataDog-Trace-Id"
  }

  set {
    name  = "chromium.ignoreCertificateErrors"
    value = true
  }

  set {
    name  = "chromium.disableWebSecurity"
    value = true
  }

  set {
    name  = "libreOffice.disableRoutes"
    value = true
  }

  set {
    name  = "pdfEngines.disableRoutes"
    value = true
  }

  set {
    name  = "webhook.disable"
    value = true
  }

  set {
    name  = "prometheus.disableCollect"
    value = true
  }

  set {
    name  = "prometheus.disableRouterLogging"
    value = true
  }

  set {
    name  = "logging.format"
    value = "json"
  }

  set {
    name  = "gotenberg.gracefulShutdownDurationSec"
    value = 10
  }
}
