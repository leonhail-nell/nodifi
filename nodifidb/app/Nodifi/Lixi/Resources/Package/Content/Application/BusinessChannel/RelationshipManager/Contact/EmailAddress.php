<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager\Contact;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EmailAddress extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $email;
}
