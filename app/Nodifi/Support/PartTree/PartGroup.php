<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Part;

abstract class PartGroup
{
    /**
     * @return Part[]
     */
    public static function entityStructure(): array
    {
        return [
            Part::applicant(),
            Part::beneficialOwner(),
            Part::director(),
            Part::guarantor(),
            Part::nonBorrowingSpouse(),
            Part::partner(),
            Part::trustee(),
        ];
    }

    /**
     * @return Part[]
     */
    public static function connectedOrganisations(): array
    {
        return [
            Part::beneficialOwner(),
            Part::partner(),
            Part::trustee(),
            Part::director(),
        ];
    }

    /**
     * @return Part[]
     */
    public static function relatedEntities(): array
    {
        return [
            Part::solicitor(),
            Part::accountant(),
            Part::guarantor(),
        ];
    }

    /**
     * @return Part[]
     */
    public static function primaryContacts(): array
    {
        return [
            Part::keyContact(),
        ];
    }

    /**
     * @return Part[]
     */
    public static function professionalContacts(): array
    {
        return [
            Part::solicitor(),
            Part::accountant(),
        ];
    }

    /**
     * @return Part[]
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
            Part::solicitor(),
            Part::accountant(),
            Part::guarantor(),
        ];

        $parentToChildMap = match ($parentKind) {
            Kinds\Business::company()->value => match ($childKind) {
                Kinds\Person::individual()->value => [
                    Part::director(),
                    Part::beneficialOwner(),
                ],
                default => [
                    Part::beneficialOwner(),
                ],
            },
            Kinds\Business::trust()->value => match ($childKind) {
                default => [
                    Part::trustee(),
                    Part::beneficialOwner(),
                ],
            },
            Kinds\Business::partnership()->value => [
                Part::partner(),
            ],
            default => [],
        };

        return [
            ...$common,
            ...$parentToChildMap,
        ];
    }
}
