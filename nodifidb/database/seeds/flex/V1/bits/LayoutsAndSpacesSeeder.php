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
        $this->seedSpaces();
        $this->seedLayouts();
        $this->mapLayoutAndSpaces();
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

    private function mapLayoutAndSpaces() {
        $mapping = [
            1 => [1,2,3],
            2 => [1,2,3,4],
            3 => [1,2,3,5],
            4 => [1,2,3,4,5]
        ];

        foreach ($mapping as $layout_id => $space_ids) {

            $layout = Layout::find($layout_id);

            foreach ($space_ids as $space_id) {
                $exists = $layout->spaces()->where('space_id', $space_id)->get()->count() > 0;

                if ($exists) continue;

                $layout->spaces()->save(Space::find($space_id));
            }
        }
    }
}
