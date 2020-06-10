<?php

namespace App\Providers;

use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Stancl\Tenancy\Middleware\PreventAccessFromTenantDomains;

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
	            'addresses' => 'App\Models\Application\Address',
	            'occupancies' => 'App\Models\Application\Occupancy',
			    'visas' => 'App\Models\Application\Visa',
			    'locations' => 'App\Models\Application\Location',
			    'types' => 'App\Models\Application\Type',
			    'roles' => 'App\Role',
			    'boxes' => 'App\Models\Application\Box',
			    'assets' => 'App\Models\Application\Asset',
			    'liabilities' => 'App\Models\Application\Liability',
			    'expenses' => 'App\Models\Application\Expense',
			    'incomes' => 'App\Models\Application\Income',
			    'purchases' => 'App\Models\Application\Purchase',
			    'references' => 'App\Models\Application\Reference',
			    'businesses' => 'App\Models\Application\Business',
			    'people' => 'App\Models\Application\Person',
			    'loans' => 'App\Models\Application\Loan',
			    'applications' => 'App\Models\Application\Application',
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

