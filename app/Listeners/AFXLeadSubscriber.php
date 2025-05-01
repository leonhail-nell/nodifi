<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\Lead\Created;
use App\Models\Application\ReferralHub;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use Illuminate\Events\Dispatcher;

class AFXLeadSubscriber
{
    public function handle(Created $created)
    {
        if ($created->lead?->form?->isTickNFlick()) {
            $hub = ReferralHub::supportsCoPilot()->first();

            if (! $hub) {
                return;
            }

            if (! $created->lead->application) {
                return;
            }

            $created->lead->application->update([
                'owner_user_id' => $hub->group->groupAppManagers()->pluck('id')->first(),
                'group_id' => $hub->group_id,
                'referred_by_id' => $created->lead->application->owner_user_id,
                'referred_to_id' => $hub->id,
            ]);

            PushLeadToNodifiCrm::dispatch($created->lead->refresh());
        }
    }

    public function subscribe(Dispatcher $events)
    {
        $events->listen(Created::class, [self::class, 'handle']);
    }
}
