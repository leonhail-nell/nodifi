<?php

namespace App\Providers;

use App\Http\Controllers\EmailController;
use App\Nodifi\NodifiData;
use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\SimpleKycClient;
use App\Nodifi\SMS\SendSMS;
use App\SObjects;
use Carbon\CarbonImmutable;
use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Exception;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Application;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Telescope\TelescopeServiceProvider as LaravelTelescopeServiceProvider;
use Queue;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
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

        if (! $this->app->environment('production')) {
            Factory::macro('states', function (array $states) {
                return array_reduce($states, fn ($factory, $state) => $factory->{$state}(), $this);
            });
        }

        URL::macro('tenantTemporarySignedRoute', function ($name, $expiration, $parameters = [], $absolute = true) {
            /** @var \Illuminate\Routing\UrlGenerator $this */
            return $this->tenantSignedRoute($name, $parameters, $expiration, $absolute);
        });

        URL::macro('tenantSignedRoute', function ($name, $parameters = [], $expiration = null, $absolute = true) {
            /** @var \Illuminate\Routing\UrlGenerator $this */
            if ($domain = tenant()->domains?->first()?->domain) {
                $original = $this->formatHostUsing; // @phpstan-ignore-line

                $url = $this
                    ->formatHostUsing(fn () => sprintf('%s://%s', $this->request->getScheme(), $domain)) // @phpstan-ignore-line
                    ->signedRoute($name, $parameters, $expiration, $absolute);

                $this->formatHostUsing = $original ?: null; // @phpstan-ignore-line

                return $url;
            }

            return URL::signedRoute($name, $parameters, $expiration, $absolute);
        });

        $this->app->register(ParallelTestingProvider::class);

        if ($this->app->environment('local')) {
            $this->app->register(LaravelTelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Date::use(CarbonImmutable::class);

        Relation::morphMap(collect(config('models.tenants'))->mapWithKeys(fn (array $model) => [
            $model['name'] => $model['class'],
        ])->toArray());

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
                    'body' => [
                        'job_name' => $body->displayName ?? 'No Display Name',
                        'tenant' => getCurrentTenantSubDomain(),
                        'data' => $data,
                    ],
                    'template' => 'emails.templates.bits.queue-failing',
                ];

                $email = new EmailController((object) $emailData);
                $email->sendMail();
            }
        });

        $this->app->bind('sobjects', function () {
            return new SObjects();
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

    private function getDataForQueueFailing($event)
    {
        $payload = json_decode($event->job->getRawBody());
        $data = unserialize($payload->data->command);

        return [
            'domain' => tenant()->domains->first()->domain,
            'app_id' => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->id : null,
            'app_guid' => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->guid : null,
            'app_owner_id' => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->owner_user_id : null,
            'app_owner_username' => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->owner->username : null,
            'app_owner_email' => $data->data[0]->flowStatus->exists() ? $data->data[0]->flowStatus->application->owner->email : null,
            'app_submitter_id' => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->id : null,
            'app_submitter_username' => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->username : null,
            'app_submitter_email' => $data->data[0]->authUser->exists() ? $data->data[0]->authUser->email : null,
            'error_message' => $event->exception->getMessage(),
        ];
    }
}
