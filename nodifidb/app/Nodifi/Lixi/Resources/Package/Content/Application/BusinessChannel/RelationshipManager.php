<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;

use App\Nodifi\Lixi\Resources\Contact;
use App\Nodifi\Lixi\Resources\PersonName;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelationshipManager extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public Contact $contact;

    public PersonName $personName;
}
