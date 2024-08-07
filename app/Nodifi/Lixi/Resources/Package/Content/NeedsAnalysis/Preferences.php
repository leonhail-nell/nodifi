<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Enum\FundsAccessType;
use App\Nodifi\Lixi\Enum\InterestRateType;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\FundsAccessTypeDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails;

class Preferences extends LixiDataTransferObject
{
    public ?string $conflictDescription;

    public ?YesNo $conflictExists;

    public ?FundsAccessType $fundsAccessType;

    public ?FundsAccessTypeDetails $fundsAccessTypeDetails;

    public ?InterestRateType $interestRateType;

    public ?InterestRateTypeDetails $interestRateTypeDetails;

    public ?string $otherPreferences;

    public ?YesNo $preferredLenders;

    public ?string $preferredLendersDetails;

    public ?string $prioritiesAndReasons;

    public ?PaymentType $repaymentType;

    public ?RepaymentTypeDetails $repaymentTypeDetails;

    public ?string $summary;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'conflictExists' => YesNo::tryFrom(data_get($parameters, 'conflictExists')),
            'fundsAccessType' => FundsAccessType::tryFrom(data_get($parameters, 'fundsAccessType')),
            'interestRateType' => InterestRateType::tryFrom(data_get($parameters, 'interestRateType')),
            'preferredLenders' => YesNo::tryFrom(data_get($parameters, 'preferredLenders')),
            'repaymentType' => PaymentType::tryFrom(data_get($parameters, 'repaymentType')),
        ]));
    }
}
