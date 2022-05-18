<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ProofCodeCompany;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\Addback;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_Accountant;

    /** @var float|int|null */
    public $companyProfitAfterTax;

    /** @var float|int|null */
    public $companyProfitBeforeTax;

    public ?Addback $addback;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?ProofCodeCompany $proofCode;

    public ?YesNo $incomeGreaterThanPreviousYear;

    public ?YesNo $proofSighted;

    public ?YesNo $taxOfficeAssessments;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\BusinessActivityStatement[]|null */
    public ?array $businessActivityStatement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\NonRecurringIncome[]|null */
    public ?array $nonRecurringIncome;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'incomeGreaterThanPreviousYear' => YesNo::tryFrom(data_get($parameters, 'incomeGreaterThanPreviousYear')),
            'proofCode' => ProofCodeCompany::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => YesNo::tryFrom(data_get($parameters, 'proofSighted')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxOfficeAssessments' => YesNo::tryFrom(data_get($parameters, 'taxOfficeAssessments')),
        ]));
    }
}
