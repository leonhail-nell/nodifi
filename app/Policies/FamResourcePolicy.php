<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Application;
use App\User;

/**
 * For any related FAM resource that is attached to an application model via the
 * application relationship, they may extend this policy. This is because any
 * application that you have access to afford related model access as well.
 *
 * @template TFamResource of \App\Models\Application\Contracts\FamResource
 */
abstract class FamResourcePolicy
{
    public function __construct(protected ApplicationPolicy $applicationPolicy)
    {

    }

    public function before(User $user, string $ability): bool|null
    {
        return $this->applicationPolicy->before($user, $ability);
    }

    public function viewAny(User $user): bool
    {
        return $this->applicationPolicy->viewAny($user);
    }

    /**
     * @param  \App\Models\Application\Contracts\FamResource|TFamResource  $resource
     */
    public function view(User $user, $resource): bool
    {
        return $this->applicationPolicy->view($user, $resource->application);
    }

    public function create(User $user, Application $application): bool
    {
        return $this->applicationPolicy->update($user, $application);
    }

    /**
     * @param  \App\Models\Application\Contracts\FamResource|TFamResource  $resource
     */
    public function update(User $user, $resource): bool
    {
        return $this->applicationPolicy->update($user, $resource->application);
    }

    /**
     * @param  \App\Models\Application\Contracts\FamResource|TFamResource  $resource
     */
    public function delete(User $user, $resource): bool
    {
        return $this->applicationPolicy->delete($user, $resource->application);
    }

    /**
     * @param  \App\Models\Application\Contracts\FamResource|TFamResource  $resource
     */
    public function restore(User $user, $resource): bool
    {
        return $this->applicationPolicy->restore($user, $resource->application);
    }

    /**
     * @param  \App\Models\Application\Contracts\FamResource|TFamResource  $resource
     */
    public function forceDelete(User $user, $resource): bool
    {
        return $this->applicationPolicy->forceDelete($user, $resource->application);
    }
}
