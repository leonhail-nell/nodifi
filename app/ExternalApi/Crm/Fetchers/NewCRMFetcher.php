<?php

declare(strict_types=1);

namespace App\ExternalApi\Crm\Fetchers;

use App\ExternalApi\Crm\Contracts\CrmFetcher;
use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Http\Resources\OrganisationResource;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Support\Facades\Gate;

class NewCRMFetcher implements CrmFetcher
{
    public function fetchIndividual(User $user, string $individualId): IndividualResource
    {
        $individual = Individual::findOrFail($individualId);

        Gate::forUser($user)->authorize('view', $individual);

        return IndividualResource::make($individual);
    }

    public function fetchOrganisation(User $user, string $organisationId): OrganisationResource
    {
        $organisation = Organisation::findOrFail($organisationId);

        Gate::forUser($user)->authorize('view', $organisation);

        return OrganisationResource::make($organisation);
    }
}
