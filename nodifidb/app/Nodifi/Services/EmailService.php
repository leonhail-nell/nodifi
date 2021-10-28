<?php

namespace App\Nodifi\Services;

use App\Jobs\Email as EmailJob;
use App\Nodifi\Service;

use App\Events\Services\TriggeredService;

use App\Traits\EmailData;
use Illuminate\Support\Facades\Log;

// - Query Service - Limitation: Current only works for users
class EmailService extends Service
{
    use EmailData;

    const DATA_TEMPLATE = [
        'welcome' => 'welcomeUsers',
    ];

    protected $name           = 'email';
    protected $allowedActions = [ 'update' ];

    protected function runService() {

        $user = $this->data();
        $pv   = $this->paramValue();

        if ( !is_array($pv) || !array_key_exists('template', $pv) || is_null($pv['template'])) {
            abort(400, "Email Service must contain a template.");
        }

        $dataTemplate = self::DATA_TEMPLATE[$pv['template']];
        $data         = $this->getEmailData($dataTemplate, $user->email);

        Log::info("Dispatching email to user", [
            'user'      => $user->id,
            'email'     => $user->email,
            'emailData' => $data,
        ]);
        
        event(new TriggeredService('run.email'));

        dispatch(new EmailJob($data));
    }
}