<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\FundsAccessTypeDetails\OffsetAccount;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Reason extends FlexibleDataTransferObject
{
    public ?YesNo $allowsAccessToFunds;

    public ?YesNo $allowsPayingOffLoanSooner;

    public ?string $description;

    public ?YesNo $forTaxPurposes;

    public ?YesNo $other;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'allowsAccessToFunds' => YesNo::tryFrom(data_get($parameters, 'allowsAccessToFunds')),
            'allowsPayingOffLoanSooner' => YesNo::tryFrom(data_get($parameters, 'allowsPayingOffLoanSooner')),
            'forTaxPurposes' => YesNo::tryFrom(data_get($parameters, 'forTaxPurposes')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
        ]));
    }
}
