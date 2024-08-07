<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class FinancialAnalysis extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $annualPaymentOnCommitments;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis\CompanyFinancials[]|null */
    public ?array $companyFinancials;

    public ?YesNo $completeFinancialAnalysis;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'completeFinancialAnalysis' => YesNo::tryFrom(data_get($parameters, 'completeFinancialAnalysis')),
        ]));
    }
}
