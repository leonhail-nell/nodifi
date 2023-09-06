<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Enums\Applications\RoleType;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class RoleData extends Data
{
    public function __construct(
        public int $key,
        public RoleType $type,
        public ?KindData $kind,
        public ?KindData $parentKind,
        public string $title,
        public string $subtitle,
        public ?string $primaryDetail,
        public ?string $secondaryDetail,
        #[DataCollectionOf(RoleData::class)]
        public DataCollection $children
    ) {
    }

    public static function fromPart(Part $part): RoleData
    {
        return match (true) {
            $part->child instanceof Business => static::fromBusinessPart($part),
            $part->child instanceof Person => static::fromPersonPart($part)
        };
    }

    public static function fromPersonPart(Part $part): self
    {
        /** @var \Spatie\LaravelData\DataCollection<\App\Data\Applications\RoleData> */
        $children = RoleData::collection($part->child->childParts);

        return new static(
            $part->child->id,
            RoleType::Person,
            KindData::tryFrom($part->child->kind),
            KindData::tryFrom($part->child->parentParts()?->first()?->kind),
            $part->child->fullname(),
            $part->child->mobile_phone,
            $part->child->mobile_phone,
            $part->child->email,
            $children,
        );
    }

    public static function fromBusinessPart(Part $part): self
    {
        /** @var \Spatie\LaravelData\DataCollection<\App\Data\Applications\RoleData> */
        $children = RoleData::collection($part->child->childParts);

        return new static(
            $part->child->id,
            RoleType::Business,
            KindData::tryFrom($part->child->kind),
            KindData::tryFrom($part->child->parentParts()?->first()?->kind),
            $part->child->business_legal_name,
            $part->child->abn_number,
            $part->child->abn_number ? sprintf('ABN: %s', $part->child->abn_number) : null,
            $part->child->acn_number ? sprintf('ACN: %s', $part->child->acn_number) : null,
            $children,
        );
    }
}
