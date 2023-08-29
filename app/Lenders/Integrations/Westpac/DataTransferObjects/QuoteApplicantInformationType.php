<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class QuoteApplicantInformationType extends DataTransferObject
{
    public ?string $quoteApplicantType;

    public ?PersonNameType $personName;

    public ?CompanyNameType $companyName;

    public ?CompanyNameType $entityName;

    public ?string $trustName;
}
