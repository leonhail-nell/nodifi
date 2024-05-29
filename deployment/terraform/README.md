# Terraform

## Recommended AWS CLI configuration

1. Create a `~/.aws/credentials` file with your credentials to the `Security` account.

```
[nodifi-security]
aws_access_key_id = <aws_access_key_id>
aws_secret_access_key = <aws_secret_access_key>
```

2. Create a `~/.aws/config` file with different profiles, noting that you will need to specify your MFA identifier

```
[default]
region = ap-southeast-2

[profile nodifi-dev]
role_arn = arn:aws:iam::115270772426:role/nodifi-sysadmin
source_profile = nodifi-security
mfa_serial = arn:aws:iam::414649424997:mfa/<mfa identifier>

[profile nodifi-dev-tf]
credential_process = aws configure export-credentials --profile nodifi-dev
```

When running `aws` commands you can just use the `nodifi-dev` AWS profile which can assume the `nodifi-sysadmin` role
in the relevant account. However Terraform doesn't handle interactive MFA so we need to get the AWS CLI to request the 
MFA code which will then be passed to Terraform.

Thus when running Terraform commands you will need to use the `nodifi-dev-tf` profile, such as:

```bash
AWS_PROFILE=nodifi-dev-tf terraform plan
```