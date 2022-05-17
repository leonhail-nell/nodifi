<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SavingsDetails extends FlexibleDataTransferObject
{
    public ?YesNo $lenderHeldSavingsAccount;

    public ?YesNo $otherLenderHeldSavingsAccount;

    public ?string $lenderHeldSavingsAccountDescription;

    public ?string $otherLenderHeldSavingsAccountDescription;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'lenderHeldSavingsAccount' => YesNo::tryFrom(data_get($parameters, 'lenderHeldSavingsAccount')),
            'otherLenderHeldSavingsAccount' => YesNo::tryFrom(data_get($parameters, 'otherLenderHeldSavingsAccount')),
        ]));
    }
}
