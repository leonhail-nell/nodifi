resource "aws_iam_group" "robots" {
  name = "robots"
}

resource "aws_iam_user" "nodifi_data" {
  name = "nodifi-data"
}

data "aws_iam_policy_document" "nodifi_data_s3_document_assets" {
  version = "2012-10-17"

  statement {
    sid    = "VisualEditor0"
    effect = "Allow"
    actions = [
      "s3:ListBucket",
      "s3:GetObject",
      "s3:DeleteObject",
      "s3:GetObjectAcl",
      "s3:PutObjectAcl",
      "s3:PutObject",
    ]
    resources = [
      format("arn:aws:s3:::nodifi-%s-assets/*", var.environment),
      format("arn:aws:s3:::nodifi-%s-assets", var.environment),
      format("arn:aws:s3:::nodifi-%s-files/*", var.environment),
      format("arn:aws:s3:::nodifi-%s-files", var.environment),
    ]
  }
}

data "aws_iam_policy_document" "nodifi_data_use_ses" {
  version = "2012-10-17"

  statement {
    sid    = "VisualEditor0"
    effect = "Allow"
    actions = [
      "ses:SendEmail",
      "ses:SendRawEmail",
    ]
    resources = ["*"]
  }
}

resource "aws_iam_policy" "nodifi_data_s3_document_assets" {
  name        = "nodifi-data-s3-document-assets"
  description = "Allows `nodifi-data` access to read and write documents (usually PDFs) in an S3 bucket."
  policy      = data.aws_iam_policy_document.nodifi_data_s3_document_assets.json
}

resource "aws_iam_policy" "nodifi_data_use_ses" {
  name        = "nodifi-data-use-ses"
  description = "Allows `nodifi-data` access to SES to send email."
  policy      = data.aws_iam_policy_document.nodifi_data_use_ses.json
}

resource "aws_iam_user_policy_attachment" "nodifi_data_s3_document_assets" {
  user       = aws_iam_user.nodifi_data.name
  policy_arn = aws_iam_policy.nodifi_data_s3_document_assets.arn
}

resource "aws_iam_user_policy_attachment" "nodifi_data_use_ses" {
  user       = aws_iam_user.nodifi_data.name
  policy_arn = aws_iam_policy.nodifi_data_use_ses.arn
}

resource "aws_iam_user_group_membership" "robots_nodifi_data" {
  user = aws_iam_user.nodifi_data.name
  groups = [
    aws_iam_group.robots.name
  ]
}
