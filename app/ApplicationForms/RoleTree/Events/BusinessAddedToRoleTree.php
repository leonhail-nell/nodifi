<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Events;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusinessAddedToRoleTree
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Business $business;

    public function __construct(
        public Application $application,
        public Part $part,
    ) {
        $this->business = $part->child;
    }
}
