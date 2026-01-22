<?php

declare(strict_types=1);

namespace App\ExternalApi\Crm\Contracts;

use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Http\Resources\OrganisationResource;
use App\User;

interface CrmFetcher
{
    public function fetchIndividual(User $user, string $individualId): IndividualResource;

    public function fetchOrganisation(User $user, string $organisationId): OrganisationResource;
}
