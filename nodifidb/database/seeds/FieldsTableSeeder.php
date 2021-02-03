<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Field;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class FieldsTableSeeder extends Seeder
{

    CONST DATA_PATH_WINDOWS = 'Database\Seeds\Data\Fields';
    CONST DATA_PATH_LINUX 	= 'database/seeds/data/fields';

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

    private function insert_field(Array $data, string $resource, string $prefix): void {
        // unset unwanted mapping to avoid issue in loop
        unset($data['resource']);

        foreach ($data as $key => $value)
        {
            $id = $prefix . '-' . $value['id'];

            $data = [
                'id' => $id,
                'resource' => $resource,
                'active' => $value['active'],
                'name' => $value['name'],
                'label' => ucwords(preg_replace('/_+/', ' ', $value['name'])),
            ];

            Field::create($data);
        }

        return;
    }

    private function populate(Array &$container): void {

		$path = CommonHelpers::isWindows() ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser

        foreach (glob($fullPath."/*") as $filename) {
            $container[] = require $filename;
        }
    }
}