<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FinancialAnalysis extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $annualPaymentOnCommitments;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis\CompanyFinancials[]|null */
    public ?array $companyFinancials;

    public ?YesNo $completeFinancialAnalysis;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'completeFinancialAnalysis' => YesNo::tryFrom(data_get($parameters, 'completeFinancialAnalysis')),
        ]));
    }
}
