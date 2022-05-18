<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson\Employment;
use App\Nodifi\Lixi\Resources\Types\ForeignTaxAssociation;
use App\Nodifi\Lixi\Resources\Types\PersonName;
use App\Nodifi\Lixi\Resources\Types\TaxDeclarationDetails;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedPerson extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public ?Contact $contact;

    public ?DateTimeImmutable $dateOfBirth;

    public ?Employment $employment;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    public ?PersonName $personName;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
        ]));
    }
}
