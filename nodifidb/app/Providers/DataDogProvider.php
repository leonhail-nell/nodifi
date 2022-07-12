<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Monolog\Formatter\JsonFormatter;
use Monolog\Handler\FormattableHandlerInterface;

class DataDogProvider extends ServiceProvider
{
    public function register()
    {
        // When in production, we need to format logfiles as JSON so they are sent to Datadog correctly
        if ($this->app->environment('production', 'staging')) {
            foreach (logger()->getLogger()->getHandlers() as $handler) {
                if ($handler instanceof FormattableHandlerInterface) {
                    /** @var \Monolog\Handler\FormattableHandlerInterface $handler */
                    $handler->setFormatter($this->getJsonFormatter());
                }
            }

            logger()->getLogger()->pushProcessor(function ($record) {
                $record['headers'] = request()->headers->all();

                return $record;
            });
        }
    }

    private function getJsonFormatter(): JsonFormatter
    {
        return tap(new JsonFormatter, function (JsonFormatter $formatter) {
            $formatter->includeStacktraces();
        });
    }
}
