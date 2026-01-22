<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;

abstract class PartGroup
{
    /**
     * @return \App\Nodifi\Enum\Kinds\Part[]
     */
    public static function entityStructure(): array
    {
        return [
            Kinds\Part::applicant(),
            Kinds\Part::beneficialOwner(),
            Kinds\Part::director(),
            Kinds\Part::guarantor(),
            Kinds\Part::nonBorrowingSpouse(),
            Kinds\Part::partner(),
            Kinds\Part::trustee(),
        ];
    }

    /**
     * @return \App\Nodifi\Enum\Kinds\Part[]
     */
    public static function connectedOrganisations(): array
    {
        return [
            Kinds\Part::beneficialOwner(),
            Kinds\Part::partner(),
            Kinds\Part::trustee(),
            Kinds\Part::director(),
        ];
    }

    /**
     * @return \App\Nodifi\Enum\Kinds\Part[]
     */
    public static function relatedEntities(): array
    {
        return [
            Kinds\Part::solicitor(),
            Kinds\Part::accountant(),
            Kinds\Part::guarantor(),
        ];
    }

    /**
     * @return \App\Nodifi\Enum\Kinds\Part[]
     */
    public static function primaryContacts(): array
    {
        return [
            Kinds\Part::keyContact(),
        ];
    }

    /**
     * @return \App\Nodifi\Enum\Kinds\Part[]
     */
    public static function professionalContacts(): array
    {
        return [
            Kinds\Part::solicitor(),
            Kinds\Part::accountant(),
        ];
    }

    /**
     * @return \App\Nodifi\Enum\Kinds\Part[]
     */
    public static function validKindsFor(
        Individual|Organisation|Person|Business $parent,
        Individual|Organisation|Person|Business $child,
    ): array {
        $parentKind = match (true) {
            $parent instanceof Individual => Kinds\Person::individual()->value,
            default => $parent->kind_id,
        };

        $childKind = match (true) {
            $child instanceof Individual => Kinds\Person::individual()->value,
            default => $child->kind_id,
        };

        $common = [
            Kinds\Part::solicitor(),
            Kinds\Part::accountant(),
            Kinds\Part::guarantor(),
        ];

        $parentToChildMap = match ($parentKind) {
            Kinds\Business::company()->value => match ($childKind) {
                Kinds\Person::individual()->value => [
                    Kinds\Part::director(),
                    Kinds\Part::beneficialOwner(),
                ],
                default => [
                    Kinds\Part::beneficialOwner(),
                ],
            },
            Kinds\Business::trust()->value => match ($childKind) {
                default => [
                    Kinds\Part::trustee(),
                    Kinds\Part::beneficialOwner(),
                ],
            },
            Kinds\Business::partnership()->value => [
                Kinds\Part::partner(),
            ],
            default => [],
        };

        return [
            ...$common,
            ...$parentToChildMap,
        ];
    }
}
