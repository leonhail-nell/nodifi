<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Application\Group;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Prompts\Progress;

use function Laravel\Prompts\info;
use function Laravel\Prompts\progress;

class MigrateGroupsToSnowflakes extends SnowflakeMigrationCommand
{
    protected $signature = 'snowflake:migrate-groups';

    protected $description = 'Migrate all groups in a tenant to use Snowflake IDs';

    public function resource(): string
    {
        return 'group';
    }

    public function query(): Builder
    {
        return Group::where('id', '<', $this->epochSnowflake());
    }

    public function migrate(): void
    {
        $steps = $this->query()->count();

        if ($steps === 0) {
            info('There are no groups to migrate.');

            return;
        }

        progress(
            label: 'Migrating groups',
            steps: $steps,
            callback: function ($_, Progress $progress) {
                $this
                    ->query()->select('id')
                    ->cursor()
                    ->each(function (Group $group) use ($progress) {
                        $id = $group->getKey();
                        $snowflake = $group->newUniqueId();

                        $group->forceFill(['id' => $snowflake])->save();

                        Group::where('parent_id', $id)->update(['parent_id' => $snowflake]);

                        $this->recordMigration($id, $snowflake);

                        $progress->advance();
                    });
            });
    }
}
