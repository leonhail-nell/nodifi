<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Jobs\MigrateTenantGroup;
use App\Models\Application\Group;
use App\Models\Application\Theme;
use App\Tenant;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

use function Laravel\Prompts\error;
use function Laravel\Prompts\select;

class MigrateGroupToTenant extends Command
{
    use InteractsWithTenants;

    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tenants:migrate-group {--source=  : The ID of the tenant to migrate from}
                                                  {--target=  : The ID of the tenant to migrate to}
                                                  {--theme=   : The slug of the theme to use for the group}
                                                  {--exclude= : Provide a comma-separated list of Group IDs to skip}
                                                  {--limit=   : If specified, migrate no more than the given number of groups}
                                                  {--group=   : If specified, migrate only the given group ID}';

    /**
     * The console command description.
     */
    protected $description = 'Migrate a tenant group, its users, and all its application data to another tenant.';

    protected Tenant $source;

    protected Tenant $target;

    protected Group $group;

    protected Theme $theme;

    protected array $users;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->source = $this->askForTenant('Which tenant are you moving the group from?', $this->option('source'));
        $this->target = $this->askForTenant('Which tenant are you moving the group to?', $this->option('target'));

        if ($this->source->is($this->target)) {
            error('Source and target cannot be the same tenant.');

            return static::INVALID;
        }

        // We need to unguard models in order to preserve IDs when moving records between tenants
        Model::unguard();

        // Don't fire any events; no side effects please
        $exclusions = array_filter(explode(',', $this->option('exclude') ?: '') ?: []);

        $groups = $this->source->run(fn () => Group::with([
            'organisation',
            'activeTheme',
            'activeEmailTheme',
        ])
            ->unless(empty($exclusions), fn (Builder $query) => $query->whereNotIn('id', $exclusions))
            ->when($this->option('limit'), fn (Builder $query, $limit) => $query->limit($limit))
            ->when($this->option('group'), fn (Builder $query, $group) => $query->where('id', $group))
            ->get());

        $groups->each(function (Group $group) {
            // Flush the observed users on each iteration to prevent the map getting out of hand
            $this->users = [];
            $this->group = $group;

            $theme = $this->target->run(function () {
                if ($theme = Theme::firstWhere('slug', $this->option('theme'))) {
                    return $theme;
                }

                return $this->target->run(fn () => Theme::find(select(
                    label: 'Which theme should the group use as its default?',
                    options: array_filter(($this->group->activeTheme?->pluck('name', 'id')->all() ?: []) + Theme::pluck('name', 'id')->all()),
                    hint: 'Leave blank for tenant default',
                )) ?: $this->defaultTheme());
            });

            MigrateTenantGroup::dispatch(
                source: $this->source,
                target: $this->target,
                // We need to pass the group and theme ID so as to not have Laravel rehydrate
                // models using the `tenant` config, which doesn't exist at construct time.
                groupId: $group->id,
                themeId: $theme->id,
            )->onQueue('migration');
        });

        return static::SUCCESS;
    }

    private function defaultTheme(): Theme
    {
        return $this->target->run(fn () => Theme::firstWhere('slug', match ($this->source->name) {
            'Loan Market' => 'loan-market-c',
            default => 'lmg',
        }));
    }
}
