<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{
    const RESOURCE = 'permissions';

    const DATA_PATH_WINDOWS = [
        'core'          => 'Database\Seeds\Data\Permissions\Core',
        'fam'           => 'Database\Seeds\Data\Permissions\Fam',
        'fam_reference' => 'Database\Seeds\Data\Permissions\Fam\Reference',
        'flex'          => 'Database\Seeds\Data\Permissions\Flex',
    ];

    const DATA_PATH_LINUX = [
        'core'          => 'database/seeds/data/permissions/core',
        'fam'           => 'database/seeds/data/permissions/fam',
        'fam_reference' => 'database/seeds/data/permissions/fam/reference',
        'flex'          => 'database/seeds/data/permissions/flex',
    ];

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
        $paths = CommonHelpers::isWindows() ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        foreach ($paths as $path) {
            $fullPath = base_path().'/'.$path; // absolute path is important so we can run this from processes initated from the browser

            foreach (glob($fullPath.'/*') as $filename) {
                if (is_dir($filename)) {
                    continue;
                }

                $container[] = require $filename;
            }
        }
    }
}
