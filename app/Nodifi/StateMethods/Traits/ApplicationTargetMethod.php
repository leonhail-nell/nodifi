<?php

namespace App\Nodifi\StateMethods\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait ApplicationTargetMethod
{
    /**
     * Accept any case for passed value for `target` key.
     * Log the application if passed argument `target` is empty.
     *
     * @param  array  $args
     */
    protected function applicationTarget($args): bool
    {
        /** @var \App\Models\Application\Application */
        $application = $this->app;
        $targetArgument = data_get($args, 'target');

        if (! $targetArgument) {
            Log::warning('There is no `target` found in the passed argument', $application->toArray());
        }

        return Str::lower((string) $application->target) === Str::lower($targetArgument);
    }
}
