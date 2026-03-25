<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Models\Crm\Individual;
use App\User;
use Illuminate\Support\Facades\Gate;

final readonly class DisableIndividualIntroducerController
{
    public function __invoke(
        Individual $individual,
        User $introducerUser,
    ) {
        Gate::denyIf(
            condition: $introducerUser->defaultGroupOrFail()->usesAfx(),
            message: 'Cannot modify Asset Finance Exchange introducers.'
        );

        $introducerUser->update(['active' => false]);

        $introducerUser->userSetting()->firstOrFail()->update([
            'introducer' => false,
            'introducer_support' => false,
        ]);

        return response()->noContent();
    }
}
