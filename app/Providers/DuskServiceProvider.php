<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Dusk\Browser;

class DuskServiceProvider extends ServiceProvider
{
    public static function browser($browser): Browser
    {
        return $browser;
    }

    public function boot(): void
    {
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
