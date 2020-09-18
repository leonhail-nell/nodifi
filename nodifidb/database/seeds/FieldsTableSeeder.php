<?php

use App\Http\Helpers\JsonApi\Resources;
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
    // ! Duplicate yung copy mo, try mo rename talaga ng iba or delete
    public function run()
    {
        dd('here');
        // truncate the fields table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('fields'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $fields = [];

        // get all the field data from the path
        $this->populate($fields);
        dd($fields);

        foreach ($fields as $field) {
            $resource = $field['resource'];
            $record_type = Resources::getTable($resource);
            $prefix = Resources::getReferencePrefix($resource);

            $this->insert_field($field, $record_type, $prefix);
        }
    }

    private function insert_field(Array $data, string $record_type, string $prefix): void {
        // unset unwanted mapping to avoid issue in loop
        unset($data['resource']);

        foreach ($data as $key => $value)
        {
            $id = $prefix . '-' . $value['id'];

            $data = [
                'id' => $id,
                'record_type' => $record_type,
                'name' => $value['name'],
                'label' => ucwords(preg_replace('/_+/', ' ', $value['name'])),
            ];

            Field::create($data);
        }

        return;
    }

    private function populate(Array &$container): void {

		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser

        foreach (glob($fullPath."/*") as $filename) {

            // TODO: Remove this once it's applied to the other seeder data
            // if (str_contains($filename, 'Asset.php') === false) {
            //     continue;
            // }

            $container[] = require $filename;
        }
    }
}