<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount\Features;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount\Overdraft;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DepositAccount extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_DepositAccount;

    public ?Features $features;

    public ?Overdraft $overdraft;

    public ?YesNo $alreadyExists;

    public ?YesNo $isApplicantEligible;

    public ?YesNo $optOut;

    public ?string $optOutReason;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'alreadyExists' => YesNo::tryFrom(data_get($parameters, 'alreadyExists')),
            'isApplicantEligible' => YesNo::tryFrom(data_get($parameters, 'isApplicantEligible')),
            'optOut' => YesNo::tryFrom(data_get($parameters, 'optOut')),
        ]));
    }
}
