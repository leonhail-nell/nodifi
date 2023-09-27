<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Connectors;

use App\Http\Integrations\Auth\CertificateAuthenticator;
use Saloon\Contracts\Authenticator;
use Saloon\Http\Connector;

class WestpacConnector extends Connector
{
    private array $westpacConfig;

    public function __construct()
    {
        $this->westpacConfig = config('services.westpac');
    }

    public function resolveBaseUrl(): string
    {
        return $this->westpacConfig['url'];
    }

    public function defaultHeaders(): array
    {
        return [
            'Accept' => 'text/xml',
            'Content-Type' => 'text/xml; charset=utf-8',
        ];
    }

    public function defaultAuth(): ?Authenticator
    {
        return new CertificateAuthenticator($this->westpacConfig['api_cert']);
    }
}
