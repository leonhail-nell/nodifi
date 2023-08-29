<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Connectors;

use App\Http\Integrations\Auth\CertificateAuthenticator;
use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;

class WestpacConnector extends SaloonConnector
{
    private array $config;

    public function __construct()
    {
        $this->config = config('services.westpac');
    }

    public function defineBaseUrl(): string
    {
        return $this->config['url'];
    }

    public function defaultHeaders(): array
    {
        return [
            'Accept' => 'text/xml',
            'Content-Type' => 'text/xml; charset=utf-8',
        ];
    }

    public function defaultAuth(): ?AuthenticatorInterface
    {
        return new CertificateAuthenticator($this->config['api_cert']);
    }
}
