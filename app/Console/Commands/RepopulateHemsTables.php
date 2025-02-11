<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Central\HemFamilySituation;
use App\Models\Central\HemLenderFamilySituation;
use App\Models\Central\HemLenderScaleCriteria;
use App\Models\Central\HemScaleCategory;
use App\Models\Central\HemServiceability;
use App\Models\Central\Lender;
use Database\Seeders\HemsLendersSeeder;
use Database\Seeders\HemsTableSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class RepopulateHemsTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hems:populate-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Drop any existing, then re-seed, HEMS table data.';

    public function handle(): int
    {
        if (app()->isProduction()) {
            $this->error('This command can only be run in a non-production environment');

            return self::FAILURE;
        }

        $this->flushTables();
        $this->seedTables();

        return self::SUCCESS;
    }

    private function flushTables(): void
    {
        $this->info('Flushing existing tables...');

        foreach ([
            HemServiceability::class,
            HemLenderFamilySituation::class,
            HemLenderScaleCriteria::class,
            HemScaleCategory::class,
            HemFamilySituation::class,
            Lender::class,
        ] as $model) {
            /** @var \Illuminate\Database\Eloquent\Model */
            $model = new $model();

            $this->info("Flushing {$model->getTable()}...");

            $model::query()->delete();

            DB::statement("alter table `{$model->getTable()}` auto_increment=1");
        }
    }

    private function seedTables(): void
    {
        Artisan::call('db:seed', [
            '--class' => HemsLendersSeeder::class,
            '--force' => true,
        ]);

        Artisan::call('db:seed', [
            '--class' => HemsTableSeeder::class,
            '--force' => true,
        ]);
    }
}
