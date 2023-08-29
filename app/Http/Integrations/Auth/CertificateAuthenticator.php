<?php

declare(strict_types=1);

namespace App\Http\Integrations\Auth;

use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;

class CertificateAuthenticator implements AuthenticatorInterface
{
    /**
     * @param  string  $certificate  Absolute path to PEM-formatted certificate.
     */
    public function __construct(
        private string $certificate
    ) {
    }

    public function set(SaloonRequest $request): void
    {
        $request->addConfig('cert', $this->certificate);
    }
}
