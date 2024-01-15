<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Tenant;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use function Laravel\Prompts\intro;
use function Laravel\Prompts\outro;

abstract class SnowflakeMigrationCommand extends Command
{
    use InteractsWithTenants;
    use InteractsWithTime;

    abstract public function migrate(): void;

    abstract public function query(): Builder;

    abstract public function resource(): string;

    public function handle()
    {
        $this
            ->askForTenant('Which tenant should we migrate resources for?')
            ->run(function (Tenant $tenant) {
                intro("Preparing to migrate resources for {$tenant->name}...");

                $this->ensureAuditPathExists();

                $this->migrate();

                outro('Done!');
            });
    }

    protected function auditPath(): string
    {
        $resource = Str::of($this->resource())->lower()->plural();

        return "snowflakes/{$resource}.csv";
    }

    protected function ensureAuditPathExists(): void
    {
        if (Storage::directoryMissing('snowflakes')) {
            Storage::makeDirectory('snowflakes');
        }

        if (Storage::fileMissing($this->auditPath())) {
            Storage::put($this->auditPath(), '');
        }
    }

    protected function epochSnowflake(): int
    {
        return 135000000000000000;
    }

    protected function recordMigration(string $id, int $snowflake): void
    {
        Storage::append($this->auditPath(), implode(', ', [
            $id,
            $snowflake,
        ]).PHP_EOL);
    }
}
