<?php

use Illuminate\Database\Seeder;
use Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder as Flex1Test1Seeder;

class FlowSeeder extends Seeder
{

    public function run()
    {
        $this->call([
            Flex1Test1Seeder::class,
        ]);
    }
}
