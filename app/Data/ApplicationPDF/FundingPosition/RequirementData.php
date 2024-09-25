<?php

declare(strict_types=1);

namespace App\Data\ApplicationPDF\FundingPosition;

use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;

class RequirementData extends Data
{
    public function __construct(
        public ?SaleType $saleType,
        public ?string $purchasePrice,
        public ?string $deposit,
        public ?string $tradeInAmount,
        public ?string $payoutAmount,
        public ?string $requiredLoanAmount,
    ) {}

    public static function fromLoan(?Loan $loan): self
    {
        $purchases = $loan?->application?->purchases;

        return new self(
            saleType: SaleType::tryFrom($loan?->sale_type),
            purchasePrice: Money::makeWhen($purchases?->sum->purchase_price)?->toDollars(),
            deposit: Money::makeWhen($purchases?->sum->cash_deposit)?->toDollars(),
            tradeInAmount: Money::makeWhen($purchases?->sum->trade_in_amount)?->toDollars(),
            payoutAmount: Money::makeWhen($purchases?->sum->payout_amount)?->toDollars(),
            requiredLoanAmount: Money::makeWhen($loan?->actual_required_loan_amount)?->toDollars()
                ?: $loan?->application?->purchase_payment_payout_amount?->minus($loan?->application?->purchase_deposit_trade_in_amount ?: 0)?->toDollars(),
        );
    }
}
