<?php

declare(strict_types=1);

namespace App\MyCRM\Concerns;

use Illuminate\Support\Facades\Log;

trait InteractsWithMyCrm
{
    /**
     * Returns true if MyCRM sync is enabled via configuration.
     *
     * Logs a debug message when sync is disabled to aid troubleshooting.
     * Defaults to false, so sync must be explicitly enabled in production
     * via the MYCRM_SYNC_ENABLED environment variable.
     */
    protected function shouldSync(): bool
    {
        if (config('services.mycrm.sync_enabled')) {
            return true;
        }

        Log::debug('MyCRM sync disabled: skipping operation', [
            'config_key' => 'services.mycrm.sync_enabled',
        ]);

        return false;
    }
}
