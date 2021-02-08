<?php

namespace App\Providers;

use App\Http\Helpers\Tests\CommonHelpers;
use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Stancl\Tenancy\Middleware\PreventAccessFromTenantDomains;
use Illuminate\Support\Facades\Config;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
	CONST MODEL_PATH_WINDOWS = 'App\Models\Models.php';
	CONST MODEL_PATH_LINUX 	= 'app/Models/models.php';

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Passport::ignoreMigrations();
        Passport::routes(null, ['middleware' => 'tenancy']);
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

	private function setModelsConfig()
	{
        $path = CommonHelpers::isWindows() ? self::MODEL_PATH_WINDOWS : self::MODEL_PATH_LINUX;
        $modelData = require base_path($path);

        Config::set($modelData);
    }
}
