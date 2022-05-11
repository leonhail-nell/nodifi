<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Declarations;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BrokerDeclarations extends FlexibleDataTransferObject
{
    public string $canManageLoanRepayment;

    public string $creditGuideProvided;
}
