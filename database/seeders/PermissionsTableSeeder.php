<?php

namespace Database\Seeders;

use App\Nodifi\FamResources;
use App\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{
    const RESOURCE = 'permissions';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('permissions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $class = Permission::class;

        $container = [];

        $this->populate($container);

        foreach ($container as $data) {
            $resourceType = $data['resource'];
            unset($data['resource']);

            $prefix = FamResources::getReferencePrefix($resourceType);

            foreach ($data as $record) {
                $record['id'] = "{$prefix}-{$record['id']}";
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
