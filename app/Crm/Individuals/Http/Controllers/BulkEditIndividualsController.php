<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Actions\AttachMarketingTags;
use App\Crm\Individuals\Actions\DetachMarketingTags;
use App\Crm\Individuals\Http\Requests\BulkEditIndividualsRequest;
use App\Data\Applications\BulkResultData;
use App\Models\Crm\Individual;
use Illuminate\Support\Facades\Gate;

final readonly class BulkEditIndividualsController
{
    public function __invoke(
        BulkEditIndividualsRequest $request,
        AttachMarketingTags $attachMarketingTags,
        DetachMarketingTags $detachMarketingTags,
    ): BulkResultData {
        // Make sure we can update all the individuals before doing so
        $request
            ->individuals()
            ->each(fn (Individual $individual) => Gate::forUser($request->authenticatedUser())->authorize('update', $individual));

        // Attach marketing tags to each individual
        $request
            ->individuals()
            ->each(fn (Individual $individual) => $attachMarketingTags->__invoke(
                individual: $individual,
                group: $individual->owningBrokerGroup,
                tagNames: $request->marketingTagsToAdd()->all(),
            ));

        // Remove marketing tags from each individual
        $request
            ->individuals()
            ->each(fn (Individual $individual) => $detachMarketingTags->__invoke(
                individual: $individual,
                tags: $request->marketingTagsToRemove(),
            ));

        return BulkResultData::fromAffected($request->individuals()->count());
    }
}
