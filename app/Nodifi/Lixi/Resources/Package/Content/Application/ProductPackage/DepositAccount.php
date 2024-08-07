<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount\Features;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount\Overdraft;

class DepositAccount extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?YesNo $alreadyExists;

    public ?Features $features;

    public ?YesNo $isApplicantEligible;

    public ?YesNo $optOut;

    public ?string $optOutReason;

    public ?Overdraft $overdraft;

    public ?string $x_DepositAccount;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'alreadyExists' => YesNo::tryFrom(data_get($parameters, 'alreadyExists')),
            'isApplicantEligible' => YesNo::tryFrom(data_get($parameters, 'isApplicantEligible')),
            'optOut' => YesNo::tryFrom(data_get($parameters, 'optOut')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_DepositAccount',
        ];
    }
}
