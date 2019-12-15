<?php

namespace App\Providers;

use App\Models\Application\Group;
use App\Models\Main\Domain;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{

    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        //

        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();

        // Tenants Domain Config

        $request = app(\Illuminate\Http\Request::class);

        $domain = explode('/', explode('//', $request->url())[1])[0];
        if (count($domain = Domain::where('domain', $domain)->get()) > 0) {
            $database = env('TENANT_DATABASE_PREFIX') . '_' . $domain[0]->tenant_id;
            Config::set('database.connections.mysql.database', $database);
            Config::set('auth.guards.api.provider', 'tenant_users');

            /*
             *  Map tenant group routes
             *
             * */
            $this->mapTenantGroupsRoutes();
        }
    }

    protected function mapTenantGroupsRoutes()
    {
        $groups = DB::connection('mysql')->table('groups')->get();
        $fullUrl = request()->fullUrl();

        foreach ($groups as $g) {
            $slug = strtolower($g->slug);
            if (strpos($fullUrl, '/' . $slug . '/') !== false)
                $this->mapApiWithGroupRoutes($slug);
        }
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Config::set('json-api-v1.url.namespace', 'api/v1/');

        Route::middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));
    }

    protected function mapApiWithGroupRoutes($prefix)
    {
        Config::set('json-api-v1.url.namespace', 'api/v1/' . $prefix);

        Route::middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));
    }
}
