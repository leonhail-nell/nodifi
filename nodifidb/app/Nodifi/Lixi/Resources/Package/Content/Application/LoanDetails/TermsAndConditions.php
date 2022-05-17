<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TermsAndConditions extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $termsCode;

    public ?string $termsName;

    public ?string $termsVersion;
}
