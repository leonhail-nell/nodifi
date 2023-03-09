<?php

namespace App\Events\Application;

use App\User;
use Illuminate\Support\Facades\Auth;

class Template
{
    public $application;

    public ?string $eventName;

    public $template;

    public ?User $user;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($sourceApp, $template)
    {
        $this->user = Auth::user();
        $this->application = $sourceApp;
        $this->template = $template;

        $this->eventName = $sourceApp::EVENTS['template'] ?? null;
    }
}
