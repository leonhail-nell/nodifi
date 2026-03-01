<?php

namespace App\Providers;

use App\Auth\NodifiUserProvider;
use App\Cors\NodifiCorsService;
use App\Crm\Policies\CollectionPolicy;
use App\Crm\Policies\IndividualPolicy;
use App\Crm\Policies\OrganisationPolicy;
use App\Crm\Policies\RelatedContactPolicy;
use App\Exceptions\Handler;
use App\Http\Controllers\EmailController;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use App\Nodifi\NodifiData;
use App\Nodifi\Support\Specifications\Services\Specification;
use Auth;
use Carbon\CarbonImmutable;
use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Exception;
use Fruitcake\Cors\CorsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Illuminate\Validation\Rules\Password;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Register any application services.
     */
    public function register(): void
    {
        Password::defaults(fn () => Password::min(12)->mixedCase()->letters()->numbers()->symbols()->uncompromised());

        $this->app->bind(ExceptionHandler::class, Handler::class);

        $this->app->singleton('nodifi.data', fn () => new NodifiData());

        $this->app->singleton(Specification::class, fn () => new Specification());

        Vite::useCspNonce();

        $this->overrideCorsService();

        if (! $this->app->environment('production', 'staging', 'review')) {
            $this->app->register(ParallelTestingProvider::class);
        }

        Auth::provider('nodifi', function (Application $app, array $config) {
            return new NodifiUserProvider($app['hash'], $config['model']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Date::use(CarbonImmutable::class);

        Relation::morphMap([
            ...collect(config('models.tenants'))
                ->mapWithKeys(fn (array $model) => [$model['name'] => $model['class']])
                ->toArray(),
            'individuals' => Individual::class,
            'organisations' => Organisation::class,
            'collections' => Collection::class,
        ]);

        $this->registerCustomPolicies();

        LaravelJsonApi::defaultApi('v1');

        Queue::failing(function (JobFailed $event) {
            try {
                $data = $this->getDataForQueueFailing($event);
                $data['error'] = '';
            } catch (Exception $e) {
                $data['error'] = $event->exception->getMessage();
            }

            $data['domain'] = getCurrentTenantDomain();

            $env = ucfirst(config('app.env'));

            if ($env == 'Production' || $env == 'Dev') {
                $body = json_decode($event->job->getRawBody());

                $class = Str::of($body->displayName ?? '')
                    ->whenContains('\\', fn (Stringable $string) => $string->afterLast('\\')->prepend(' - '))
                    ->toString();

                $emailData = [
                    'to' => config('mail.to.platform_errors.address'),
                    'subject' => "{$env} - Queue Failing{$class}",
                    'body' => [
                        'job_id' => $event->job->uuid() ?: $event->job->getJobId(),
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

        Passport::ignoreRoutes();

        $this->app->register(PassportServiceProvider::class);
        $this->configureRateLimiting();

        RequestException::dontTruncate();
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return $request->user() && $request->user()->userSetting
                ? Limit::perMinute($request->user()->userSetting->api_rate_limit)->by($request->user()->id)
                : Limit::perMinute(config('app.requests_per_minute'))->by($request->ip());
        });

        RateLimiter::for('tenant', function (Request $request) {
            return $request->user() && $request->user()->userSetting
                ? Limit::perMinute($request->user()->userSetting->api_rate_limit)->by($request->user()->id)
                : Limit::perMinute(config('app.requests_per_minute'));
        });

        RateLimiter::for('document-collection', function (Request $request) {
            return Limit::perMinute(config('app.requests_per_minute'))->by($request->route('hashId'));
        });
    }

    private function getDataForQueueFailing($event)
    {
        $payload = json_decode($event->job->getRawBody());
        $data = unserialize($payload->data->command);

        if (property_exists($data, 'data') && is_array($data->data) && isset($data->data[0])) {
            return [
                'app_id' => $data->data[0]->flowStatus->application->id,
                'app_guid' => $data->data[0]->flowStatus->application->guid,
                'app_owner_id' => $data->data[0]->flowStatus->application->owner_user_id,
                'app_owner_username' => $data->data[0]->flowStatus->application->owner->username,
                'app_owner_email' => $data->data[0]->flowStatus->application->owner->email,
                'app_submitter_id' => $data->data[0]->authUser->id,
                'app_submitter_username' => $data->data[0]->authUser->username,
                'app_submitter_email' => $data->data[0]->authUser->email,
                'error_message' => $event->exception->getMessage(),
            ];
        }

        return [
            'error_message' => $event->exception->getMessage(),
        ];
    }

    private function registerCustomPolicies(): void
    {
        Gate::policy(Individual::class, IndividualPolicy::class);
        Gate::policy(Organisation::class, OrganisationPolicy::class);
        Gate::policy(Collection::class, CollectionPolicy::class);
        Gate::policy(RelatedContact::class, RelatedContactPolicy::class);
    }

    private function overrideCorsService(): void
    {
        $this->app->bind(CorsService::class, function ($app) {
            $config = $app['config']->get('cors', []);

            if (config('features.cors_via_platform_domains.enabled')) {
                return new NodifiCorsService($config);
            }

            return new CorsService($config);
        });
    }
}
