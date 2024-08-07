<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager\Contact;
use App\Nodifi\Lixi\Resources\Types\PersonName;

class RelationshipManager extends LixiDataTransferObject
{
    use Sequenced;

    public ?Contact $contact;

    public ?PersonName $personName;
}
