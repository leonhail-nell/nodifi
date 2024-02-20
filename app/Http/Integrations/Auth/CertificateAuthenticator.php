<?php

declare(strict_types=1);

namespace App\Http\Integrations\Auth;

use Saloon\Contracts\Authenticator;
use Saloon\Contracts\PendingRequest;

class CertificateAuthenticator implements Authenticator
{
    /**
     * @param  string  $certificate  Absolute path to PEM-formatted certificate.
     */
    public function __construct(
        private string $certificate,
    ) {
    }

    public function set(PendingRequest $request): void
    {
        $request->config()->add('cert', $this->certificate);
    }
}
