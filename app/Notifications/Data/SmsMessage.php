<?php

declare(strict_types=1);

namespace App\Notifications\Data;

use Illuminate\Support\Facades\View;

class SmsMessage
{
    public function __construct(
        public string $from = '',
        public string $message = '',
    ) {}

    public function from(string $from): self
    {
        return new self(
            from: $from,
            message: $this->message,
        );
    }

    public function message(string $message): self
    {
        return new self(
            from: $this->from,
            message: $message,
        );
    }

    public function view(string $view, array $data): self
    {
        return new self(
            from: $this->from,
            message: View::make($view, $data)->render(),
        );
    }
}
