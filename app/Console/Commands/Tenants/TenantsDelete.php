<?php

namespace App\Console\Commands\Tenants;

use App\Http\Helpers\Console;
use App\Tenant;
use Illuminate\Console\Command;
use Stancl\Tenancy\Tenancy;
use Throwable;

// use Tenancy;

class TenantsDelete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:delete {--database} {--force} {--tenants=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete a tenant (nodifi addition).';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(protected Tenancy $tenancy)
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
        $databaseOpt = $this->option('database');
        $forceOpt = $this->option('force');
        $tenantOpt = $this->option('tenants');

        try {
            $tenant = $this->tenancy->find($tenantOpt);
        } catch (Throwable $e) {
            Console::alert('Error: '.$e->getMessage());

            exit();
        }

        if ($forceOpt) {
            $this->deleteTenant($tenant, $databaseOpt);
        } else {
            if (! $databaseOpt) {
                $this->logWarning($tenant);
            } else {
                $this->logWarningWithDatabase($tenant);
            }

            if ($this->confirm('Do you wish to continue?')) {
                $this->deleteTenant($tenant, $databaseOpt);
            }
        }
    }

    private function deleteTenant(Tenant $tenant, $databaseOpt)
    {
        $tenant->delete();

        Console::success('Successfully deleted tenant.');

        if ($databaseOpt) {
            $this->dropDatabase($tenant->database()->getName());
        }
    }

    private function dropDatabase($db)
    {
        // Fetch the defined database name

        $db_type = \Config::get('database.default');
        $connection = \Config::get('database.connections.'.$db_type);

        // dd($connection);

        $host = $connection['host'];
        $username = $connection['username'];
        $password = $connection['password'];

        try {
            // Create connection

            $conn = new \mysqli($host, $username, $password);

            // Check connection

            if ($conn->connect_error) {
                Console::alert('Database connection failed: '.$conn->connect_error);

                exit();
            }

            // Drop database

            $sql = "DROP DATABASE `{$db}`";

            if ($conn->query($sql) === true) {
                Console::success("Successfully dropped database {$db}.");
            } else {
                Console::alert('Error dropping database: '.$conn->error);
            }
            $conn->close();
        } catch (\Exception $e) {
            $this->info('');
            Console::alert("Error dropping database: {$db}");
            Console::alert($e->getMessage());
        }
    }

    private function logWarning($tenant)
    {
        $this->warn('');
        $this->warn('WARNING! - you are about to delete a tenant. This can not be undone.');
        $this->warn('');
        Console::alert('This tenant WILL be deleted');
        $this->line('id: '.$tenant->id);

        foreach ($tenant->domains as $domain) {
            $this->line('domain: '.$domain);
        }
        Console::success('This tenant database WILL NOT be deleted (note: use --database to also delete the database):');
        $this->line($tenant->getDatabaseName());
    }

    private function logWarningWithDatabase($tenant)
    {
        $this->warn('');
        $this->warn('WARNING! - you are about to delete a tenant. This can not be undone.');
        $this->warn('');
        Console::alert('This tenant WILL be deleted');
        $this->line('id: '.$tenant->id);

        foreach ($tenant->domains as $domain) {
            $this->line('domain: '.$domain);
        }
        Console::alert('This tenant database WILL be deleted');
        $this->line($tenant->getDatabaseName());
    }

    private function logErrorNoDatabase()
    {
        Console::alert('Error: Database not found for tenant. Expecting database. Manual inspection required.');
    }
}
