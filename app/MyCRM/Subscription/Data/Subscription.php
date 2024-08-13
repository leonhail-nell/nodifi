<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Data;

final readonly class Subscription
{
    public function __construct(
        public Business $business,
        public User $user,
        public Address $address,
    ) {}

    /**
     * @param  array<string, array<string, mixed>>  $subscription
     */
    public static function fromArray(array $subscription): Subscription
    {
        return new self(
            business: Business::fromArray($subscription['business']),
            user: User::fromArray($subscription['user']),
            address: Address::fromArray($subscription['address']),
        );
    }
}
