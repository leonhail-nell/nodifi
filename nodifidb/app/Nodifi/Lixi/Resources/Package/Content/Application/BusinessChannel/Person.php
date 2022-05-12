<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Contact;
use App\Nodifi\Lixi\Resources\PersonName;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class Person extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $positionTitle;

    public ?Contact $contact;

    public ?PersonName $personName;
}
