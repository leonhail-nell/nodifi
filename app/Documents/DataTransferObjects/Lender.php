<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

readonly class Lender
{
    public function __construct(public string $name)
    {
    }
}
