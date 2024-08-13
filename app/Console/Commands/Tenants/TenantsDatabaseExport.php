<?php

namespace App\Console\Commands\Tenants;

use App\Libraries\NodifiDBHelperCommand;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Date;

class TenantsDatabaseExport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:database-export {--tenants= : The tenant database guid}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dump tenant database to storage (nodifi addition)';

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
        $limit = $config['limit'];
        $path = $config['path'];

        $tenantGuid = $this->option('tenants');
        $dbName = $dbPrefix.$tenantGuid;

        // make sure it has value
        if (empty($tenantGuid)) {
            $this->error('Please specify tenant database');

            return;
        }

        // get the correct path for domain
        $domain = $nodifiHelper->getTenantDomain($tenantGuid);
        $path = str_replace('{domain}', $domain, $path);

        // check if domain is found
        if (empty($domain)) {
            $this->error(sprintf('Tenant domain not found for database %s', $dbName));

            return;
        }

        // lets check if the path exist
        if (! file_exists($path)) {
            $this->error(sprintf('Directory %s does not exist', $path));

            return;
        }

        // lets chec if database exisit
        if (! $nodifiHelper->isDatabaseExist($dbName)) {
            $this->error(sprintf('Database %s does not exist', $dbName));

            return;
        }

        $size = $nodifiHelper->getDatabseSize($dbName);

        // make sure it has value
        if (is_null($size)) {
            $this->error(sprintf('Unable to retrieve information for database %s', $dbName));

            return;
        }

        if ($size >= $limit) {
            $this->warn("\n".sprintf('Warning! database size is %d MB. Larger databases take longer to export. SQL operations will be locked while exporting.', $size));
            $choice = $this->confirm('Are you sure?', false);

            if (! $choice) {
                return;
            }
        }

        $filename = Date::now()->format('Y_m_d_His').'_'.$dbName;
        $connection = [
            'password' => $config['password'],
            'username' => $config['username'],
            'host' => $config['host'],
            'database' => $dbName,
            'path' => $path,
            'filename' => $filename,
        ];

        if (! $nodifiHelper->executeDumpAndZip($connection)) {
            $this->error($nodifiHelper->getError());

            return;
        }

        $this->comment(sprintf('Success: database %s exported to %s', $dbName, $path.'/'.$filename));
    }
}
