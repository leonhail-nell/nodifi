<?php

declare(strict_types=1);

namespace App\Providers;

use App\Nodifi\Money\Money;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use RuntimeException;
use Spatie\LaravelData\Optional;
use Tests\TestCase;

class MacroServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->bootFactoryMacros();
        $this->bootTestMacros();
        $this->bootUrlMacros();
        $this->bootRequestMacros();
        $this->bootArrayMacros();
        $this->bootFormRequestMacros();
    }

    private function bootFactoryMacros()
    {
        Factory::macro('states', function (array $states) {
            return array_reduce($states, fn ($factory, $state) => $factory->{$state}(), $this);
        });
    }

    private function bootTestMacros()
    {
        TestResponse::macro('assertValidationFields', function (string ...$fields) {
            /** @var \Illuminate\Testing\TestResponse $this */
            TestCase::assertEqualsCanonicalizing($fields, array_keys($this->json()['errors']));
        });
    }

    private function bootUrlMacros()
    {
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
    }

    private function bootRequestMacros()
    {
        Request::macro('optional', function (string $key, ?callable $mappingFn = null, $default = null) {
            /** @var \Illuminate\Http\Request $this */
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

        Request::macro('authenticatedUser', function (): User {
            /** @var \Illuminate\Http\Request $this */
            throw_unless(
                filled($user = $this->user()),
                new RuntimeException('Request is missing an authenticated user.')
            );

            return $user;
        });

        Request::macro('localDate', function (string $key): ?CarbonInterface {
            /** @var \Illuminate\Http\Request $this */
            return $this
                ->date($key)
                ?->shiftTimezone(config('app.timezone') ?: 'UTC')
                ->startOfDay() ?: null;
        });
    }

    private function bootArrayMacros()
    {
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
    }

    private function bootFormRequestMacros()
    {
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
}
