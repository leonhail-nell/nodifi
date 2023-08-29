<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class RelatedPartyInformationType extends DataTransferObject
{
    public ?string $relatedPartyType;

    public ?PersonNameType $personName;

    public ?CompanyNameType $companyName;

    public ?CompanyNameType $entityName;

    public ?string $trustName;
}
