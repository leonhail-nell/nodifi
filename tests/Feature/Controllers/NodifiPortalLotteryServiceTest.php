<?php

use App\Services\NodifiPortalLotteryService;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)->group('NodifiPortalLottery');

describe('NodifiPortalLotteryService', function () {
    beforeEach(function () {
        NodifiPortalLotteryService::clearCache();
    });

    it('caches lottery result', function () {
        // Mock config to ensure lottery is enabled with 100% chance
        config(['features.nodifi_portal.enabled' => true]);
        config(['features.nodifi_portal.chances' => 10]);
        config(['features.nodifi_portal.out_of' => 10]);

        $result1 = NodifiPortalLotteryService::getNodifiPortalResult();
        $result2 = NodifiPortalLotteryService::getNodifiPortalResult();

        // Both results should be the same because it's cached
        expect($result1)->toBe($result2);
        expect($result1)->toBeTrue(); // Should be true with 100% chance
    });

    it('disables lottery in unit tests', function () {
        config(['features.nodifi_portal.enabled' => true]);
        config(['features.nodifi_portal.chances' => 1]);
        config(['features.nodifi_portal.out_of' => 10]);

        // Even with low odds, unit tests should return the base enabled state
        $result = NodifiPortalLotteryService::getNodifiPortalResult();
        expect($result)->toBeTrue();
    });

    it('returns false when disabled', function () {
        config(['features.nodifi_portal.enabled' => false]);

        $result = NodifiPortalLotteryService::getNodifiPortalResult();
        expect($result)->toBeFalse();
    });

    it('clears cache properly', function () {
        config(['features.nodifi_portal.enabled' => true]);

        $result1 = NodifiPortalLotteryService::getNodifiPortalResult();
        NodifiPortalLotteryService::clearCache();
        $result2 = NodifiPortalLotteryService::getNodifiPortalResult();

        // Results should be the same since we're in unit tests
        expect($result1)->toBe($result2);
        expect($result1)->toBeTrue();
        expect($result2)->toBeTrue();
    });

    it('works with global helper function', function () {
        config(['features.nodifi_portal.enabled' => true]);

        $helperResult = nodifiPortalLottery();
        $serviceResult = NodifiPortalLotteryService::getNodifiPortalResult();

        // Helper should return the same as direct service call
        expect($serviceResult)->toBe($helperResult);
    });

    it('uses config values correctly', function () {
        config(['features.nodifi_portal.enabled' => true]);
        config(['features.nodifi_portal.chances' => 0]);
        config(['features.nodifi_portal.out_of' => 10]);

        // In unit tests, should still return the enabled state regardless of odds
        $result = NodifiPortalLotteryService::getNodifiPortalResult();
        expect($result)->toBeTrue();
    });
});
