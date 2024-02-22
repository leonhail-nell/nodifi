<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Controllers\SalesforceDataController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;
use Laravel\Dusk\Browser;
use Mockery\MockInterface;
use Omniphx\Forrest\Client;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;

class DuskServiceProvider extends ServiceProvider
{
    public const DUSK_ENVIRONMENT = 'browser-testing';

    public static function browser($browser): Browser
    {
        return $browser;
    }

    public function boot(): void
    {
        if (App::environment(self::DUSK_ENVIRONMENT)) {
            App::bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));
            App::bind('forrest', fn () => mock(Client::class, function (MockInterface $mock) {
                $mock->shouldReceive('setCredentials')->withAnyArgs();
                $mock->shouldIgnoreMissing();
            }));
            App::bind('forrest.levin', fn () => mock(Client::class, function (MockInterface $mock) {
                $mock->shouldReceive('setCredentials')->withAnyArgs();
                $mock->shouldIgnoreMissing();
            }));
            App::bind('forrest.utlimo', fn () => mock(Client::class, function (MockInterface $mock) {
                $mock->shouldReceive('setCredentials')->withAnyArgs();
                $mock->shouldIgnoreMissing();
            }));
        }

        Browser::macro('waitForInertia', function ($seconds = 5): Browser {
            $browser = DuskServiceProvider::browser($this);
            $driver = $browser->driver;

            $currentCount = $driver->executeScript('return window.inertiaEventCounter.routerFinish;');

            return $browser
                ->waitUsing(
                    $seconds,
                    100,
                    fn () => $driver->executeScript("return window.inertiaEventCounter.routerFinish > {$currentCount};"),
                    'Waited %s seconds for Inertia.js to finish navigation.'
                );
        });

        Browser::macro('waitForTransition', function (): Browser {
            $browser = DuskServiceProvider::browser($this);

            // Assume CSS transitions do not exceed 500ms.
            return $browser->pause(500);
        });
    }
}
