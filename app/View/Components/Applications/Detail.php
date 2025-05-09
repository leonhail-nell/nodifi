<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

final readonly class Detail
{
    public function __construct(
        public string $label,
        public string $value,
        public ?string $muted = null,
    ) {}
}
