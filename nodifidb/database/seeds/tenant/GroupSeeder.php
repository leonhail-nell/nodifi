<?php

namespace Database\Seeds\Tenant;

use App\Models\Application\Group;
use Illuminate\Database\Seeder;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\Resources;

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
    	if (!$this->integrityCheck($data)) {
			throw new \Exception($this->error);
    	}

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

       // integrityCheck - theme names must be kebab-case (aside from consistency concerns, they are used as directory names by the Flex App client)

    private function integrityCheck($groupsData)
    {
        foreach ($groupsData as $groupData) {

            if (DataHelpers::toKebabCase($groupData['slug']) !== $groupData['slug']) {

                $this->error =  "Error: Group slug '" . $groupData['slug'] . "' failed integrity check. All group slugs must be kebab-case. Suggested correction: '" . DataHelpers::toKebabCase($groupData['slug']) . "'. See GroupSeeder.";

                return false;
            }
        }

        return true;
    }
}
