<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Application\Application;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Prompts\Progress;

use function Laravel\Prompts\info;
use function Laravel\Prompts\progress;

class MigrateApplicationsToSnowflakes extends SnowflakeMigrationCommand
{
    protected $signature = 'snowflake:migrate-applications';

    protected $description = 'Migrate all applications in a tenant to use Snowflake IDs';

    public function resource(): string
    {
        return 'application';
    }

    public function query(): Builder
    {
        return Application::where('id', '<', $this->epochSnowflake());
    }

    public function migrate(): void
    {
        $steps = $this->query()->count();

        if ($steps === 0) {
            info('There are no applications to migrate');

            return;
        }

        progress(
            label: 'Migrating applications',
            steps: $steps,
            callback: function ($_, Progress $progress) {
                $this
                    ->query()->select('id')
                    ->cursor()
                    ->each(function (Application $application) use ($progress) {
                        $id = $application->getKey();
                        $snowflake = $application->newUniqueId();

                        $application->forceFill(['id' => $snowflake])->save();

                        Application::where('source_application_id', $id)->update([
                            'source_application_id' => $snowflake,
                        ]);

                        $this->recordMigration($id, $snowflake);

                        $progress->advance();
                    });
            });
    }
}
