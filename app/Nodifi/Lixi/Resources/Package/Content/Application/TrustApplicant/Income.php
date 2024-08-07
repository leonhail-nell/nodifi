<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ProofCodeTrust;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Income\Addback;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Income\NonRecurringIncome;
use Carbon\CarbonInterface;

class Income extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?Addback $addback;

    public ?CarbonInterface $endDate;

    public ?YesNo $incomeGreaterThanPreviousYear;

    public ?NonRecurringIncome $nonRecurringIncome;

    /** @var float|int|null */
    public $profitAfterTax;

    /** @var float|int|null */
    public $profitBeforeTax;

    public ?ProofCodeTrust $proofCode;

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
            'proofCode' => ProofCodeTrust::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => YesNo::tryFrom(data_get($parameters, 'proofSighted')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxOfficeAssessments' => YesNo::tryFrom(data_get($parameters, 'taxOfficeAssessments')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Accountant',
        ];
    }
}
