<?php

declare(strict_types=1);

namespace App\ExternalApi\Individuals\Actions;

use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Individuals\IndividualFetcherManager;
use App\User;

final readonly class GetIndividual
{
    public function __construct(private IndividualFetcherManager $manager) {}

    public function __invoke(User $user, string $individualId): IndividualResource
    {
        /** @var \App\ExternalApi\Individuals\Contracts\IndividualFetcher $fetcher */
        $fetcher = $this->manager->driver($user->defaultGroupOrFail()->crm?->value);

        return $fetcher->fetch($user, $individualId);
    }
}
