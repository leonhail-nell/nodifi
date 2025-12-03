<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\ApplicationForBusiness;

use App\Enablement\Http\Requests\PrintApplicationForBusinessRequest;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Support\Collection;

final readonly class ConfigData
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Documents\DataTransferObjects\ApplicationForBusiness\StructureConfigData>  $structures
     * @param  \Illuminate\Support\Collection<array-key, \App\Documents\DataTransferObjects\ApplicationForBusiness\BusinessConfigData>  $businesses
     * @param  \Illuminate\Support\Collection<array-key, \App\Documents\DataTransferObjects\ApplicationForBusiness\PersonConfigData>  $people
     */
    public function __construct(
        public bool $applicationSummary,
        public bool $securities,
        public bool $references,
        public Collection $structures,
        public Collection $businesses,
        public Collection $people,
    ) {}

    public static function fromRequest(PrintApplicationForBusinessRequest $request): static
    {
        return new self(
            applicationSummary: $request->boolean('applicationSummary', true),
            securities: $request->boolean('securities', true),
            references: $request->boolean('references', true),
            structures: $request->collect('structures')->map(fn ($structure) => new StructureConfigData(
                id: $structure['id'],
            )),
            businesses: $request->collect('businesses')->map(fn ($business) => new BusinessConfigData(
                id: $business['id'],
                income: $business['income'] ?? true,
                assetsAndLiabilities: $business['assetsAndLiabilities'] ?? true,
            )),
            people: $request->collect('people')->map(fn ($person) => new PersonConfigData(
                id: $person['id'],
                creditDetails: $person['creditDetails'] ?? true,
                addressHistory: $person['addressHistory'] ?? true,
                income: $person['income'] ?? true,
                assetsAndLiabilities: $person['assetsAndLiabilities'] ?? true,
                expenses: $person['expenses'] ?? true,
            )),
        );
    }

    public static function defaults(Application $application): static
    {
        $tree = PartTree::make($application);

        $structures = collect()
            ->pushWhen(filled($primary = $application->loan?->primaryStructure()), $primary)
            ->push(...($application->loan?->specialPurposeVehicles() ?: []));

        return new self(
            applicationSummary: true,
            securities: true,
            references: true,
            structures: $structures->map(fn ($structure) => new StructureConfigData(
                id: $structure->id,
            )),
            businesses: $tree->businesses()->map(fn ($business) => new BusinessConfigData(
                id: $business->id,
            )),
            people: $tree->people()->map(fn ($person) => new PersonConfigData(
                id: $person->id,
            )),
        );
    }
}
