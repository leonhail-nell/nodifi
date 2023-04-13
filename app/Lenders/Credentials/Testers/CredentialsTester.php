<?php

declare(strict_types=1);

namespace App\Lenders\Credentials\Testers;

use App\Lenders\Credentials\Credentials;

abstract class CredentialsTester
{
    public function __construct(protected Credentials $credentials)
    {
    }

    abstract public function test(): bool;
}
