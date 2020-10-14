<?php

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use App\Models\Application\Group;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GroupsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // set initial created by user id to 1 (main user)

        $groupsArr = array(
            [
                'active_theme_id' 		=> 1,
                'created_by_user_id' 	=> 1,
                'name'            		=> 'Nodifi',
                'slug'            		=> 'nodifi',
                'themes' 				=> [1, 2, 3],
            ],
            [
                'active_theme_id' 		=> 2,
                'created_by_user_id' 	=> 1,
                'name'            		=> 'Nodifi Test Group A',
                'slug'            		=> 'nodifi-test-group-a',
                'themes' 				=> [1, 2],
            ],
            [
                'active_theme_id' 		=> 3,
                'created_by_user_id' 	=> 1,
                'name'            		=> 'Nodifi Test Group B',
                'slug'            		=> 'nodifi-test-group-b',
                'themes'				=> [1, 3],
            ]
        );

        $this->insert($groupsArr);
    }

    private function insert(Array $data): void
    {
        foreach ($data as $record) {
	        
	        $themes = $record['themes'];
            unset($record['themes']);
	        
	        $group = Group::updateOrCreate(
			    ['slug' => $record['slug']],
			    $record
			);
	        
	        $group->themes()->sync($themes);

        }
    }

}
