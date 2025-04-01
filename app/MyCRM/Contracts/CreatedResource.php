<?php

declare(strict_types=1);

namespace App\MyCRM\Contracts;

interface CreatedResource
{
    public function id(): int;

    public function type(): string;
}
