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
        // Set models config - to avoid a dependency loop, config vars used in the AppServiceProvider must be set in the AppServiceProvider (otherwise the app can break when running "php artisan config:.." commands after an update to the config has been made. Setting the config here means the AppServiceProvider will always use the updated config (and not use artisans cached version on boot)
        $this->setModelsConfig();
		
        $models = config('models.tenants');
		
        $morphMap = [];
        foreach($models as $model) {
            $morphMap[$model['name']] = $model['class'];
        }
        
        Relation::morphMap($morphMap);
        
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
	/*
	*
	* setModelsConfig
	*
	* Private function only (do not change)
	* 
	* After the AppServiceProvider boots you can access these values like any other Laravel config e.g. config('models');
	*
	*/
    
    private function setModelsConfig() {
	    
        Config::set(['models' => [
						    'central' => [],
						    /**
						     * !!   Dependencies
						     * !    Kinds Seeder Data (nodifidb\database\seeds\data\kinds)  
						     * !    Relation::MorphMap (nodifidb\app\Providers\AppServiceProvider.php)    
						     */
						    'tenants' => [
							    	
							    	// Core
							    	
						            [
						                'name'        => 'groups',
						                'resource'    => 'groups',
						                'class'       => \App\Models\Application\Group::class,
						                'foreign_key' => \App\Models\Application\Group::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'roles',
						                'resource'    => 'roles',
						                'class'       => \App\Role::class,
						                'foreign_key' => \App\Role::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'users',
						                'resource'    => 'users',
						                'class'       => \App\User::class,
						                'foreign_key' => \App\User::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'validations',
						                'resource'    => 'validations',
						                'class'       => \App\Models\Application\Validation::class,
						                'foreign_key' => \App\Models\Application\Validation::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'validation_rules',
						                'resource'    => 'validation-rules',
						                'class'       => \App\Models\Application\ValidationRule::class,
						                'foreign_key' => \App\Models\Application\ValidationRule::foreignKeyName()
						            ],
							    	
							    	// FAM (Finance Application Model)
							    	
						            [
						                'name'        => 'addresses',
						                'resource'    => 'addresses',
						                'class'       => \App\Models\Application\Address::class,
						                'foreign_key' => \App\Models\Application\Address::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'applications',
						                'resource'    => 'applications',
						                'class'       => \App\Models\Application\Application::class,
						                'foreign_key' => \App\Models\Application\Application::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'approles',
						                'resource'    => 'approles',
						                'class'       => \App\Models\Application\Role::class,
						                'foreign_key' => \App\Models\Application\Role::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'assets',
						                'resource'    => 'assets',
						                'class'       => \App\Models\Application\Asset::class,
						                'foreign_key' => \App\Models\Application\Asset::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'boxes',
						                'resource'    => 'boxes',
						                'class'       => \App\Models\Application\Box::class,
						                'foreign_key' => \App\Models\Application\Box::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'businesses',
						                'resource'    => 'businesses',
						                'class'       => \App\Models\Application\Business::class,
						                'foreign_key' => \App\Models\Application\Business::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'expenses',
						                'resource'    => 'expenses',
						                'class'       => \App\Models\Application\Expense::class,
						                'foreign_key' => \App\Models\Application\Expense::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'incomes',
						                'resource'    => 'incomes',
						                'class'       => \App\Models\Application\Income::class,
						                'foreign_key' => \App\Models\Application\Income::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'liabilities',
						                'resource'    => 'liabilities',
						                'class'       => \App\Models\Application\Liability::class,
						                'foreign_key' => \App\Models\Application\Liability::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'loans',
						                'resource'    => 'loans',
						                'class'       => \App\Models\Application\Loan::class,
						                'foreign_key' => \App\Models\Application\Loan::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'locations',
						                'resource'    => 'locations',
						                'class'       => \App\Models\Application\Location::class,
						                'foreign_key' => \App\Models\Application\Location::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'occupancies',
						                'resource'    => 'occupancies',
						                'class'       => \App\Models\Application\Occupancy::class,
						                'foreign_key' => \App\Models\Application\Occupancy::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'people',
						                'resource'    => 'people',
						                'class'       => \App\Models\Application\Person::class,
						                'foreign_key' => \App\Models\Application\Person::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'purchases',
						                'resource'    => 'purchases',
						                'class'       => \App\Models\Application\Purchase::class,
						                'foreign_key' => \App\Models\Application\Purchase::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'references',
						                'resource'    => 'references',
						                'class'       => \App\Models\Application\Reference::class,
						                'foreign_key' => \App\Models\Application\Reference::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'kinds',
						                'resource'    => 'kinds',
						                'class'       => \App\Models\Application\Kind::class,
						                'foreign_key' => \App\Models\Application\Kind::foreignKeyName()
						            ],
						        
						            [
						                'name'        => 'visas',
						                'resource'    => 'visas',
						                'class'       => \App\Models\Application\Visa::class,
						                'foreign_key' => \App\Models\Application\Visa::foreignKeyName()
						            ],
									
									// Flex
									
						            [
						                'name'        => 'blocks',
						                'resource'    => 'blocks',
						                'class'       => \App\Models\Flex\Block::class,
						                'foreign_key' => \App\Models\Flex\Block::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'components',
						                'resource'    => 'components',
						                'class'       => \App\Models\Flex\Component::class,
						                'foreign_key' => \App\Models\Flex\Component::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'flows',
						                'resource'    => 'flows',
						                'class'       => \App\Models\Flex\Flow::class,
						                'foreign_key' => \App\Models\Flex\Flow::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'flow_statuses',
						                'resource'    => 'flow-statuses',
						                'class'       => \App\Models\Flex\FlowStatus::class,
						                'foreign_key' => \App\Models\Flex\FlowStatus::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'layouts',
						                'resource'    => 'layouts',
						                'class'       => \App\Models\Flex\Layout::class,
						                'foreign_key' => \App\Models\Flex\Layout::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'settings',
						                'resource'    => 'settings',
						                'class'       => \App\Models\Flex\Setting::class,
						                'foreign_key' => \App\Models\Flex\Setting::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'spaces',
						                'resource'    => 'spaces',
						                'class'       => \App\Models\Flex\Space::class,
						                'foreign_key' => \App\Models\Flex\Space::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'steps',
						                'resource'    => 'steps',
						                'class'       => \App\Models\Flex\Step::class,
						                'foreign_key' => \App\Models\Flex\Step::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'step_statuses',
						                'resource'    => 'step-statuses',
						                'class'       => \App\Models\Flex\StepStatus::class,
						                'foreign_key' => \App\Models\Flex\StepStatus::foreignKeyName()
						            ],
									
						            [
						                'name'        => 'subscriptions',
						                'resource'    => 'subscriptions',
						                'class'       => \App\Models\Flex\Subscription::class,
						                'foreign_key' => \App\Models\Flex\Subscription::foreignKeyName()
						            ],
						            
								]
							]
		]);

 
    }
}

