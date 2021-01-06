<?php

namespace Database\Seeds\Tenant;

use App\Models\Application\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // set initial created by user id to 1 (main user)
        $this->insert($this->data());
    }

    protected function data(): array
    {
        return array();
    }

    private function insert(array $data): void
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
