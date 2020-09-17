<?php

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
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
        // Trancate validation tables.
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('kinds'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $kinds = [];

        // gets all Kinds Data from path
        $this->populate($kinds);

		//dd($kinds);

        foreach ($kinds as $kind) {
            $resource = $kind[0]['name'];
            $record_type = Resources::getTable($resource);
            $prefix = Resources::getReferencePrefix($resource);

            // change parent name to class base name
            $kind[0]['name'] = class_basename(Resources::getClass($resource));
            $this->insert_kind($kind, $record_type, $prefix);
        }
    }

    private function populate(Array &$container): void {

		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser

        foreach (glob($fullPath."/*") as $filename) {

            // TODO: Remove this once it's applied to the other seeder data
            if (str_contains($filename, '01AssetsHierarchy.php') === false) {
                continue;
            }

            $container[] = require $filename;
        }
    }

    // recursive
    private function insert_kind(Array $data, string $record_type, string $prefix, string $parent_kind_id = null): void {


        foreach ($data as $kind)
        {
            $id = $prefix . '-' . $kind['id'];

            $data = [
                'id' => $id,
                'record_type' => $record_type,
                'name' => $kind['name'],
                'parent_kind_id' => $parent_kind_id,
            ];

            Kind::create($data);

            if ($this->has_children($kind)) {
                $parent_id = $this->get_row($data)->first()->id;
                $this->insert_kind($kind['children'], $record_type, $prefix, $parent_id);
            }
        }

        return;
    }

    private function get_row(Array $data): Illuminate\Support\Collection {

        $where = array_filter($data, function ($field) {
            return !in_array($field, ['created_at']);
        }, ARRAY_FILTER_USE_KEY);

        return DB::table('kinds')->where($where)->get();
    }

    private function has_children(Array $parent): bool {
        return array_key_exists('children', $parent);
    }
}
