<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrevious\Addback;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrevious\ForeignSourcedIncome;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessIncomePrevious extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Accountant;

    /** @var float|int|null */
    public $profitAfterTax;

    /** @var float|int|null */
    public $profitBeforeTax;

    public ?Addback $addback;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?ForeignSourcedIncome $foreignSourcedIncome;

    public ?YesNo $hasForeignSourcedIncome;

    public ?YesNo $incomeGreaterThanPreviousYear;

    public ?YesNo $taxOfficeAssessments;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'hasForeignSourcedIncome' => YesNo::tryFrom(data_get($parameters, 'hasForeignSourcedIncome')),
            'incomeGreaterThanPreviousYear' => YesNo::tryFrom(data_get($parameters, 'incomeGreaterThanPreviousYear')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxOfficeAssessments' => YesNo::tryFrom(data_get($parameters, 'taxOfficeAssessments')),
        ]));
    }
}
