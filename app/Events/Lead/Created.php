<?php

namespace App\Events\Lead;

use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Assister;
use App\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Facades\Auth;

class Created
{
    use Dispatchable;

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
        $this->user = (! $lead->application?->isGuest()) ? Auth::user() : null;
        $this->eventName = $lead::EVENTS['created'];
        $this->ip = is_string($ip = request()->server('REMOTE_ADDR')) ? $ip : null;
        $this->assister = getDefaultAssister();
    }
}
