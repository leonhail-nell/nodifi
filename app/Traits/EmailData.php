<?php

namespace App\Traits;

use Illuminate\Support\Facades\Password;

trait EmailData
{
    public static function getErrorPushtoSF($data)
    {
        return [
            'application-id' => $data->record,
            'sf-error-message' => $data->message,
            'sf-object' => $data->objectAPI,
            'tenant' => getCurrentTenantSubDomain(),
        ];
    }

    /**
     * note: MOVING FORWARD, please use this function to generate email data.
     */
    public function getEmailData($template, ...$args)
    {
        if (! method_exists($this, $template)) {
            abort(500, "Email Template Function [{$template}] does not exist.");
        }

        // - $template is the emaildata function
        return $this->$template($args);
    }

    // note: OLD System below. For Refactoring. Must return whole email data, not just the body.

    public function getregisteredUserEmailBody($data)
    {
        $title = 'User Registered';
        $user = $data->user;

        $user_details = [
            'username' => $user->username,
            'email' => $user->email,
        ];

        $data = [
            'title' => $title,
            'user-details' => $user_details,
        ];

        return $data;
    }

    public function getForgotPasswordUserEmailBody($data)
    {
        $user = $data->user;

        $user_details = [
            'username' => $user->username,
            'email' => $user->email,
        ];

        $data = [
            'user-details' => $user_details,
            'token' => $data->token,
            'url' => $data->url,
            'tenant' => getCurrentTenant(),
        ];

        return $data;
    }

    public function getsubmittedAppEmailBody($data, $supportType)
    {
        $title = 'Completed Flow '.$supportType;
        $application = $data->application->primaryApplicant();

        $name = $application->first_name.' '.$application->last_name;

        $applicant_details = [
            'name' => $name,
            'phone' => $application->mobile_phone,
            'email' => $application->email,
        ];

        $data = [
            'title' => $title,
            'applicant-details' => $applicant_details,
        ];

        return $data;
    }

    public function getInviteApplicantEmailBody($data)
    {
        $urlRedirect = data_get($data, 'urlRedirect');
        $guid = data_get($data, 'application.guid');
        $user = data_get($data, 'user');

        $token = Password::broker()->getRepository()->create($user);

        $urlRedirect = empty($urlRedirect) ? null : getTokenisedUrl("{$urlRedirect}?app={$guid}", $token);

        return [
            'token' => $token,
            'guid' => $guid,
            'url' => $urlRedirect,
            'tenant' => getCurrentTenant(),
            'is-recently-invited' => $user->isRecentlyInvited() ?? false,
            'applicant-details' => [
                'email' => $user->email,
                'username' => $user->username,
            ],
        ];
    }

    public function getFlowCompletedByApplicantBody($application, $applicant, $applicantPerson)
    {
        $applicantName = $applicantPerson ?
                        "{$applicantPerson->first_name} {$applicantPerson->middle_name} {$applicantPerson->last_name}" :
                        'Guest User';

        $nodifiCloudUrl = getNodifiCloudUrl();
        $group = $application->group()->first();
        $slug = $group->slug;

        return [
            'tenant' => getCurrentTenant(),
            'applicant' => [
                'name' => $applicantName,
                'username' => $applicant->username ?? 'N/A',
                'email' => $applicant->email ?? 'N/A',
            ],
            'url' => "{$nodifiCloudUrl}/{$slug}/applications/invite-completed-landing?app=".$application->guid,
        ];
    }

    public function getErrorFileNoteBody($data)
    {
        return [
            'file-note-body' => $data->Body__c,
            'sf-lead-id' => $data->Lead__c,
            'application-id' => $data->Application_Id,
            'tenant' => getCurrentTenantSubDomain(),
        ];
    }

    private function welcomeUsers($data)
    {
        [$to] = $data;

        return [
            'to' => $to,
            'subject' => 'Welcome!',
            'body' => [
                'tenant' => getCurrentTenant(),
                'url' => getNodifiCloudUrl(),
            ],
            'template' => 'emails/templates/users/welcome',
        ];
    }
}
