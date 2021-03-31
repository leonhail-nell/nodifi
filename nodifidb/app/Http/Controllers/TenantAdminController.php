<?php

namespace App\Http\Controllers;

use Stancl\Tenancy\Tenant;
use Illuminate\Http\Request;
use App\Models\Flex\Flow;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Redirect;
use Laravel\Passport\Passport;

class TenantAdminController extends Controller
{
    /**
     * Show the tenant admin interface.
     *
     * @return Response
     */
    public function index()
    {
        $tenants = tenancy()->all();

        //dd($tenants);

        return view('tenant-admin', compact('tenants'));
    }

    /**
     * Add a new tenant.
     *
     * @return Response
     */
    public function add(Request $request)
    {
        Tenant::new()
            ->withDomains([$request->input('tenant_name').'.'.$_SERVER['SERVER_NAME']])
            //->withData(['plan' => 'free'])
            ->save();

        //tenant()->create($request->input('tenant_name'));

        return Redirect::action('TenantAdminController@index');
    }

    /**
     * Run migrations on a tenant.
     *
     * @return Response
     */
    public function migrate(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        Artisan::call('tenants:migrate', [
            '--tenants' => [$uuid],
            '--force' => true,
        ]);

        return Redirect::action('TenantAdminController@index');
    }

    /**
     * run seeders for a tenant
     *
     * @return Response
     */
    public function seed(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        $this->seedTenant($uuid);

        return Redirect::action('TenantAdminController@index');
    }

    /**
     * run seeders for a tenant
     *
     * @return Response
     */
    public function apiSeed(Request $request)
    {
        $uuid = $request->input('tenant_uuid');
        $className = $request->input('class_name');

		if (is_null($className)) {
            $response['message'] = "Missing form-data 'class_name'. Cannot seed.";
        }
        else if (class_exists($className)) {
            Artisan::call('tenants:seed', [
                '--tenants' => [$uuid],
                '--class' => $className,
                '--force' => true,
            ]);

            $response['message'] = "$className successfully seeded!";
        }
        else {
            $response['message'] = "Seeder $className does not exist. Please check name or run composer dump-autoload.";
        }

        return response()->json($response);
    }

    /**
     * run seeders for a tenant
     *
     * @return Response
     */
    public function setupFlex(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

		$this->goSetupFlex($uuid);

        return Redirect::action('TenantAdminController@index');
    }

    /**
     * run seeders for a tenant
     *
     * @return Response
     */
    public function seedQuotableApp(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'QuotesTestSeeder',
            '--force' => true,
        ]);

        return Redirect::action('TenantAdminController@index');
    }

    /**
     * Refresh a tenant - caution: clears tenant database and re-migrates and runs seeders
     *
     * @return Response
     */
    public function refresh(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

		$this->refreshAndSeed($uuid);

        return Redirect::action('TenantAdminController@index');
    }

    public function apiRefresh(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        $this->refreshAndSeed($uuid);

        $response = config('app.env') == 'local' ? [ 'client_secret' => Passport::client()->first()->secret ] : [ 'message' => 'Only available for local environments' ];

        return response()->json($response);
    }

    /**
     * deletes tenant
     *
     * @return Response
     */
    public function delete(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        Artisan::call('tenants:delete', [
            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
            '--database' => true,
            '--no-interaction' => true,
            // --force : DO NOT USE FORCE on this, you only need --force to bypass production warning prompts, and this command should never be run on production as it will DELETE ALL TENANT DATA
            // IF for some reason you do want to delete the tenant on production, you should do it via the command line
        ]);

        return Redirect::action('TenantAdminController@index');
    }

    protected function goSetupFlex($uuid) {

	    // setup flex (seed and generate config)

        Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'FlexSeeder',
            '--force' => true,
        ]);

        Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'FlowSeeder',
            '--force' => true,
        ]);

        // generate flow configs

        $tenant = tenancy()->find($uuid);

        $flowIds = $tenant->run(function ($tenant) {

	        return Flow::all()->pluck('id')->toArray();

		});

		foreach($flowIds as $flowId) {

	        Artisan::call('flow:config', [
	            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
	            '--id' => $flowId,
	        ]);

        }
    }

    private function refreshAndSeed($id)
    {
        // migrate refresh

        Artisan::call('tenants:migrate-fresh', [
            '--tenants' => [$id],
            // --force : DO NOT USE FORCE on this, you only need --force to bypass production warning prompts, and this command should never be run on production as it will DELETE ALL TENANT DATA
            // IF for some reason you do want to refresh the tenant on production, you should do it via the command line
        ]);

        // seed

        $this->seedTenant($id);

		$this->goSetupFlex($id);
    }

    private function seedTenant($id)
    {
        Artisan::call('tenants:seed', [
            '--tenants' => [$id],
            '--class' => 'DatabaseSeeder',
            '--force' => true,
        ]);

        $domain = $this->getTenantDomain($id);

		$tenantDatabaseSeederClass = "{$domain}DatabaseSeeder";

		if (class_exists($tenantDatabaseSeederClass)) {

            Artisan::call('tenants:seed', [
                '--tenants' => [$id],
                '--class' => $tenantDatabaseSeederClass,
                '--force' => true,
            ]);
        }
    }

    private function getTenantDomain($id)
    {
        $tenant = $this->getTenant($id);

        $domain = array_pop($tenant->domains);
        $domain = explode('.', $domain)[0];
        $domain = str_replace('-', '', ucwords($domain, '-'));

        return $domain;
    }

    private function getTenant($id) {
        return tenancy()->all($id)->first();
    }
}
