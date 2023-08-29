<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\ModelStore;

final class TrusteesType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\TrusteeType[]|null */
    public ?array $trustee;

    public static function fromBusiness(Models\Business $business): self
    {
        return new self([
            'trustee' => $business->childParts
                ->where('kind_id', Kinds\Part::trustee())
                ->map(fn (Models\Part $part) => [
                    'references' => [
                        'reference' => [
                            ModelStore::remember($part->parent),
                        ],
                    ],
                ])
                ->all(),
        ]);
    }
}
