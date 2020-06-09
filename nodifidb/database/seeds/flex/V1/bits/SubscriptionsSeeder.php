<?php

namespace Database\Seeds\Flex\V1\Bits;

class SubscriptionsSeeder extends BaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->insert('subscriptions', $this->subscriptions);
    }
}