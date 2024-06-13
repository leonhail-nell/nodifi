<?php

declare(strict_types=1);

namespace App\SMS\Data\SaloonResponses;

use App\Data\Data;

class SmsMagicSendData extends Data
{
    public function __construct(
        public string $id,
        public string $status,
        public string $message,
    ) {
    }

    public static function fromSmsMagicSendResponse(array $response): self
    {
        return new self(
            id: $response['id'],
            status: $response['status'],
            message: $response['message'],
        );
    }
}
