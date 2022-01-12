<?php

namespace App\Console\Commands\Tenants;


use App\Libraries\NodifiDBHelperCommand;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;


class TenantsDatabaseEmpty extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:database-empty {--tenants= : The tenant database guid} ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Empty tenant database (nodifi addition)';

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
        $environment  = $config['environment'] ;

        $tenantGuid   = $this->option('tenants');
        $dbName       =  $dbPrefix . $tenantGuid ;
        
        // check env
        if (strtolower($environment) ==  'production') 
            return $this->error('it CAN NOT be run on production env');
    

        // make sure it has value           
        if (empty($tenantGuid)) 
            return $this->error('Please specify tenant database');


        // lets chec if database exisit
        if(!$nodifiHelper->isDatabaseExist($dbName)) 
            return $this->error(sprintf('Database %s does not exist', $dbName));

        

        // warn user about the executtion
        $this->warn("\n" . sprintf('Warning! This will delete all tables and existing data in the database %s', $dbName));
        $choice = $this->confirm('Are you sure?', false);
        if (!$choice) 
            return;

        $nodifiHelper->truncateTables(['database' => $dbName]);
        
        $this->comment(sprintf('Success: database %s emptied', $dbName));
        
    }
}
