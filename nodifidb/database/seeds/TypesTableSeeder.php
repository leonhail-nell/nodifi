<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types_hierarchy = [
            array(
                'name' => 'Cash in Bank',
                'children' => array(
                    ['name' => 'Business Account'],
                    ['name' => 'Personal Account'],
                    ['name' => 'Term Deposit'],
                )
            ),
            array(
                'name' => 'Home Contents',
                'children' => array(
                    ['name' => 'Contents']
                )
            ),
            array(
                'name' => 'Other Investment',
                'children' => array(
                    ['name' => 'Business Equity'],
                    ['name' => 'Goodwill of Business'],
                    ['name' => 'Managed Funds'],
                    ['name' => 'Shares'],
                    ['name' => 'Superannuation'],
                )
            ),
            array(
                'name' => 'Property - Investment',
                'children' => array(
                    ['name' => 'Investment Property']
                )
            ),
            array(
                'name' => 'Property - Owner Occupied',
                'children' => array(
                    ['name' => 'Owner Occupied']
                )
            ),
            array(
                'name' => 'Stock & Equipment',
                'children' => array(
                    [
                        'name' => 'Equipment',
                        'children' => array(
                            ['name' => 'Industrial Plant (Lathes etc)'],
                            ['name' => 'Material Handling (Fork Lifts etc)'],
                            ['name' => 'Medical Equipment'],
                            ['name' => 'Office Equipment (Copiers etc)'],
                            ['name' => 'Computer Hardware'],
                            ['name' => 'POS Systems'],
                            ['name' => 'Solar Equipment'],
                            ['name' => 'Other (Not Listed)'],
                        )
                    ],
                    [
                        'name' => 'Machinery',
                        'children' => array(
                            ['name' => 'Agricultural Machinery'],
                            ['name' => 'Yellow Goods'],
                        )
                    ],
                    ['name' => 'Stock'],
                    ['name' => 'Tools of Trade'],
                )
            ),
            array(
                'name' => 'Vehicle - Motor',
                'children' => array(
                    ['name' => 'Motor Vehicle']
                )
            ),
            array(
                'name' => 'Vehicle - Other',
                'children' => array(
                    ['name' => 'Boat'],
                    ['name' => 'Camper Trailer'],
                    ['name' => 'Caravan'],
                    [
                        'name' => 'Heavy Vehicles',
                        'children' => array(
                            ['name' => 'Prime Mover'],
                            ['name' => 'Rigid Truck (>4.5t)'],
                            ['name' => 'Trailer (Truck)'],
                            ['name' => 'Bus'],
                            ['name' => 'Crane'],
                        )
                    ],
                    ['name' => 'Motor Bike'],
                    ['name' => 'Other Vehicle'],
                    ['name' => 'Jetski'],
                    ['name' => 'Motor Home'],
                    ['name' => 'Light Trailer'],
                    ['name' => 'Horse Float'],
                )
            )
        ];

        // recursive
        $this->insert_type($types_hierarchy);
    }

    private function insert_type($types, $parent_type_id = null) {
        foreach ($types as $type) {
            $name = $type['name'];

            $this->insert_if_not_exists('name', $name,
                ['name' => $name, 'parent_type_id' => $parent_type_id, 'created_at' => Carbon::now()->format('Y-m-d H:i:s')]
            );

            if (array_key_exists('children', $type)) {
                $type_id = DB::table('types')->where('name', $name)->pluck('id')->first();
                $this->insert_type($type['children'], $type_id);
            }
        }

        return;
    }

    private function insert_if_not_exists($col, $val, $row) {
        $type = DB::table('types')->where($col, $val)->get();

        if ($type->isEmpty()) {
            DB::table('types')->insert($row);
        }

        return;
    }
}
