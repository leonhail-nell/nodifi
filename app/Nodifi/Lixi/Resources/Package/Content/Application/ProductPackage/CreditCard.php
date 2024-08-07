<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AccountStatus;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard\Features;

class CreditCard extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?YesNo $applicantLikelyToPayBalanceOffEachMonth;

    public ?Features $features;

    public ?AccountStatus $inclusionType;

    public ?YesNo $isApplicantEligible;

    public ?YesNo $lenderDDORequirementsSatisfied;

    public ?string $number;

    public ?YesNo $optOut;

    public ?string $optOutReason;

    public ?string $x_CreditCard;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'applicantLikelyToPayBalanceOffEachMonth' => YesNo::tryFrom(data_get($parameters, 'applicantLikelyToPayBalanceOffEachMonth')),
            'inclusionType' => AccountStatus::tryFrom(data_get($parameters, 'inclusionType')),
            'isApplicantEligible' => YesNo::tryFrom(data_get($parameters, 'isApplicantEligible')),
            'lenderDDORequirementsSatisfied' => YesNo::tryFrom(data_get($parameters, 'lenderDDORequirementsSatisfied')),
            'optOut' => YesNo::tryFrom(data_get($parameters, 'optOut')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_CreditCard',
        ];
    }
}
