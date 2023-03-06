<?php

namespace Database\Seeders;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{
    const RESOURCE = 'permissions';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable(self::RESOURCE))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $class = Resources::getClass(self::RESOURCE);

        $container = [];

        $this->populate($container);

        foreach ($container as $data) {
            $resourceType = $data['resource'];
            unset($data['resource']);

            $prefix = Resources::getReferencePrefix($resourceType);

            foreach ($data as $record) {
                $record['id'] = "$prefix-{$record['id']}";
                $record['resource'] = $resourceType;

                $class::create($record);
            }
        }
    }

    private function populate(array &$container): void
    {
        foreach ([
            'core' => 'core',
            'fam' => 'fam',
            'fam_reference' => 'fam/reference',
            'flex' => 'flex',
        ] as $path) {
            foreach (glob(resource_path("seeders/data/permissions/{$path}").'/*') as $filename) {
                if (is_dir($filename)) {
                    continue;
                }

                $container[] = require $filename;
            }
        }
    }
}
