<?php

declare(strict_types=1);

namespace App\ExternalApi\Organisations\Actions;

use App\ExternalApi\Crm\CrmFetcherManager;
use App\ExternalApi\Http\Resources\OrganisationResource;
use App\User;

final readonly class GetOrganisation
{
    public function __construct(
        private CrmFetcherManager $fetcherManager,
    ) {}

    public function __invoke(User $user, string $organisationId): OrganisationResource
    {
        $fetcher = $this->fetcherManager->driver($user->defaultGroupOrFail()->crm?->value);

        return $fetcher->fetchOrganisation($user, $organisationId);
    }
}
