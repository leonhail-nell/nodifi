<?php

namespace Database\Seeds\Flex\V1\Bits;

use Illuminate\Database\Seeder;
use Database\Seeds\Flex\V1\Bits\BaseData;
use App\Models\Flex\Layout;
use App\Models\Flex\Space;

class LayoutsAndSpacesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	// IMPORTANT : DO NOT EVER TRUNCATE DATA OR DELETE RECORDS ON PRODUCTION - IDS MAY MISALIGN WITH REFERENCES. See Database\Seeds\Flex\V1\Bits\BaseData for details.
    	
        $this->seedSpaces();
        $this->seedLayouts();
        $this->seedLayoutSpace();
    }

    private function seedSpaces() {
        $spaces = BaseData::SPACES;

        foreach ($spaces as $space) {
            (Space::firstOrNew($space))->save();
        }
    }

    private function seedLayouts()
    {
        $layouts = BaseData::LAYOUTS;

        foreach ($layouts as $layout) {
            (Layout::firstOrNew($layout))->save();
        }
    }

    private function seedLayoutSpace() {
        BaseData::setLayoutSpace();
    }
}
