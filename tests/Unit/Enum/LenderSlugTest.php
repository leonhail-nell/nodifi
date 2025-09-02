<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use Illuminate\Support\Facades\Schema;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns a lender', function () {
    test()->assertInstanceOf(
        Lender::class,
        LenderSlug::Westpac->toApplicationLender()
    );
});

it('explodes when lenders mismatch', function () {
    Schema::disableForeignKeyConstraints();
    LenderSlug::AFS->toApplicationLender()->delete();
    Schema::enableForeignKeyConstraints();

    LenderSlug::AFS->toApplicationLender();
})->throws(RuntimeException::class);

it('can be created from an application', function () {
    $application = Application::factory()
        ->withLoan([
            'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Capital)->id,
        ])
        ->create();

    expect(LenderSlug::fromApplication($application))->toBe(LenderSlug::Capital);
});

it('handles an application with no lender', function () {
    $application = Application::factory()->create();

    expect(LenderSlug::fromApplication($application))->toBeNull();
});
