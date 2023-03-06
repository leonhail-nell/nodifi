<?php

namespace Database\Seeders;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Field;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FieldsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate the fields table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('fields'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $fields = [];

        // get all the field data from the path
        $this->populate($fields);

        foreach ($fields as $field) {
            $resource = Resources::getTable($field['resource']);
            $prefix = Resources::getReferencePrefix($field['resource']);

            $this->insert_field($field, $resource, $prefix);
        }
    }

    private function insert_field(array $data, string $resource, string $prefix): void
    {
        // unset unwanted mapping to avoid issue in loop
        unset($data['resource']);

        foreach ($data as $key => $value) {
            $id = $prefix.'-'.$value['id'];

            $data = [
                'id' => $id,
                'resource' => $resource,
                'active' => $value['active'],
                'name' => $value['name'],
                'label' => ucwords(preg_replace('/_+/', ' ', $value['name'])),
            ];

            Field::create($data);
        }
    }

    private function populate(array &$container): void
    {
        foreach (glob(resource_path('seeders/data/fields').'/*') as $filename) {
            $container[] = require $filename;
        }
    }
}
