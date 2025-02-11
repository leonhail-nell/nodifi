<?php

declare(strict_types=1);

namespace App\Console\Commands\Tenants;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Database\Console\DumpCommand;
use Symfony\Component\Console\Attribute\AsCommand;

use function Laravel\Prompts\info;
use function Laravel\Prompts\select;

/**
 * Dumps the schema of the tenant database.
 *
 * Backport into archtechx/tenancy v-3.x of the `migrate:dump` command from Tenancy v-4.x.
 *
 * @see https://github.com/archtechx/tenancy/pull/807
 * @see https://gist.github.com/massiws/03867e2be58b907f612527008af2e8ec
 */
#[AsCommand(name: 'tenants:schema-dump')]
class TenantDumpCommand extends DumpCommand
{
    protected $signature = 'tenants:schema-dump {--database= : The database connection to use}
                                                {--path= : The path to save the schema dump}
                                                {--prune : Delete all existing migration files}';

    public function handle(ConnectionResolverInterface $connections, Dispatcher $dispatcher): int
    {
        // We never want to prune the existing migrations
        $this->input->setOption('prune', false);

        if (blank($this->option('path'))) {
            $this->input->setOption('path', config('tenancy.migration_parameters.--schema-path'));
        }

        // We only dump the schema for the first tenant as all tenants should identical
        /** @var \App\Tenant $tenant */
        $tenant = tenancy()->query()->find(select(
            label: 'Which tenant would you like to dump from?',
            options: tenancy()->query()->get()->pluck('name', 'id'),
            default: tenancy()->query()->value('id'),
        ));

        info("Dumping schema for tenant {$tenant->name}: [{$tenant->id}]");

        $tenant->run(fn () => parent::handle($connections, $dispatcher));

        return static::SUCCESS;
    }
}
