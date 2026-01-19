<?php

declare(strict_types=1);

namespace App\ExternalApi\Individuals\Fetchers;

use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Individuals\Contracts\IndividualFetcher;
use App\ExternalApi\Individuals\Exceptions\IndividualException;
use App\Models\Crm\Individual;
use App\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class NewCRMIndividualFetcher implements IndividualFetcher
{
    public function fetch(User $user, string $individualId): IndividualResource
    {
        try {
            $individual = Individual::findOrFail($individualId);
        } catch (ModelNotFoundException $e) {
            throw IndividualException::notFound($individualId, $e);
        }

        throw_unless(
            condition: $user->can('view', $individual),
            exception: IndividualException::unauthorised($individualId),
        );

        return IndividualResource::make($individual->load('owningBrokerGroup'));
    }
}
