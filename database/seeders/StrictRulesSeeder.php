<?php

namespace Database\Seeders;

use App\Http\Helpers\CommonHelpers;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;

class StrictRulesSeeder extends Seeder
{
    const DATA_PATH_WINDOWS = 'Database\Seeds\Data\ValidationRules';

    const DATA_PATH_LINUX = 'database/seeds/data/validationRules';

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

    private function populate(array &$container): void
    {
        $path = CommonHelpers::isWindows() ? self::DATA_PATH_WINDOWS : self::DATA_PATH_LINUX;

        $fullPath = base_path().'/'.$path; // absolute path is important so we can run this from processes initated from the browser

        foreach (glob($fullPath.'/*') as $filename) {
            $container[] = require $filename;
        }
    }

    private function addRule($data)
    {
        $resourceType = $data['resource_type'];
        $table = Resources::getTable($resourceType);
        $rules = $data['rules'];

        $output = [];

        $id = 1;

        foreach ($rules as $field => $rule) {
            $fieldId = $this->getFieldRecordId($resourceType, $field);
            $fieldRules = explode('|', $rule);

            foreach ($fieldRules as $fieldRule) {
                $ruleName = explode(':', $fieldRule)[0];

                $blacklist = ['nullable'];
                if (in_array($ruleName, $blacklist)) {
                    continue;
                }

                $output[] = [
                    'id' => "$id\",//",
                    'resource' => '$resource",//',
                    'strict' => '1",//',
                    'level' => 'field",//',
                    'field_id' => $fieldId."\", // $field", // 'being_sold_traded'
                    'validator' => 'Laravel",//',
                    'data' => [
                        'rule' => $fieldRule,
                    ],
                ];

                $id++;
            }
        }

        dd($output);
    }

    private function getFieldRecordId($resource, $field)
    {
        $fields = Resources::getClass('fields');

        $record = $fields::where([
            'resource' => $resource,
            'name' => $field,
        ])->first();

        if (is_null($record)) {
            Console::alert("Table [$resource] - Field [$field] does not exist in Fields Table");
            exit();
        }

        return $record->id;
    }
}
