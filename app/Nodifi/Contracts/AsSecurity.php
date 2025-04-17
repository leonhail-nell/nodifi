<?php

declare(strict_types=1);

namespace App\Nodifi\Contracts;

interface AsSecurity
{
    public function toSecurity(): array;
}
