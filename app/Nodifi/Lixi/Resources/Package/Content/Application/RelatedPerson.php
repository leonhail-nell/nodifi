<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson\Employment;
use App\Nodifi\Lixi\Resources\Types\ForeignTaxAssociation;
use App\Nodifi\Lixi\Resources\Types\PersonName;
use App\Nodifi\Lixi\Resources\Types\TaxDeclarationDetails;
use Carbon\CarbonInterface;

class RelatedPerson extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?Contact $contact;

    public ?string $CRMReferenceNumber;

    public ?CarbonInterface $dateOfBirth;

    public ?Employment $employment;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    public ?string $LOSReferenceNumber;

    public ?PersonName $personName;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
        ]));
    }

    public function name(): ?string
    {
        return $this->personName->name();
    }
}
