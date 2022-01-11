<?php

namespace App\Console\Commands\Tenants;

use App\Libraries\NodifiDBHelperCommand;
use Illuminate\Console\Command;

class TenantsDatabaseSize extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:database-size {--tenants= : The tenant database guid}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display the size of tenant database (nodifi addition)';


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
        $config = $nodifiHelper->getConfig();
        $dbPrefix = $config['db_prefix'];
        $tenantGuid = $this->option('tenants');

        $dbName =  $dbPrefix . $tenantGuid;

        // make sure it has value
        if (empty($tenantGuid)) {
            return $this->error('Please specify tenant database');
        }


        // lets chec if database exisit
        if (!$nodifiHelper->isDatabaseExist($dbName)) {
            return $this->error(sprintf('Tenant database %s does not exist', $dbName));
        }



        $size = $nodifiHelper->getDatabseSize($dbName);
        // make sure it has value
        if (is_null($size)) {
            return $this->error(sprintf('Unable to retrieve information for database %s', $dbName));
        }


        $this->info(sprintf('Database %s size is %d MB', $dbName, $size));
    }
}
