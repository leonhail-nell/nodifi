<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ProofCodeCompany;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\Addback;
use Carbon\CarbonInterface;

class Income extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?Addback $addback;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\BusinessActivityStatement[]|null */
    public ?array $businessActivityStatement;

    /** @var float|int|null */
    public $companyProfitAfterTax;

    /** @var float|int|null */
    public $companyProfitBeforeTax;

    public ?CarbonInterface $endDate;

    public ?YesNo $incomeGreaterThanPreviousYear;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\NonRecurringIncome[]|null */
    public ?array $nonRecurringIncome;

    public ?ProofCodeCompany $proofCode;

    public ?YesNo $proofSighted;

    public ?CarbonInterface $startDate;

    public ?YesNo $taxOfficeAssessments;

    public ?string $x_Accountant;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'incomeGreaterThanPreviousYear' => YesNo::tryFrom(data_get($parameters, 'incomeGreaterThanPreviousYear')),
            'proofCode' => ProofCodeCompany::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => YesNo::tryFrom(data_get($parameters, 'proofSighted')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxOfficeAssessments' => YesNo::tryFrom(data_get($parameters, 'taxOfficeAssessments')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'start_date' => $this->startDate?->toDateString(),
            'end_date' => $this->endDate?->toDateString(),
            'profit_before_tax_annual' => $this->companyProfitBeforeTax,
        ];
    }

    public function references(): array
    {
        return [
            'x_Accountant',
        ];
    }
}
