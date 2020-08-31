<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\Application\Kind;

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
        $kinds = [];

        // gets all Kinds Data from path
        $this->populate($kinds);
		
		//dd($kinds);
		
        foreach ($kinds as $kind) {
            $this->insert_kind($kind, $kind[0]['record_type']);
        }
    }

    private function populate(Array &$container): void {

		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser 
	        
        foreach (glob($fullPath."/*") as $filename) {
	        
            $container[] = require $filename;
        }
    }

    // recursive
    private function insert_kind(Array $data, string $record_type, int $parent_kind_id = null): void {

        foreach ($data as $parent) {
            $name = $parent['name'];

            $data = [
                'record_type' => $record_type,
                'name' => $name,
                'parent_kind_id' => $parent_kind_id,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s')
            ];

            $this->insert_if_not_exists($data);

            if ($this->has_children($parent)) {
                $parent_id = $this->get_row($data)->first()->id;
                $this->insert_kind($parent['children'], $record_type, $parent_id);
            }
        }

        return;
    }

    private function insert_if_not_exists(Array $data): void {
        if ($this->get_row($data)->isEmpty()) {
            DB::table('kinds')->insert($data);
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
