<?php

namespace App\Nodifi\Services;

use App\Jobs\Email as EmailJob;
use App\Nodifi\Service;

use App\Traits\EmailData;
use Illuminate\Support\Facades\Log;

// - Query Service - Limitation: Current only works for users
class EmailService extends Service
{
    use EmailData;

    protected $name = 'email';
    protected $allowedActions = [ 'update' ];

    protected function runService()
    {
        $user = $this->data();
        $pv   = $this->paramValue();

        if ( !is_array($pv) || !array_key_exists('template', $pv) || is_null($pv['template'])) {
            abort(400, "Email Service must contain a template.");
        }

        $template        = $pv['template'];
        $emailData       = config("email.data.$template");
        $emailData['to'] = $user->email;

        $this->setBody($emailData, $template);

        Log::info("Dispatching email to user", [
            'user'      => $user->id,
            'email'     => $user->email,
            'emailData' => $emailData,
        ]);

        dispatch(new EmailJob($emailData));
    }

    /**
     * note:
     *
     * - sometimes the body function will need parameters to generate the data,
     * - so this will provide a way to pass those parameters depending on the template
     */
    private function setBody(&$emailData, $template) {

        $bodyFunction = $emailData['body'];

        switch ($template) {

            case 'welcome':
                $body = $this->$bodyFunction(); // runs a function from EmailData trait.
                break;

            default: abort(404, "Body function not implemented for $template"); break;
        }

        $emailData['body'] = $body;
    }
}