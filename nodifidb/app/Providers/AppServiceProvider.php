<?php

namespace App\Providers;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\CommonHelpers;
use App\Nodifi\NodifiData;
use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\SimpleKycClient;
use App\Nodifi\SMS\SendSMS;
use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Exception;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Application;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Laravel\Telescope\TelescopeServiceProvider;
use Queue;
use Stancl\Tenancy\Middleware\PreventAccessFromTenantDomains;

class AppServiceProvider extends ServiceProvider
{
    public const MODEL_PATH_WINDOWS = 'App\Models\Models.php';
    public const MODEL_PATH_LINUX = 'app/Models/models.php';

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Passport::ignoreMigrations();
        Passport::routes(null, ['middleware' => 'tenancy']);

        $this->app->singleton(Client::class, function (Application $app) {
            $config = $app['config']->get('services.simplekyc');

            return new SimpleKycClient(
                $config['api']['base_url'],
                $config['ocp_apim_subscription_key'],
                $config['api']['username'],
                $config['api']['password'],
                $config['api']['token_timeout'],
            );
        });

        $this->app->singleton('nodifi.data', fn () => new NodifiData());
        $this->app->singleton('sms.sender', fn () => new SendSMS());

        if ($this->app->isLocal()) {
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Set models config - to avoid a dependency loop, config vars used in
        // the AppServiceProvider must be set in the AppServiceProvider
        // (otherwise the app can break when running "php artisan config:.."
        // commands after an update to the config has been made. Setting the
        // config here means the AppServiceProvider will always use the updated
        // config (and not use artisans cached version on boot)
        $this->setModelsConfig();

        $models = config('models.tenants');

        $morphMap = [];
        foreach ($models as $model) {
            $morphMap[$model['name']] = $model['class'];
        }

        Relation::morphMap($morphMap);

        LaravelJsonApi::defaultApi('v1');

        Queue::failing(function (JobFailed $event) {
            if (is_null(tenant())) {
                return;
            }

            try {
                $data = $this->getDataForQueueFailing($event);
                $data['error'] = '';
            } catch (Exception $e) {
                $data['error'] = $event->exception->getMessage();
            }

            $env = ucfirst(config('app.env'));
            if ($env == 'Production' || $env == 'Dev') {
                $body = json_decode($event->job->getRawBody());

                $emailData = [
                    'to' => config('mail.to.web_dev_support.address'),
                    'subject' => $env.' - Queue Failing',
                    'body' =>  [
                        'job_name' => $body->displayName ?? 'No Display Name',
                        'tenant' => getCurrentTenantSubDomain(),
                        'data'   => $data,
                    ],
                    'template' => 'emails.templates.bits.queue-failing',
                ];

                $email = new EmailController((object) $emailData);
                $email->sendMail();
            }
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
        $payload = json_decode($event->job->getRawBody());
        $data = unserialize($payload->data->command);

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
            'error_message'          => $event->exception->getMessage(),
        ];
    }
}
