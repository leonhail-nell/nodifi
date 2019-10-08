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
            ->withDomains([$request->input('tenant_name')])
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
}
