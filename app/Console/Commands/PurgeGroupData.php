<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class PurgeGroupData extends Command
{
    protected $signature = 'crm:purge-group-data
                            {group : The broker group ID to purge}
                            {--commit : Execute the purge (default is dry-run)}';

    protected $description = 'DESTRUCTIVE: Remove ALL applications, individuals, organisations, and marketing tags for a broker group';

    public function handle(): int
    {
        $group = Group::find($this->argument('group'));

        if (is_null($group)) {
            $this->error('Group not found.');

            return self::FAILURE;
        }

        $commit = (bool) $this->option('commit');

        if (! $commit) {
            $this->warn('Dry run — no data will be deleted. Use --commit to execute.');
        }

        $applicationCount = Application::where('group_id', $group->id)->count();
        $individualCount = Individual::withTrashed()->where('owning_broker_group_id', $group->id)->count();
        $organisationCount = Organisation::withTrashed()->where('owning_broker_group_id', $group->id)->count();
        $marketingTagCount = MarketingTag::where('owning_broker_group_id', $group->id)->count();

        $introducerGroupIds = $group->children()->where('platform', Platform::IntroducerPortal)->pluck('id');
        $introducerGroupCount = $introducerGroupIds->count();
        $introducerUserCount = $introducerGroupCount > 0
            ? User::whereIn('default_group_id', $introducerGroupIds)->count()
            : 0;

        $this->newLine();
        $this->error("  Group: {$group->name} (ID: {$group->id})  ");
        $this->newLine();
        $this->table(['Entity', 'Count'], [
            ['Applications (+ loans, people, businesses, purchases via cascade)', $applicationCount],
            ['CRM Individuals (+ marketing tag pivots via cascade)', $individualCount],
            ['CRM Organisations', $organisationCount],
            ['Marketing Tags', $marketingTagCount],
            ['Introducer Groups', $introducerGroupCount],
            ['Introducer Users', $introducerUserCount],
        ]);

        if (! $commit) {
            return self::SUCCESS;
        }

        if (! $this->confirm('THIS WILL PERMANENTLY DELETE ALL DATA FOR THIS GROUP. Are you sure?')) {
            $this->info('Purge cancelled.');

            return self::SUCCESS;
        }

        if (! $this->confirm("Type the group name to confirm: [{$group->name}]")) {
            $this->info('Purge cancelled.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($group, $introducerGroupIds) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            try {
                $this->line('  Deleting applications...');
                Application::where('group_id', $group->id)->delete();

                $this->line('  Deleting individuals...');
                Individual::withTrashed()->where('owning_broker_group_id', $group->id)->forceDelete();

                $this->line('  Deleting organisations...');
                Organisation::withTrashed()->where('owning_broker_group_id', $group->id)->forceDelete();

                $this->line('  Deleting marketing tags...');
                MarketingTag::where('owning_broker_group_id', $group->id)->delete();

                if ($introducerGroupIds->isNotEmpty()) {
                    $this->line('  Deleting introducer platform domains...');
                    PlatformDomain::whereIn('group_id', $introducerGroupIds)->delete();

                    $this->line('  Deleting introducer users...');
                    User::whereIn('default_group_id', $introducerGroupIds)->delete();

                    $this->line('  Deleting introducer groups...');
                    Group::whereIn('id', $introducerGroupIds)->delete();
                }
            } finally {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }
        });

        $this->newLine();
        $this->info('Purge completed.');

        return self::SUCCESS;
    }
}
