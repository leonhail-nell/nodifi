<?php

declare(strict_types=1);

use App\Data\Applications\ApplicationData;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Http\Controllers\Api\Application\CreateApplicationController;
use App\Models\Application\Application;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(CreateApplicationController::class, function () {
    it('shows validation error is user not accessible', function () {
        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Business->value,
                'productType' => ProductType::ChattelMortgageSSA->value,
                'assignTo' => $this->resolveActor('admin')->id,
            ],
            headers: $this->authenticateAs($this->resolveActor('user'))
        )->assertUnprocessable()
            ->assertJsonValidationErrors('assignTo');
    });

    it('fails with bogus ids', function () {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => 'not a type',
                'assignTo' => 'asdf',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'assignTo',
                'applicationType'
            );
    });

    it('creates commercial applications without product type', function () {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Commercial->value,
                'assignTo' => $this->actor->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(ApplicationData::class);
                expect($response->json())
                    ->applicationFormType->toBe(ApplicationFormType::Commercial->value)
                    ->isCommercial->toBeTrue();
            });

        expect(Application::query()->count())
            ->toBeOne()
            ->and(Application::query()->first())
            ->applicationFormType->toBe(ApplicationFormType::Commercial);
    });

    it('creates individual applications for personal use', function (ProductType $productType) {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Individual->value,
                'isForBusiness' => false,
                'assignTo' => $this->actor->id,
                'productType' => $productType->value,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(ApplicationData::class);
                expect($response->json())
                    ->applicationFormType->toBe(ApplicationFormType::Individual->value)
                    ->isCommercial->toBeFalse();
            });

        expect(Application::query()->count())->toBeOne();
    })->with('consumerProductTypes');

    it('creates individual applications for business use', function (ProductType $productType) {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Individual->value,
                'isForBusiness' => true,
                'assignTo' => $this->actor->id,
                'productType' => $productType->value,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(ApplicationData::class);
                expect($response->json())
                    ->applicationFormType->toBe(ApplicationFormType::Individual->value)
                    ->isCommercial->toBeTrue();
            });

        expect(Application::query()->count())->toBeOne();
    })->with('businessProductTypes');

    it('creates business applications', function (ProductType $productType) {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Business->value,
                'assignTo' => $this->actor->id,
                'productType' => $productType->value,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(ApplicationData::class);
                expect($response->json())
                    ->applicationFormType->toBe(ApplicationFormType::Business->value)
                    ->isCommercial->toBeTrue();
            });

        expect(Application::query()->count())->toBeOne();
    })->with('businessProductTypes');

    it('requires product type for individual applications', function () {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Individual->value,
                'isForBusiness' => false,
                'assignTo' => $this->actor->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('productType');
    });

    it('ensures product type provided is valid for consumer individual applications', function () {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Individual->value,
                'isForBusiness' => false,
                'assignTo' => $this->actor->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('productType');
    })->with('businessProductTypes');

    it('ensures product type provided is valid for commercial individual applications', function () {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Individual->value,
                'isForBusiness' => true,
                'assignTo' => $this->actor->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('productType');
    })->with('consumerProductTypes');

    it('requires product type for business applications', function () {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Business->value,
                'assignTo' => $this->actor->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('productType');
    });

    dataset('consumerProductTypes', fn () => [
        'Consumer Loan' => ProductType::ConsumerLoan,
        'Personal Loan' => ProductType::PersonalLoan,
    ]);

    dataset('businessProductTypes', fn () => [
        'Chattel Mortgage SSA' => ProductType::ChattelMortgageSSA,
        'Rental Operating Lease' => ProductType::RentalOperatingLease,
        'Business Funding' => ProductType::BusinessFunding,
        'Insurance Premium Funding' => ProductType::InsurancePremiumFunding,
        'Lease Novated Lease' => ProductType::LeaseNovatedLease,
    ]);

    it('excludes the product type validation for commercial applications if provided in the payload', function () {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'applicationType' => ApplicationFormType::Commercial->value,
                'assignTo' => $this->actor->id,
                'productType' => ProductType::ChattelMortgageSSA->value,
            ],
            headers: $this->authenticateAsActor()
        )
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(ApplicationData::class);
                expect($response->json())
                    ->applicationFormType->toBe(ApplicationFormType::Commercial->value)
                    ->isCommercial->toBeTrue();
            });

        expect(Application::query()->count())
            ->toBeOne()
            ->and(Application::query()->first())
            ->applicationFormType->toBe(ApplicationFormType::Commercial);
    });
});
