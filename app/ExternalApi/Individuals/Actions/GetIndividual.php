<?php

declare(strict_types=1);

namespace App\ExternalApi\Individuals\Actions;

use App\ExternalApi\Crm\Contracts\CrmFetcher;
use App\ExternalApi\Crm\CrmFetcherManager;
use App\ExternalApi\Http\Resources\IndividualResource;
use App\User;

final readonly class GetIndividual
{
    public function __construct(private CrmFetcherManager $manager) {}

    public function __invoke(User $user, string $individualId): IndividualResource
    {
        /** @var CrmFetcher $fetcher */
        $fetcher = $this->manager->driver($user->defaultGroupOrFail()->crm?->value);

        return $fetcher->fetchIndividual($user, $individualId);
    }
}
