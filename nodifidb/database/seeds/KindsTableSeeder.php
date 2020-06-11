<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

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
        
        foreach ($kinds as $kind) {
            $this->insert_kind($kind);
        }
    }

    private function populate(&$container) {
	    
		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;
	    
        foreach (glob($path."/*") as $filename) {
          $container[] = require $filename;
        }
    }

    // recursive
    private function insert_kind($kinds, $parent_kind_id = null) {
        foreach ($kinds as $kind) {
            $name = $kind['name'];

            $created_at = Carbon::now()->format('Y-m-d H:i:s');
            $data = [
                'name' => $name, 
                'parent_kind_id' => $parent_kind_id, 
                'created_at' => $created_at
            ];

            $this->insert_if_not_exists($data);

            if (array_key_exists('children', $kind)) {
                $parent_id= $this->getRow($data)->first()->id;
                $this->insert_kind($kind['children'], $parent_id);
            }
        }

        return;
    }

    private function insert_if_not_exists($data) {
        if ($this->getRow($data)->isEmpty()) {
            DB::table('kinds')->insert($data);
        }

        return;
    }

    private function getRow($data) {

        $where = array_filter($data, function ($field) {
            return !in_array($field, ['created_at']);
        }, ARRAY_FILTER_USE_KEY);

        return DB::table('kinds')->where($where)->get();
    }
}
