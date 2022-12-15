<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Frequency;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\IncomeType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class PrimaryIncome extends SocietyOneSubmitApplicationRequest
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
        $primaryPerson = $application->getPrimaryPerson();
        $primaryBusiness = $application->primaryBusiness();
        $currentIncome = ProxyHelpers::getCurrentIncome($primaryPerson->incomes);

        return new static([
            'type' => static::employmentJobStatus($primaryPerson, $currentIncome),
            'name' => $currentIncome->employer_name ?? 'N/A',
            'amount' => static::netMonthlyAmount($primaryPerson, $primaryBusiness),
            'frequency' => Frequency::monthly(),
            'partnerIncome' => static::sumSpouseMonthlyNetIncome($application),
        ]);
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

    private static function netMonthlyAmount(Person $primaryPerson, ?Business $primaryBusiness): Money
    {
        if ($primaryBusiness) {
            return Money::make($primaryBusiness->incomes->reject->isPrevious()->sum('net_monthly_amount'));
        }

        return Money::make($primaryPerson->incomes->reject->isPrevious()->sum('net_monthly_amount'));
    }

    private static function sumSpouseMonthlyNetIncome(Application $application): int
    {
        if (is_null($spouse = static::getNonBorrowerSpouse($application))) {
            return 0;
        }

        return $spouse->incomes->filter->isCurrent()->sum('net_monthly_amount');
    }

    private static function getNonBorrowerSpouse(Application $application): ?Person
    {
        return $application->people->first->isNonBorrower();
    }
}
