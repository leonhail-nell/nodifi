<?php
namespace App\Libraries;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Process\Process;
use ZipArchive;

/**
 * This class is a handler for all nodifi 
 * added database commands. Each script
 * varies depending on the database connection.
 */
class NodifiDBHelperCommand 
{
    private $driver = '';
    private $errorMessage = '';
    private $config = [];

    public function __construct(string $driver = null)
    {
        $this->driver = $driver ?? env('DB_CONNECTION');
    }


    /**
     * this will get the config for databse import/export
     */
    public function getConfig() {
        // lets make sure to clear cache to always get env values
        Artisan::call('config:clear'); 
        $this->config = [
            'environment'    => env('APP_ENV'),
            'dbPrefix'       => env('TENANT_DATABASE_PREFIX'),
            'driver'         => env('DB_CONNECTION'),
            'limit'          => !empty(env('DATABASE_EXPORT_LIMIT_SIZE')) ? env('DATABASE_EXPORT_LIMIT_SIZE') : 200,
            'path'           => !empty(env('DATABASE_EXPORT_PATH')) ? env('DATABASE_EXPORT_PATH') :  join(DIRECTORY_SEPARATOR, [storage_path(), 'tenant', '{domain}', 'database', 'exports'] ),
            'password'       => env('DB_PASSWORD') ,
            'username'       => env('DB_USERNAME'),
            'host'           => env('DB_HOST'),
            'script_timeout' => !empty(env('DATABASE_EXECUTION_LIMIT')) ? env('DATABASE_EXECUTION_LIMIT') : 999999999
        ];

        return $this->config ;
    }

        /**
     * run the command
     */
    public function run($commanScript) {
        $process = new Process($commanScript);
		$process->setTimeout($this->config['script_timeout']); 
		$process->run();

        if ($process->isSuccessful())
		{
			return true;
		}
		else
		{
            $this->errorMessage =  $process->getErrorOutput();
            return false;
		}
    }

    /**
     * Handles the truncate table
     * Proceedure may vary depending on driver
     */
    public function truncateTables($args = []) {

        if ($this->driver == 'mysql') {
            DB::statement('SET foreign_key_checks=0');
            $dbTables = DB::select('SELECT TABLE_NAME as "table_name" FROM information_schema.tables WHERE table_schema = "' . $args['database'] . '"');
            foreach($dbTables as $table) {
                DB::statement('TRUNCATE TABLE `'. $args['database'] .'`.'. $table->table_name);
            }
            return true;
        }

        return false;
    }


    /**
     * execute database size
     */
    public function getDatabseSize($database = '') {
        if (strtolower($this->driver) == 'mysql') {
            $rec =  DB::select('SELECT SUM(ROUND(((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024), 2)) AS "size"  FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ?', [$database]);
            // make sure it has value           
            if (empty($rec)) {
                return;
            }

            return $rec[0]->size;
        }
    }

    /**
     * Query if database exists
     */
    public function isDatabaseExist($database = '') {

        if (strtolower($this->driver) == 'mysql') {
            $rec =  DB::select('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME =  ?', [$database]);
            return !empty($rec);
        }
    }

    /**
     * this will jsut dump sql
     */
    public function executeDump($args = []) {
        if (strtolower($this->driver) == 'mysql') {
            $dumpFile =  $args['path'] . DIRECTORY_SEPARATOR . $args['filename'] ;
            $command = sprintf('mysqldump --user=%s --password=%s --host=%s %s > %s',
                escapeshellarg($args['username']),
                escapeshellarg($args['password']),
                escapeshellarg($args['host']),
                escapeshellarg($args['database']),
                escapeshellarg($dumpFile)
            );
            
            return $this->run($command);
        }

        return false;
    }

    /**
     * Check if zip php ext is installed
     */
    private function hasZipLibary() {
         try {
            $zip = new ZipArchive;
            return true;
        } catch(\Throwable $e) {
            return false;
        }
    }


    /**
     * Execute dump script and zip
     */
    public function executeDumpAndZip($args = []) {
        // lets check if zip archive is install and php ext-zip is enabled
        if (!$this->hasZipLibary()) {
            $this->errorMessage = 'php ext-zip is not installed please run composer update';
            return false;
        }

        // execute dump
        if (!$this->executeDump($args)) {
            return false;
        }

        // lets zip the dump file
        $zip = new ZipArchive;
        $dumpFile =  $args['path'] . DIRECTORY_SEPARATOR . $args['filename'] ;
        $zipFile = $dumpFile . '.zip';
        if ($zip->open($zipFile, ZipArchive::CREATE) === TRUE) {
            $zip->addFile($dumpFile, $args['filename']);  
            $zip->close();
            // lers remove dump file
            @unlink($dumpFile);
            return true;
        }

        return false;
    }

    /**
     * Unzipped file and import to dataabase
     */
    public function executeUnzipImport($args = []) {
        // lets check if zip archive is install and php ext-zip is enabled
        if (!$this->hasZipLibary()) {
            $this->errorMessage = 'php ext-zip is not installed. Please check package dependencies';
            return false;
        }

        // lets start unzipping
        $zip = new ZipArchive;

        if ($zip->open($args['fullpath']) !== TRUE) {
            $this->errorMessage = 'Unable to open zip file';
            return false;
        }

        $zip->extractTo($args['path']);
        $zip->close();

        $extractedFile = str_replace('.zip', '', $args['fullpath']);

        // lets execut dump
        if(!$this->executeImport($args)) {
            @unlink($extractedFile);
            return false;
        }

        @unlink($extractedFile);
        return true;
    }

     /**
     * Execute import script
     */
    public function executeImport($args = []) {
        if (strtolower($this->driver) == 'mysql') {

            // just to make sure to empty tables though sql dump has drop tables already
            DB::statement('SET foreign_key_checks=0');
            $dbTables = DB::select('SELECT TABLE_NAME as "table_name" FROM information_schema.tables WHERE table_schema = "' . $args['database'] . '"');
            foreach($dbTables as $table) {
                DB::statement('TRUNCATE TABLE `'. $args['database'] .'`.'. $table->table_name);
            }
            
            $extractedFile = str_replace('.zip', '', $args['fullpath']);
            $command = sprintf('mysql --user=%s --password=%s --host=%s %s < %s',
                escapeshellarg($args['username']),
                escapeshellarg($args['password']),
                escapeshellarg($args['host']),
                escapeshellarg($args['database']),
                escapeshellarg($extractedFile)
            );
            
            return $this->run($command);
            // put back checks
            DB::statement('SET foreign_key_checks=1');

            return true;
        }
                
        return false;
    }


    /**
     * script for getting domains
     */
    public function getTenantDomain($tenantGuid) {
        $dt        = DB::connection('central')->select('select domain from domains where tenant_id = "' . $tenantGuid . '"');
        return empty($dt) ? null : explode('.', $dt[0]->domain)[0];
    }

    /**
     * just return  the error
     */
    public function getError() {
        return  $this->errorMessage;
    }

}