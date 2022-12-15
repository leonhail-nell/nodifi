<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Plenti\EmploymentType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Finances extends PlentiSubmitApplicationRequest
{
    public EmploymentType $employment;

    public Money $income;

    public int $numberOfDependants;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'employment' => EmploymentType::from(Arr::get($parameters, 'employment')),
            'income' => Money::make(Arr::get($parameters, 'income')),
        ]));
    }

    public static function fromModel(Person $person, ?Business $business): self
    {
        return new static([
            'employment' => static::employmentType($person),
            'income' => static::grossAnnualIncome($person, $business),
            'numberOfDependants' => static::numberOfDependants($person),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'employment' => $this->employment->value,
            'income' => (string) $this->income->toInteger(),
            'numberOfDependants' => (string) $this->numberOfDependants,
        ]);
    }

    protected static function rules(): array
    {
        return [
            'numberOfDependants' => [
                function ($attribute, $value, $fail) {
                    if ($value < 0) {
                        $fail('numberOfDependants must be >= 0.');
                    } elseif ($value > 10) {
                        $fail('numberOfDependants must be <= 10.');
                    }
                },
            ],
        ];
    }

    private static function grossAnnualIncome(Person $primaryPerson, ?Business $primaryBusiness): int
    {
        $applicant = $primaryBusiness ? $primaryBusiness : $primaryPerson;

        return (int) $applicant->incomes->reject->isPrevious()->sum('gross_annual_income');
    }

    public static function numberOfDependants(Person $primaryPerson): int
    {
        if (! $dependants = data_get($primaryPerson, 'number_of_dependants')) {
            return 0;
        }

        return min($dependants, 10);
    }
}
