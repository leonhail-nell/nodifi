<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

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
	            'addresses' => 'App\Address',
	            'occupancies' => 'App\Occupancy',
			    'visas' => 'App\Visa',
			    'locations' => 'App\Location',
			    'types' => 'App\Type',
			    'roles' => 'App\Role',
			    'linkers' => 'App\Linker',
			    'boxes' => 'App\Box',
			    'assets' => 'App\Asset',
			    'liabilities' => 'App\Liability',
			    'expenses' => 'App\Expense',
			    'incomes' => 'App\Income',
			    'purchases' => 'App\Purchase',
			    'references' => 'App\Reference',
			    'businesses' => 'App\Business',
			    'people' => 'App\Person',
			    'loans' => 'App\Loan',
			    'applications' => 'App\Application',
	    ]);
    }
}

