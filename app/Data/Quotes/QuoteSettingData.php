<?php

declare(strict_types=1);

namespace App\Data\Quotes;

use App\Models\Application\QuoteSetting;
use DateTimeImmutable;
use Spatie\LaravelData\Data;

class QuoteSettingData extends Data
{
    public function __construct(
        public int $id,
        public string $user,
        public string $name,
        public string $type,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt
    ) {
    }

    public static function fromQuoteSetting(QuoteSetting $quoteSetting): self
    {
        return new self(
            $quoteSetting->id,
            $quoteSetting->owner?->username ?: '',
            $quoteSetting->name ?: sprintf('Quote #%s', $quoteSetting->id),
            $quoteSetting->loan_product ?: '',
            $quoteSetting->created_at,
            $quoteSetting->updated_at
        );
    }
}
