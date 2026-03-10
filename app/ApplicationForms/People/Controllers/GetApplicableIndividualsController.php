<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Requests\GetApplicableIndividualsRequest;
use App\Data\ApplicableEntityData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Auth\Access\AuthorizationException;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetApplicableIndividualsController
{
    public function __invoke(
        GetApplicableIndividualsRequest $request,
        Application $application,
        Person $person,
    ) {
        throw_unless(
            condition: $request->authenticatedUser()->isNodifiUser() && ($request->authenticatedUser()->defaultGroup?->can_access_new_crm ?: false),
            exception: new AuthorizationException('You do not have access to the NewCRM.'),
        );

        return ApplicableEntityData::collect($application
            ->groupOrFail()
            ->individuals()
            ->notArchived()
            ->when(
                $request->input('firstName'),
                fn ($query) => $query->whereRaw('LOWER(first_name) LIKE ?', ['%'.strtolower($request->input('firstName')).'%'])
            )
            ->when(
                $request->input('lastName'),
                fn ($query) => $query->whereRaw('LOWER(last_name) LIKE ?', ['%'.strtolower($request->input('lastName')).'%'])
            )
            ->when(
                $request->input('phone'),
                fn ($query) => $query->whereRaw('LOWER(phone) LIKE ?', ['%'.strtolower($request->input('phone')).'%'])
            )
            ->when(
                $request->input('email'),
                fn ($query) => $query->whereRaw('LOWER(email) LIKE ?', ['%'.strtolower($request->input('email')).'%'])
            )
            ->orderBy('first_name')
            ->orderBy('middle_name')
            ->orderBy('last_name')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
