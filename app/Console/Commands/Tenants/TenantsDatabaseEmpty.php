<?php

namespace App\Console\Commands\Tenants;

use App\Libraries\NodifiDBHelperCommand;
use Illuminate\Console\Command;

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
    public function handle(): void
    {
        $nodifiHelper = new NodifiDBHelperCommand();
        $config = $nodifiHelper->getConfig();
        $dbPrefix = $config['db_prefix'];
        $environment = $config['environment'];

        $tenantGuid = $this->option('tenants');
        $dbName = $dbPrefix.$tenantGuid;

        // check env
        if (strtolower($environment) == 'production') {
            $this->error('it CAN NOT be run on production env');

            return;
        }

        // make sure it has value
        if (empty($tenantGuid)) {
            $this->error('Please specify tenant database');

            return;
        }

        // lets chec if database exisit
        if (! $nodifiHelper->isDatabaseExist($dbName)) {
            $this->error(sprintf('Database %s does not exist', $dbName));

            return;
        }

        // warn user about the executtion
        $this->warn("\n".sprintf('Warning! This will delete all tables and existing data in the database %s', $dbName));
        $choice = $this->confirm('Are you sure?', false);

        if (! $choice) {
            return;
        }

        $nodifiHelper->truncateTables(['database' => $dbName]);

        $this->comment(sprintf('Success: database %s emptied', $dbName));
    }
}
