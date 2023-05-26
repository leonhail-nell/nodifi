<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Models\Application\Person as PersonModel;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use App\SupportingDocuments\Requirements\OtherDocuments;
use App\SupportingDocuments\Requirements\ProofOfIdentity;
use App\SupportingDocuments\Requirements\ProofOfIncome;
use App\SupportingDocuments\Requirements\ProofOfProperty;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class SupportingDocuments implements Responsable
{
    protected ?string $applicationName;

    protected Collection $documents;

    protected ?Person $primaryPerson;

    public function __construct(
        protected Application $application,
    ) {
        $this->loadApplication();

        $this->documents = collect(Storage::allFiles("files/{$this->application->guid}"));

        $this->applicationName = $this->application->applicationName();
        $this->primaryPerson = $this->application->getPrimaryPerson();
    }

    public function toResponse($request): JsonResponse
    {
        return response()->json([
            'data' => $this
                ->peopleRequirements()
                ->merge($this->assetRequirements())
                ->merge($this->applicationRequirements()),
        ]);
    }

    protected function peopleRequirements(): Collection
    {
        return $this->application->people
            ->mapWithKeys(fn (PersonModel $person) => [
                "person_{$person->id}" => [
                    'name' => $person->name(),
                    'requirements' => collect([
                        'bank_statements' => BankStatements::make($person, $this->documents),
                        'proof_of_identity' => ProofOfIdentity::make($person, $this->documents, $this->primaryPerson),
                        'proof_of_income' => ProofOfIncome::make($person, $this->documents, $this->primaryPerson),
                    ])
                        ->filter->requiresDocuments()
                        ->map->toArray()
                        ->collapse()
                        ->toArray(),
                ],
            ])
            ->toBase();
    }

    protected function assetRequirements(): Collection
    {
        return $this->application->assets
            ->mapWithKeys(fn (Asset $asset) => [
                "asset_{$asset->id}" => [
                    'name' => $asset->name(),
                    'requirements' => collect([
                        'proof_of_property' => ProofOfProperty::make($asset, $this->documents),
                    ])
                        ->filter(fn (Requirement $requirement) => $requirement->requirements()->isNotEmpty())
                        ->map(fn (Requirement $requirement) => $requirement->toArray())
                        ->collapse()
                        ->toArray(),
                ],
            ])
            ->toBase();
    }

    protected function applicationRequirements(): Collection
    {

        return collect([
            "application_{$this->application->id}" => [
                'name' => $this->application->applicationName(),
                'requirements' => collect([
                    'other_documents' => OtherDocuments::make($this->application, $this->documents),
                ])
                    ->filter->requiresDocuments()
                    ->map->toArray()
                    ->collapse()
                    ->toArray(),
            ],
        ]);
    }

    protected function loadApplication(): void
    {
        $this->application->load([
            'assets.address',
            'calculation',
            'loan',
            'people' => fn ($query) => $query->with('parentParts', 'incomes'),
        ]);

        $this->application->loan?->setRelation('application', $this->application);

        $this->application->people?->each(function (Person $person) {
            $person->setRelation('application', $this->application);

            $person->incomes->each(fn (Income $income) => $income->setRelation('application', $this->application));
        });

        $this->application->assets?->each(fn (Asset $asset) => $asset->setRelation('application', $this->application));
    }
}
