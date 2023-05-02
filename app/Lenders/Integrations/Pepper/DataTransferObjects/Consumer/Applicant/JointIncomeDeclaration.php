<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;

final class JointIncomeDeclaration extends DataTransferObject
{
    public string $partnerEmailAddress;

    public string $partnerFirstName;

    public Money $partnerIncome;

    public Frequency $partnerIncomeFrequency;

    public string $partnerLastName;

    public ?string $partnerMiddleName;

    public string $partnerMobileNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'partnerIncomeFrequency' => Frequency::tryFrom($parameters['partnerIncomeFrequency']),
            'partnerIncome' => Money::make($parameters['partnerIncome']),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new self([
            'partnerEmailAddress' => $person->email,
            'partnerFirstName' => $person->first_name,
            'partnerMiddleName' => $person->middle_name,
            'partnerLastName' => $person->last_name,
            'partnerMobileNumber' => $person->mobile_phone,
            'partnerIncome' => floor(
                $person->incomes->reject->isPrevious()->sum('net_monthly_amount'),
            ),
            'partnerIncomeFrequency' => Frequency::monthly(),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'partnerIncome',
        ]), [
            'partnerIncome' => $this->partnerIncome->toFloat(),
        ]);
    }
}
