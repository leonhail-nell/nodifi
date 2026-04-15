<?php

declare(strict_types=1);

namespace App\Crm\Enums;

use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\PartTree\PartGroup;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum RelationshipType: string
{
    case ConnectedOrganisation = 'ConnectedOrganisation';

    case RelatedEntity = 'RelatedEntity';

    case ProfessionalContact = 'ProfessionalContact';

    /**
     * @return Part[]
     */
    public function toValidKinds(Individual|Organisation $root, Individual|Organisation $related): array
    {
        $kindsForRelationship = match ($this) {
            self::ConnectedOrganisation => PartGroup::connectedOrganisations(),
            self::RelatedEntity => PartGroup::relatedEntities(),
            self::ProfessionalContact => PartGroup::professionalContacts(),
        };

        $kindsForPartGraph = match ($this) {
            RelationshipType::ConnectedOrganisation,
            RelationshipType::RelatedEntity => PartGroup::validKindsFor($related, $root),
            RelationshipType::ProfessionalContact => PartGroup::validKindsFor($root, $related),
        };

        return collect($kindsForPartGraph)
            ->intersect($kindsForRelationship)
            ->all();
    }
}
