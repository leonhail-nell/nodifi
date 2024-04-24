<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class TextData extends Data
{
    public function __construct(
        public string $text = '',
        public bool $enabled = true,
    ) {
    }

    public static function rules(): array
    {
        return [
            'text' => ['nullable', 'string'],
        ];
    }

    public static function fromArray(array $array): self
    {
        return new static(
            text: $array['text'] ?: '',
            enabled: $array['enabled'] ?: false
        );
    }
}
