<?php

namespace App\JsonApi\V1\Users;

use App\Events\User\Registered;
use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAdapter;
use App\Nodifi\Services\MeService;
use App\User;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'users';

    protected $meService;

    public function __construct(StandardStrategy $paging)
    {
        parent::__construct($paging);

        $this->meService = new MeService(Auth::user());
    }

    protected function filter($query, $filters): void
    {
        parent::filter($query, $filters);

        $this->meService->process('filterMyself', $query)->run();
    }

    protected function creating($user, ResourceObject $resource)
    {
        if (isset($resource['password'])) {
            $user->password = Hash::make($resource['password']);
        }

        // $relationships = $resource->getRelations()->toArray();

        // $this->checkRoles($relationships['roles'] ?? null);
    }

    protected function created($user, $resource)
    {
        event(new Registered($user));
    }

    protected function updating($user, ResourceObject $resource)
    {
        if (isset($resource['password'])) {
            $user->password = Hash::make($resource['password']);
        }

        // $relationships = $resource->getRelations()->toArray();

        // $this->checkRoles($relationships['roles'] ?? null);
    }

    protected function updated(User $user, $resource)
    {
        /*
         * note:
         *
         * * Added an event trigger here because the update event runs before package's HasMany::update() function
         * * which undoes any process the event did
         */
        event(new \App\Events\User\Saved($user));
    }

    // relationships
    protected function ownedApplications()
    {
        return $this->hasMany();
    }

    protected function applications()
    {
        return $this->hasMany();
    }

    protected function roles()
    {
        return $this->hasMany();
    }

    protected function groups()
    {
        return $this->hasMany();
    }

    protected function userSetting()
    {
        return $this->hasOne();
    }

    protected function quoteSettings()
    {
        return $this->hasMany();
    }

    protected function committedCommitments()
    {
        return $this->hasMany();
    }

    protected function committerCommitments()
    {
        return $this->hasMany();
    }

    /*
        protected function preference()
        {
            return $this->hasOne();
        }
    */

    protected function eventLogs()
    {
        return $this->hasMany();
    }

    private function checkRoles($assignees)
    {
        if (is_null($assignees)) {
            return;
        }

        /** @var \App\User */
        $authUser = Auth::user();

        // * CHECKS IF AN AUTH USER CAN ASSIGN A ROLE TO A USER

        $roles = Resources::getClass('roles');

        $assigners = $authUser?->roles()->where('active', 1)->pluck('id')->toArray() ?: [];
        $assigners[] = '6-1'; //  add base assignables

        foreach ($assignees as $data) {
            $assignee = $data['id'];

            $roleName = \App\Role::where('id', $data['id'])->first()->name;

            if ($roles::unassignable($assignee, $assigners)) {
                abort(403, "Forbidden action. You do not have authorisation to assign the '{$roleName}' role (id {$data['id']}).");
            }
        }
    }
}
