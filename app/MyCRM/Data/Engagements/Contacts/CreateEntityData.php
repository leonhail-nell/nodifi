<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements\Contacts;

use App\Models\Application\Business;
use App\MyCRM\Data;
use App\MyCRM\Enums\PartyType;
use App\Nodifi\Enum\Kinds;
use Symfony\Component\Serializer\Attribute\SerializedName;

final class CreateEntityData extends Data
{
    public function __construct(
        public string $name,
        #[SerializedName('partyType')] public PartyType $type = PartyType::Unknown,
    ) {}

    public static function fromBusiness(Business $business): static
    {
        return new self(
            name: $business->name ?: '',
            type: Kinds\Business::tryFrom($business->kind_id)?->toMyCRM() ?: PartyType::Unknown,
        );
    }
}
