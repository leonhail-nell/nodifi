<?php

namespace App\Http\Requests\Api\TransferApplication;

use App\Http\Requests\Concerns\AuthorizesUsers;
use App\Models\Application\Group;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;

abstract class ApplicabilityRequest extends FormRequest
{
    use AuthorizesUsers;

    /** @var \Illuminate\Support\Collection<array-key, \App\Models\Application\Group>|null */
    private $groups = null;

    public function applicableUsers(): Collection
    {
        return User::with('groups', 'roles', 'roles.permissions')
            ->active()
            ->get()
            ->filter(fn ($user) => $this->applicableGroups($user)->isNotEmpty()
                && $this->permission('read', 'users')->check($user->groups, $user)
            );
    }

    public function applicableGroups(User $transferringToUser): Collection
    {
        return $this
            ->groups()
            ->filter(fn ($group) => in_array($group->id, $transferringToUser->groups->pluck('id')->toArray())
                || $this->permission('read', 'applications')->check($group, null, $transferringToUser)
            )
            ->filter(fn ($group) => in_array($group->id, $this->user()->groups->pluck('id')->toArray())
                || $this->permission('read', 'applications')->check($group, null)
            );
    }

    private function groups(): Collection
    {
        return $this->groups ?: tap(
            Group::all(),
            fn ($groups) => $this->groups = $groups
        );
    }
}
