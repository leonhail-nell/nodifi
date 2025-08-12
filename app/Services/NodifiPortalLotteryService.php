<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Lottery;

class NodifiPortalLotteryService
{
    private static ?bool $nodifiPortalResult = null;

    /**
     * Get the nodifi portal lottery result with caching to ensure consistency.
     */
    public static function getNodifiPortalResult(): bool
    {
        if (self::$nodifiPortalResult !== null) {
            return self::$nodifiPortalResult;
        }

        $enabled = config('features.nodifi_portal.enabled');
        $chances = config('features.nodifi_portal.chances');
        $outOf = config('features.nodifi_portal.out_of');

        $result = ! app()->runningUnitTests() && $enabled ? Lottery::odds($chances, $outOf)->choose() : $enabled;

        return self::$nodifiPortalResult = $result;
    }

    /**
     * Clear the cached lottery result.
     */
    public static function clearCache(): void
    {
        self::$nodifiPortalResult = null;
    }
}
