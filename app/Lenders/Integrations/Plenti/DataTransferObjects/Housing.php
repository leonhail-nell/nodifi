<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Asset as AssetModel;
use App\Models\Application\Expense as ExpenseModel;
use App\Models\Application\Liability as LiabilityModel;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Asset;
use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\Lookups\Plenti\OwnershipStatus;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Housing extends PlentiSubmitApplicationRequest
{
    public Money $monthlyMortgage;

    public Money $monthlyRent;

    public Money $mortgageBalance;

    public ?OwnershipStatus $ownershipStatus;

    public Money $propertyValue;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ownershipStatus' => OwnershipStatus::tryFrom(Arr::get($parameters, 'ownershipStatus')),
            'propertyValue' => Money::make(Arr::get($parameters, 'propertyValue')),
            'monthlyMortgage' => Money::make(Arr::get($parameters, 'monthlyMortgage')),
            'mortgageBalance' => Money::make(Arr::get($parameters, 'mortgageBalance')),
            'monthlyRent' => Money::make(Arr::get($parameters, 'monthlyRent')),
        ]));
    }

    public static function fromModel(Person $person, Occupancy $occupancy): self
    {
        return new static([
            'ownershipStatus' => $person->hasMortgageInvestment() && ! $occupancy->isMortgageOwnOutright()
                ? OwnershipStatus::tenantWithMortgage()
                : OwnershipStatus::fromNodifi($occupancy->residential_situation),
            'propertyValue' => static::propertyValue($person, $occupancy),
            'monthlyMortgage' => static::monthlyMortgage($person, $occupancy),
            'mortgageBalance' => static::mortgageBalance($person, $occupancy),
            'monthlyRent' => static::monthlyRent($person, $occupancy),
        ]);
    }

    public function toArray(): array
    {
        return collect(array_merge(parent::toArray(), [
            'ownershipStatus' => (string) $this->ownershipStatus,
            'propertyValue' => (string) $this->propertyValue->toInteger(),
            'monthlyMortgage' => (string) $this->monthlyMortgage->toInteger(),
            'mortgageBalance' => (string) $this->mortgageBalance->toInteger(),
            'monthlyRent' => (string) $this->monthlyRent->toInteger(),
        ]))
            ->filter(fn ($value) => (! empty($value) || ($value > 0)))
            ->toArray();
    }

    private static function propertyValue(Person $primaryPerson, Occupancy $occupancy): Money
    {
        if (! in_array(OwnershipStatus::fromNodifi($occupancy->residential_situation), [
            OwnershipStatus::ownAHomeWithMortgage(),
            OwnershipStatus::ownAHomeWithoutMortgage(),
        ])) {
            return Money::make(0);
        }

        return Money::make(
            $primaryPerson
                ->assets
                ->filter(fn (AssetModel $asset) => in_array(Asset::tryFrom($asset->kind_id), [
                    Asset::ownerOccupied(),
                    Asset::investmentProperty(),
                ]))
                ->sum('asset_value')
        );
    }

    private static function monthlyMortgage(Person $primaryPerson, Occupancy $currentOccupancy): Money
    {
        if (! in_array(OwnershipStatus::fromNodifi($currentOccupancy->residential_situation), [
            OwnershipStatus::ownAHomeWithMortgage(),
        ])) {
            return Money::make(0);
        }

        return Money::make(
            $primaryPerson
                ->expenses
                ->filter(fn (ExpenseModel $expense) => in_array(Expense::tryFrom($expense->kind_id), [
                    Expense::mortgageOwnerOccupied(),
                    Expense::mortgageInvestment(),
                ]))
                ->sum(fn (ExpenseModel $expense) => with(
                    Frequency::tryFrom($expense->payment_frequency),
                    fn ($frequency) => bcmul((string) $expense->payment_amount, (string) $frequency->monthlyDividend(), 4)
                ))
        );
    }

    private static function mortgageBalance(Person $primaryPerson, Occupancy $currentOccupancy): Money
    {
        if (! in_array(OwnershipStatus::fromNodifi($currentOccupancy->residential_situation), [
            OwnershipStatus::ownAHomeWithMortgage(),
        ])) {
            return Money::make(0);
        }

        return Money::make(
            $primaryPerson
                ->liabilities
                ->filter(fn (LiabilityModel $liability) => in_array(Liability::tryFrom($liability->kind_id), [
                    Liability::mortgageOwnerOccupied(),
                    Liability::mortgageInvestment(),
                ]))
                ->sum('amount_owing')
        );
    }

    private static function monthlyRent(Person $primaryPerson, Occupancy $currentOccupancy): Money
    {
        if (! in_array(OwnershipStatus::fromNodifi($currentOccupancy->residential_situation), [
            OwnershipStatus::tenantWithoutMortgage(),
            OwnershipStatus::boarder(),
        ])) {
            return Money::make(0);
        }

        return Money::make(
            $primaryPerson
                ->expenses
                ->filter(fn (ExpenseModel $expense) => in_array(Expense::tryFrom($expense->kind_id), [
                    Expense::renterAgent(),
                    Expense::renterPrivate(),
                ]))
                ->sum(fn (ExpenseModel $expense) => with(
                    Frequency::tryFrom($expense->payment_frequency),
                    fn ($frequency) => bcmul((string) $expense->payment_amount, (string) $frequency->monthlyDividend(), 2)
                ))
        );
    }
}
