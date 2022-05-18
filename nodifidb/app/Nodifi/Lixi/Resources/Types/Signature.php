<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\Signature\Capacity;
use App\Nodifi\Lixi\Resources\Types\Signature\Contact;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Signature extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Signatory;

    public ?DateTimeImmutable $date;

    public ?YesNo $electronicSignature;

    public ?Capacity $capacity;

    public ?Contact $contact;

    public ?int $rank;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'electronicSignature' => YesNo::tryFrom(data_get($parameters, 'electronicSignature')),
        ]));
    }
}
