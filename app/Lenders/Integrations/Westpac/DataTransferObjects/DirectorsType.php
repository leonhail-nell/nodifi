<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Nodifi\ModelStore;

final class DirectorsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\DirectorType[]|null */
    public ?array $director;

    public static function fromBusiness(Business $business): static
    {
        return new self([
            'director' => $business->directors->map(fn (Part $part) => DirectorType::make([
                'references' => [
                    'reference' => [
                        ModelStore::remember($part->child),
                    ],
                ],
            ]))->values()->all(),
        ]);
    }
}
