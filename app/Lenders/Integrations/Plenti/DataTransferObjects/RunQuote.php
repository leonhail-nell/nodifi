<?php

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\ComparisonRate;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class RunQuote extends RunQuoteResponse
{
    public ?string $name = 'Plenti';

    public ?string $logoClass = 'lender-logo-plenti';

    public function __construct(array $parameters = [], array $context = [])
    {
        $productQuote = collect($parameters['productQuotes'] ?? [])
            ->firstWhere('term', $context['term'] ?? 0);

        if ($this->quoteIsInvalid($productQuote)) {
            parent::__construct();

            return;
        }

        $monthlyPayment = data_get($productQuote, 'repayment');
        $amountFinance = data_get($productQuote, 'loanAmount');
        $loanTerm = data_get($productQuote, 'term');

        parent::__construct([
            'quotable' => true,
            'actualPayment' => [
                'baseRate' => (float) data_get($productQuote, 'financierRate'),
                'customerRate' => (float) data_get($productQuote, 'annualRate'),
                'termInMonths' => $loanTerm,
                'monthlyPayment' => (float) $monthlyPayment,
                'commissionIncGst' => $this->commissionIncGst($productQuote, $amountFinance),
                'bankFees' => $this->bankFee($productQuote),
                'brokerFee' => $this->originationFee($productQuote),
                'naf' => (float) $amountFinance,
                'accountFee' => $this->monthlyAccountFee($productQuote),
                'comparisonRate' => ComparisonRate::make(
                    $loanTerm,
                    Money::make($monthlyPayment),
                    Money::make($amountFinance),
                )->toFloat(),
            ],
            'variables' => [
                'monthlyAccountFee' => $this->monthlyAccountFee($productQuote),
                'setupRiskFee' => $this->riskFee($productQuote),
            ],
        ]);
    }

    private function monthlyAccountFee($quote): float
    {
        return (float) data_get($quote, 'repaymentFees.0.amount') ?? 0;
    }

    private function originationFee($quote): float
    {
        return $this->getUpfrontFee($quote, 'Brokerage');
    }

    private function riskFee($quote): float
    {
        return $this->getUpfrontFee($quote, 'RiskAssuranceCharge');
    }

    private function bankFee($quote): float
    {
        return (float) bcadd((string) $this->getUpfrontFee($quote, 'CreditAssistanceFee'), (string) $this->riskFee($quote), 2);
    }

    private function commissionIncGst($quote, $loanAmount): float
    {
        $commissionIncGst = $this->getUpfrontFee($quote, 'BrokerageCommission');

        if ($commissionIncGst > 0) {
            return (float) $commissionIncGst;
        }

        return (float) bcmul((string) ($loanAmount - $this->bankFee($quote) - $this->originationFee($quote)), '0.02', 2);
    }

    private function getUpfrontFee($quote, string $type): float
    {
        return (float) Collection::make(data_get($quote, 'upfrontFees') ?? [])
            ->where('feeType', $type)
            ->pluck('amount')
            ->first(null, 0);
    }

    private function quoteIsInvalid(?array $productQuote): bool
    {
        if (! Arr::has($productQuote ?: [], ['financierRate', 'annualRate'])) {
            return true;
        }

        if (is_null($productQuote['financierRate']) || $productQuote['financierRate'] <= 1) {
            return true;
        }

        if (is_null($productQuote['annualRate']) || $productQuote['annualRate'] <= 1) {
            return true;
        }

        return false;
    }
}
