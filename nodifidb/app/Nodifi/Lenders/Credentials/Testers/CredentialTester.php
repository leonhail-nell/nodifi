<?php

declare(strict_types = 1);

namespace App\Nodifi\Lenders\Credentials\Testers;

use App\Nodifi\Lenders\Credentials\Credentials;

abstract class CredentialTester
{
    public function __construct(protected Credentials $credentials)
    {
    }

    abstract public function test(): bool;
}
