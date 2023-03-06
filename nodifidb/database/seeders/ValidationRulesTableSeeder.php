<?php

namespace Database\Seeders;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\ValidationRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ValidationRulesTableSeeder extends Seeder
{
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

    private function populate(array &$container): void
    {
        foreach (glob(resource_path('seeders/data/validators').'/*') as $filename) {
            $container[] = require $filename;
        }
    }

    // recursive
    private function insert(array $data): void
    {
        foreach ($data as $record) {
            $record['id'] = Resources::getReferencePrefix($record['resource']).'-'.$record['id'];
            $this->validateFieldId($record);
            ValidationRule::create($record);
        }
    }

    private function validateFieldId($record)
    {
        $id = $record['field_id'] ?? false;

        if (! $id) {
            return;
        }

        $field = $this->fields::find($id);

        if (empty($field)) {
            Console::alert("Field ID: $id does not exist for Resource: {$record['resource']}. Please check its validators data file.");
            exit();
        }
    }
}
