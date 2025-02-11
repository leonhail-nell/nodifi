<?php

declare(strict_types=1);

namespace App\MyCRM\Connector;

use App\MyCRM\Resources\CreditLicenseResource;
use App\MyCRM\Resources\EngagementResource;
use App\MyCRM\Resources\TopLendersResource;
use Saloon\Helpers\OAuth2\OAuthConfig;
use Saloon\Http\Connector;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Http\PendingRequest;
use Saloon\Traits\OAuth2\ClientCredentialsGrant;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;

class MyCRMConnector extends Connector
{
    use AlwaysThrowOnErrors;
    use ClientCredentialsGrant;

    protected function __construct(private string $userId) {}

    public static function onBehalfOfUser(string $userId): self
    {
        return new self($userId);
    }

    public function boot(PendingRequest $pendingRequest): void
    {
        if ($pendingRequest->getRequest() instanceof GetClientCredentialsTokenRequest) {
            return;
        }

        /** @var \Saloon\Contracts\OAuthAuthenticator */
        $authenticator = $this->getAccessToken();

        $pendingRequest->authenticate($authenticator);
    }

    public function resolveBaseUrl(): string
    {
        return config('services.mycrm.nodifi.url');
    }

    public function defaultHeaders(): array
    {
        return [
            'X-On-Behalf-Of-User-Id' => $this->userId,
        ];
    }

    public function creditLicense(): CreditLicenseResource
    {
        return new CreditLicenseResource($this);
    }

    public function engagement(): EngagementResource
    {
        return new EngagementResource($this);
    }

    public function topLenders(): TopLendersResource
    {
        return new TopLendersResource($this);
    }

    protected function defaultOauthConfig(): OAuthConfig
    {
        return OAuthConfig::make()
            ->setClientId(config('services.mycrm.nodifi.client_id'))
            ->setClientSecret(config('services.mycrm.nodifi.client_secret'))
            ->setDefaultScopes(['nodifi.integrations.api'])
            ->setTokenEndpoint(config('services.mycrm.auth.url'));
    }
}
