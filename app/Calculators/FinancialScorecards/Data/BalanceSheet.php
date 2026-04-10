<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\WithoutValidation;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BalanceSheet extends Data
{
    #[WithoutValidation]
    public Money $netPosition;

    public function __construct(
        public string $numberOfMonths,
        public Money $cash,
        public Money $accountsReceivable,
        public Money $inventory,
        public Money $fixedAssets,
        public Money $totalAssets,
        public Money $totalCurrentAssets,
        public Money $accountsPayable,
        public Money $totalLiabilities,
        public Money $totalCurrentLiabilities,
    ) {
        $this->netPosition = $this->netPosition();
    }

    public static function blank(): static
    {
        return new static(
            numberOfMonths: '12',
            cash: Money::make(0),
            accountsReceivable: Money::make(0),
            inventory: Money::make(0),
            fixedAssets: Money::make(0),
            totalAssets: Money::make(0),
            totalCurrentAssets: Money::make(0),
            accountsPayable: Money::make(0),
            totalLiabilities: Money::make(0),
            totalCurrentLiabilities: Money::make(0),
        );
    }

    public function isBlank(): bool
    {
        return $this->cash->isZero()
            && $this->accountsReceivable->isZero()
            && $this->inventory->isZero()
            && $this->fixedAssets->isZero()
            && $this->totalAssets->isZero()
            && $this->totalCurrentAssets->isZero()
            && $this->accountsPayable->isZero()
            && $this->totalLiabilities->isZero()
            && $this->totalCurrentLiabilities->isZero();
    }

    public function aggregate(?BalanceSheet $balanceSheet): static
    {
        if (! $balanceSheet) {
            return $this;
        }

        return new static(
            numberOfMonths: $this->numberOfMonths,
            cash: $this->cash->add($balanceSheet->cash),
            accountsReceivable: $this->accountsReceivable->add($balanceSheet->accountsReceivable),
            inventory: $this->inventory->add($balanceSheet->inventory),
            fixedAssets: $this->fixedAssets->add($balanceSheet->fixedAssets),
            totalAssets: $this->totalAssets->add($balanceSheet->totalAssets),
            totalCurrentAssets: $this->totalCurrentAssets->add($balanceSheet->totalCurrentAssets),
            accountsPayable: $this->accountsPayable->add($balanceSheet->accountsPayable),
            totalLiabilities: $this->totalLiabilities->add($balanceSheet->totalLiabilities),
            totalCurrentLiabilities: $this->totalCurrentLiabilities->add($balanceSheet->totalCurrentLiabilities),
        );
    }

    private function netPosition(): Money
    {
        return $this->totalAssets->minus($this->totalLiabilities);
    }
}
