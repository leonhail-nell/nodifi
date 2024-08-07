<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

interface FingerprintsResource
{
    public function fingerprint(): string;
}
