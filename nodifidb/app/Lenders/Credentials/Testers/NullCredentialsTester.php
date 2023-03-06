<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Credentials\Testers;

class NullCredentialsTester extends CredentialsTester
{
    public function __construct()
    {
    }

    public function test(): bool
    {
        return true;
    }
}
