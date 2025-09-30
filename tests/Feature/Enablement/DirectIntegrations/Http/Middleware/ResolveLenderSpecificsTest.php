<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enablement\DirectIntegrations\Http\Middleware\ResolveLenderSpecifics;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('resolves a pepper consumer lender-specific data', function () {
    app()->bind(SupportedDirectIntegration::class, fn () => new SupportedDirectIntegration(
        LenderSlug::Pepper,
        LenderFeature::ConsumerSecured
    ));

    $request = Request::create('test');
    $middleware = app(ResolveLenderSpecifics::class);
    $middleware->handle($request, fn () => response()->noContent());

    expect(app(LenderSpecifics::class))
        ->form()
        ->toBe(LenderSpecificForm::PepperConsumer);
});

it('throws a validation exception when lender-specific data is not supported', function () {
    app()->bind(SupportedDirectIntegration::class, fn () => new SupportedDirectIntegration(
        LenderSlug::AdelaideBank,
        LenderFeature::ConsumerSecured
    ));

    $request = Request::create('test');
    $middleware = app(ResolveLenderSpecifics::class);

    expect(fn () => $middleware->handle($request, fn () => response()->noContent(), 'required'))
        ->toThrow(ValidationException::class);
});

it('resolves `null` when lender-specific data is not required', function () {
    app()->bind(SupportedDirectIntegration::class, fn () => new SupportedDirectIntegration(
        LenderSlug::AdelaideBank,
        LenderFeature::ConsumerSecured
    ));

    $request = Request::create('test');
    $middleware = app(ResolveLenderSpecifics::class);
    $middleware->handle($request, fn () => response()->noContent());

    expect(app(LenderSpecifics::class))->toBeNull();
});
