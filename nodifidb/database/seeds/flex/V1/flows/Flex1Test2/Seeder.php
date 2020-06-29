<?php

namespace Database\Seeds\Flex\V1\Flows\Flex1Test2;

use Database\Seeds\Flex\V1\Flows\Bits\Seeder as BaseSeeder;
use Database\Seeds\Flex\V1\Flows\Flex1Test2\Bits\DataContainer;
class Seeder extends BaseSeeder {

    public function run() {
        $this->container = new DataContainer();

        $this->seedFlows();
        $this->seedSteps();
        $this->seedBlocks();
        $this->seedBlockSubscription();
        $this->seedSettings();
    }
}