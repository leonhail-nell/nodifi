<?php

namespace App\Http\Controllers;

use Stancl\Tenancy\Tenant;
use Illuminate\Http\Request;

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

        return \Redirect::action('TenantAdminController@index');
    }

    /**
     * Run migrations on a tenant.
     *
     * @return Response
     */
    public function migrate(Request $request)
    {
        $uuid = $request->input('tenant_uuid');

        \Artisan::call('tenants:migrate', [
            '--tenants' => [$uuid],
        ]);

        return \Redirect::action('TenantAdminController@index');
    }

    /**
     * run seeders for a tenant
     *
     * @return Response
     */
    public function seed(Request $request)
    {
        $uuid = $request->input('tenant_uuid');
        
        \Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'DatabaseSeeder',
        ]);
        
        \Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'LocalUserSeeder',
        ]);

        return \Redirect::action('TenantAdminController@index');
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
        
        return \Redirect::action('TenantAdminController@index');
    }

    /**
     * Refresh a tenant - caution: clears tenant database and re-migrates and runs seeders
     *
     * @return Response
     */
    public function refresh(Request $request)
    {
        $uuid = $request->input('tenant_uuid');
		
		// migrate refresh
		
        \Artisan::call('tenants:migrate-fresh', [
            '--tenants' => [$uuid],
        ]);
        
        // seed
        
        \Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'DatabaseSeeder',
        ]);
        
        \Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'LocalUserSeeder',
        ]);
        
		$this->goSetupFlex($uuid);

        return \Redirect::action('TenantAdminController@index');
    }

    /**
     * deletes tenant
     *
     * @return Response
     */
    public function delete(Request $request)
    {
        $uuid = $request->input('tenant_uuid');
        
        \Artisan::call('tenants:delete', [
            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
            '--database' => true,
            '--no-interaction' => true,
            '--force' => true,
        ]);
        
        return \Redirect::action('TenantAdminController@index');
    }
    
    protected function goSetupFlex($uuid) {
	    
	    // setup flex (seed and generate config)
        
        \Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'FlexSeeder',
        ]);
        
        \Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => 'FlowSeeder',
        ]);
        
        // generate flow configs
       
        \Artisan::call('flow:config', [
            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
            '--id' => 1,
        ]);   
             
        \Artisan::call('flow:config', [
            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
            '--id' => 2,
        ]);    
           
        \Artisan::call('flow:config', [
            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
            '--id' => 3,
        ]);     
           
        \Artisan::call('flow:config', [
            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
            '--id' => 4,
        ]);     
           
        \Artisan::call('flow:config', [
            '--tenants' => $uuid, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
            '--id' => 5,
        ]); 
             
    }
}
