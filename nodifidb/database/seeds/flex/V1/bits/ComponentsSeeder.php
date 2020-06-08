<?php

namespace Database\Seeds\Flex\V1\Bits;

class ComponentsSeeder extends BaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->insert('components', $this->components);
    }
}