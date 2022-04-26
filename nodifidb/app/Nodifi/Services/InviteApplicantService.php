<?php

namespace App\Nodifi\Services;

use App\Events\Application\Invited;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use App\Nodifi\Service;
use Illuminate\Support\Facades\Validator;

// applications. query service
class InviteApplicantService extends Service
{
    protected $name = 'invite';

    protected function runService()
    {
        $this->validate();

        $application = Resources::getClass('applications')::find($application);

        if (! $application->accessible('update')) {
            $this->responseStatus = 403;
            $this->responseData = [
                'message' => 'Forbidden Access. You cannot invite user to this application. You do not own nor have access to this application.',
            ];

            return;
        }

        $user = $this->getUser($email, $firstName, $lastName);

        if (is_null($application->users()->find($user))) {
            $application->users()->save($user);
        }

        event(new Invited($user, $application, $urlRedirect));

        $this->responseData = [
            'message' => 'Successfully invited user to application.',
            'data' => [
                'user' => $user->id,
                'email' => $user->email,
                'application' => $application->id,
            ],
        ];
    }

    private function validate()
    {
        $validator = Validator::make($this->data('data'), [
            'application' => ['required'],
            'email' => ['required', 'email'],
        ]);

        if ($validator->fails()) {
            abort(400, "Application Invite Failed. {$validator->errors()->first()}");
        }
    }

    private function getUser($email, $firstName, $lastName)
    {
        return Resources::getClass('users')::firstOrCreate([
            'email' => $email,
            'active' => 1,
        ], [
            'username' => TenantUserHelpers::createUsername($firstName, $lastName),
        ]);
    }
}
