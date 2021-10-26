<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Template
{
    public $application, $template;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($sourceApp, $template)
    {
        $this->user        = Auth::user();
        $this->application = $sourceApp;
        $this->template   = $template;

        $this->eventName   = $sourceApp::EVENTS['template'];
    }
}
