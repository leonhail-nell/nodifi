<?php

namespace App\Providers;

use App\Http\Controllers\EmailController;
use App\Nodifi\Money\Money;
use App\Nodifi\NodifiData;
use App\Nodifi\SMS\SendSMS;
use Carbon\CarbonImmutable;
use CloudCreativity\LaravelJsonApi\LaravelJsonApi;
use Exception;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Illuminate\Validation\Rules\Password;
use Spatie\LaravelData\Optional;
use Tests\TestCase;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Password::defaults(fn () => Password::min(12)->mixedCase()->letters()->numbers()->symbols()->uncompromised());

        $this->app->singleton('nodifi.data', fn () => new NodifiData());
        $this->app->singleton('sms.sender', fn () => new SendSMS());

        if (! $this->app->environment('production', 'staging', 'review')) {
            $this->app->register(DuskServiceProvider::class);
            $this->app->register(ParallelTestingProvider::class);

            Factory::macro('states', function (array $states) {
                return array_reduce($states, fn ($factory, $state) => $factory->{$state}(), $this);
            });

            TestResponse::macro('assertValidationFields', function (string ...$fields) {
                /** @var \Illuminate\Testing\TestResponse $this */
                TestCase::assertEqualsCanonicalizing($fields, array_keys($this->json()['errors']));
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

        /** @var \Illuminate\Http\Request $this */
        Request::macro('optional', function (string $key, ?callable $mappingFn = null, $default = null) {
            if ($this->has($key) && is_null($this->input($key))) {
                return $default;
            }

            $mappingFn = $mappingFn ?: fn ($value) => $value;

            return $this->has($key) ? $mappingFn($this->input($key)) : Optional::create();
        });

        Request::macro('money', function (string $key): Money {
            /** @var \Illuminate\Http\Request $this */
            return Money::make($this->input($key));
        });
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

                $emailData = [
                    'to' => config('mail.to.platform_errors.address'),
                    'subject' => $env.' - Queue Failing',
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

        Arr::macro('forgetRecursive', function (array &$array, array|string $unwanted) {
            $unwanted = Arr::wrap($unwanted);

            Arr::forget($array, $unwanted);

            foreach ($array as &$value) {
                if (is_array($value)) {
                    $value = Arr::forgetRecursive($value, $unwanted);
                }
            }

            return $array;
        });

        /**
         * This is a macro added to the Arr class to snake_case all keys in an array. Is used in
         * conjunction with safeSnake() macro below to allow the frontend to handle when the request
         * sends an array structure as the value.
         *
         * @return array<string, mixed>
         */
        Arr::macro('snakeCaseKey', function (array &$array) {
            return collect($array)->mapWithKeys(fn (mixed $value, string $key) => [
                Str::of($key)->snake()->toString() => is_array($value) ? Arr::snakeCaseKey($value) : $value,
            ])->all();
        });

        /**
         * In order to allow the frontend to pass us camelCased input, but store it in the database
         * seamlessly, which is using snake_cased keys, provide a macro that takes the validated
         * input, re-key those values to snake_cased values, and return them all in one array.
         *
         * @return array<string, mixed>
         */
        FormRequest::macro('safeSnake', function () {
            /** @var \Illuminate\Foundation\Http\FormRequest $this */
            return $this->safe()->collect()->mapWithKeys(fn (mixed $value, string $key) => [
                Str::of($key)->snake()->toString() => is_array($value) ? Arr::snakeCaseKey($value) : $value,
            ])->all();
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
