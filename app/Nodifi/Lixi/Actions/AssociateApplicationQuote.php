<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Enums\Applications\ProductType;
use App\Nodifi\Lixi\Enum\FeeType;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;

class AssociateApplicationQuote extends LixiAction
{
    public function execute(): void
    {
        if (blank(($loanDetails = $this->getPackage()->loanDetails())->uniqueID)) {
            return;
        }

        $type = ProductType::fromLixiLoanType($loanDetails->loanType, $this->getApplication()->isCommercial());

        if (! $type->supportsStructuredPayments()) {
            return;
        }

        $references = $this->getPackage()->securities()->pluck('x_Security');

        $securities = collect($this->getPackage()->application()->nonRealEstateAsset)
            ->merge($this->getPackage()->application()->realEstateAsset ?: []) // @phpstan-ignore-line
            ->filter(fn (UniquelyIdentifiable $asset) => $references->contains($asset->identifier()))
            ->map->toSecurity()
            ->values();

        $calculator = app(StoreCalculatorAction::class)->__invoke(
            type: CalculatorType::AmortisationCalculator,
            application: $this->getApplication(),
            input: array_filter([
                'type' => $type->value,
                'wholesaleRate' => (string) $loanDetails->proposedAnnualInterestRate,
                'purchaseAmount' => (string) $loanDetails->amountRequested,
                'cashDeposit' => (string) $securities->sum('cash_deposit'),
                'tradeInAmount' => (string) $securities->sum('trade_in_amount'),
                'payoutAmount' => (string) $securities->sum('payout_amount'),
                'loanReason' => (string) $loanDetails->loanPurpose?->primaryPurpose?->value,
                'establishmentFee' => (string) $this->getPackage()->getApplicationFee(FeeType::establishmentFee())->amount,
                'originationFee' => (string) $this->getPackage()->getApplicationFee(FeeType::brokerageFee())->amount,
                'riskFee' => (string) $this->getPackage()->getApplicationFee(FeeType::riskFee())->amount,
                'ppsrFee' => (string) $this->getPackage()->getApplicationFee(FeeType::PPSRFee())->amount,
                'otherBankFees' => (string) $this->getPackage()->getApplicationFee(FeeType::other())->amount,
                'monthlyFee' => (string) $this->getPackage()->getMonthlyFees(),
                'term' => (string) $loanDetails->term?->toMonths(),
                'balloon' => [
                    'amount' => (string) ($loanDetails->balloonRepaymentAmount ?: 0),
                ],
            ]),
        );

        $this->getApplication()->applicationQuotes()->forceCreate([
            'name' => 'Loan Calculator',
        ])->loanCalculator()->associate($calculator)->save();
    }
}
