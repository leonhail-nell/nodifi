<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use Illuminate\Contracts\Support\Arrayable;

final class LicenseeData implements Arrayable
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $fullAddress,
        public readonly ?string $abn,
        public readonly ?string $email,
        public readonly ?string $number,
    ) {}

    public function toArray()
    {
        return [
            'name' => $this->name,
            'fullAddress' => $this->fullAddress,
            'abn' => $this->abn,
            'email' => $this->email,
            'number' => $this->number,
        ];
    }
}
