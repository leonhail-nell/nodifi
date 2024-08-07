<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class DelegatedRecipient extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $email;
}
