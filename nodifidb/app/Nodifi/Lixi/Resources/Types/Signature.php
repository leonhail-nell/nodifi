<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\Signature\Capacity;
use App\Nodifi\Lixi\Resources\Types\Signature\Contact;
use Carbon\CarbonImmutable;

class Signature extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?Capacity $capacity;

    public ?Contact $contact;

    public ?CarbonImmutable $date;

    public ?YesNo $electronicSignature;

    public ?int $rank;

    public ?string $x_Signatory;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'electronicSignature' => YesNo::tryFrom(data_get($parameters, 'electronicSignature')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Signatory',
        ];
    }
}
