<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Laravel\Prompts\Progress;

use function Laravel\Prompts\info;
use function Laravel\Prompts\progress;

class MigrateUsersToSnowflakes extends SnowflakeMigrationCommand
{
    protected $signature = 'snowflake:migrate-users';

    protected $description = 'Migrate all users in a tenant to use Snowflake IDs';

    public function resource(): string
    {
        return 'user';
    }

    public function query(): Builder
    {
        return User::where('id', '<', $this->epochSnowflake());
    }

    public function migrate(): void
    {
        $steps = $this->query()->count();

        if ($steps === 0) {
            info('There are no users to migrate.');

            return;
        }

        progress(
            label: 'Migrating users',
            steps: $steps,
            callback: function ($_, Progress $progress) {
                $this
                    ->query()->select('id')
                    ->cursor()
                    ->each(function (User $user) use ($progress) {
                        $id = $user->getKey();
                        $snowflake = $user->newUniqueId();

                        $user->forceFill(['id' => $snowflake])->save();

                        User::where('created_by_user_id', $id)->update(['created_by_user_id' => $snowflake]);

                        $this->updateCommitmentables($id, $snowflake);
                        $this->updateSettings($id, $snowflake);

                        $this->recordMigration($id, $snowflake);

                        $progress->advance();
                    });
            });
    }

    private function updateCommitmentables(string $id, int $snowflake): void
    {
        DB::table('commitmentables')->where([
            'commitmentable_type' => 'users',
            'commitmentable_id' => $id,
        ])->update([
            'commitmentable_id' => $snowflake,
        ]);
    }

    private function updateSettings(string $id, int $snowflake): void
    {
        DB::table('user_settings')
            ->where([
                'settingable_type' => 'users',
                'settingable_id' => $id,
            ])
            ->update([
                'settingable_id' => $snowflake,
            ]);
    }
}
