resource "helm_release" "onepassword_operator" {
  name             = "connect"
  chart            = "connect"
  repository       = "https://1password.github.io/connect-helm-charts/"
  namespace        = "onepassword"
  create_namespace = true

  set {
    name  = "connect.credentials_base64"
    value = var.onepassword_connect_credentials_base64
  }

  set {
    name  = "operator.create"
    value = "true"
  }

  set {
    name  = "operator.token.value"
    value = var.onepassword_operator_token
  }

  set {
    name  = "operator.pollingInterval"
    value = "120"
  }
}
