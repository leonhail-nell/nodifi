<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\YesNo;

class SecurityGuarantee extends LixiDataTransferObject
{
    public ?YesNo $confirmCouldMeetLoanRepayments;

    public ?YesNo $confirmWouldSellFamilyHome;

    public ?YesNo $understandsSecurityGuarantee;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'confirmCouldMeetLoanRepayments' => YesNo::tryFrom(data_get($parameters, 'confirmCouldMeetLoanRepayments')),
            'confirmWouldSellFamilyHome' => YesNo::tryFrom(data_get($parameters, 'confirmWouldSellFamilyHome')),
            'understandsSecurityGuarantee' => YesNo::tryFrom(data_get($parameters, 'understandsSecurityGuarantee')),
        ]));
    }
}
