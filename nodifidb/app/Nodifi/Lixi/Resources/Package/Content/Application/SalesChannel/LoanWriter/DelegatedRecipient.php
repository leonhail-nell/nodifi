<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class DelegatedRecipient extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $email;
}
