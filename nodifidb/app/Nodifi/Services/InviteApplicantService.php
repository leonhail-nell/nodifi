<?php

namespace App\Nodifi\Services;

use App\Events\Application\Invited;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use App\Models\Application\Application;
use App\Nodifi\Service;
use App\Rules\NodifiCloudDomain;
use App\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

// applications. query service
class InviteApplicantService extends Service
{
    protected $name = 'invite';

    protected function runService()
    {
        $this->validate();

        $application = Resources::getClass('applications')::where('guid',$this->data('data.application'))->first();
        
        if (empty($application)) {
            $this->responseStatus = 404;
            $this->responseData = [
                'message' => 'Not Found. Application does not exist.',
            ];

            return;
        }

        if (! $application->accessible('update')) {
            $this->responseStatus = 403;
            $this->responseData = [
                'message' => 'Forbidden Access. You cannot invite user to this application. You do not own nor have access to this application.',
            ];

            return;
        }

        $application->users()->save(
            $user = $this->getUser()
        );

        event(new Invited($user, $application, $this->data('data.redirect-url')));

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
            'application' => [
                'required',
            ],
            'email' => ['required', 'email'],
            'redirect-url' => [
                'sometimes',
                new NodifiCloudDomain,
            ],
        ]);

        if ($validator->fails()) {
            abort(400, "Application Invite Failed. {$validator->errors()->first()}");
        }
    }

    private function getUser(): User
    {
        return Resources::getClass('users')::firstOrCreate([
            'email' => $this->data('data.email'),
            'active' => 1,
        ], [
            'username' => TenantUserHelpers::createUsername(
                $this->data('data.first-name'),
                $this->data('data.last-name')
            ),
        ]);
    }
}
