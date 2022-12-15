<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Plenti\EmploymentType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use App\Nodifi\Lenders\Enum\Plenti\Industry;
use App\Nodifi\Lenders\Enum\Plenti\Occupation;
use Illuminate\Support\Arr;

class Employment extends PlentiSubmitApplicationRequest
{
    public string $employer;

    public Industry $industry;

    public bool $isCurrent;

    public int $months;

    public Occupation $occupation;

    public ?EmploymentType $type;

    public int $years;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'industry' => Industry::from(Arr::get($parameters, 'industry')),
            'occupation' => Occupation::from(Arr::get($parameters, 'occupation')),
            'type' => EmploymentType::tryFrom(Arr::get($parameters, 'type')),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        $currentIncome = ProxyHelpers::getCurrentIncome($person->incomes);

        return new static([
            'type' => static::employmentType($person),
            'employer' => data_get($currentIncome, 'employer_name') ?: 'N/A',
            'industry' => Industry::fromIncome($currentIncome),
            'occupation' => Occupation::fromIncome($currentIncome),
            'years' => data_get($currentIncome, 'years') ?: 0,
            'months' => data_get($currentIncome, 'months') ?: 0,
            'isCurrent' => true,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'industry' => (string) $this->industry,
            'months' => (string) $this->months,
            'occupation' => (string) $this->occupation,
            'type' => (string) $this->type,
            'years' => (string) $this->years,
        ]);
    }

    protected static function rules(): array
    {
        return [
            'years' => [
                function ($attribute, $value, $fail) {
                    if ($value < 0) {
                        $fail('years must be >= 0.');
                    } elseif ($value > 25) {
                        $fail('years must be <= 25.');
                    }
                },
            ],
            'months' => [
                function ($attribute, $value, $fail) {
                    if ($value < 0) {
                        $fail('months must be >= 0.');
                    } elseif ($value > 11) {
                        $fail('months must be <= 11.');
                    }
                },
            ],
        ];
    }
}
