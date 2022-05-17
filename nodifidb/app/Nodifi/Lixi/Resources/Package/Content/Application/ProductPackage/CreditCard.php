<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AccountStatus;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard\Features;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CreditCard extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_CreditCard;

    public ?AccountStatus $inclusionType;

    public ?Features $features;

    public ?YesNo $isApplicantEligible;

    public ?YesNo $lenderDDORequirementsSatisfied;

    public ?YesNo $optOut;

    public ?string $number;

    public ?string $optOutReason;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'inclusionType' => AccountStatus::tryFrom(data_get($parameters, 'inclusionType')),
            'isApplicantEligible' => YesNo::tryFrom(data_get($parameters, 'isApplicantEligible')),
            'lenderDDORequirementsSatisfied' => YesNo::tryFrom(data_get($parameters, 'lenderDDORequirementsSatisfied')),
            'optOut' => YesNo::tryFrom(data_get($parameters, 'optOut')),
        ]));
    }
}
