<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Cloned
{
    public $application;
    public $clonedApp;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($sourceApp, $clonedApp)
    {
        $this->user = Auth::user();
        $this->application = $sourceApp;
        $this->clonedApp = $clonedApp;

        $this->eventName = $sourceApp::EVENTS['clone'];

        Log::info('EVENT: Application cloned.', [
            'requesting-user-id'       => $this->user->id,
            'source-application-id' => $this->application->id,
            'cloned-application-id' => $this->clonedApp->id,
        ]);
    }
}
