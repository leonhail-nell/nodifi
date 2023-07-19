<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Trust;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\TrustType;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Trust extends DataTransferObject
{
    public string $activityPurpose;

    public string $fullName;

    public ?string $organisationABN;

    public TrustType $organisationType;

    public ?string $trusteeBusinessName;

    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Trust\Beneficiaries[] */
    public ?array $beneficiaries;

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_of_strings(parent::toArray()), 'snake');
    }
}
