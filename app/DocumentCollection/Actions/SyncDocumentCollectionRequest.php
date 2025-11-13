<?php

declare(strict_types=1);

namespace App\DocumentCollection\Actions;

use App\DocumentCollection\Data\Requests\RequestedDocumentData;
use App\DocumentCollection\Data\Requests\SubjectData;
use App\DocumentCollection\Notifications\DocumentRequest;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final readonly class SyncDocumentCollectionRequest
{
    /**
     * @param  \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>  $individuals
     * @param  \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>  $entities
     */
    public function __invoke(
        DocumentCollectionRequest $documentCollectionRequest,
        Collection $individuals,
        Collection $entities,
        bool $sentToPhone,
        bool $notifyRecipient = false,
    ): DocumentCollectionRequest {
        DB::transaction(function () use ($documentCollectionRequest, $individuals, $entities, $sentToPhone) {
            $documentCollectionRequest->subjects()->delete();

            $documentCollectionRequest->update([
                'via_phone' => $sentToPhone,
            ]);

            $individuals->each(function (SubjectData $individual) use ($documentCollectionRequest) {
                $subject = $this->createIndividualSubject($documentCollectionRequest, $individual->id);
                $this->attachRequestedDocuments($subject, collect($individual->requestedDocuments));
            });

            $entities->each(function (SubjectData $entity) use ($documentCollectionRequest) {
                $subject = $this->createBusinessSubject($documentCollectionRequest, $entity->id);
                $this->attachRequestedDocuments($subject, collect($entity->requestedDocuments));
            });
        });

        if ($notifyRecipient) {
            $documentCollectionRequest->notify(new DocumentRequest($documentCollectionRequest));
        }

        return $documentCollectionRequest;
    }

    private function createIndividualSubject(DocumentCollectionRequest $documentCollectionRequest, string $personId): DocumentCollectionSubject
    {
        $person = Person::findOrFail($personId);

        return tap(
            $documentCollectionRequest->subjects()->create(),
            fn (DocumentCollectionSubject $subject) => $subject->person()->associate($person)->save()
        );
    }

    private function createBusinessSubject(DocumentCollectionRequest $documentCollectionRequest, string $businessId): DocumentCollectionSubject
    {
        $business = Business::findOrFail($businessId);

        return tap(
            $documentCollectionRequest->subjects()->create(),
            fn (DocumentCollectionSubject $subject) => $subject->business()->associate($business)->save()
        );
    }

    private function attachRequestedDocuments(DocumentCollectionSubject $documentCollectionSubject, Collection $requestedDocuments): void
    {
        $documentCollectionSubject
            ->documents()
            ->createMany(
                $requestedDocuments
                    ->map(fn (RequestedDocumentData $requestedDocument) => [
                        'type' => $requestedDocument->type,
                        'name' => filled($requestedDocument->name) ? $requestedDocument->name : null,
                        'description' => filled($requestedDocument->description) ? $requestedDocument->description : null,
                    ])
            );
    }
}
