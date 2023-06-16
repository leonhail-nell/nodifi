<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;

final class Spouse extends DataTransferObject
{
    public ?string $employerName;

    public string $name;

    public ?Money $netIncomeAmount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'netIncomeAmount' => Money::make($parameters['netIncomeAmount']),
        ]));
    }

    public static function fromModel(Application $application): ?self
    {
        if (is_null($person = $application->people->first->isNonBorrower())) {
            return null;
        }

        return new self([
            'name' => $person->name(),
            'employerName' => $person->currentPAYGIncome()?->employer_name,
            'netIncomeAmount' => $person->currentPAYGIncome()?->net_monthly_amount,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'netIncomeAmount' => $this->netIncomeAmount->toFloat(),
        ]);
    }
}
