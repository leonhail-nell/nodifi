<?php

use Illuminate\Database\Seeder;
use Database\Seeds\Flex\V1\Bits\ComponentsSeeder;
use Database\Seeds\Flex\V1\Bits\LayoutsAndSpacesSeeder;
use Database\Seeds\Flex\V1\Bits\MainTablesSeeder;
use Database\Seeds\Flex\V1\Bits\SubscriptionsSeeder;

class FlexSeeder extends Seeder {

    public function run() {
        $this->call([
            ComponentsSeeder::class,
            LayoutsAndSpacesSeeder::class,
            SubscriptionsSeeder::class,
            MainTablesSeeder::class,
        ]);
    }
}