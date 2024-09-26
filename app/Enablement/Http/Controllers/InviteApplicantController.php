<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\InviteApplicant;
use App\Enablement\Http\Requests\InviteApplicantRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class InviteApplicantController
{
    #[Attributes\Operation(
        name: 'Add an Applicant to an Application',
        description: 'Dispatches an invite to an applicant to provide their information on a application.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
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
