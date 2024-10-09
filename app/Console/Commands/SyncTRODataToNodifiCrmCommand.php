<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Laravel\Prompts\Progress;
use RuntimeException;
use Tenancy;

use function Laravel\Prompts\info;
use function Laravel\Prompts\progress;

final class SyncTRODataToNodifiCrmCommand extends Command
{
    use InteractsWithTenants;

    protected $signature = 'report:sync-tro-data {--tenant=      : The tenant to run against. By default, this will run against the App tenant}
                                                 {--group=       : The group ID to find all Applications for}
                                                 {--application= : Sync a specific Application}
                                                 {--commit       : Whether or not to dispatch the Job e.g. true}
                                                 {--async        : Should the Jobs be dispatched asynchronously? e.g. true}';

    protected $description = 'Command to sync TRO reporting data to NodifiCRM for a single Application or all Applications owned by a Group';

    public function handle()
    {
        $tenant = $this->option('tenant');
        $group = $this->option('group');
        $application = $this->option('application');
        $commit = $this->option('commit') ?: false;
        $async = $this->option('async') ?: false;

        if (is_null($tenant = Tenancy::find($tenant))) {
            $tenant = $this->askForTenant('Which tenant does the group/application belong to?');
        }

        $tenant->run(function () use ($commit, $async, $group, $application) {
            match (true) {
                filled($application) => $this->handleSyncingIndividualApplication(Application::findOrFail($application), $commit, $async),
                filled($group) => $this->handleSyncingAllApplicationsForGroup(Group::findOrFail($group), $commit, $async),
                default => throw new RuntimeException()
            };
        });

        info('Completed');

        return Command::SUCCESS;
    }

    protected function handleSyncingIndividualApplication(Application $application, bool $commit, bool $async): void
    {
        $this->syncTro($application, $commit, $async);
    }

    protected function handleSyncingAllApplicationsForGroup(Group $group, bool $commit, bool $async): void
    {
        progress(
            label: 'Syncing TROs',
            steps: Application::where('group_id', $group->id)->count(),
            callback: function (int $step, Progress $progress) use ($commit, $async, $group) {
                Application::where('group_id', $group->id)
                    ->chunk(50, function (Collection $application) use ($progress, $commit, $async) {
                        $application->each(function (Application $application) use ($progress, $commit, $async) {
                            $progress->label(sprintf('Syncing TRO for Application `%s` %s.....', $application->id, $async ? 'asynchronously' : 'synchronously'));

                            $this->syncTro($application, $commit, $async);
                        });
                    });
            }
        );
    }

    private function syncTro(Application $application, bool $commit, bool $async): void
    {
        if ($commit) {
            $async
                ? SyncTRODataToNodifiCrm::dispatch($application)
                : SyncTRODataToNodifiCrm::dispatchSync($application);
        }
    }
}
