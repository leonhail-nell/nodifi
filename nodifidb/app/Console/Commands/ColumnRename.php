<?php

namespace App\Console\Commands;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ColumnRename extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
     // TODO: Will we run migrations in all tenants?
    protected $signature = 'column:rename
        {resource : the resource name}
        {from : column(s) to be renamed FROM - comma-delimited for multiple}
        {to : column(s) to be renamed TO - comma-delimited for multiple}
        {--tenants= : tenantid to run migrations in}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "
        1) Creates and runs a migration file to update the column(s) and the fields table
        2) Edits name in resource validator rules data file
    ";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $resource = $this->argument('resource');
        $tableName = Resources::getTable($resource);

        $oldCols = $this->argument('from');
        $newCols = $this->argument('to');

        $oldColsArr = explode(',', $oldCols);
        $newColsArr = explode(',', $newCols);

        $tenant = $this->option('tenants');

        if (count($oldColsArr) != count($newColsArr)) {
            Console::alert('Old and New Columns Count does not match.');
            die();
        }

        // // 1) Creates and runs a migration file to update the column(s) and the fields table
        // $this->createRunRenameMigration($resource, $tableName, $oldCols, $newCols, $tenant);

        // 2) Edits name in resource validator rules data file
        $this->updateValidatorRulesFile($resource, $oldColsArr, $newColsArr);

        $this->info(Resources::getClass($resource, true) . " columns succesfully renamed. Please commit and push changes.");

        for($idx = 0; $idx < count($oldColsArr); $idx++) {
            Console::info("[$tableName] $oldColsArr[$idx] => $newColsArr[$idx]");
        }
    }

    private function createRunRenameMigration($resource, $tableName, $oldCols, $newCols, $tenant)
    {
        $this->initalizeTenancy($tenant);

        $name = "{$resource}_rename_columns";

        Artisan::call("make:migration-rename $name $tableName $oldCols $newCols");

        if ($tenant) {
            Artisan::call('tenants:migrate', ['--tenants' => $tenant]);
        } else {
            Artisan::call('tenants:migrate');
        }
    }

    private function initalizeTenancy($tenant) {
        $tenant = tenancy()->find($tenant);
        tenancy()->initialize($tenant);
    }

    private function updateValidatorRulesFile($resource, $oldColsArr, $newColsArr)
    {
        $path = base_path('database\\seeds\\data\\validators');
        $dir = scandir($path);

        $model = Resources::getClass($resource, true);
        $validatorName = $model . 'Validators';

        $validatorFile = array_filter($dir, function($file) use ($validatorName) {
            return (strpos($file, $validatorName) !== false);
        });
        $validatorFile = array_pop($validatorFile);

        if (empty($validatorFile)) {
            Console::info("Validator data file [$validatorName] not found. Skipping file update.");
            Console::info("Naming convention is [#][validatorName].php. It searches the file that contains the name above.\n");
            return;
        }

        $file = file_get_contents($path . '\\'. $validatorFile);

        // Edit the file. Update field references
        for($idx = 0; $idx < count($oldColsArr); $idx++) {
            $file = str_replace($oldColsArr[$idx], $newColsArr[$idx], $file);
        }

        // Apply edits
        $fileStream = fopen($path . '\\'. $validatorFile, 'w');

        fwrite($fileStream, $file);
        fclose($fileStream);
    }
}
