<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Enum\CommitmentGrouping;
use App\Nodifi\Lixi\Enum\FinancialInstitutionGrouping;
use App\Nodifi\Lixi\Enum\LiabilityType;
use App\Nodifi\Lixi\Enum\LiabilityTypeGrouping;
use App\Nodifi\Lixi\Enum\RepaymentFrequency;
use App\Nodifi\Lixi\LixiDataTransferObject;

class CategorisedAssessedCommitments extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    public ?CommitmentGrouping $commitmentGrouping;

    public ?FinancialInstitutionGrouping $financialInstitutionGrouping;

    public ?RepaymentFrequency $frequency;

    public ?LiabilityTypeGrouping $liabilityTypeGrouping;

    public ?LiabilityType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'commitmentGrouping' => CommitmentGrouping::tryFrom(data_get($parameters, 'commitmentGrouping')),
            'financialInstitutionGrouping' => FinancialInstitutionGrouping::tryFrom(data_get($parameters, 'financialInstitutionGrouping')),
            'frequency' => RepaymentFrequency::tryFrom(data_get($parameters, 'frequency')),
            'liabilityTypeGrouping' => LiabilityTypeGrouping::tryFrom(data_get($parameters, 'liabilityTypeGrouping')),
            'type' => LiabilityType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
