<?php

namespace App\Nodifi\Services;

use App\Events\Application\Invited;
use App\Exceptions\InviteApplicantException;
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
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

// applications. query service
class InviteApplicantService extends Service
{
    use EmailData;

    protected Application $application;

    protected $name = 'invite';

    protected function runService()
    {
        $this->validate();

        $this->application = Application::where('guid', $this->data('data.application'))->firstOrFail();

        if (! $this->application->accessible('update')) {
            $this->responseStatus = 403;
            $this->responseData = [
                'message' => 'Forbidden Access. You cannot invite user to this application. You do not own nor have access to this application.',
            ];

            return;
        }

        $this->application->users()->save(
            $user = $this->getUser()
        );

        $this->setGuestAppOwner($user);

        $data = $this->mixData($user);

        $this->dispatchEmailInvite($data);

        $this->dispatchSMSInvite($data);

        event(new Invited($user, $this->application, $this->data('data.redirect-url')));

        $this->responseData = [
            'message' => 'Successfully invited user to application.',
            'data' => [
                'user' => $user->id,
                'email' => $user->email,
                'application' => $this->application->id,
            ],
        ];
    }

    private function validate()
    {
        $validator = Validator::make($this->data('data'), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'email' => [
                'required',
                'email',
            ],
            'redirect-url' => [
                'sometimes',
                new NodifiCloudDomain(),
            ],
            'email-template' => [
                'nullable',
                'required_without:sms-template',
                'rule' => 'in:'.$this->getTemplates('email'),
            ],
            'sms-template' => [
                'nullable',
                'required_without:email-template',
                'rule' => 'in:'.$this->getTemplates('sms'),
            ],
            'mobile-phone' => [
                'nullable',
                'required_with:sms-template',
                new MobilePhone(),
            ],
        ], [
            'email-template.required_without' => 'You must specify either the email-template or sms-template fields',
            'sms-template.required_without' => 'You must specify either the email-template or sms-template fields',
        ]);

        if ($validator->fails()) {
            throw new InviteApplicantException($validator);
        }
    }

    private function getUser(): User
    {
        $username = TenantUserHelpers::createUsername(
            $this->data('data.first-name'),
            $this->data('data.last-name')
        );

        return User::firstOrCreate([
            'email' => $this->data('data.email'),
            'active' => 1,
        ], [
            'id' => Str::of($username)->afterLast('.')->toString(),
            'username' => $username,
            'is_invited_applicant' => true,
        ]);
    }

    private function dispatchEmailInvite(array $data): void
    {
        if (blank($this->data('data.email-template'))) {
            return;
        }

        SendInviteToEditEmail::dispatch($data);
    }

    private function dispatchSMSInvite(array $data): void
    {
        if (blank($this->data('data.sms-template'))) {
            return;
        }

        SendInviteToEditSMS::dispatch([
            'firstName' => Arr::get($data, 'data.first-name'),
            'mobile' => Arr::get($data, 'data.mobile-phone'),
            'url' => Arr::get($data, 'body.url'),
            'template' => Arr::get($data, 'data.sms-template'),
            'sender' => $this->application->group->name,
        ]);
    }

    private function setGuestAppOwner(User $user): void
    {
        if (blank($this->application->owner)) {
            $this->application->owner()->associate($user)->save();
        }
    }

    private function getTemplates(string $type): string
    {
        return collect(config('nodifi-api-service-invite.templates'))
            ->where('type', $type)
            ->pluck('slug')
            ->implode(',');
    }

    private function mixData($user)
    {
        $data = [
            'user' => $user,
            'application' => $this->application,
            'urlRedirect' => $this->data('data.redirect-url'),
            'template' => $this->data('data.email-template'),
        ];

        $data['body'] = $this->getInviteApplicantEmailBody($data);

        return array_merge($data, $this->data());
    }
}
