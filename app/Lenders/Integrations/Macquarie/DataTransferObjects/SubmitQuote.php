<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Quote\Asset;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Quote\Quote;
use App\Lenders\Integrations\Macquarie\Enum\Basis;
use App\Lenders\Integrations\Macquarie\Enum\Condition;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use App\Lenders\Integrations\Macquarie\Enum\ResidualType;
use App\Lenders\Integrations\Macquarie\Enum\SaleType;
use App\Lenders\Integrations\Macquarie\Enum\SolveFor;
use App\Lenders\Integrations\Macquarie\Enum\State;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Loan;
use Illuminate\Support\Collection;

final class SubmitQuote extends Quote
{
    public static function fromLoan(Loan $loan): self
    {
        $purchase = $loan->application->purchases->first();

        return new self([
            'assetCost' => $purchase->purchase_price,
            'assetCostGst' => $purchase->purchase_price > 0 ? $purchase->purchase_price / 11 : 0,
            'assetSubtype' => $loan->application->purchases->first()->lender->macquarie->assetSubtype,
            'basis' => Basis::fromNodifi($loan->lender_submission_fields->paymentTerms),
            'originationFee' => $loan->lender_submission_fields->brokerFee,
            'cashDeposit' => $purchase->cash_deposit,
            'directDebit' => $loan->application->isConsumer() ? YesNo::yes() : YesNo::no(),
            'effectiveRate' => $loan->requested_writing_rate,
            'applicationFee' => 250,
            'financeType' => FinanceType::fromNodifi($loan->application->calculation->application_type),
            'finLodgeFee' => YesNo::yes(),
            'condition' => Condition::from($purchase->condition),
            'numOfAssets' => 1,
            'paymentFrequency' => $loan->lender_submission_fields->paymentFrequency,
            'payoutAmount' => $purchase->payout_amount,
            'residualType' => ResidualType::amount(),
            'residualValue' => $loan->lender_submission_fields->balloon,
            'saleType' => SaleType::fromNodifi($loan->sale_type),
            'solveFor' => $loan->application->isCommercial() ? SolveFor::solveBrokerageAmount() : SolveFor::solveBrokerageNpv(),
            'state' => State::fromNodifi($loan->application->getPrimaryPerson()->occupancies->first->isCurrent()->address?->state),
            'term' => $loan->lender_submission_fields->termMonths,
            'tradeIn' => $purchase->trade_in_amount,
            'customerRateDiscount' => $loan->customer_discount_rate ?? 0.00,
            'assetKnown' => ($purchase->purchase_known)
                            ? YesNo::from($purchase->purchase_known)
                            : YesNo::no(),
            'propertyOwnership' => self::hasPropertyOwnership($loan->application) ? YesNo::yes() : YesNo::no(),
            'lvrBand' => $loan->application->purchases->first()->lender->macquarie->lvrBand,
            'bureauScore' => $loan->application->getPrimaryPerson()->comprehensive_credit_score,
            'assets' => [
                Asset::fromPurchase($purchase),
            ],
        ]);
    }

    public function toArray(): array
    {
        return collect(
            DataHelpers::arrayKeysToCase(array_merge(parent::toArray(), [
                'payoutAmount' => $this->payoutAmount->toDecimal(),
                'residualValue' => $this->residualValue->toDecimal(),
                'customerRateDiscount' => $this->customerRateDiscount->toDecimal(),
            ]), 'snake')
        )
            ->unless(FinanceType::from($this->financeType)->equals(FinanceType::chattelMortgage()), fn (Collection $fields) => $fields->except('effective_rate'))
            ->toArray();
    }
}
