<?php

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use App\Models\Application\Group;
use Illuminate\Support\Facades\DB;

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
                'active_theme_id' => 1,
                'created_by_user_id' => 1,
                'name'            => 'Nodifi',
                'themes' => [1, 2, 3],
            ],
            [
                'active_theme_id' => 2,
                'created_by_user_id' => 1,
                'name'            => 'Nodifi Test Group A',
                'themes' => [1, 2],
            ],
            [
                'active_theme_id' => 3,
                'created_by_user_id' => 1,
                'name'            => 'Nodifi Test Group B',
                'themes' => [1, 3],
            ]
        );

        $this->insert($groupsArr);
    }

    private function insert(Array $data): void
    {
        foreach ($data as $record) {
            $record['slug'] = strtolower(str_replace(' ','-',$record['name']));
            $themes = $record['themes'];
            unset($record['themes']);
            $group = $this->insertIfNotExisting($record);

            foreach($themes as $id) {
                $group->themes()->save(Resources::getClass('themes')::find($id));
            }
        }
    }

    private function insertIfNotExisting(array $data) {
        $group = $this->getRow($data);
        if ($group->isEmpty()) {
            $group = Group::create($data);
        }

        return $group;
    }

    private function getRow(array $data): Illuminate\Support\Collection {

        $where = array_filter($data, function ($group) {
            return !in_array($group, ['created_at','updated_at']);
        }, ARRAY_FILTER_USE_KEY);

        return DB::table('groups')->where($where)->get();
    }
}
