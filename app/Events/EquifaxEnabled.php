<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Application\Group;
use App\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EquifaxEnabled
{
    use Dispatchable, SerializesModels;

    public const NAME = 'equifax.enabled';

    public string $eventName;

    public function __construct(
        public User $user,
        public Group $group,
    ) {
        $this->eventName = static::NAME;
    }
}
