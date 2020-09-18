<?php

namespace Database\Seeds\Flex\V1\Flows\ConsumerAsset1;

use Database\Seeds\Flex\V1\Flows\Bits\Seeder as BaseSeeder;
use Database\Seeds\Flex\V1\Flows\ConsumerAsset1\Bits\DataContainer;

class Seeder extends BaseSeeder {
    protected $container;

    public function run()
    {
        $this->container = new DataContainer();

        $this->seedFlows();
        $this->seedSteps();
        $this->seedBlocks();
        $this->seedBlockSubscription();
        $this->seedSettings();
    }
}