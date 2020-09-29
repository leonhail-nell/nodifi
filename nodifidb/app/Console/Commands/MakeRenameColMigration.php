<?php

namespace App\Console\Commands;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Console\GeneratorCommand;
use Illuminate\Support\Str;

class MakeRenameColMigration extends GeneratorCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $signature = 'make:migration-rename
        {name : name of migration file}
        {resource : resource name}
        {from : old column name(s) to be replaced - comma-delimited for multiple}
        {to : new column column name(s) - comma-delimited for multiple}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new migration file to rename columns';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Migration';

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
		return  app_path() . '/Console/Commands/Stubs/migrations/rename-columns.stub';
    }

    /**
     * Build the class with the given name.
     *
     * @param  string  $name
     * @return string
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    protected function buildClass($name)
    {
        $stub = $this->files->get($this->getStub());

        return $this->populateStub($name, $stub);
    }

    /**
     * Replace the class name for the given stub.
     *
     * @param  string  $stub
     * @param  string  $name
     * @return string
     */
    protected function replaceClass($stub, $name)
    {
        $class = str_replace($this->getNamespace($name).'\\', '', $name);

        // copy standard class naming convetion of migration files
        $class = str_replace('_', '', ucwords($class, '_'));

        return str_replace('DummyClass', $class, $stub);
    }

    /**
     * Get the destination class path.
     *
     * @param  string  $name
     * @return string
     */
    protected function getPath($name)
    {
        $name = Str::replaceFirst($this->rootNamespace(), '', $name);

        $this->formatName($name);

        return base_path('database').str_replace('\\', '/', $name).'.php';
    }

    private function formatName(&$name)
    {
        // ADD Date prefix to filename to follow standard migration naming conventions
        $nameArr = explode('\\', $name);
        $nameArr[count($nameArr) - 1] = date('Y_m_d_His').'_'.$nameArr[count($nameArr) - 1];
        $name = implode('\\', $nameArr);
    }

    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace.'\migrations\tenant';
    }

    /**
     * Get the root namespace for the class.
     *
     * @return string
     */
    protected function rootNamespace()
    {
        return 'Database';
    }

    /**
     * * -------------------------------------------------------------------------------------------------------
     * * HELPERS
     * * -------------------------------------------------------------------------------------------------------
     */

    /**
     * Populate the place-holders in the migration stub.
     *
     * @param  string  $name
     * @param  string  $stub
     * @param  string|null  $table
     * @return string
     */
    protected function populateStub($name, $stub)
    {
        $stub = $this->replaceNamespace($stub, $name)->replaceClass($stub, $name);

        $resource = $this->argument('resource');

        $ogColsArr = explode(',', $this->argument('from'));
        $newColsArr = explode(',', $this->argument('to'));

        $this->validateCols($ogColsArr, $newColsArr);

        // replace table
        $tableName = Resources::getTable($resource);
        $stub = str_replace('DummyTable', $tableName, $stub);

        // generate rename codes
        $stub = str_replace(
            ['DummyRenameCols', 'DummyRollbackCols'],
            $this->generateRenameCode($ogColsArr, $newColsArr),
            $stub
        );

        // generate method args
        $stub = str_replace(
            ['DummyOgCols', 'DummyNewCols', 'DummyResource'],
            [json_encode($ogColsArr), json_encode($newColsArr), $resource],
            $stub
        );

        // replace the two stubs with the generated string[]
        return $stub;
    }

    private function generateRenameCode($ogColsArr, $newColsArr)
    {
        $renameColumns = '';
        $rollbackRename = '';

        $count = count($ogColsArr);

        for($idx = 0; $idx < $count; $idx++)
        {
            $from = $ogColsArr[$idx];
            $to = $newColsArr[$idx];

            $br = "\n\t\t\t";

            $renameColumns .= '$table->' . "renameColumn('$from', '$to');";
            $rollbackRename .= '$table->' . "renameColumn('$to', '$from');";

            if ($idx < $count - 1) {
                $renameColumns .= $br;
                $rollbackRename .= $br;
            }
        }

        return [$renameColumns, $rollbackRename];
    }

    private function validateCols($ogColsArr, $newColsArr)
    {
        $resource = $this->argument('resource');

        // 1 - check if columns to be renamed has the same count as the new columns
        if (count($ogColsArr) != count($newColsArr)) {
            Console::alert('Old and New Columns Count does not match.');
            die();
        }

        // 2 - check if the columns to be renamed exists in the table
        $columns = Resources::getTableColumns($resource);
        $nonExistingCols = array_filter($ogColsArr, function($col) use ($columns) {
            return !in_array($col, $columns);
        });

        if (!empty($nonExistingCols))
        {
            Console::alert("The following columns don't exist in $resource Table.");
            Console::info("Check input. Check table's structure.");
            Console::info(json_encode($nonExistingCols, JSON_PRETTY_PRINT));
            die();
        }

        // 3 - check if the columns to be renamed exists in Fields table
        $fields = Resources::getClass('fields');
        $nonExistingCols = array_filter($ogColsArr, function($col) use ($fields, $resource)
        {
            $field = $fields::where('record_type', $resource)
                ->where('name', $col)
                ->first();

            return empty($field);
        });

        if (!empty($nonExistingCols))
        {
            Console::alert("The following columns don't exist in Fields Table.");
            Console::info("Check input. Check fields table. You might need to rerun FieldsTableSeeder in tenant");
            Console::info(json_encode($nonExistingCols, JSON_PRETTY_PRINT));
            die();
        }
    }
}
