<?php

declare(strict_types=1);

namespace App\Quotes\Data;

use App\Data\Data;
use App\Enums\Applications\ProductType;
use App\Enums\QuoteSourceType;
use App\Models\Application\Calculator;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class StandaloneQuoteIndexData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public ?ProductType $productType,
        public Money $loanAmount,
        public Money $balloon,
        public string $term,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'd/m/Y')]
        public CarbonImmutable $createdAt,
        public QuoteSourceType $source,
    ) {}

    public static function fromQuoteSetting(QuoteSetting $quoteSetting): static
    {
        return new self(
            id: $quoteSetting->id,
            name: $quoteSetting->name ?: sprintf('Quote #%s', $quoteSetting->id),
            productType: ProductType::fromLoanProduct(LoanProduct::tryFrom($quoteSetting->loan_product)),
            loanAmount: Money::make($quoteSetting->loanAmount()),
            balloon: Money::make($quoteSetting->balloonAmount()),
            term: $quoteSetting->loanTerm()
                ? vsprintf('%s %s', [
                    $quoteSetting->loanTerm(),
                    ($quoteSetting->loanFrequency() ?: Frequency::monthly())->suffix(),
                ])
                : '',
            createdAt: CarbonImmutable::parse($quoteSetting->created_at),
            source: QuoteSourceType::LenderComparison,
        );
    }

    public static function fromCalculator(Calculator $calculator): static
    {
        $output = $calculator->input->toInput();

        return new self(
            id: $calculator->id,
            name: $calculator->input->name,
            productType: $calculator->input->type,
            loanAmount: $output->totalFinancedAmount,
            balloon: $output->balloon->amount,
            term: sprintf('%s %s', $calculator->input->term, Frequency::monthly()->suffix()),
            createdAt: CarbonImmutable::parse($calculator->created_at),
            source: QuoteSourceType::LoanCalculator,
        );
    }
}
