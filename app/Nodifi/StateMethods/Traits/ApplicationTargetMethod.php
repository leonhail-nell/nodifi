<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait ApplicationTargetMethod
{
    /**
     * Accept any case for passed value for `target` key.
     * Log the application if passed argument `target` is empty.
     */
    protected function applicationTarget(array $args): bool
    {
        /** @var Application */
        $application = $this->app;
        $targetArgument = data_get($args, 'target');

        if (! $targetArgument) {
            Log::warning('There is no `target` found in the passed argument', $application->toArray());
        }

        return Str::lower((string) $application->target) === Str::lower($targetArgument);
    }
}
