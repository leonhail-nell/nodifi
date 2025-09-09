<?php

declare(strict_types=1);

namespace App\DocumentCollection\Actions;

use App\Actions\Concerns\MocksAction;
use App\Models\Application\Commitment;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Term;

class AcceptDocumentCollectionTerms
{
    use MocksAction;

    public function __invoke(
        DocumentCollectionRequest $documentCollectionRequest,
        bool $isTermsAccepted,
    ): void {
        if (! $isTermsAccepted) {
            return;
        }

        if ($documentCollectionRequest->people->isEmpty()) {
            return;
        }

        $term = Term::where('slug', Term::DOCUMENTS_COLLECTION_TERM_SLUG)
            ->first();

        throw_if(
            condition: is_null($term),
            exception: 'Terms of use have not been created for the Documents Collection feature in this environment.',
        );

        $documentCollectionRequest->load('commitments.terms');

        $commitment = $documentCollectionRequest
            ->commitments
            ->filter(function ($commitment) use ($term) {
                /** @var Commitment $commitment */
                return $commitment->hasTerm($term);
            })
            ->first();

        if (filled($commitment)) {
            return;
        }

        $newCommitment = Commitment::create([
            'committer_user_id' => $documentCollectionRequest->application->owner?->id,
            'application_id' => $documentCollectionRequest->application->id,
        ]);

        $documentCollectionRequest
            ->commitments()
            ->save($newCommitment);

        $newCommitment
            ->terms()
            ->attach($term);
    }
}
