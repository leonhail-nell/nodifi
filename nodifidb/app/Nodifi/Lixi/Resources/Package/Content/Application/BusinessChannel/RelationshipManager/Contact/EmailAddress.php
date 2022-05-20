<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager\Contact;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class EmailAddress extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $email;
}
