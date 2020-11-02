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
    
    public function getsubmittedAppEmailBody($data, $supportType)
    {
        $title = 'Completed Flow '.$supportType;

        $application = $data->application;

        // $applicant_details = [
        //     'name' => $application->name,
        //     'phone' => $application->phone,
        //     'email' => $application->email
        // ];

        //loanapp details
        //we dont have loanapp review yet
        //GUID


        $data = [
            'title' => $title
        ];
        
        return $data;
    }

}

?>