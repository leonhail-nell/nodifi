<?php

declare(strict_types=1);

namespace App\Box\DataTransferObjects;

readonly class SignRequest
{
    public function __construct(
        public string $id,
        public ?string $url,
        public string $status,
    ) {
    }
}
