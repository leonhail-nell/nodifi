<?php

namespace Database\Seeders\Tenant;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Group;
use Exception;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public string $error;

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
        return [];
    }

    private function insert(array $data): void
    {
        $this->integrityCheck($data);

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

    private function integrityCheck($groupsData): void
    {
        foreach ($groupsData as $groupData) {
            if (DataHelpers::toKebabCase($groupData['slug']) !== $groupData['slug']) {
                throw new Exception(sprintf(
                    'Error: Group slug `%s` failed integrity check. All group slugs must be kebab-case. Suggested correction: `%s`. See GroupSeeder.',
                    $groupData['slug'],
                    DataHelpers::toKebabCase($groupData['slug'])
                ));
            }
        }
    }
}
