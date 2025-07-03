<?php

declare(strict_types=1);

namespace App\Data\Quotes;

use App\Enums\FinancialMethod;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Money\Money;
use DateTimeImmutable;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class QuoteSettingData extends Data
{
    public function __construct(
        public string $id,
        public string $user,
        public string $name,
        public string $description,
        public Money $amountRequired,
        public string $assetType,
        public string $type,
        public FinancialMethod $balloonMethod,
        public Money $balloonAmount,
        public float $balloonPercentage,
        #[DataCollectionOf(ResultData::class)]
        public DataCollection $results,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {}

    public static function fromQuoteSetting(QuoteSetting $quoteSetting): self
    {
        return new self(
            $quoteSetting->id,
            $quoteSetting->owner?->username ?: '',
            $quoteSetting->name ?: sprintf('Quote #%s', $quoteSetting->id),
            $quoteSetting->description ?: '',
            Money::make($quoteSetting->amount_required),
            $quoteSetting->asset_type ?: '',
            $quoteSetting->loan_product ?: '',
            $quoteSetting->balloon_method ?? FinancialMethod::Dollar,
            Money::make($quoteSetting->balloon_requested),
            $quoteSetting->balloon_percentage ?? 0.0,
            ResultData::fromQuoteSetting($quoteSetting),
            $quoteSetting->created_at,
            $quoteSetting->updated_at
        );
    }
}
