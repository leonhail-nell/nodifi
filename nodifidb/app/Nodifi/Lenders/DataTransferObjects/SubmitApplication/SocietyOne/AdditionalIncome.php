<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Frequency;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\IncomeType;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AdditionalIncome extends FlexibleDataTransferObject
{
    public Money $amount;

    public Frequency $frequency;

    public string $name;

    public IncomeType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make(Arr::get($parameters, 'amount')),
            'frequency' => Frequency::from(Arr::get($parameters, 'frequency')),
            'type' => IncomeType::from(Arr::get($parameters, 'type')),
        ]));
    }

    public static function fromModel(Person $primaryPerson, Income $income): self
    {
        return new static([
            'type' => static::incomeType($primaryPerson, $income),
            'name' => $income->employer_name ?? 'N/A',
            'amount' => (int) ! empty($income->net_standard_pay) ? $income->net_standard_pay : $income->investment_income,
            'frequency' => 'Monthly',
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'type' => (string) $this->type,
            'name' => $this->name,
            'amount' => $this->amount->toInteger(),
            'frequency' => (string) $this->frequency,
        ]);
    }

    private static function incomeType(Person $primaryPerson, Income $currentIncome): IncomeType
    {
        if (! blank($currentIncome->employment_job_status)) {
            return IncomeType::fromNodifi($currentIncome->employment_job_status);
        } elseif (in_array(Part::tryFrom(data_get($primaryPerson, 'parentParts.0.kind_id')), [
            Part::director(),
            Part::beneficialOwner(),
            Part::partner(),
        ])) {
            return IncomeType::selfEmployedCompany();
        }

        return IncomeType::notGainfullyEmployed();
    }
}
