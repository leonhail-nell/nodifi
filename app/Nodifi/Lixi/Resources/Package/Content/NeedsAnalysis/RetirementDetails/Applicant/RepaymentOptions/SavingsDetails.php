<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class SavingsDetails extends LixiDataTransferObject
{
    public ?YesNo $lenderHeldSavingsAccount;

    public ?string $lenderHeldSavingsAccountDescription;

    public ?YesNo $otherLenderHeldSavingsAccount;

    public ?string $otherLenderHeldSavingsAccountDescription;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'lenderHeldSavingsAccount' => YesNo::tryFrom(data_get($parameters, 'lenderHeldSavingsAccount')),
            'otherLenderHeldSavingsAccount' => YesNo::tryFrom(data_get($parameters, 'otherLenderHeldSavingsAccount')),
        ]));
    }
}
