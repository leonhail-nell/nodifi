<?php

namespace App\Providers;

use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Stancl\Tenancy\Middleware\PreventAccessFromTenantDomains;
use Illuminate\Support\Facades\Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $models = config('models.tenants');
        
        $morphMap = [];
        foreach($models as $model) {
            $morphMap[$model['name']] = $model['class'];
        }
        
        Relation::morphMap([
            $morphMap[$model['name']] = $model['class'];
        ]);
        
        // Json-Api
        LaravelJsonApi::defaultApi('v1');

        // Shows an HTML 404 page, rather than the tenancy package's textual
        // 404 error.
        $this->app->bind(PreventAccessFromTenantDomains::class, function ($app) {
            return new PreventAccessFromTenantDomains(function ($request, $next) {
                return abort(404);
            });
        });
    }
}

