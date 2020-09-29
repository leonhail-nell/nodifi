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
    	// IMPORTANT : DO NOT EVER TRUNCATE DATA OR DELETE RECORDS ON PRODUCTION - IDS MAY MISALIGN WITH REFERENCES. See Database\Seeds\Flex\V1\Bits\BaseData for details.
    	
        $components = BaseData::COMPONENTS;

        foreach ($components as $component) {
            (Component::firstOrNew($component))->save();
        }
    }
}