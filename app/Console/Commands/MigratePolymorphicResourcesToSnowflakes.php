<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Prompts\Progress;

use function Laravel\Prompts\info;
use function Laravel\Prompts\progress;

class MigratePolymorphicResourcesToSnowflakes extends SnowflakeMigrationCommand
{
    protected $signature = 'snowflake:migrate-polymorphics';

    protected $description = 'Migrate all polymorphic FAM resources in a tenant to use Snowflake IDs';

    private $resource = 'businesses';

    private $query;

    public function resource(): string
    {
        return $this->resource;
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function migrate(): void
    {
        foreach ([
            Business::class => 'businesses',
            Expense::class => 'expenses',
            Income::class => 'incomes',
            Liability::class => 'liabilities',
            Person::class => 'people',
        ] as $model => $modelable) {
            // We need to reset the resource and audit path on each iteration here otherwise
            // we will end up recording all ID changes for all resources in a single file.
            $this->resource = ($resource = Str::of($modelable)->lower())->toString();

            $this->query = $model::where('id', '<', $this->epochSnowflake());

            $this->ensureAuditPathExists();

            $steps = $this->query()->count();

            if ($steps === 0) {
                info("There are no {$resource->plural()} to migrate");

                continue;
            }

            progress(
                label: "Migrating {$resource->plural()}",
                steps: $steps,
                callback: function ($_, Progress $progress) use ($modelable) {
                    $this
                        ->query()->select('id')
                        ->cursor()
                        ->each(function (Model $model) use ($progress, $modelable) {
                            $id = $model->getKey();

                            // This is always an integer but the base model we hint returns null on its implementation
                            $snowflake = (int) $model->newUniqueId();

                            $model->forceFill(['id' => $snowflake])->save();

                            $this->updateResourceables($modelable, $id, $snowflake);

                            $this->updatePartable('parent', $modelable, $id, $snowflake);
                            $this->updatePartable('child', $modelable, $id, $snowflake);

                            $this->recordMigration($id, $snowflake);

                            $progress->advance();
                        });
                });
        }
    }

    private function updateResourceables($modelable, $id, $snowflake): void
    {
        foreach ([
            'address',
            'asset',
            'commitment',
            'expense',
            'income',
            'liability',
        ] as $resource) {
            DB::table("{$resource}ables")
                ->where([
                    "{$resource}able_type" => $modelable,
                    "{$resource}able_id" => $id,
                ])
                ->update([
                    "{$resource}able_id" => $snowflake,
                ]);
        }
    }

    private function updatePartable($type, $modelable, $id, $snowflake): void
    {
        Part::where([
            "{$type}_partable_type" => $modelable,
            "{$type}_partable_id" => $id,
        ])->update([
            "{$type}_partable_id" => $snowflake,
        ]);
    }
}
