<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\BusinessChannelType;
use App\Nodifi\Lixi\Enum\LicenceType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\PanelSolicitor;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessChannel extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?BusinessChannelType $type;

    public ?Contact $contact;

    public ?LicenceType $licenceType;

    public ?PanelSolicitor $panelSolicitor;

    public ?string $ABN;

    public ?string $ACN;

    public ?string $CRMReferenceNumber;

    public ?string $companyName;

    public ?string $lenderID;

    public ?string $licenceNumber;

    public ?string $otherIdentifier;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager[]|null */
    public ?array $relationshipManager;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'licenceType' => LicenceType::tryFrom(data_get($parameters, 'licenceType')),
            'type' => BusinessChannelType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
