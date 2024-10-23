<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Lenders\Integrations\SocietyOne\Enum\Lookups\Frequency;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\IncomeType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class PrimaryIncome extends SubmitApplicationRequest
{
    public Money $amount;

    public Frequency $frequency;

    public string $name;

    public Money $partnerIncome;

    public IncomeType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make(Arr::get($parameters, 'amount')),
            'frequency' => Frequency::from(Arr::get($parameters, 'frequency')),
            'partnerIncome' => Money::make(Arr::get($parameters, 'partnerIncome')),
            'type' => IncomeType::from(Arr::get($parameters, 'type')),
        ]));
    }

    public static function fromModel(Application $application): self
    {
        $primaryApplicant = self::getPrimaryApplicant($application);
        $currentIncome = $primaryApplicant?->incomes?->first?->isCurrent();

        return new static([
            'type' => IncomeType::fromNodifi($currentIncome?->employment_job_status),
            'name' => $currentIncome?->employer_name ?? 'N/A',
            'amount' => $currentIncome?->net_monthly_amount,
            'frequency' => Frequency::monthly(),
            'partnerIncome' => static::spouseGrossAnnualIncome($application),
        ]);
    }

    private static function getPrimaryApplicant(Application $application): Person|Business|null
    {
        return match ($application->applicant_type) {
            ApplicantType::business() => $application->primaryBusiness(),
            default => $application->primaryApplicant()
        };
    }

    private static function spouseGrossAnnualIncome(Application $application): int
    {
        if (is_null($spouse = static::getNonBorrowerSpouse($application))) {
            return 0;
        }

        return (int) ($spouse->incomes->filter->isCurrent()->first()->gross_annual_income);
    }

    private static function getNonBorrowerSpouse(Application $application): ?Person
    {
        return $application->people->first->isNonBorrower();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'amount' => $this->amount->toInteger(),
            'frequency' => (string) $this->frequency,
            'partnerIncome' => $this->partnerIncome->toInteger(),
            'type' => (string) $this->type,
        ]);
    }
}
