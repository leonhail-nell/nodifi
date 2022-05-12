<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\GuarantorAccessType;
use App\Nodifi\Lixi\Enum\PreferredCorrespondence;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Guarantor extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Guarantor;

    public ?GuarantorAccessType $accessType;

    public ?PreferredCorrespondence $preferreredCorrespondence;
}
