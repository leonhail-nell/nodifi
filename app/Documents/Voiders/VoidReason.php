<?php

declare(strict_types=1);

namespace App\Documents\Voiders;

use Stringable;

final readonly class VoidReason implements Stringable
{
    private function __construct(
        public ?string $loanField = null,
        public mixed $loanFieldValue = null,
        public mixed $documentFieldValue = null,
        public ?string $message = null,
    ) {}

    public static function loanComparison(string $loanField, mixed $loanFieldValue, mixed $documentFieldValue): self
    {
        return new self(
            loanField: $loanField,
            loanFieldValue: $loanFieldValue,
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
            ?: sprintf('The `%s` field is `%s` on the loan but `%s` on the document.', $this->loanField, $this->loanFieldValue, $this->documentFieldValue);
    }
}
