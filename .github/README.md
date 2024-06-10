# Workflows

## Pull Request

* When in draft performs a minimal set of checks.
* When out of draft will perform further testing and linting
* When the `review` tag is added to the Pull Request it will build and deploy a container to the review environment

```mermaid
sequenceDiagram
    participant Pull Request
    participant ghcr.io
    participant S3/CloudFront
    participant ArgoCD
    participant Kubernetes
    loop
        Pull Request-->>Pull Request: pull-request.yml
    end
    loop
        Pull Request-->>Pull Request: pull-request-build-container.yml
        Pull Request->>ghcr.io: built container
        Pull Request->>S3/CloudFront: sync assets to S3
    end
    loop
        ArgoCD->>Pull Request: monitors
        ArgoCD->>Kubernetes: deploys
    end
```

## Production Deployment

Both deployment processes are documented in the same diagram as both are intended to run simultaneously during migration.

### Existing

1. After merging to `master`, CI will kick off the `build.yml` workflow which builds the project (including JS), cuts a tag, 
and pushes a .zip with the build to GitHub releases.
2. After the above workflow has completed this kicks off the `deploy-release.yml` workflow which finds the latest git tag
and deploys it to the EC2 servers using Laravel Envoy.

### New

1. After merging to `master`, and the tag has been created this will trigger the 
`deploy-container-latest.yml` workflow which will just use the context of the tag it's run on
to build the container, push it to ghcr.io and then use Helm to deploy it to Kubernetes.

```mermaid
sequenceDiagram
    participant Pull Request
    participant Git master
    participant Git tag
    participant GitHub Release
    participant EC2
    participant ghcr.io
    participant S3/CloudFront
    participant Kubernetes

    Pull Request->>Git master: merged

    loop build.yml
        Git master->>Git tag: created
        Git master->>GitHub Release: created and pushed
        Git master->>S3/CloudFront: sync assets to S3
    end

    loop deploy-release.yml
        Git tag->>EC2: deploys
    end

    loop deploy-container-latest.yml
        Git tag->>ghcr.io: builds and pushes container
        Git tag->>Kubernetes: helm deploy
    end
```