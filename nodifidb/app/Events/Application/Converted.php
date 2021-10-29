<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Converted
{
    public $application;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($sourceApp)
    {
        $this->user        = Auth::user();
        $this->application = $sourceApp;

        $this->eventName   = $sourceApp::EVENTS['convert'];

        Log::info("EVENT: Application converted.", [
            'requesting-user-id'       => $this->user->id,
            'source-application-id' => $this->application->id,
        ]);
    }
}
