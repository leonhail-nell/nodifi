<?php

declare(strict_types=1);

use App\Calculators\StatementsOfPosition\Controllers\DownloadStatementOfPositionController;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(DownloadStatementOfPositionController::class, function () {
    it('returns a download response', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position.download'), [
                'name' => 'Sam Greenwood',
                'description' => 'Position for Mr. Greenwood',
                'assets' => [
                    [
                        'description' => '123 Fake Street Adelaide SA 5000',
                        'category' => 'Property',
                        'amount' => 1_000_000,
                    ],
                ],
                'liabilities' => [
                    [
                        'description' => 'Mortgage for 123 Fake Street Adelaide SA 5000',
                        'category' => 'Mortgages',
                        'amount' => 400_000,
                    ],
                ],
            ])
            ->assertOk()
            ->assertDownload();
    })->skip(
        conditionOrMessage: getenv('GITHUB_ACTIONS') === 'true' || fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('validates the input data', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position.download'), [
                'name' => '',
                'description' => '',
                'assets' => [
                    [
                        'description' => '',
                        'category' => '',
                        'amount' => null,
                    ],
                ],
                'liabilities' => [
                    [
                        'description' => '',
                        'category' => '',
                        'amount' => null,
                    ],
                ],
            ])
            ->assertBadRequest()
            ->assertValidationFields(
                'assets.0.amount',
                'assets.0.category',
                'assets.0.description',
                'liabilities.0.amount',
                'liabilities.0.category',
                'liabilities.0.description',
            );
    });

    it('handles an empty name and description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position.download'), [
                'name' => '',
                'description' => '',
                'assets' => [
                    [
                        'description' => '123 Fake Street Adelaide SA 5000',
                        'category' => 'Property',
                        'amount' => 1_000_000,
                    ],
                ],
                'liabilities' => [
                    [
                        'description' => 'Mortgage for 123 Fake Street Adelaide SA 5000',
                        'category' => 'Mortgages',
                        'amount' => 400_000,
                    ],
                ],
            ])
            ->assertOk()
            ->assertDownload();
    })->skip(
        conditionOrMessage: getenv('GITHUB_ACTIONS') === 'true' || fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
});
