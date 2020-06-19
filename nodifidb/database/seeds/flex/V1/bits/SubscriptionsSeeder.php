<?php

namespace Database\Seeds\Flex\V1\Bits;

use Illuminate\Database\Seeder;
use Database\Seeds\Flex\V1\Bits\BaseData;
use App\Models\Flex\Subscription;
class SubscriptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $subscriptions = BaseData::SUBSCRIPTIONS;

        foreach ($subscriptions as $subscription) {
            (Subscription::firstOrNew($subscription))->save();
        }
    }
}