<?php

declare(strict_types=1);

namespace App\Data\Quotes;

use App\Models\Application\QuoteSetting;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use DateTimeImmutable;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class QuoteSettingData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $id,
        public string $user,
        public string $name,
        public string $description,
        public string $amountRequired,
        public string $assetType,
        public string $type,
        #[DataCollectionOf(ResultData::class)]
        public DataCollection $results,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }

    public static function fromQuoteSetting(QuoteSetting $quoteSetting): self
    {
        return new self(
            $quoteSetting->id,
            $quoteSetting->owner?->username ?: '',
            $quoteSetting->name ?: sprintf('Quote #%s', $quoteSetting->id),
            $quoteSetting->description ?: '',
            (string) $quoteSetting->amount_required ?: '',
            $quoteSetting->asset_type ?: '',
            $quoteSetting->loan_product ?: '',
            ResultData::fromQuoteSetting($quoteSetting),
            $quoteSetting->created_at,
            $quoteSetting->updated_at
        );
    }
}
