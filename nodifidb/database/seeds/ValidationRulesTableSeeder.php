<?php

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\ValidationRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ValidationRulesTableSeeder extends Seeder
{
    const DATA_PATH_WINDOWS = 'Database\Seeds\Data\validators';
    const DATA_PATH_LINUX = 'database/seeds/data/validators';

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
        $path = CommonHelpers::isWindows() ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path().'/'.$path; // absolute path is important so we can run this from processes initated from the browser

        foreach (glob($fullPath.'/*') as $filename) {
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
            die();
        }
    }
}
