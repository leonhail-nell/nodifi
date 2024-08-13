<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Lenders\Integrations\Plenti\DataTransferObjects\Income\Other;
use App\Lenders\Integrations\Plenti\Enum\Frequency;
use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Business;
use App\Models\Application\Income as IncomeModel;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;

class Income extends PlentiSubmitApplicationRequest
{
    public ?CarbonInterface $employmentStartDate;

    public bool $hasOtherIncome;

    public bool $hasYTDDetail;

    public Money $netIncome;

    public Frequency $netIncomeFrequency;

    /** @var \App\Lenders\Integrations\Plenti\DataTransferObjects\Income\Other[]|null */
    public ?array $other;

    public Money $spouseNetIncome;

    public Frequency $spouseNetIncomeFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'employmentStartDate' => ($date = Arr::get($parameters, 'employmentStartDate')) ? Date::parse($date) : null,
            'netIncome' => Money::make(Arr::get($parameters, 'netIncome')),
            'netIncomeFrequency' => Frequency::from(Arr::get($parameters, 'netIncomeFrequency')),
            'spouseNetIncome' => Money::make(Arr::get($parameters, 'spouseNetIncome')),
            'spouseNetIncomeFrequency' => Frequency::from(Arr::get($parameters, 'spouseNetIncomeFrequency')),
        ]));
    }

    public static function fromModel(Person $person, ?Person $spouseOfPerson, ?Business $business): self
    {
        $currentIncome = ProxyHelpers::getCurrentIncome($person->incomes);

        return new static([
            'hasYTDDetail' => true,
            'employmentStartDate' => data_get($currentIncome, 'start_date'),
            'netIncome' => static::netMonthlyAmount($person, $business),
            'netIncomeFrequency' => Frequency::monthly(),
            'spouseNetIncome' => $spouseOfPerson ? static::netMonthlyAmount($spouseOfPerson, $business) : static::getPartnerIncome($person),
            'spouseNetIncomeFrequency' => Frequency::monthly(),
            'hasOtherIncome' => ! empty(static::secondaryIncome($person)),
            'other' => static::secondaryIncome($person),
        ]);
    }

    private static function netMonthlyAmount(Person $primaryPerson, ?Business $primaryBusiness): Money
    {
        if ($primaryBusiness) {
            return Money::make(
                $primaryBusiness->incomes->reject->isPrevious()->sum('net_monthly_amount')
            );
        }

        return Money::make($primaryPerson->incomes->reject->isPrevious()->sum('net_monthly_amount'));
    }

    private static function secondaryIncome(Person $primaryPerson): array
    {
        return $primaryPerson->incomes
            ->filter->isSecondary()
            ->map(fn (IncomeModel $income) => Other::fromModel($income))
            ->values()
            ->toArray();
    }

    private static function getPartnerIncome($person): ?Money
    {
        if (in_array($person->marital_status, [
            MaritalStatus::married()->value,
            MaritalStatus::deFacto()->value,
        ])) {
            return $person->incomes()->current()->first()->lender->plenti->partnerIncome;
        }

        return null;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'employmentStartDate' => (string) $this->employmentStartDate?->format('Y-m-d\TH:i:s'),
            'netIncome' => (string) $this->netIncome->toInteger(),
            'netIncomeFrequency' => (string) $this->netIncomeFrequency,
            'spouseNetIncome' => (string) $this->spouseNetIncome->toInteger(),
            'spouseNetIncomeFrequency' => (string) $this->spouseNetIncomeFrequency,
        ]);
    }
}
