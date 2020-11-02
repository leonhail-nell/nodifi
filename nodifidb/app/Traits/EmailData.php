<?php

namespace App\Traits;

trait EmailData
{

    public function getWelcomeEmailTemplate($user)
    {
        $role = isset($user->role) ? $user->role->name : "staff";

        switch ($role) {
            case 'staff':
                return 'emails/templates/users/applicant/welcome';
                break;
            default:
                return 'emails/templates/users/applicant/welcome';
                break;
        }

    }

    public function registeredUser($data)
    {
        $title = 'User Registered';
        $user = $data->user;

        $user_details = [
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email
        ];

        $data = [
            'title' => $title,
            'user_details' => $user_details
        ];
        
        return $data;
    }
    
    public function completedApp($data)
    {
        // $title = 'Application Form Received';
        // $application = $data->application;

        // $applicant_details = [
        //     'name' => $application->name,
        //     'phone' => $application->phone,
        //     'email' => $application->email
        // ];

        // $data = [
        //     'title' => $title,
        //     'applicant_details' => $applicant_details
        // ];
        
        return $data;
    }

}

?>