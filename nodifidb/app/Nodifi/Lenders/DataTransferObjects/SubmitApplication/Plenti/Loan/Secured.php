<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Loan;

use App\Models\Application\Loan as LoanModel;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Lookups\Plenti\FinanceType;
use App\Nodifi\Enum\Values\Lookups\Plenti\SaleType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Loan;
use App\Nodifi\Lenders\Enum\Plenti\VehicleCondition;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Secured extends Loan
{
    public Money $addon;

    public Money $comprehensiveInsurance;

    public Money $deposit;

    public FinanceType $financeType;

    public int $modelYear;

    public Money $purchasedPrice;

    public SaleType $saleType;

    public int $term;

    public VehicleCondition $vehicleCondition;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addon' => Money::make(Arr::get($parameters, 'addon')),
            'comprehensiveInsurance' => Money::make(Arr::get($parameters, 'comprehensiveInsurance')),
            'deposit' => Money::make(Arr::get($parameters, 'deposit')),
            'financeType' => FinanceType::from(Arr::get($parameters, 'financeType')),
            'purchasedPrice' => Money::make(Arr::get($parameters, 'purchasedPrice')),
            'saleType' => SaleType::tryFrom(Arr::get($parameters, 'saleType')),
            'term' => Arr::get($parameters, 'term'),
            'vehicleCondition' => VehicleCondition::tryFrom(Arr::get($parameters, 'vehicleCondition')),
        ]));
    }

    public static function fromModel(LoanModel $loan, ?Purchase $purchase): self
    {
        $purchase ??= Purchase::make();

        return new static([
            'addon' => 0,
            'deposit' => bcadd((string) $purchase->cash_deposit, (string) $purchase->trade_in_amount),
            'financeType' => FinanceType::fromNodifi($loan->sale_type),
            'modelYear' => (int) data_get($purchase, 'year_of_manufacture'),
            'purchasedPrice' => data_get($purchase, 'purchase_price'),
            'saleType' => SaleType::fromNodifi($loan->sale_type),
            'term' => min($loan->lender_submission_fields->termMonths ?: 0, 60),
            'vehicleCondition' => data_get($purchase, 'condition'),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'addon' => (string) $this->addon->toInteger(),
            'comprehensiveInsurance' => (string) $this->comprehensiveInsurance->toInteger(),
            'deposit' => (string) $this->deposit->toInteger(),
            'financeType' => (string) $this->financeType,
            'purchasedPrice' => (string) $this->purchasedPrice->toInteger(),
            'saleType' => (string) $this->saleType,
            'term' => (string) $this->term,
            'vehicleCondition' => (string) $this->vehicleCondition,
        ]);
    }
}
