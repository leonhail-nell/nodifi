<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FrequencyShortList;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Income\Addback;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?float $grossSalaryAmount;

    public ?FrequencyShortList $grossSalaryFrequency;

    public ?string $startDate;

    public ?string $endDate;

    public ?string $incomeGreaterThanPreviousYear;

    public ?float $profitAfterTax;

    public ?float $profitBeforeTax;

    public ?string $proofCode;

    public ?string $proofSighted;

    public ?string $taxOfficeAssessments;

    public ?Addback $addback;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'grossSalaryFrequency' => FrequencyShortList::tryFrom(data_get($parameters, 'grossSalaryFrequency')),
        ]));
    }
}
