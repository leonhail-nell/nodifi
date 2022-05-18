<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomePrevious\Addback;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IncomePrevious extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Accountant;

    /** @var float|int|null */
    public $companyProfitAfterTax;

    /** @var float|int|null */
    public $companyProfitBeforeTax;

    public ?Addback $addback;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?YesNo $incomeGreaterThanPreviousYear;

    public ?YesNo $taxOfficeAssessments;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'incomeGreaterThanPreviousYear' => YesNo::tryFrom(data_get($parameters, 'incomeGreaterThanPreviousYear')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxOfficeAssessments' => YesNo::tryFrom(data_get($parameters, 'taxOfficeAssessments')),
        ]));
    }
}
