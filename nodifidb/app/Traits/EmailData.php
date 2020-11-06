<?php

namespace App\Traits;
use App\Models\Flex\Step;


trait EmailData
{

    public function getEmailTempalate($eventRole)
    {
        switch ($eventRole) {
            case 'welcome.applicant':
                return 'emails/templates/users/applicant/welcome';
                break;
            case 'welcome.staff':
                return 'emails/templates/users/staff/welcome';
                break;
            case 'forgot.password.applicant':
                return 'emails/templates/users/applicant/forgot-password';
                break;
            case 'forgot.password.staff':
                return 'emails/templates/users/staff/forgot-password';
                break;
            case 'submitted.app.sales':
                return 'emails/templates/internal/sales-support/completed-flow';
                break;
            case 'submitted.app.sf':
                return 'emails/templates/internal/salesforce-support/completed-flow';
                break;
            case 'created.app.applicant':
                return 'emails/templates/users/applicant/invite-to-edit';
                break;
            default:
                break;
        }

    }

    public function getregisteredUserEmailBody($data)
    {
        $title = 'User Registered';
        $user = $data->user;

        $user_details = [
            'username' => $user->username,
            'email' => $user->email
        ];

        $data = [
            'title' => $title,
            'user-details' => $user_details
        ];
        
        return $data;
    }
    
    public function getForgotPasswordUserEmailBody($data)
    {
        $title = 'Reset Your Password';
        $user = $data->user;

        $user_details = [
            'username' => $user->username,
            'email' => $user->email,
        ];

        $data = [
            'title' => $title,
            'user-details' => $user_details,
            'token' => $data->token,
            'url' => $data->url
        ];
        
        return $data;
    }
    
    public function getsubmittedAppEmailBody($data, $supportType)
    {
        $title = 'Completed Flow '.$supportType;
        $application = $data->application->primaryApplicant();
        
        $name = $application->first_name." ".$application->last_name;
        
        $applicant_details = [
            'name' => $name,
            'phone' => $application->mobile_phone,
            'email' => $application->email
        ];

        $data = [
            'title' => $title,
            'applicant-details' => $applicant_details
        ];
        
        return $data;
    }

}

?>