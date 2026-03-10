<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Actions\Users\GetImpersonatableUsers;
use App\Data\Users\ImpersonatableGroupData;
use App\Data\Users\ImpersonatableUserData;
use App\Enums\Platform;
use App\User;
use App\Values\ImpersonationToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Spatie\LaravelData\DataCollection;

final class GetImpersonatableUsersController
{
    public function __invoke(
        Request $request,
        GetImpersonatableUsers $action,
    ): JsonResponse {
        $token = ImpersonationToken::resolve($request);

        /** @var User $impersonator */
        $impersonator = filled($token)
            ? User::query()->findOrFail($token->impersonatorId)
            : $request->authenticatedUser();

        if (! $impersonator->userSetting?->can_impersonate_users) {
            throw ValidationException::withMessages([
                'impersonation' => 'You are not authorised to impersonate users.',
            ]);
        }

        if (Platform::tryFrom($impersonator->platform ?: '') !== Platform::Nodifi) {
            throw ValidationException::withMessages([
                'impersonation' => 'Impersonation is only available on the Nodifi platform.',
            ]);
        }

        $users = $action->__invoke(
            nameFilter: $request->input('filter'),
            platform: Platform::Nodifi,
        );

        $groups = $users
            ->groupBy('default_group_id')
            ->map(fn (Collection $groupUsers, $groupId) => new ImpersonatableGroupData(
                groupId: $groupId ? (string) $groupId : null,
                groupName: $groupUsers->first()->defaultGroup->name ?? 'Ungrouped',
                users: ImpersonatableUserData::collect($groupUsers, DataCollection::class),
            ))
            ->sortBy('groupName')
            ->values();

        return response()->json($groups);
    }
}
