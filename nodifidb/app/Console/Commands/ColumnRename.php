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

    private $resource;
    private $origColumns = [];
    private $newColumns = [];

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
        $this->resource = $this->argument('resource');
        $tableName = Resources::getTable($this->resource);

        $oldCols = $this->argument('from');
        $newCols = $this->argument('to');

        $this->origColumns = explode(',', $oldCols);
        $this->newColumns = explode(',', $newCols);

        $tenant = $this->option('tenants');

        if (count($this->origColumns) != count($this->newColumns)) {
            Console::alert('Old and New Columns Count does not match.');
            die();
        }

        // 1) Creates and runs  migration file to update the column(s) and the fields table
        $this->createRunRenameMigration($tableName, $oldCols, $newCols, $tenant);

        // 2) Edit resource validator rules data file
        $this->updateResourceValidator();

        // 3) Edit Factory
        $this->updateResourceFactory();

        // 3) Edit Model
        $this->updateResourceModel();

        // 4) Edit Strict Rule Seeeder // TODO: Add this when branch with strict rules have been merged
        // $this->updateResourceValidator();

        // 5) Manual update of jsonapi-schema
        // TODO: Ask Dave if we can have a single source of truth for the fields in jsonapi-v1-schema and move those to their respective models
        Console::alert("\nPlease update jsonapi-v1-schema.php.");

        $this->info("\n" . Resources::getClass($this->resource, true) . " columns succesfully renamed. Please commit and push changes after checking.");

        for($idx = 0; $idx < count($this->origColumns); $idx++) {
            Console::info("[$tableName] {$this->origColumns[$idx]} => {$this->newColumns[$idx]}");
        }
    }

    private function createRunRenameMigration($tableName, $oldCols, $newCols, $tenant)
    {
        $this->initalizeTenancy($tenant);

        $name = "{$this->resource}_rename_columns";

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

    private function updateResourceValidator()
    {
        $path = 'database\\seeds\\data\\validators';

        $model = Resources::getClass($this->resource, true);
        $fileName = $model . 'Validators';

        $emptyAlertFn = function() use ($fileName) {
            Console::info("Validator data file [$fileName] not found. Skipping file update.");
            Console::info("Naming convention is [#][validatorName].php. It searches the file that contains the name above.\n");
        };

        $this->updateRelatedFile($path, $fileName, $emptyAlertFn);
    }

    private function updateResourceFactory()
    {
        $path = 'database\\factories';

        $model = Resources::getClass($this->resource, true);
        $fileName = $model . 'Factory';

        $emptyAlertFn = function() use ($fileName) {
            Console::info("Resource factory [$fileName] not found. Skipping file update.");
        };

        $this->updateRelatedFile($path, $fileName, $emptyAlertFn);
    }

    private function updateResourceModel($path = '')
    {
        $path = "app\\Models";

        $model = Resources::getClass($this->resource, true);

        $emptyAlertFn = function() use ($model) {
            Console::info("Resource model [$model] not found. Skipping file update.");
        };

        $this->updateRelatedFile($path, $model, $emptyAlertFn);
    }

    private function updateRelatedFile($filePath, $fileName, $emptyAlertFn)
    {
        $file = $this->getFile($filePath, $fileName);

        if (empty($file)) {
            $emptyAlertFn(); return;
        }

        $filePath = base_path($file);
        $fileString = file_get_contents($filePath);

        // Edit the file. Update field references
        for($idx = 0; $idx < count($this->origColumns); $idx++) {
            $fileString = str_replace("'{$this->origColumns[$idx]}'", "'{$this->newColumns[$idx]}'", $fileString);
        }

        // Apply edits
        $fileStream = fopen($filePath, 'w');

        fwrite($fileStream, $fileString);
        fclose($fileStream);

        Console::warning("\n$filePath has been modified. Please check.");
    }

    // recursive
    private function getFile($filePath, $fileName)
    {
        $path = base_path($filePath);
        $files = scandir($path);

        // remove current and parent directories
        $files = array_diff($files, array('.', '..'));

        $nestedFile = null;

        foreach($files as $file)
        {
            $dir = "$filePath\\$file";

            if (is_dir(base_path($dir))) {
                if ($nestedFile = $this->getFile($dir, $fileName)) {
                    return $nestedFile;
                }
            }

            if (strpos($file, $fileName) !== false) {
                return $dir;
            }
        }
    }
}
