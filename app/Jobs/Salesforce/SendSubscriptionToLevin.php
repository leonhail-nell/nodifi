<?php

declare(strict_types=1);

namespace App\Jobs\Salesforce;

use App\Jobs\Concerns\TagsJobs;
use App\MyCRM\Subscription\Actions\CreateSubscriptionFromUserAndGroup;
use App\MyCRM\Subscription\Actions\SendSubscriptionToLevin as SendSubscriptionToLevinAction;
use App\MyCRM\Subscription\Data\Subscription;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use RuntimeException;

final class SendSubscriptionToLevin implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    protected function __construct(
        private readonly ?User $user,
        private readonly ?Subscription $subscription,
    ) {}

    public static function dispatchForUser(User $user): void
    {
        self::dispatch($user, null);
    }

    public static function dispatchForSubscription(Subscription $subscription): void
    {
        self::dispatch(null, $subscription);
    }

    public function handle(
        CreateSubscriptionFromUserAndGroup $createSubscriptionFromUserAndGroup,
        SendSubscriptionToLevinAction $sendSubscriptionToLevin,
    ): void {
        $subscription = match (true) {
            filled($this->user) => $createSubscriptionFromUserAndGroup($this->user),
            filled($this->subscription) => $this->subscription,
            default => throw new RuntimeException('Unable to send subscription to Levin without either a User or a Subscription instance')
        };

        $sendSubscriptionToLevin($subscription);
    }

    /**
     * Uses an atomic lock stored in Redis to prevent stacked updates from overwriting each other.
     */
    public function middleware(): array
    {
        $key = match (true) {
            filled($this->user) => $this->user->id,
            filled($this->subscription) => $this->subscription->user->partnerRefNumber,
            default => throw new RuntimeException('Unable to send subscription to Levin without either a User or a Subscription instance')
        };

        return [
            new WithoutOverlapping(
                key: $key,
                releaseAfter: 10
            ),
        ];
    }
}
