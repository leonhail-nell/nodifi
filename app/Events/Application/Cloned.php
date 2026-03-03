<?php

namespace App\Events\Application;

use App\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Cloned
{
    use Dispatchable;

    public $application;

    public $clonedApp;

    public ?string $eventName;

    public ?User $user;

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

        $this->eventName = $sourceApp::EVENTS['clone'] ?? null;

        Log::info('EVENT: Application cloned.', [
            'requesting-user-id' => $this->user->id,
            'source-application-id' => $this->application->id,
            'cloned-application-id' => $this->clonedApp->id,
        ]);
    }
}
