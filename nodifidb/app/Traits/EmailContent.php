<?php

namespace App\Traits;

trait EmailContent
{

    public function getWelcomeEmailTemplate($user)
    {
        $role = $user->role->name;

        switch ($role) {
            case 'staff':
                return 'emails/templates/users/applicant/welcome';
                break;
            default:
                return 'emails/templates/users/applicant/welcome';
                break;
        }

    }





}

?>