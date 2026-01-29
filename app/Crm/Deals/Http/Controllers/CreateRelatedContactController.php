<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\RelatedContactData;
use App\Crm\Deals\Http\Requests\CreateRelatedContactRequest;
use App\Models\Application\Application;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

final readonly class CreateRelatedContactController
{
    public function __invoke(
        CreateRelatedContactRequest $request,
        Application $application,
    ) {
        $contact = match (true) {
            $request->forIndividual() => Individual::where('id', $request->input('individualId'))->firstOrFail(),
            $request->forOrganisation() => Organisation::where('id', $request->input('organisationId'))->firstOrFail(),
            default => throw new RuntimeException('No contact selected.'),
        };

        Gate::authorize('create', [RelatedContact::class, $application, $contact]);

        $relatedContact = RelatedContact::create([
            'application_id' => $application->id,
            $request->forIndividual() ? 'individual_id' : 'organisation_id' => $contact->id,
            'roles' => collect($request->array('dealRoles')),
        ]);

        return RelatedContactData::fromRelatedContact($relatedContact);
    }
}
