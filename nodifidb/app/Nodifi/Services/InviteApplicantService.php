<?php

namespace App\Nodifi\Services;

use App\Events\Application\Invited;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use App\Jobs\SendInviteToEditEmail;
use App\Jobs\SendInviteToEditSMS;
use App\Models\Application\Application;
use App\Nodifi\Service;
use App\Rules\MobilePhone;
use App\Rules\NodifiCloudDomain;
use App\Traits\EmailData;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

// applications. query service
class InviteApplicantService extends Service
{
    use EmailData;

    protected $name = 'invite';

    protected function runService()
    {
        $this->validate();

        $this->application = Resources::getClass('applications')::where('guid', $this->data('data.application'))->first();

        if (! $this->application->accessible('update')) {
            $this->responseStatus = 403;
            $this->responseData = [
                'message' => 'Forbidden Access. You cannot invite user to this application. You do not own nor have access to this application.',
            ];

            return;
        }

        $this->application->users()->save(
            $this->user = $this->getUser()
        );

        $this->setGuestAppOwner();

        $this->emailData = [
            'user'          => $this->user,
            'application'   => $this->application,
            'urlRedirect'   => $this->data('data.redirect-url'),
            'template'      => $this->data('data.email-template'),
        ];

        $this->emailData['body'] = $this->getInviteApplicantEmailBody($this->emailData);

        $this->dipatchEmailInvite();

        $this->dispatchSMSInvite();

        event(new Invited($this->user, $this->application, $this->data('data.redirect-url')));

        $this->responseData = [
            'message' => 'Successfully invited user to application.',
            'data' => [
                'user' => $this->user->id,
                'email' => $this->user->email,
                'application' => $this->application->id,
            ],
        ];
    }

    private function validate()
    {
        $template = config('nodifi-api-service-invite.templates');

        $validator = Validator::make($this->data('data'), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'email' => [
                'required',
                'email',
                'required_with:email-template',
            ],
            'redirect-url' => [
                'sometimes',
                new NodifiCloudDomain,
            ],
            'email-template' => [
              'present',
              'required_if:sms-template,null',
              'nullable',
              'rule' => 'in:'.DataHelpers::implodeConfigValues($template, 'email'),
            ],
            'sms-template' => [
              'present',
              'required_if:email-template,null',
              'nullable',
              'rule' => 'in:'.DataHelpers::implodeConfigValues($template, 'sms'),
            ],
            'mobile-phone' => [
              'nullable',
              'required_with:sms-template',
               new MobilePhone,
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

    private function dipatchEmailInvite()
    {
        if (blank($this->data('data.email-template'))) {
            return;
        }

        dispatch(new SendInviteToEditEmail($this->emailData));
    }

    private function dispatchSMSInvite() : void
    {
        if (blank($this->data('data.sms-template'))) {
            return;
        }

        dispatch(new SendInviteToEditSMS([
            'firstName' => $this->data('data.first-name'),
            'mobile' => $this->data('data.mobile-phone'),
            'url' => Arr::get($this->emailData, 'body.url'),
            'template' => $this->data('data.sms-template'),
            'sender' => $this->application->group->name,
        ]));
    }

    private function setGuestAppOwner() : void
    {
        if (blank($this->application->owner)) {
            $this->application->owner()->associate($this->user)->save();
        }
    }
}
