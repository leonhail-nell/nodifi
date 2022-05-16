<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ProofCodeCompany;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_Accountant;

    public ?float $companyProfitAfterTax;

    public ?float $companyProfitBeforeTax;

    public ?DateTimeImmutable $endDate;

    public ?Polar $incomeGreaterThanPreviousYear;

    public ?ProofCodeCompany $proofCode;

    public ?Polar $proofSighted;

    public ?DateTimeImmutable $startDate;

    public ?Polar $taxOfficeAssessments;

    public ?float $incomeAmount;

    public ?float $netIncomeAmount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\BusinessActivityStatement[]|null */
    public ?array $businessActivityStatement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\NonRecurringIncome[]|null */
    public ?array $nonRecurringIncome;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'incomeGreaterThanPreviousYear' => Polar::tryFrom(data_get($parameters, 'incomeGreaterThanPreviousYear')),
            'proofCode' => ProofCodeCompany::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => Polar::tryFrom(data_get($parameters, 'proofSighted')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxOfficeAssessments' => Polar::tryFrom(data_get($parameters, 'taxOfficeAssessments')),
        ]));
    }
}
