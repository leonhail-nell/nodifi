resource "helm_release" "external_secrets" {
  count            = var.argocd_provision ? 1 : 0
  name             = "external-secrets"
  chart            = "external-secrets"
  repository       = "https://charts.external-secrets.io"
  namespace        = "external-secrets"
  create_namespace = true
}
