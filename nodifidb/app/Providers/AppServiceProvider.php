<?php

namespace App\Providers;

use App\Http\Helpers\Tests\CommonHelpers;
use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Stancl\Tenancy\Middleware\PreventAccessFromTenantDomains;
use Illuminate\Support\Facades\Config;
use Laravel\Passport\Passport;
use Illuminate\Queue\Events\JobFailed;
use Mail;
use Queue;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\RouteHelpers;
use Illuminate\Support\Facades\Log;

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
        // if (RouteHelpers::isCLI())
        // {
        //     Log::debug('Boot from CLI');
        //     if(app()->runningInConsole()){
        //         Log::debug("Artisan command run: '".$_SERVER['argv'][1]."'");
        //     }
        // }else{
        //     Log::debug('Boot from browser');
        // }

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

        Queue::failing(function (JobFailed $event) {

            $data = $this->getDataForQueueFailing($event);

            // send out an alert email
            $job_id = $event->job->getJobId();
            $tenant = explode(".", tenant()->domains[0])[0];
            $env = ucfirst(config('app.env'));

            if($env == 'Production'){
                $to = config('mail.to.web_dev_support.address');
            } else {
                $to = config('mail.bcc.web_support.address');
            }


            // $cc = config('mail.bcc.web_support.address');

            $emailData = [
                'to' => $to,
                // 'cc' => $cc,
                'subject' => $env." - Queue Failing",
                'body' =>  [
                    'job_id' => $job_id,
                    'tenant' => $tenant,
                    'data'   => $data
                ],
                'template' => 'emails.templates.bits.queue-failing'
            ];

            $email = new EmailController((object) $emailData);
            $email->sendMail();

        });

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

    private function getDataForQueueFailing($event)
    {
        $payload = json_decode( $event->job->getRawBody() );
        $data = unserialize( $payload->data->command );

        try {
            return [
                'domain'                 => collect(tenant()->domains)->first(),
                'app_id'                 => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->id : null,
                'app_guid'               => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->guid : null,
                'app_owner_id'           => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->owner_user_id : null,
                'app_owner_username'     => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->owner->username : null,
                'app_owner_email'        => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->owner->email : null,
                'app_submitter_id'       => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->id : null,
                'app_submitter_username' => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->username : null,
                'app_submitter_email'    => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->email : null,
                'error_message'          => $event->exception->getMessage()
            ];
        } catch (\Exception $e) {
            return [
                'domain'                 => collect(tenant()->domains)->first(),
                'app_id'                 => $data->data[0]->flowStatus->application->id,
                'app_guid'               => $data->data[0]->flowStatus->application->guid,
                'app_owner_id'           => $data->data[0]->flowStatus->application->owner_user_id,
                'app_owner_username'     => $data->data[0]->flowStatus->application->owner->username,
                'app_owner_email'        => $data->data[0]->flowStatus->application->owner->email,
                'app_submitter_id'       => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->id : null,
                'app_submitter_username' => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->username : null,
                'app_submitter_email'    => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->email : null,
                'error_message'          => $event->exception->getMessage()
            ];
        }
    }
}
