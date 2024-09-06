<?php

declare(strict_types=1);

namespace App\Jobs\Salesforce;

use App\Jobs\Concerns\TagsJobs;
use App\MyCRM\Subscription\Actions\CreateSubscriptionFromUserAndGroup;
use App\MyCRM\Subscription\Actions\SendSubscriptionToLevin as SendSubscriptionToLevinAction;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

final class SendSubscriptionToLevin implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        private readonly User $user,
    ) {}

    public function handle(
        CreateSubscriptionFromUserAndGroup $createSubscriptionFromUserAndGroup,
        SendSubscriptionToLevinAction $sendSubscriptionToLevin,
    ): void {
        $subscription = $createSubscriptionFromUserAndGroup($this->user);

        $sendSubscriptionToLevin($subscription);
    }

    /**
     * Uses an atomic lock stored in Redis to prevent stacked updates from overwriting each other.
     */
    public function middleware(): array
    {
        return [
            new WithoutOverlapping(
                key: $this->user->id,
                releaseAfter: 10
            ),
        ];
    }
}
