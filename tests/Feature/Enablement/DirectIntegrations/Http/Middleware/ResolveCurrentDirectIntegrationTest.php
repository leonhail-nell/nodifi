<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Http\Middleware\ResolveCurrentDirectIntegration;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('resolves a pepper consumer integration', function () {
    $application = Application::factory()
        ->withLoan([
            'actual_lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first()->id,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
        ])
        ->create();

    $request = Request::create('test')->merge(['application' => $application]);
    $middleware = app(ResolveCurrentDirectIntegration::class);
    $middleware->handle($request, fn () => response()->noContent());

    expect(app(SupportedDirectIntegration::class))
        ->lender->toBe(LenderSlug::Pepper)
        ->feature->toBe(LenderFeature::ConsumerSecured);
});

it('throws a validation exception when a direct integration is not supported', function () {
    $application = Application::factory()
        ->withLoan([
            'actual_lender_id' => null,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
        ])
        ->create();

    $request = Request::create('test')->merge(['application' => $application]);
    $middleware = app(ResolveCurrentDirectIntegration::class);

    expect(fn () => $middleware->handle($request, fn () => response()->noContent()))
        ->toThrow(ValidationException::class);
});
