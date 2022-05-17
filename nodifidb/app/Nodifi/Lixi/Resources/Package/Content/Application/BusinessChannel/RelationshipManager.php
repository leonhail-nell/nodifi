<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager\Contact;
use App\Nodifi\Lixi\Resources\Types\PersonName;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelationshipManager extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?Contact $contact;

    public ?PersonName $personName;
}
