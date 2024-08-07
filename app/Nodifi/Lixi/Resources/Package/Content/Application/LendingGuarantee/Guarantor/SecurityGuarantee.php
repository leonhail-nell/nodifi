<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class SecurityGuarantee extends LixiDataTransferObject
{
    public ?YesNo $confirmCouldMeetLoanRepayments;

    public ?YesNo $confirmRelationshipToBorrower;

    public ?YesNo $confirmWouldSellFamilyHome;

    public ?YesNo $understandsSecurityGuarantee;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'confirmCouldMeetLoanRepayments' => YesNo::tryFrom(data_get($parameters, 'confirmCouldMeetLoanRepayments')),
            'confirmRelationshipToBorrower' => YesNo::tryFrom(data_get($parameters, 'confirmRelationshipToBorrower')),
            'confirmWouldSellFamilyHome' => YesNo::tryFrom(data_get($parameters, 'confirmWouldSellFamilyHome')),
            'understandsSecurityGuarantee' => YesNo::tryFrom(data_get($parameters, 'understandsSecurityGuarantee')),
        ]));
    }
}
