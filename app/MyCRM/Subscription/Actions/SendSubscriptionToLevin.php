<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Actions;

use App\MyCRM\Subscription\Data\Subscription;
use Omniphx\Forrest\Client;

final readonly class SendSubscriptionToLevin
{
    private const string LM_ENDPOINT = '/LoanMarket/';

    public function __construct(
        private Client $levin,
    ) {}

    public function __invoke(Subscription $subscription): void
    {
        $this->levin->custom(self::LM_ENDPOINT, [
            'method' => 'POST',
            'json' => $subscription,
        ]);
    }
}
