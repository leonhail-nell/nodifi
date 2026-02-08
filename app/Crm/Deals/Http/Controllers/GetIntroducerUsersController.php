<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\IntroducerUserData;
use App\Crm\Deals\Http\Requests\GetIntroducerUsersRequest;
use App\Models\Crm\Organisation;

final readonly class GetIntroducerUsersController
{
    public function __invoke(GetIntroducerUsersRequest $request)
    {
        return Organisation::query()
            ->findOrFail($request->input('organisationId'))
            ->introducerGroup
            ?->users
            ->sortBy('name')
            ->map(fn ($user) => IntroducerUserData::fromUser($user, $request->authenticatedUser()->defaultGroupOrFail()))
            ->values() ?: [];
    }
}
