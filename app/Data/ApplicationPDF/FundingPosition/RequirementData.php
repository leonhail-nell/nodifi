<?php

declare(strict_types=1);

namespace App\Data\ApplicationPDF\FundingPosition;

use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;

class RequirementData
{
    public function __construct(
        public SaleType $saleType,
        public Money $purchasePrice,
        public Money $deposit,
        public Money $tradeInAmount,
        public Money $payoutAmount,
        public ?Money $requiredLoanAmount,
    ) {}

    public static function fromLoan(?Loan $loan): self
    {
        abort_if(is_null($loan), 400, 'Application has no loan attached');

        $purchases = $loan->application?->purchases;

        return new self(
            saleType: SaleType::tryFrom($loan->sale_type) ?: SaleType::dealer(),
            purchasePrice: Money::make($loan->application?->purchase_price ?: 0),
            deposit: Money::make($purchases?->sum->cash_deposit ?: 0),
            tradeInAmount: Money::make($purchases?->sum->trade_in_amount ?: 0),
            payoutAmount: Money::make($purchases?->sum->payout_amount ?: 0),
            requiredLoanAmount: Money::makeWhen($loan->actual_required_loan_amount)
                ?: $loan->application?->purchase_payment_payout_amount->minus($loan->application?->purchase_deposit_trade_in_amount ?: 0),
        );
    }

    public function toArray(): array
    {
        return [
            'saleType' => $this->saleType->value,
            'purchasePrice' => $this->purchasePrice->toDollars(),
            'deposit' => $this->deposit->toDollars(),
            'tradeInAmount' => $this->tradeInAmount->toDollars(),
            'payoutAmount' => $this->payoutAmount->toDollars(),
            'requiredLoanAmount' => $this->requiredLoanAmount?->toDollars(),
        ];
    }
}
