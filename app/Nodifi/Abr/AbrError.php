<?php

declare(strict_types=1);

namespace App\Nodifi\Abr;

class AbrError
{
    public const CODE_SERVER_ERROR = 500;

    protected string $code;

    protected function __construct(string $code)
    {
        $this->code = $code;
    }

    public static function isUnprocessabelContent(string $error): bool
    {
        return str_contains($error, 'Missing parameter');
    }
}
