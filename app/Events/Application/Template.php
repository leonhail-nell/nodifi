<?php

declare(strict_types=1);

namespace App\Events\Application;

use App\Models\Application\Application;
use App\User;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class Template
{
    use Dispatchable;

    public function __construct(
        public Application $application,
        public string $template,
        public ?User $user = null,
        public string $eventName = Application::EVENTS['template'],
    ) {}
}
