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
            $this->mapTenantGroupsApiRoutes();
        }
    }

    protected function mapTenantGroupsApiRoutes()
    {
        $router    = app()->make('router');
        $apiRoutes = $this->getApiRoutesOnly(Route::getRoutes()->get());
        $groups    = DB::connection('mysql')->table('groups')->get();

        foreach ($groups as $g) {
            foreach ($apiRoutes as $a) {
                $baseUri = strtolower($g->slug) . str_replace('api/v1', '', $a->uri);
                // TODO: make helper to make this responsive to api version
                $uri = 'api/v1/' . $baseUri;
                switch ($a->methods[0]) {
                    case 'GET':
                        $this->setRoute($router, 'get', $a, $g, $uri);
                        break;
                    case 'POST':
                        $this->setRoute($router, 'post', $a, $g, $uri);
                        break;
                    case 'PUT':
                        $this->setRoute($router, 'put', $a, $g, $uri);
                        break;
                    case 'DELETE':
                        $this->setRoute($router, 'delete', $a, $g, $uri);
                        break;
                }
            }
        }
    }

    private function setRoute($router, $action, $refRoute, $group, $uri)
    {
        if(isset($refRoute->action['as'])) {
            $router->$action($uri, $refRoute->action['controller'])->middleware($refRoute->action['middleware'])->name($refRoute->action['as'] . '*' . strtolower($group->slug));
        } else {
            $router->$action($uri, $refRoute->action['controller'])->middleware($refRoute->action['middleware']);
        }
    }

    private function getApiRoutesOnly($routes)
    {
        $apiRoutes = [];

        foreach ($routes as $r) {
            if (strpos($r->uri, 'api/v') !== false) {
                $apiRoutes[] = $r;
            }
        }

        return $apiRoutes;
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
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));
    }
}
