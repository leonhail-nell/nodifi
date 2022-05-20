<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class TermsAndConditions extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $termsCode;

    public ?string $termsName;

    public ?string $termsVersion;
}
