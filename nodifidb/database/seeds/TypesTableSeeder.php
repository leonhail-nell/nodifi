<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TypesTableSeeder extends Seeder
{
    CONST DATA_PATH = 'Database\Seeds\Data\Types';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = [];

        // gets all Types Data from path
        $this->populate($types);

        foreach ($types as $type) {
            $this->insert_type($type);
        }
    }

    private function populate(&$container) {
        foreach (glob(SELF::DATA_PATH."/*") as $filename) {
          $container[] = require $filename;
        }
    }

    // recursive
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

        // if ($type->isEmpty()) {
            DB::table('types')->insert($row);
        // }

        return;
    }
}
