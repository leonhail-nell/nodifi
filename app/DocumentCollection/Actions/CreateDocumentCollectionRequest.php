<?php

declare(strict_types=1);

namespace App\DocumentCollection\Actions;

use App\DocumentCollection\Data\Requests\RecipientType;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class CreateDocumentCollectionRequest
{
    public function __construct(
        private SyncDocumentCollectionRequest $syncDocumentCollectionRequest,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>  $individuals
     * @param  \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>  $entities
     */
    public function __invoke(
        Application $application,
        string $recipient,
        RecipientType $recipientType,
        bool $viaPhone,
        Collection $individuals,
        Collection $entities,
        bool $notifyRecipient = true,
    ): DocumentCollectionRequest {
        $documentCollectionRequest = $application->documentCollectionRequests()->create([
            $this->recipientColumnForType($recipientType) => $recipient,
            'expires_at' => Date::now()->addDays(DocumentCollectionRequest::DEFAULT_EXPIRATION_DAYS),
            'via_phone' => $viaPhone,
        ]);

        return $this->syncDocumentCollectionRequest->__invoke(
            documentCollectionRequest: $documentCollectionRequest,
            individuals: $individuals,
            entities: $entities,
            sentToPhone: $viaPhone,
            notifyRecipient: $notifyRecipient,
        );
    }

    private function recipientColumnForType(RecipientType $recipientType): string
    {
        return match ($recipientType) {
            RecipientType::Person => 'recipient_id',
            RecipientType::Email => 'recipient_email',
            RecipientType::Phone => 'recipient_phone',
        };
    }
}
