<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Actions\Applications\CommitToTerm;
use App\Enablement\DirectIntegrations\Enums\ComplianceTerm;
use App\Enablement\DirectIntegrations\Http\Requests\UpdateComplianceStatusRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;

class UpdateComplianceStatusController
{
    public function __invoke(
        Application $application,
        UpdateComplianceStatusRequest $request,
        CommitToTerm $commitToTerm,
    ) {
        ComplianceTerm::from($request->input('term'))
            ->termsToUpdate($request->boolean('accepted'))
            ->each(fn (ComplianceTerm $term) => $commitToTerm(
                application: $application,
                committer: $request->authenticatedUser(),
                committed: Person::query()
                    ->whereId($request->input('personId'))
                    ->firstOrFail(),
                termSlug: $term->toTermSlug(),
                isTermAccepted: $request->boolean('accepted'),
            ));

        return response()->noContent();
    }
}
