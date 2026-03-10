<?php

declare(strict_types=1);

namespace App\Data\Quotes;

use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Arr;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ResultData extends Data
{
    public function __construct(
        public string $lenderSlug,
        public string $lenderQuoteAlgorithmSlug,
        public string $name,
        public Money $monthlyPayment,
        public Money $monthlyAccountFee,
        public int $termInMonths,
        public string $interestRate,
        public string $customerRate,
        public string $comparisonRate,
        public Money $loanAmount,
        public Money $originationFee,
        public Money $bankSetupFee,
        public Money $amountFinanced,
        public Money $balloon,
        public Money $commission,
        public Money $totalCommission,
        public Money $ppsrFee,
        public Money $riskFee,
    ) {}

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Quotes\ResultData>
     */
    public static function fromQuoteSetting(QuoteSetting $quoteSetting): DataCollection
    {
        if (is_null($results = data_get($quoteSetting, 'quote.results'))) {
            return new DataCollection(static::class, []);
        }

        if (is_null($decoded = json_decode($results, true))) {
            return new DataCollection(static::class, []);
        }

        $lenderQuoteAlgorithms = LenderQuoteAlgorithm::with('lender')->get();

        return static::collect(
            collect(data_get($decoded, 'lenders'))
                ->where('quotable', 'Yes')
                ->map(fn ($data, $lenderQuoteAlgorithmSlug) => static::fromQuoteResultArray(
                    $lenderQuoteAlgorithmSlug,
                    $lenderQuoteAlgorithms->firstWhere('slug', $lenderQuoteAlgorithmSlug)?->lender->slug ?: '',
                    $quoteSetting->amount_required ?: 0,
                    $data,
                ))
                ->values(),
            DataCollection::class,
        );
    }

    public static function fromQuoteResultArray(
        string $lenderQuoteAlgorithmSlug,
        string $lenderSlug,
        float $amountRequired,
        array $quoteResultLender,
    ): ResultData {
        return new self(
            lenderSlug: $lenderSlug,
            lenderQuoteAlgorithmSlug: $lenderQuoteAlgorithmSlug,
            name: Arr::get($quoteResultLender, 'name') ?: '',
            monthlyPayment: Money::make(Arr::get($quoteResultLender, 'actual-payment.monthly-payment')),
            monthlyAccountFee: Money::make(Arr::get($quoteResultLender, 'variables.monthly-account-fee')),
            termInMonths: intval(Arr::get($quoteResultLender, 'actual-payment.term-in-months'), 0),
            interestRate: (string) (BigDecimal::of(Arr::get($quoteResultLender, 'actual-payment.base-rate') ?: 0)->dividedBy(1, 2, RoundingMode::HALF_UP)),
            customerRate: (string) (BigDecimal::of(Arr::get($quoteResultLender, 'actual-payment.customer-rate') ?: 0)->dividedBy(1, 2, RoundingMode::HALF_UP)),
            comparisonRate: static::getComparisonRate($quoteResultLender),
            loanAmount: Money::make($amountRequired),
            originationFee: Money::make(Arr::get($quoteResultLender, 'actual-payment.broker-fee')),
            bankSetupFee: self::getBankSetupFee($quoteResultLender),
            amountFinanced: Money::make(Arr::get($quoteResultLender, 'actual-payment.naf')),
            balloon: Money::make(Arr::get($quoteResultLender, 'actual-payment.balloon')),
            commission: Money::make(Arr::get($quoteResultLender, 'actual-payment.commission-inc-gst')),
            totalCommission: Money::make(Arr::get($quoteResultLender, 'actual-payment.commission-inc-gst'))
                ->add(Money::make(Arr::get($quoteResultLender, 'actual-payment.broker-fee'))),
            ppsrFee: Money::make(Arr::get($quoteResultLender, 'variables.ppsr')),
            riskFee: Money::make(Arr::get($quoteResultLender, 'variables.setup-risk-fee')),
        );
    }

    /**
     * Get different comparison rate for consumer quotes (used by Nodifi-CX)
     * If comparison rate is not available, use actual-payment.comparison-rate instead.
     */
    private static function getComparisonRate(array $quoteResultLender)
    {
        if (Arr::get($quoteResultLender, 'comparison-rate.customer-rate')) {
            return (string) (BigDecimal::of(Arr::get($quoteResultLender, 'comparison-rate.customer-rate') ?: 0)->dividedBy(1, 2, RoundingMode::HALF_UP));
        }

        return (string) (BigDecimal::of(Arr::get($quoteResultLender, 'actual-payment.comparison-rate') ?: 0)->dividedBy(1, 2, RoundingMode::HALF_UP));
    }

    /**
     * The quote tool returns the total bank fees which generally already include the PPSR fee and risk fee.
     *
     * So to get the Establishment Fee, we need to subtract the PPSR fee and risk fee from the total bank fees.
     */
    private static function getBankSetupFee(array $quoteResultLender): Money
    {
        $bankFees = Money::make(Arr::get($quoteResultLender, 'actual-payment.bank-fees'));
        $ppsrFee = Money::make(Arr::get($quoteResultLender, 'variables.ppsr'));
        $riskFee = Money::make(Arr::get($quoteResultLender, 'variables.setup-risk-fee'));

        return $bankFees
            ->minus($ppsrFee)
            ->minus($riskFee);
    }
}
