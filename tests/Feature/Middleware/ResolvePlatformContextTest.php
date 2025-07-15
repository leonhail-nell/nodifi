<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Http\Controllers\PlatformController;
use App\Http\Middleware\ResolvePlatformContext;
use Database\Seeders\PlatformsSeeder;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Route;
use Tests\TenantedTestCase;

use function Pest\Laravel\get;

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
        $this->call('GET', 'http://pilot.introducer.test/testing');

        expect(Context::get('platform')->id)->toBe(Platform::IntroducerPortal->id());
        expect(Context::get('platform-domain'))
            ->domain->toBe('pilot.introducer.test')
            ->group_id->toBe('1');

        expect(Context::get('platform-group'))->id->toBe('1');

        $this->call('GET', 'http://pilot.introducer.test/login')->assertOk();

        $this->call('GET', 'http://portal.introducer.test/testing');

        expect(Context::get('platform')->id)->toBe(Platform::IntroducerPortal->id());
        expect(Context::get('platform-domain'))
            ->domain->toBe('portal.introducer.test')
            ->group_id->toBe('1');
        expect(Context::get('platform-group'))->id->toBe('1');

        $this->call('GET', 'http://portal.introducer.test/login')
            ->assertOk();
    });

    it('can reach customer portal', function () {
        $this->call('GET', 'http://portal.customer.test/testing');

        expect(Context::get('platform')->id)->toBe(Platform::CustomerPortal->id());
        expect(Context::get('platform-domain'))
            ->domain->toBe('portal.customer.test')
            ->group_id->toBe('1');

        expect(Context::get('platform-group'))->id->toBe('1');

        $this->call('GET', 'http://portal.customer.test/login')->assertViewIs('customer-portal')->assertOk();
    });

    it('handles an unexpected request to the platform controller', function () {
        Route::middleware([
            ResolvePlatformContext::class,
        ])->get('/invalid-platform', PlatformController::class);

        get('/invalid-platform')->assertNotFound();
    });
});
