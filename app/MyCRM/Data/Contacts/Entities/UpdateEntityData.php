<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\Entities;

use App\Models\Crm\Organisation;
use App\MyCRM\Data;
use App\Salesforce\Data\AccountData;

final class UpdateEntityData extends Data
{
    public function __construct(
        public ?string $businessNumber,
        public ?string $companyNumber,
        public ?string $name,
        public ?string $companyName,
        public ?string $industryCode,
        public ?string $email,
        public ?string $phoneNumber,
        public ?string $notes,
    ) {}

    public static function fromOrganisation(Organisation $organisation): static
    {
        return new self(
            businessNumber: $organisation->abn,
            companyNumber: $organisation->acn,
            name: $organisation->legal_name,
            companyName: $organisation->business_name,
            industryCode: null,
            email: null, // Organisation model doesn't have email field
            phoneNumber: $organisation->phone?->value(),
            notes: null,
        );
    }

    public static function fromNodifiCrm(AccountData $data): static
    {
        return new self(
            businessNumber: null,
            companyNumber: null,
            name: $data->name,
            companyName: $data->companyName,
            industryCode: null,
            email: $data->email,
            phoneNumber: $data->phone,
            notes: null,
        );
    }
}
