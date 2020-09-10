<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\ValidationRule;
use Illuminate\Database\Seeder;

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
        foreach ($data as $record)
        {
            // some rules aren't field based, only update those wiitth fields
            if (isset($record['field'])) {
                // replace field name from data file
                $record['field_id'] = $this->getFieldId($record['resource'], $record['field']);
                // remove field from record, this will not be used in resource update/creation
                unset($record['field']);
            }

            $checkRecord = [
                'resource' => $record['resource'],
                'name' => $record['name'],
                // 'validator' => $record['validator']
            ];
            ValidationRule::updateOrCreate($checkRecord, $record);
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
