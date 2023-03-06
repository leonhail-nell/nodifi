<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateFlowConfig;
use App\Models\Flex\Flow;
use App\Nodifi\Facades\NodifiData;
use App\Tenant;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Flex\V1\FlexSeeder;
use Database\Seeders\Flex\V1\Flows\FlowSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\Passport;
use Stancl\Tenancy\Tenancy;

class TenantAdminController extends Controller
{
    public function __construct(protected Tenancy $tenancy)
    {
    }

    /**
     * Show the tenant admin interface.
     */
    public function index()
    {
        return view('tenant-admin', [
            'tenants' => $this->tenancy->model()->all(),
        ]);
    }

    /**
     * Add a new tenant.
     */
    public function add(Request $request)
    {
        $tenantName = str_replace($request->getHost(), '', $request->input('tenant_name'));
        $tenantName = rtrim($tenantName, '.');
        $tenantName .= ".{$request->getHost()}";

        if ($this->tenancy->model()->whereHas('domains', fn ($query) => $query->where('domain', $tenantName))->exists()) {
            throw ValidationException::withMessages([
                'tenant_name' => "The domain `{$tenantName}` is already occupied by another tenant.",
            ]);
        }

        $tenant = $this->tenancy->model()->create([
            'name' => $tenantName,
        ]);
        $tenant->addDomains($tenantName);

        if (NodifiData::isInProduction()) {
            session()->flash(
                'message',
                "Be sure to create file and application expiration lifecycle rules in the S3 console for <code>tenant{$tenant->id}</code>"
            );
        }

        return redirect()->route('tenant-admin.index');
    }

    /**
     * Run migrations on a tenant.
     */
    public function migrate(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        Artisan::call('tenants:migrate', [
            '--tenants' => [$uuid],
            '--force' => true,
        ]);

        return redirect()->route('tenant-admin.index');
    }

    /**
     * run seeders for a tenant.
     */
    public function seed(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        $this->seedTenant($uuid);

        return redirect()->route('tenant-admin.index');
    }

    /**
     * run seeders for a tenant.
     */
    public function apiSeed(Request $request)
    {
        $uuid = $request->input('tenant_uuid');
        $className = $request->input('class_name');

        if (is_null($className)) {
            $response['message'] = "Missing form-data 'class_name'. Cannot seed.";
        } elseif (class_exists($className)) {
            Artisan::call('tenants:seed', [
                '--tenants' => [$uuid],
                '--class' => $className,
                '--force' => true,
            ]);

            $response['message'] = "$className successfully seeded!";
        } else {
            $response['message'] = "Seeder $className does not exist. Please check name or run composer dump-autoload.";
        }

        return response()->json($response);
    }

    /**
     * run seeders for a tenant.
     */
    public function setupFlex(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        $this->goSetupFlex($uuid);

        return redirect()->route('tenant-admin.index');
    }

    /**
     * Refresh a tenant - caution: clears tenant database and re-migrates and runs seeders.
     */
    public function refresh(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        $this->refreshAndSeed($uuid);

        return redirect()->route('tenant-admin.index');
    }

    public function apiRefresh(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        $this->refreshAndSeed($uuid);

        $response = config('app.env') == 'local' ? ['client_secret' => Passport::client()->first()->secret] : ['message' => 'Only available for local environments'];

        return response()->json($response);
    }

    /**
     * deletes tenant.
     */
    public function delete(Request $request)
    {
        abort_if(
            NodifiData::isInProduction(),
            403,
            'Production environment detected. Delete request denied. This function is disabled on production to prevent data loss resulting from user error. If you really do want to delete this tenant, do it via CLI.'
        );

        $uuid = $request->input('tenant_uuid');

        Artisan::call('tenants:delete', [
            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
            '--database' => true,
            '--no-interaction' => true,
            '--force' => true, // note: will not run in production env since the feature will be hidden from the admin dashboard
        ]);

        return redirect()->route('tenant-admin.index');
    }

    protected function goSetupFlex($uuid)
    {
        // setup flex (seed and generate config)
        foreach ([FlexSeeder::class, FlowSeeder::class] as $class) {
            Artisan::call('tenants:seed', [
                '--tenants' => [$uuid],
                '--class' => $class,
                '--force' => true,
            ]);
        }

        // generate flow configs
        $this
            ->tenancy->find($uuid)
            ->run(fn () => Flow::pluck('id'))
            ->each(fn (int $flow) => GenerateFlowConfig::dispatch($uuid, $flow));
    }

    private function refreshAndSeed($id)
    {
        abort_if(
            NodifiData::isInProduction(),
            403,
            'Production environment detected. Refresh request denied. This function is disabled on production to prevent data loss resulting from user error. If you really do want to refresh this tenant, do it via CLI.'
        );

        // migrate refresh
        Artisan::call('tenants:migrate-fresh', [
            '--tenants' => [$id],
        ]);

        // seed
        $this->seedTenant($id);

        $this->goSetupFlex($id);
    }

    private function seedTenant($id)
    {
        Artisan::call('tenants:seed', [
            '--tenants' => [$id],
            '--class' => DatabaseSeeder::class,
            '--force' => true,
        ]);

        $domain = $this->getTenantDomain($id);

        $tenantDatabaseSeederClass = "Database\\Seeders\\Tenant\\{$domain}\\{$domain}DatabaseSeeder";

        if (class_exists($tenantDatabaseSeederClass)) {
            Artisan::call('tenants:seed', [
                '--tenants' => [$id],
                '--class' => $tenantDatabaseSeederClass,
                '--force' => true,
            ]);

            $this->tenancy->model()->where('id', $id)->update([
                'data->name' => defined("{$tenantDatabaseSeederClass}::TENANT_NAME") ? $tenantDatabaseSeederClass::TENANT_NAME : 'Nodifi',
            ]);
        }
    }

    private function getTenantDomain($id): string
    {
        return (string) Str::of($this->getTenant($id)->domains->first()?->domain)
            ->before('.')
            ->ucwords('-')
            ->replace('-', '');
    }

    private function getTenant($id): ?Tenant
    {
        /** @psalm-var \App\Tenant|null */
        return $this->tenancy->model()->with('domains')->find($id);
    }
}
