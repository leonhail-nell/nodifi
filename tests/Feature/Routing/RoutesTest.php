<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\ProviderLoginController;
use Flat3\Lodata\Controller\OData;
use Tests\TestCase;

use function Pest\Laravel\get;

uses(TestCase::class);

/*
 * Regression coverage for the Laravel 13 Shift tightening of the
 * PlatformController catch-all regex in routes/platform.php. The new negative
 * lookahead excluded api/admin/nova/horizon/oauth but omitted `odata`, so
 * requests to `/odata/...` on a nodifi or afx domain were swallowed by the
 * SPA catch-all and returned the HTML portal view instead of being handled by
 * flat3/lodata.
 */

beforeEach(function () {
    test()->withoutVite();
});

describe('Lodata routing on portal domains', function () {
    it('routes /odata/ to lodata on a nodifi portal domain, not to the SPA catch-all', function () {
        get('http://nodifi-portal.test/odata/');

        expect(app('router')->current()->getActionName())->toBe(OData::class.'@handle');
    });

    it('routes /login/okta to correct controller', function () {
        get('http://nodifi-portal.test/login/okta');

        expect(app('router')->current()->getActionName())->toBe(ProviderLoginController::class.'@redirectToProvider');
    });

    it('routes /odata/ to lodata on an AFX domain, not to the SPA catch-all', function () {
        get('http://asset-finance-exchange.test/odata/');

        expect(app('router')->current()->getActionName())->toBe(OData::class.'@handle');
    });

    it('still serves the SPA view for non-excluded paths on the nodifi portal domain', function () {
        get('http://nodifi-portal.test/dashboard')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/html; charset=UTF-8');
    });

    it('still routes api paths away from the SPA catch-all', function () {
        $response = get('http://nodifi-portal.test/api/v2/non-existent-endpoint');

        expect(app('router')->current()?->getActionName())
            ->not->toBe('App\Http\Controllers\PlatformController');
    });
});
