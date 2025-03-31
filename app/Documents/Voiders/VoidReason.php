<?php

declare(strict_types=1);

namespace App\Documents\Voiders;

use Stringable;

final readonly class VoidReason implements Stringable
{
    private function __construct(
        public ?string $fieldName = null,
        public mixed $fieldValue = null,
        public mixed $documentFieldValue = null,
        public ?string $message = null,
    ) {}

    public static function fieldDifference(string $fieldName, mixed $fieldValue, mixed $documentFieldValue): self
    {
        return new self(
            fieldName: $fieldName,
            fieldValue: $fieldValue,
            documentFieldValue: $documentFieldValue,
        );
    }

    public static function message(string $message): self
    {
        return new self(
            message: $message,
        );
    }

    public function __toString(): string
    {
        return $this->message
            ?: sprintf('The `%s` field is now `%s` but `%s` on the document.', $this->fieldName, $this->fieldValue, $this->documentFieldValue);
    }
}
