<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Credentials\Testers;

class NullCredentialTester extends CredentialTester
{
    public function __construct()
    {
    }

    public function test(): bool
    {
        return true;
    }
}
