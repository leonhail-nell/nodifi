<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\InviteApplicant;
use App\Enablement\Http\Requests\InviteApplicantRequest;
use App\Models\Application\Application;

class InviteApplicantController
{
    public function __invoke(
        InviteApplicantRequest $inviteApplicantRequest,
        Application $application,
        InviteApplicant $inviteApplicant,
    ) {
        $inviteApplicant(
            $application,
            $inviteApplicantRequest->input('email'),
        );

        return response()->noContent();
    }
}
