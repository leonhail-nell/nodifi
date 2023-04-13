<?php

namespace Database\Seeders;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Kind;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KindsTableSeeder extends Seeder
{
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

        foreach ($kinds as $resourceData) {
            $resource = $this->extractResourceFromKind($resourceData);

            // change Head name to class base name
            $resourceData[0]['name'] = class_basename(Resources::getClass($resource));

            $this->insertResourceKinds($resource, $resourceData);
        }
    }

    private function extractResourceFromKind(&$data)
    {
        $resource = $data['resource'];
        unset($data['resource']);

        return $resource;
    }

    private function insertResourceKinds($resource, $data)
    {
        $prefix = Resources::getReferencePrefix($resource);
        $resource = Resources::getTable($resource);

        foreach ($data as $kind) {
            $kind['id'] = "$prefix-".$kind['id'];
            $kind['resource'] = $resource;

            if (isset($kind['parent_kind_id'])) {
                $kind['parent_kind_id'] = "$prefix-".$kind['parent_kind_id'];
            }

            Kind::create($kind);
        }
    }

    private function populate(array &$container): void
    {
        foreach (glob(resource_path('seeders/data/kinds').'/*') as $filename) {
            $container[] = require $filename;
        }
    }
}
