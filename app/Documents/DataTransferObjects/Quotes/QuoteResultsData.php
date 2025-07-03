<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\Quotes;

use App\Enums\YesNo;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

final readonly class QuoteResultsData
{
    public function __construct(
        public string $lenderQuoteAlgorithmSlug,
        public string $logoClass,
        public int $termInMonths,
        public float $customerRate,
        public Money $balloon,
        public Money $bankSetupFee,
        public Money $originationFee,
        public Money $monthlyPayment,
        public bool $isQuotable,
    ) {}

    public static function fromQuoteResultArrayAndSlug(array $quoteResult, string $slug): self
    {
        return new self(
            lenderQuoteAlgorithmSlug: $slug,
            logoClass: data_get($quoteResult, 'logo-class') ?: '',
            termInMonths: intval(data_get($quoteResult, 'actual-payment.term-in-months'), 0),
            customerRate: BigDecimal::of(data_get($quoteResult, 'actual-payment.customer-rate') ?: 0)
                ->dividedBy(1, 2, RoundingMode::HALF_UP)
                ->toFloat(),
            balloon: Money::make(data_get($quoteResult, 'actual-payment.balloon')),
            bankSetupFee: Money::make(data_get($quoteResult, 'actual-payment.bank-fees')),
            originationFee: Money::make(data_get($quoteResult, 'actual-payment.broker-fee')),
            monthlyPayment: Money::make(data_get($quoteResult, 'actual-payment.monthly-payment')),
            isQuotable: YesNo::tryFromNull(data_get($quoteResult, 'quotable'))?->toBoolean() ?: false,
        );
    }
}
