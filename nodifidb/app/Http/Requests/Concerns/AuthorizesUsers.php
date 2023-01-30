<?php

namespace App\Http\Requests\Concerns;

use App\Role;
use App\User;
use Illuminate\Support\Collection;
use RuntimeException;

trait AuthorizesUsers
{
    private $authorizationAction = 'read';

    private $authorizationResource = '';

    private $authorizationBaseRole;

    protected function permission(string $action, string $resource): self
    {
        throw_unless(
            in_array($action, ['create', 'read', 'update', 'delete']),
            new RuntimeException(sprintf('Invalid permissions action %s', $action))
        );

        $this->authorizationAction = $action;

        $this->authorizationResource = $resource;

        return $this;
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Group>|\App\Models\Application\Group|null  $groups
     *     The groups the entities being checked belong to.
     * @param  \Illuminate\Support\Collection<array-key, \App\User>|\App\User|null  $users
     *     The users the entities being checked belong to.
     */
    protected function check($groups, $users = null, ?User $authorizingUser = null): bool
    {
        if (is_null($groups)) {
            $groups = collect();
        }

        if (is_null($users)) {
            $users = collect();
        }

        return $this->checkPermissions(
            $this->authorizingUser($authorizingUser),
            $this->authorizationAction,
            $this->authorizationResource,
            $groups instanceof Collection ? $groups : collect([$groups]),
            $users instanceof Collection ? $users : collect([$users])
        );
    }

    protected function level(string $level, ?User $authorizingUser = null): bool
    {
        throw_unless(
            in_array($level, ['all', 'group', 'own']),
            new RuntimeException(sprintf('Invalid permissions level %s', $level))
        );

        return $level === $this->getPermissionLevel(
            $this->authorizingUser($authorizingUser),
            $this->authorizationAction,
            $this->authorizationResource
        );
    }

    private function getPermissionLevel(User $user, string $action, string $resource): ?string
    {
        return collect(['all', 'group', 'own'])->first(
            fn ($level) => $this->checkBasePermission($action, $resource, $level)
                || $user->checkPermission($action, $resource, $level)
        );
    }

    private function checkPermissions(
        User $user,
        string $action,
        string $resource,
        Collection $entityGroups,
        Collection $entityUsers
    ): bool {
        $level = $this->getPermissionLevel($user, $action, $resource);

        if ($level === 'all') {
            return true;
        }

        if ($level === 'group' &&
            $user->groups->filter(fn ($group) => in_array($group->id, $entityGroups->pluck('id')->toArray()))->isNotEmpty()) {
            return true;
        }

        if ($level === 'own' &&
            $user->groups->filter(fn ($group) => in_array($group->id, $entityGroups->pluck('id')->toArray()))->isNotEmpty() &&
            in_array($user->id, $entityUsers->pluck('id')->toArray())) {
            return true;
        }

        return false;
    }

    private function authorizingUser(?User $user): User
    {
        return $user ?: $this->user();
    }

    private function checkBasePermission(string $action, string $resource, string $level): bool
    {
        $baseRole = $this->authorizationBaseRole ?? tap(
            Role::with('permissions')->where('active', 1)->where('name', 'base')->first(),
            fn ($role) => $this->authorizationBaseRole = $role
        );

        return optional($baseRole)
            ->permissions
            ->filter(fn ($permission) => $permission->action === $action
                && $permission->resource === $resource
                && $permission->level === $level
            )
            ->isNotEmpty() ?: false;
    }
}
