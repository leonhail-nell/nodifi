<?php

declare(strict_types=1);

use App\Equifax\Controllers\SubmitApplicationBusinessReportController;
use App\Equifax\Enums\Product;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitBeneficialOwner;
use App\Jobs\SubmitCompanyFileCurrent;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');

    $this->application = Application::factory()
        ->withCompanyApplicant()
        ->create([
            'owner_user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
        ]);
});

describe(SubmitApplicationBusinessReportController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.equifax-reports.reports.business.create', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access to the endpoint if user does not belong to the application', function () {
        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => false,
            ],
        ])->create());

        postJson(
            uri: route('api.v2.equifax-reports.reports.business.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'businessId' => $this->application->primaryBusiness()->id,
                'acn' => '000425865',
                'organisationName' => 'Test Company',
                'product' => ReportType::CompanyBeneficialOwnership->value,
            ],
        )->assertForbidden();
    });

    it('prevents access to the endpoint if user does not have equifax access', function () {
        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.business.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'businessId' => $this->application->primaryBusiness()->id,
                'acn' => '000425865',
                'organisationName' => 'Test Company',
                'product' => ReportType::CompanyBeneficialOwnership->value,
            ],
        )->assertForbidden();
    });

    it('successfully validates the acn on the report request', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.business.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'businessId' => $this->application->primaryBusiness()->id,
                'acn' => '000003002',
                'organisationName' => 'Test Company',
                'product' => Product::CompanyBeneficialOwnership->value,
            ],
        )->assertUnprocessable()
            ->assertJsonValidationErrors([
                'acn',
            ]);
    });

    it('successfully rejects unsupported product types for the business report request', function (Product $product) {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.business.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'businessId' => $this->application->primaryBusiness()->id,
                'acn' => '000425865',
                'organisationName' => 'Test Company',
                'product' => $product->value,
            ],
        )->assertUnprocessable()
            ->assertJsonValidationErrors([
                'product',
            ]);
    })->with([
        [
            'product' => Product::CompanyFileComprehensive,
        ],
        [
            'product' => Product::PPSRSearch,
        ],
        [
            'product' => Product::ScoreSeeker,
        ],
        [
            'product' => Product::EquifaxApply,
        ],
        [
            'product' => Product::EquifaxCommercialApply,
        ],
    ]);

    it('successfully creates a beneficial owner report and returns the report data', function () {
        Queue::fake(SubmitBeneficialOwner::class);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.business.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'businessId' => $this->application->primaryBusiness()->id,
                'organisationName' => 'Test Company',
                'product' => Product::CompanyBeneficialOwnership->value,
                'acn' => '000425865',
            ],
        )->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->status->toBe(Status::Pending->value)
                    ->reportType->toBe(ReportType::CompanyBeneficialOwnership->value)
                    ->name->toBe('Test Company')
                    ->description->toBe('ACN: 000 425 865');

                expect($this->application->refresh())
                    ->equifaxReports->count()->toBe(1)
                    ->and($this->application->equifaxReports->first())
                    ->id->toBe($response->json('id'));
            });

        Queue::assertPushed(SubmitBeneficialOwner::class);
    });

    it('successfully creates a company file current report and returns the report data', function () {
        Queue::fake(SubmitCompanyFileCurrent::class);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.business.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'businessId' => $this->application->primaryBusiness()->id,
                'organisationName' => 'Test Company',
                'product' => Product::CompanyFileCurrent->value,
                'acn' => '000425865',
            ],
        )->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->status->toBe(Status::Pending->value)
                    ->reportType->toBe(ReportType::CompanyFileCurrent->value)
                    ->name->toBe('Test Company')
                    ->description->toBe('ACN: 000 425 865');

                expect($this->application->refresh())
                    ->equifaxReports->count()->toBe(1)
                    ->and($this->application->equifaxReports->first())
                    ->id->toBe($response->json('id'));
            });

        Queue::assertPushed(SubmitCompanyFileCurrent::class);
    });

    it('will link an equifax report instance to a business', function () {
        Queue::fake(SubmitCompanyFileCurrent::class);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.business.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'businessId' => $this->application->primaryBusiness()->id,
                'organisationName' => 'Test Company',
                'product' => Product::CompanyFileCurrent->value,
                'acn' => '000425865',
            ],
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($this->application->primaryBusiness()->equifaxReports)
                ->toHaveCount(1)
                ->first()
                ->id->toBe($response->json('id'))
            );
    });
});
