<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Database\Seeder;
use App\Models\Application\Kind;
use Illuminate\Support\Facades\DB;

class KindsTableSeeder extends Seeder
{

	CONST DATA_PATH_WINDOWS = 'Database\Seeds\Data\Kinds';
	CONST DATA_PATH_LINUX 	= 'database/seeds/data/kinds';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Truncate validation tables.
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('kinds'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $kinds = [];

        // gets all Kinds Data from path
        $this->populate($kinds);

        foreach ($kinds as $resourceData)
        {
            $resource = $this->extractResourceFromKind($resourceData);

            // change Head name to class base name
            $resourceData[0]['name'] = class_basename(Resources::getClass($resource));

            $this->insertResourceKinds($resource, $resourceData);
        }
    }

    private function extractResourceFromKind(&$data) {
        $resource = $data['resource'];
        unset($data['resource']);

        return $resource;
    }

    private function insertResourceKinds($resource, $data)
    {
        $prefix = Resources::getReferencePrefix($resource);
        $resource = Resources::getTable($resource);

        foreach($data as $kind)
        {
            $kind['id'] = "$prefix-" . $kind['id'];
            $kind['resource'] = $resource;

            if (isset($kind['parent_kind_id'])){
                $kind['parent_kind_id'] = "$prefix-" . $kind['parent_kind_id'];
            }

            Kind::create($kind);
        }
    }

    private function populate(Array &$container): void {

		$path = CommonHelpers::isWindows() ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser

        foreach (glob($fullPath."/*") as $filename) {
            $container[] = require $filename;
        }
    }
}
