<?php

declare(strict_types=1);

namespace App\Events\Application;

use App\Models\Application\Application;
use App\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

final readonly class Cloned
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public Application $application,
        public Application $clonedApp,
        public User $user,
        public string $eventName = Application::EVENTS['clone'],
    ) {
        Log::info('EVENT: Application cloned.', [
            'requesting-user-id' => $this->user->id,
            'source-application-id' => $this->application->id,
            'cloned-application-id' => $this->clonedApp->id,
        ]);
    }
}
