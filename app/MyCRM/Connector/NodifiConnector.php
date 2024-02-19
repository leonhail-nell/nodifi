<?php

declare(strict_types=1);

namespace App\MyCRM\Connector;

use Saloon\Contracts\PendingRequest;
use Saloon\Helpers\OAuth2\OAuthConfig;
use Saloon\Http\Connector;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Traits\OAuth2\ClientCredentialsGrant;

class NodifiConnector extends Connector
{
    use ClientCredentialsGrant;

    public function boot(PendingRequest $pendingRequest): void
    {
        if ($pendingRequest->getRequest() instanceof GetClientCredentialsTokenRequest) {
            return;
        }

        $pendingRequest->authenticate(
            $this->getAccessToken()
        );
    }

    public function resolveBaseUrl(): string
    {
        return config('services.mycrm.nodifi.url');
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
