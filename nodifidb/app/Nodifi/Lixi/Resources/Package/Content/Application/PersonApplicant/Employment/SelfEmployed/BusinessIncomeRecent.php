<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\ProofCodeSelfEmployed;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeRecent\Addback;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeRecent\ForeignSourcedIncome;
use Carbon\CarbonImmutable;

class BusinessIncomeRecent extends LixiDataTransferObject implements Income
{
    use ParsesDates;

    public ?Addback $addback;

    public ?CarbonImmutable $endDate;

    public ?ForeignSourcedIncome $foreignSourcedIncome;

    public ?YesNo $hasForeignSourcedIncome;

    public ?YesNo $incomeGreaterThanPreviousYear;

    /** @var float|int|null */
    public $profitAfterTax;

    /** @var float|int|null */
    public $profitBeforeTax;

    public ?ProofCodeSelfEmployed $proofCode;

    public ?YesNo $proofSighted;

    public ?CarbonImmutable $startDate;

    public ?YesNo $taxOfficeAssessments;

    public ?string $x_Accountant;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'hasForeignSourcedIncome' => YesNo::tryFrom(data_get($parameters, 'hasForeignSourcedIncome')),
            'incomeGreaterThanPreviousYear' => YesNo::tryFrom(data_get($parameters, 'incomeGreaterThanPreviousYear')),
            'proofCode' => ProofCodeSelfEmployed::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => YesNo::tryFrom(data_get($parameters, 'proofSighted')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxOfficeAssessments' => YesNo::tryFrom(data_get($parameters, 'taxOfficeAssessments')),
        ]));
    }

    public function endDate(): ?CarbonImmutable
    {
        return $this->endDate;
    }

    public function profitBeforeTax()
    {
        return $this->profitBeforeTax;
    }

    public function startDate(): ?CarbonImmutable
    {
        return $this->startDate;
    }

    public function references(): array
    {
        return [
            'x_Accountant',
        ];
    }
}
