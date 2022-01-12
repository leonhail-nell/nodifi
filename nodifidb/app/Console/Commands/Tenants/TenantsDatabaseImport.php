<?php

namespace App\Console\Commands\Tenants;

use App\Libraries\NodifiDBHelperCommand;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;

class TenantsDatabaseImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:database-import {--tenants= : The tenant database guid} {--source=latest : Source file in backup list} {--list : Show the list of backup file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import tenant database (nodifi addition)';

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
        $nodifiHelper = new NodifiDBHelperCommand();
        $config       = $nodifiHelper->getConfig();
        $dbPrefix     = $config['db_prefix'];
        $path         = $config['path'] ;
        $environment  = $config['environment'] ;


        $tenantGuid   = $this->option('tenants');
        $source       = $this->option('source');

        $dbName       =  $dbPrefix . $tenantGuid ;

        // get the correct path for domain
        $domain       = $nodifiHelper->getTenantDomain($tenantGuid);
        $path         = str_replace('{domain}', $domain, $path);
        $fullPath     = $path . '/' . $source . '.zip';

        // check env
        if (strtolower($environment) ==  'production') {
            return $this->error('it CAN NOT be run on production env');
        }

        // make sure it has value
        if (empty($tenantGuid)) {
            return $this->error('Please specify tenant database');
        }
        
        // check if domain is found
        if (empty($domain)) {
            return $this->error(sprintf('Tenant domain not found for database %s', $dbName));
        }

        // lets chec if database exisit
        if (!$nodifiHelper->isDatabaseExist($dbName)) {
            return $this->error(sprintf('Database %s does not exist', $dbName));
        }

        // lets check if its just to display the list
        if ($this->option('list')) {
            // lets check if the path exist
            if (!file_exists($path)) {
                return $this->error(sprintf('Directory %s does not exist', $path));
            }

            $files = scandir($path);
            $backups = [];
            foreach ($files as $file) {
                // lets just get those files related to backup. start from 18 to ignore datetime prefix
                if (substr($file, 18, strlen($dbPrefix)) == $dbPrefix) {
                    array_push($backups, ['backups' => str_replace('.zip', '', $file) ]);
                }
            }

            // display the result
            $label = count($backups) > 0 ? 'Source list' : 'No possible source';
            $this->table([$label], $backups);
            return;
        }


        // lets check if there is existing file in the backup folder
        if (strtolower($source) == 'latest') {
            // check directory
            if (!file_exists($path)) {
                $fullPath = '';
            }
            
            if (!empty($fullPath)) {
                $files = scandir($path);
                rsort($files);
                $source = $files[0] ?? $source;
                $fullPath  = $path . DIRECTORY_SEPARATOR . $source  ;
            }
        }

        if (!file_exists($fullPath)) {
            return $this->error(sprintf('Source file %s does not exist', $source));
        }

        
        $this->warn("\n" . sprintf('Warning! This will replace all tables and existing data in the database %s', $dbName));
        $choice = $this->confirm('Are you sure?', false);
        if (!$choice) {
            return;
        }

        $connection = [
            'password' =>  $config['password'],
            'username' =>  $config['username'],
            'host'     =>  $config['host'] ,
            'database' =>  $dbName,
            'fullpath' =>  $fullPath,
            'path'     =>  $path
        ];
        
        if (!$nodifiHelper->executeUnzipImport($connection)) {
            return $this->error($nodifiHelper->getError());
        }
        $removeExtention = str_replace('.zip', '', $source);
        $this->info(sprintf('Success: source %s imported to database %s', $removeExtention, $dbName));
    }
}
