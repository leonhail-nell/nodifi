<?php

namespace App\Events\Lead;

use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Assister;
use App\User;
use Illuminate\Support\Facades\Auth;

class Created
{
    public ?Application $application;

    public ?Assister $assister;

    public ?string $eventName;

    public ?string $ip;

    public ?Lead $lead;

    public ?User $user;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(?Lead $lead)
    {
        $this->application = $lead->application;
        $this->lead = $lead;
        $this->user = (! $lead->application->isGuest()) ? Auth::user() : null;
        $this->eventName = $lead::EVENTS['created'];
        $this->ip = request()->server('REMOTE_ADDR');
        $this->assister = getDefaultAssister();
    }
}
