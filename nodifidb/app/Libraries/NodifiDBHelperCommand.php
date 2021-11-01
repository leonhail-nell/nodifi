<?php
namespace App\Libraries;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;


/**
 * This class is a handler for all nodifi 
 * added database commands. Each script
 * varies depending on the database connection.
 */
class NodifiDBHelperCommand 
{
    private $driver = '';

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
        return [
            'environment' => env('APP_ENV'),
            'dbPrefix'    => env('TENANT_DATABASE_PREFIX'),
            'driver'      => env('DB_CONNECTION'),
            'limit'       => env('DATABASE_EXPORT_LIMIT_SIZE') ?? 200,
            'path'        => env('DATABASE_EXPORT_PATH') ??  join(DIRECTORY_SEPARATOR, [storage_path(), 'tenant', '{domain}', 'database', 'exports'] ),
            'password'    => env('DB_PASSWORD') ,
            'username'    => env('DB_USERNAME'),
            'host'        => env('DB_HOST') 
        ];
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
     * Execute dump script
     */
    public function executeDump($args = []) {
        if (strtolower($this->driver) == 'mysql') {
            $compressCommand = '';

            if(!empty($args['compress']))
                $compressCommand = '| gzip ';

            exec('export MYSQL_PWD=' . $args['password'] . '; mysqldump --user=' . $args['username'] .' --host=' . $args['host'] . ' ' . $args['database'] . ' ' . $compressCommand . '> ' . $args['path'] );
            return true;
        }
        return false;
    }


     /**
     * Execute import script
     */
    public function executeImport($args = []) {
        if (strtolower($this->driver) == 'mysql') {
            $path =  $args['path'];

            // lets check if its zip
            $extension = pathinfo($args['path'], PATHINFO_EXTENSION);
            
            // we unzip the file
            if ($extension == 'gz') {
                exec('gzip -dk ' . $args['path']);
                $path = str_replace('.gz', '', $args['path']);
            }

            // just to make sure though sql dump has drop tables already
            DB::statement('SET foreign_key_checks=0');
            $dbTables = DB::select('SELECT TABLE_NAME as "table_name" FROM information_schema.tables WHERE table_schema = "' . $args['database'] . '"');
            foreach($dbTables as $table) {
                DB::statement('TRUNCATE TABLE `'. $args['database'] .'`.'. $table->table_name);
            }
            
            exec('MYSQL_PWD=' . $args['password'] . ' mysql --user=' . $args['username'] .' --host=' . $args['host'] . ' ' . $args['database'] . ' < ' .$path );
            
            // put back checks
            DB::statement('SET foreign_key_checks=1');

            // if from zip let remove the unzip
            if ($extension == 'gz') {
                @unlink($path);
            }
            return true;
        }
        
        
        return false;
    }


    /**
     * script for getting domains
     */
    public function getTenantDomain($tenantGuid) {
        $dt        = DB::connection('central')->select('select domain from domains where tenant_id = "' . $tenantGuid . '"');
        return explode('.', $dt[0]->domain)[0];
    }

}