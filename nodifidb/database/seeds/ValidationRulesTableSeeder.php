<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\ValidationRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ValidationRulesTableSeeder extends Seeder
{
    CONST DATA_PATH_WINDOWS = 'Database\Seeds\Data\validators';
    CONST DATA_PATH_LINUX 	= 'database/seeds/data/validators';

    private $fields = null;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate the fields table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('validation-rules'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $container = [];

        $this->fields = Resources::getClass('fields');

        // gets all Kinds Data from path
        $this->populate($container);

        foreach ($container as $item) {
            $this->insert($item);
        }
    }

    private function populate(Array &$container): void {

		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser

        foreach (glob($fullPath."/*") as $filename) {
            $container[] = require $filename;
        }
    }

    // recursive
    private function insert(Array $data): void
    {
        foreach ($data as $record) {
            $record['id'] = Resources::getReferencePrefix($record['resource']) .'-'. $record['id'];
            ValidationRule::create($record);
        }
    }

    private function getFieldId($resource, $name)
    {
        $field = $this->fields::where('record_type', $resource)
            ->where('name', $name)->first();

        if (empty($field)) {
            dd("Resource [$resource] field [$name] does not exist. Please check its validators data file.");
        }

        return $field->id;
    }
}
