<?php

use Illuminate\Database\Seeder;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\ValidationRule;

class StrictRulesSeeder extends Seeder
{
	CONST DATA_PATH_WINDOWS = 'Database\Seeds\Data\ValidationRules';
    CONST DATA_PATH_LINUX 	= 'database/seeds/data/validationRules';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rules = [];

        $this->populate($rules);

        foreach ($rules as $data) {
            $this->addRule($data);
        }
    }

    private function populate(Array &$container): void {

		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser

        foreach (glob($fullPath."/*") as $filename) {
            $container[] = require $filename;
        }
    }

    private function addRule($data)
    {
        $resourceType = $data['resource_type'];
        $table = Resources::getTable($resourceType);
        $rules = $data['rules'];

        foreach($rules as $field => $rule)
        {
            $fieldId = $this->getFieldRecordId($resourceType, $field);
            $fieldRules = explode('|', $rule);

            foreach($fieldRules as $fieldRule)
            {
                $ruleName = explode(':', $fieldRule)[0];

                $blacklist = ['nullable'];
                if (in_array($ruleName, $blacklist)) continue;

                $ruleName = "{$field}_{$ruleName}";

                $validationRule = [
                    'resource' => $table,
                    'field_id' => $fieldId,
                    'name' => $ruleName,
                    'validator' => 'Laravel',
                    //'value' => $fieldRule,
                    'strict' => 1,
                    'level' => 'field',
                    'data'  => [
                        "rule" => $fieldRule
                    ]
                ];

                ValidationRule::updateOrCreate([
                    'name' => $ruleName,
                    'field_id' => $fieldId,
                ], $validationRule);
            }
        }
    }

    private function getFieldRecordId($resource, $field)
    {
        $fields = Resources::getClass('fields');

        $record = $fields::where([
            'record_type' => $resource,
            'name' => $field,
        ])->first();

        if (is_null($record)) {
            Console::alert("Table [$resource] - Field [$field] does not exist in Fields Table"); die();
        }

        return $record->id;
    }
}
