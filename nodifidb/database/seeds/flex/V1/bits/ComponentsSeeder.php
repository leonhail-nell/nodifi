<?php

namespace Database\Seeds\Flex\V1\Bits;

use Illuminate\Database\Seeder;
use Database\Seeds\Flex\V1\Bits\BaseData;
use App\Models\Flex\Component;

class ComponentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $components = BaseData::COMPONENTS;

        foreach ($components as $component) {
            (Component::firstOrNew($component))->save();
        }
    }
}