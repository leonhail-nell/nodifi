<?php

namespace App\Providers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Money\Currencies\ISOCurrencies;
use Money\Formatter\DecimalMoneyFormatter;
use Money\Formatter\IntlMoneyFormatter;
use NumberFormatter;

class MoneyProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(NumberFormatter::class, function () {
            return tap(new NumberFormatter('en_au', NumberFormatter::CURRENCY), function (NumberFormatter $formatter) {
                $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_FLOOR);
            });
        });

        $this->app->singleton(IntlMoneyFormatter::class, function (Application $app): IntlMoneyFormatter {
            return new IntlMoneyFormatter(
                $app->make(NumberFormatter::class),
                new ISOCurrencies
            );
        });

        $this->app->singleton(DecimalMoneyFormatter::class, function (): DecimalMoneyFormatter {
            return new DecimalMoneyFormatter(new ISOCurrencies);
        });
    }
}
