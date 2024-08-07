<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\SecurityAgreement;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class TermsAndConditions extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $termsCode;

    public ?string $termsName;

    public ?string $termsVersion;
}
