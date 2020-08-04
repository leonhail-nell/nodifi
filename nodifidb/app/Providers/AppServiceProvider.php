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
        Relation::morphMap([
	            'addresses' => config('model.tenants.addresses.class'),
			    'assets' => config('model.tenants.assets.class'),
			    'liabilities' => config('model.tenants.liabilities.class'),
			    'expenses' => config('model.tenants.expenses.class'),
			    'incomes' => config('model.tenants.incomes.class'),
			    'references' => config('model.tenants.references.class'),
			    'businesses' => config('model.tenants.businesses.class'),
			    'people' => config('model.tenants.people.class'),
			    'loans' => config('model.tenants.loans.class'),
			    'applications' => config('model.tenants.applications.class'),
			    'validations' => config('model.tenants.validations.class'),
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

