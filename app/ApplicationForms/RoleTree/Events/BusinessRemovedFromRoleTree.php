<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Events;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusinessRemovedFromRoleTree
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ?Calculator $calculator;

    public function __construct(
        public Application $application,
        public Business $business,
    ) {
        $this->calculator = $business->calculators()
            ->forApplication($application)
            ->financialScorecards()
            ->first();
    }
}
