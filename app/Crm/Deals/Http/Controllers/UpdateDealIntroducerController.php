<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Actions\UpdateDealIntroducer;
use App\Crm\Deals\Http\Requests\UpdateDealIntroducerRequest;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Gate;

final readonly class UpdateDealIntroducerController
{
    public function __invoke(
        UpdateDealIntroducerRequest $request,
        Application $application,
        UpdateDealIntroducer $updateDealIntroducer,
    ) {
        Gate::denyIf(
            (bool) $application->status?->isClosedWon(),
            'Cannot change introducer on a Closed Won deal.',
        );

        Gate::denyIf(
            $application->referredBy?->defaultGroup?->usesAfx() ?? false,
            'Cannot change introducer on an Asset Finance Exchange deal.',
        );

        /** @var Source $source */
        $source = $request->enum('source', Source::class);

        $updateDealIntroducer(
            application: $application,
            source: $source,
            introducerGroup: Group::find($request->string('introducerGroupId')->value()),
            introducerUser: User::find($request->string('introducerUserId')->value()),
            introducerSupportUser: User::find($request->string('introducerSupportUserId')->value()),
        );

        return response()->noContent();
    }
}
