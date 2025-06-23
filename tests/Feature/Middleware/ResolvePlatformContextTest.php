<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Http\Middleware\ResolvePlatformContext;
use Database\Seeders\PlatformsSeeder;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Platform');

beforeEach(function () {
    $this->artisan('db:seed', [
        '--class' => PlatformsSeeder::class,
    ]);
});

describe(ResolvePlatformContext::class, function () {
    it('can reach asset finance exchange', function () {
        $this->call('GET', 'http://asset-finance-exchange.test/testing');

        expect(Context::get('platform')->id)->toBe(Platform::Afx->id());
        expect(Context::get('platform-domain'))
            ->domain->toBe('asset-finance-exchange.test')
            ->group_id->toBe(null);
        expect(Context::has('platform-group'))->toBeFalse();

        $this->call('GET', 'http://asset-finance-exchange.test/login')
            ->assertOk()
            ->assertSee('Asset Finance Exchange');
    });

    it('can reach nodifi portal', function () {
        $this->call('GET', 'http://nodifi-portal.test/testing');

        expect(Context::get('platform')->id)->toBe(Platform::Nodifi->id());
        expect(Context::get('platform-domain'))
            ->domain->toBe('nodifi-portal.test')
            ->group_id->toBe(null);
        expect(Context::has('platform-group'))->toBeFalse();

        $this->call('GET', 'http://nodifi-portal.test/login')
            ->assertOk()
            ->assertSee('Nodifi Portal');
    });

    it('can reach introducer portal', function () {
        $this->call('GET', 'http://pilot.introducer-portal.test/testing');

        expect(Context::get('platform')->id)->toBe(Platform::IntroducerPortal->id());
        expect(Context::get('platform-domain'))
            ->domain->toBe('pilot.introducer-portal.test')
            ->group_id->toBe('1');

        expect(Context::get('platform-group'))->id->toBe('1');

        $this->call('GET', 'http://pilot.introducer-portal.test/login')->assertOk();

        $this->call('GET', 'http://pilot.introducer-portal.test/login')
            ->assertOk();

        $this->call('GET', 'http://copilot.introducer-portal.test/testing');

        expect(Context::get('platform')->id)->toBe(Platform::IntroducerPortal->id());
        expect(Context::get('platform-domain'))
            ->domain->toBe('copilot.introducer-portal.test')
            ->group_id->toBe('1');
        expect(Context::get('platform-group'))->id->toBe('1');

        $this->call('GET', 'http://copilot.introducer-portal.test/login')
            ->assertOk();
    });
});
