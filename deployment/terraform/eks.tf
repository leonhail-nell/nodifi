data "aws_eks_cluster" "eks" {
  name = var.eks_cluster_name
}

resource "kubernetes_namespace" "nodifi-data" {
  count = contains(["stg", "prod"], var.environment) ? 1 : 0

  metadata {
    name = "nodifi-data"

    labels = {
      istio-injection = "enabled"
    }
  }
}

resource "kubernetes_namespace" "nodifi-data-mycrm" {
  count = var.environment == "stg" ? 1 : 0

  metadata {
    name = "nodifi-data-mycrm"

    labels = {
      istio-injection = "enabled"
    }
  }
}

resource "kubernetes_namespace" "nodifi-data-nodificrm" {
  count = var.environment == "stg" ? 1 : 0

  metadata {
    name = "nodifi-data-nodificrm"

    labels = {
      istio-injection = "enabled"
    }
  }
}

data "aws_security_group" "rds_security_group" {
  count = contains(["stg", "prod"], var.environment) ? 1 : 0

  name = format("%s-rds-primary", var.environment)
}

locals {
  environment = {
    stg  = "staging"
    prod = "production"
  }
}

data "aws_security_group" "eks_security_group" {
  count = contains(["stg", "prod"], var.environment) ? 1 : 0

  tags = {
    Name = format("nodifi-%s-eks-node", lookup(local.environment, var.environment, var.environment))
  }
}

data "aws_security_group" "redis_security_group" {
  count = contains(["stg", "prod"], var.environment) ? 1 : 0

  name = format("%s-redis-cache", var.environment)
}

resource "aws_vpc_security_group_ingress_rule" "allow_eks_traffic_to_mysql" {
  count = contains(["stg", "prod"], var.environment) ? 1 : 0

  description                  = "MySQL in from EKS"
  security_group_id            = data.aws_security_group.rds_security_group[0].id
  referenced_security_group_id = data.aws_security_group.eks_security_group[0].id
  ip_protocol                  = "tcp"
  to_port                      = 3306
  from_port                    = 3306
}

resource "aws_vpc_security_group_ingress_rule" "allow_eks_traffic_to_redis" {
  count = contains(["stg", "prod"], var.environment) ? 1 : 0

  security_group_id            = data.aws_security_group.redis_security_group[0].id
  referenced_security_group_id = data.aws_security_group.eks_security_group[0].id
  ip_protocol                  = "tcp"
  to_port                      = 6379
  from_port                    = 6379
}
