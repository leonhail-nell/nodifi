<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\Enum\Industry;
use App\Lenders\Integrations\Plenti\Enum\Occupation;
use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\Lookups\Plenti\EmploymentType;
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

    public static function fromModel(Income $income): self
    {
        return new static([
            'type' => static::employmentType($income->people->first()),
            'employer' => $income->employer_name ?: 'N/A',
            'industry' => Industry::fromIncome($income),
            'occupation' => Occupation::fromIncome($income),
            'years' => static::termYears($income),
            'months' => static::termMonths($income),
            'isCurrent' => $income->isCurrent(),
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

    private static function termYears(Income $income): int
    {
        return $income->years >= 25 ? 24 : $income->years;
    }

    private static function termMonths(Income $income): int
    {
        return $income->years >= 25 ? 11 : $income->months;
    }

    protected static function rules(): array
    {
        return [
            'years' => [
                'numeric',
                'min:0',
                'max:25',
            ],
            'months' => [
                'numeric',
                'min:0',
                'max:11',
            ],
        ];
    }
}
