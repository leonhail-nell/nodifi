<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FundingRequirementsData extends Data
{
    public function __construct(
        public ?SaleType $saleType,
        public Money $purchasePrice,
        public Money $deposit,
        public Money $tradeInAmount,
        public Money $payoutAmount,
        public Money $requiredLoanAmount,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        $purchases = $loan->application
            ?->purchases()
            ->get() ?: collect();

        return new self(
            saleType: SaleType::tryFrom($loan->sale_type),
            purchasePrice: Money::make($purchases->sum->purchase_price),
            deposit: Money::make($purchases->sum->cash_deposit),
            tradeInAmount: Money::make($purchases->sum->trade_in_amount),
            payoutAmount: Money::make($purchases->sum->payout_amount),
            requiredLoanAmount: Money::makeWhen($loan->actual_required_loan_amount)
                ?: $loan->application?->purchase_payment_payout_amount?->minus($loan->application?->purchase_deposit_trade_in_amount ?: 0) ?: Money::make(0),
        );
    }
}
