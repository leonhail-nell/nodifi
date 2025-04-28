<?php

namespace App\Providers;

use App\Auth\MyCrmGuard;
use App\Enums\ClientApi\Scope;
use App\Exceptions\Handler;
use App\Http\Controllers\EmailController;
use App\Models\Passport\Client;
use App\Models\Passport\Token;
use App\MyCRM\MyCrm;
use App\Nodifi\NodifiData;
use App\Observers\TokenObserver;
use Carbon\CarbonImmutable;
use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Exception;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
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

        $this->app->bind(MyCrm::class, function ($app) {
            return new MyCrm(
                baseUrl: $app['config']['services.mycrm.nodifi.url'],
                tokenEndpoint: $app['config']['services.mycrm.auth.url'],
                clientId: $app['config']['services.mycrm.nodifi.client_id'],
                clientSecret: $app['config']['services.mycrm.nodifi.client_secret'],
            );
        });

        if (! $this->app->environment('production', 'staging', 'review')) {
            $this->app->register(DuskServiceProvider::class);
            $this->app->register(ParallelTestingProvider::class);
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

        $this->bootAuth();
        $this->configureRateLimiting();

        Scramble::configure()
            ->routes(function ($route) {
                return Str::startsWith($route->uri, [
                    'api/v2/client/leads',
                    'api/client/referrals',
                    'api/client/lixi/applications',
                    'oauth/token',
                ]);
            })
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });

        RequestException::dontTruncate();
    }

    public function bootAuth(): void
    {
        // Observe token creation to add two factor authentication checks.
        Token::observe(TokenObserver::class);

        Passport::useTokenModel(Token::class);
        Passport::useClientModel(Client::class);

        // Laravel Passport
        Passport::loadKeysFrom(storage_path('/'));

        // expiry
        Passport::tokensExpireIn(Date::now()->addMinutes((int) config('passport.token_expires_in')));
        Passport::personalAccessTokensExpireIn(Date::now()->addMinutes((int) config('passport.personal_access_token_expires_in')));

        // Disabled by default in Passport 12.x, but we're still using it for the foreseeable future.
        Passport::enablePasswordGrant();

        Passport::tokensCan([
            Scope::ReadTeamMembers->value => 'Read broker team members in a group.',
            Scope::SubmitLeads->value => 'Submit application Lead records.',
            Scope::SubmitReferral->value => 'Submit a referral through the Asset Finance Exchange.',
            Scope::LoanOptionsIntegration->value => 'API integration for loanoptions.ai.',
        ]);

        Auth::extend('mycrm', fn () => new MyCrmGuard(request()->bearerToken() ?? ''));

        Passport::ignoreRoutes();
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
    }

    private function getDataForQueueFailing($event)
    {
        $payload = json_decode($event->job->getRawBody());
        $data = unserialize($payload->data->command);

        if (is_array($data->data) && isset($data->data[0])) {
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
}
