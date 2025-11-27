<?php

declare(strict_types=1);

namespace App\ClientPortal\Actions;

use App\Models\Application\Application;
use App\Models\Application\Person;
use RuntimeException;

final readonly class RevokeAccessToApplication
{
    public function __invoke(Person $person, Application $application): void
    {
        throw_if(
            is_null(
                $user = $application->users()->firstWhere('person_id', $person->id)
            ),
            new RuntimeException('User for this person does not exist against the application')
        );

        if (($documentCollectionRequest = $person->active_document_collection_request)?->is_enabled_in_client_portal) {
            $documentCollectionRequest->revoke();
        }

        $person->bankStatementRequests
            ->reject->is_void
            ->each->revoke();

        $application->users()->detach($user->id);
    }
}
