resource "kubernetes_namespace" "argocd" {
  count = var.environment == "dev" ? 1 : 0

  metadata {
    name = "argocd"
    labels = {
      istio-injection = "enabled"
      name            = "argocd"
    }
  }
}

data "http" "argocd_manifests" {
  count = var.environment == "dev" ? 1 : 0
  url   = format("https://raw.githubusercontent.com/argoproj/argo-cd/%s/manifests/install.yaml", var.argocd_version)
}

data "kubectl_file_documents" "argocd_manifests" {
  count   = var.environment == "dev" ? 1 : 0
  content = data.http.argocd_manifests[count.index].response_body
}

resource "kubectl_manifest" "argocd" {
  for_each           = var.environment == "dev" ? data.kubectl_file_documents.argocd_manifests[0].manifests : {}
  override_namespace = "argocd"
  yaml_body          = each.value
}

resource "kubectl_manifest" "argocd_istio_virtual_service" {
  count              = var.environment == "dev" ? 1 : 0
  override_namespace = "argocd"
  yaml_body          = <<YAML
apiVersion: networking.istio.io/v1alpha3
kind: VirtualService
metadata:
  name: argocd-server
spec:
  hosts:
  - argocd.dev.nodifi.cloud
  gateways:
  - default/default-gateway
  http:
  - route:
    - destination:
        host: argocd-server.argocd.svc.cluster.local
        port:
          number: 80
YAML
}

resource "kubectl_manifest" "argocd_istio_destination_rule" {
  count     = var.environment == "dev" ? 1 : 0
  yaml_body = <<YAML
apiVersion: networking.istio.io/v1alpha3
kind: DestinationRule
metadata:
  name: argocd-server
spec:
  host: argocd-server.argocd.svc.cluster.local
  trafficPolicy:
    loadBalancer:
      simple: ROUND_ROBIN
YAML
}

resource "kubectl_manifest" "external_secrets_cluster_secret_store" {
  count              = var.environment == "dev" ? 1 : 0
  depends_on         = [helm_release.external_secrets]
  override_namespace = "argocd"
  yaml_body          = <<YAML
apiVersion: external-secrets.io/v1beta1
kind: ClusterSecretStore
metadata:
  name: nodifi-data-cluster-secret-store
spec:
  provider:
    kubernetes:
      remoteNamespace: argocd
      server:
        caProvider:
          type: ConfigMap
          name: kube-root-ca.crt
          key: ca.crt
          namespace: "argocd"
      auth:
        serviceAccount:
          name: "argocd-server"
          namespace: "argocd"
  conditions:
    - namespaceSelector:
        matchLabels:
          "nodifi-data-review": "true"
YAML
}
