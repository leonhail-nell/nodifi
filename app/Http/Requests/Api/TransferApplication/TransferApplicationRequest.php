<?php

namespace App\Http\Requests\Api\TransferApplication;

use App\Http\Requests\Concerns\AuthorizesAfterValidation;
use App\Http\Requests\Concerns\AuthorizesUsers;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransferApplicationRequest extends FormRequest
{
    use AuthorizesAfterValidation;
    use AuthorizesUsers;

    public Application $application;

    public User $newOwner;

    public Group $newGroup;

    public function authorizeValidated()
    {
        $this->application = Application::firstWhere('guid', $this->input('application-guid'));
        $this->newOwner = User::firstWhere('id', $this->input('owner-id'));
        $this->newGroup = Group::firstWhere('id', $this->input('group-id'));

        return
            $this->permission('read', 'users')->check($this->newOwner->groups, $this->newOwner) &&
            $this->permission('read', 'users')->check($this->application->owner->groups, $this->application->owner) &&
            $this->permission('read', 'applications')->check($this->newGroup) &&
            $this->permission('read', 'applications')->check($this->application->group) &&
            $this->permission('read', 'applications')->check($this->newGroup, $this->newOwner, $this->newOwner);
    }

    public function rules(): array
    {
        return [
            'application-guid' => [
                'required',
                'string',
                'uuid',
                Rule::exists(Application::class, 'guid'),
            ],
            'owner-id' => [
                'required',
                'integer',
                Rule::exists(User::class, 'id'),
            ],
            'group-id' => [
                'required',
                'integer',
                Rule::exists(Group::class, 'id'),
            ],
        ];
    }
}
