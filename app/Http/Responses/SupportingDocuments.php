<?php

namespace App\Http\Responses;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Models\Application\Person as PersonModel;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use App\SupportingDocuments\Requirements\ProofOfIdentity;
use App\SupportingDocuments\Requirements\ProofOfIncome;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class SupportingDocuments implements Responsable
{
    protected Collection $documents;

    protected ?Person $primaryPerson;

    public function __construct(
        protected Application $application,
    ) {
        $this->loadApplication();

        $this->documents = collect(Storage::allFiles("application/{$this->application->guid}"));

        $this->primaryPerson = $this->application->getPrimaryPerson();
    }

    public function toResponse($request): JsonResponse
    {
        return response()->json([
            'data' => $this->application->people->mapWithKeys(fn (PersonModel $person) => [
                "person_{$person->id}" => [
                    'name' => $person->name(),
                    'requirements' => collect([
                        'bank_statements' => BankStatements::make($person, $this->documents, $this->primaryPerson),
                        'proof_of_identity' => ProofOfIdentity::make($person, $this->documents, $this->primaryPerson),
                        'proof_of_income' => ProofOfIncome::make($person, $this->documents, $this->primaryPerson),
                        'proof_of_property' => new class($person, $this->documents, $this->primaryPerson) extends Requirement
                        {
                            public function name(): string
                            {
                                return 'Testing';
                            }

                            public function category(): string
                            {
                                return 'testing';
                            }

                            public function requirements(): Collection
                            {
                                return collect([
                                    'is not' => 'empty',
                                ]);
                            }
                        },
                    ])
                        ->filter(fn (Requirement $requirement) => $requirement->requirements()->isNotEmpty())
                        ->map->toArray()
                        ->toArray(),
                ],
            ])->toArray(),
        ]);
    }

    protected function loadApplication(): void
    {
        $this->application->load([
            'assets',
            'calculation',
            'loan',
            'people' => fn ($query) => $query->with('parentParts', 'incomes'),
        ]);

        $this->application->loan->setRelation('application', $this->application);

        $this->application->people->each(function (Person $person) {
            $person->setRelation('application', $this->application);

            $person->incomes->each(fn (Income $income) => $income->setRelation('application', $this->application));
        });

        $this->application->assets->each(fn (Asset $asset) => $asset->setRelation('application', $this->application));
    }
}
