<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ProofCodeCompany;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\Income as IncomeContract;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\Addback;
use Carbon\CarbonImmutable;

class Income extends LixiDataTransferObject implements IncomeContract
{
    use ParsesDates;
    use Sequenced;

    public ?Addback $addback;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\BusinessActivityStatement[]|null */
    public ?array $businessActivityStatement;

    /** @var float|int|null */
    public $companyProfitAfterTax;

    /** @var float|int|null */
    public $companyProfitBeforeTax;

    public ?CarbonImmutable $endDate;

    public ?YesNo $incomeGreaterThanPreviousYear;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\NonRecurringIncome[]|null */
    public ?array $nonRecurringIncome;

    public ?ProofCodeCompany $proofCode;

    public ?YesNo $proofSighted;

    public ?CarbonImmutable $startDate;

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

    public function endDate(): ?CarbonImmutable
    {
        return $this->endDate;
    }

    /** @return float|int|null */
    public function profitBeforeTax()
    {
        return $this->companyProfitBeforeTax;
    }

    public function startDate(): ?CarbonImmutable
    {
        return $this->startDate;
    }

    public function toNodifi(): array
    {
        return [
            'start_date' => optional($this->startDate)->toDateString(),
            'end_date' => optional($this->endDate)->toDateString(),
            'gross_annual_income' => $this->companyProfitBeforeTax,
        ];
    }

    public function references(): array
    {
        return [
            'x_Accountant',
        ];
    }
}
