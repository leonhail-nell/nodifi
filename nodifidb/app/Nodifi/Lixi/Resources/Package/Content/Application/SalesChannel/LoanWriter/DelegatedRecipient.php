<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DelegatedRecipient extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $email;
}
