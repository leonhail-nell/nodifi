<?php

namespace App\Http\Responses;

use App\Models\Application\Application;
use App\Models\Application\Person as PersonModel;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use App\SupportingDocuments\Requirements\ProofOfIdentity;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class SupportingDocuments implements Responsable
{
    public function __construct(
        protected Application $application,
    ) {
    }

    public function toResponse($request): JsonResponse
    {
        return response()->json([
            'data' => $this->application->people->mapWithKeys(fn (PersonModel $person) => [
                "person_{$person->id}" => [
                    'name' => $person->name(),
                    'requirements' => collect([
                        'bank_statements' => BankStatements::make($person),
                        'proof_of_identity' => ProofOfIdentity::make($person),
                        'proof_of_income' => new class($person) extends Requirement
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
}
