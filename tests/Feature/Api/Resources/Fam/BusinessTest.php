<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Business as LenderBusiness;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
);

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can create a business with lender field null', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $response = $this
        ->withResourceType('businesses')
        ->doCreate([
            'type' => 'businesses',
            'attributes' => [
                'lender' => null,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->tap(function (TestResponse $r) {
            expect($r->json('data.attributes.lender.pepper.mainBusinessActivity'))->toBeNull();
            expect($r->json('data.attributes.lender.pepper.industry'))->toBeNull();
        })
        ->assertStatus(Response::HTTP_CREATED);

    tap(Business::where('id', $response->json('data.id'))->value('lender'), function (LenderBusiness $lender) {
        expect($lender)->toBeInstanceOf(LenderBusiness::class);

        expect($lender->pepper->industry)->toBeNull();
        expect($lender->pepper->mainBusinessActivity)->toBeNull();
    });
});

it('can display lender fields', function () {
    $business = Business::factory()
        ->for(Application::factory())
        ->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);

    $this
        ->withResourceType('businesses')
        ->doRead($business->id)
        ->tap(function (TestResponse $r) {
            expect($r->json('data.attributes.lender.pepper.mainBusinessActivity'))->toBe('testing things');
            expect($r->json('data.attributes.lender.pepper.industry'))->toBe(IndustryType::financialAndInsuranceServices()->value);
        })
        ->assertStatus(Response::HTTP_OK);
});

it('can set lender fields', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $response = $this
        ->withResourceType('businesses')
        ->doCreate([
            'type' => 'businesses',
            'attributes' => [
                'nature_of_business' => 'testing things',
                'lender' => [
                    'pepper' => [
                        'industry' => (string) IndustryType::financialAndInsuranceServices(),
                    ],
                ],
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->tap(function (TestResponse $r) {
            expect($r->json('data.attributes.lender.pepper.mainBusinessActivity'))->toBe('testing things');
            expect($r->json('data.attributes.lender.pepper.industry'))->toBe(IndustryType::financialAndInsuranceServices()->value);
        })
        ->assertStatus(Response::HTTP_CREATED);

    tap(Business::firstWhere('id', $response->json('data.id')), function (Business $business) {
        expect($business->lender)->toBeInstanceOf(LenderBusiness::class);

        expect($business->lender->pepper->mainBusinessActivity)->toBe('testing things');
        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $business->lender->pepper->industry);
    });
});

it('can update lender field data', function () {
    $business = Business::factory()
        ->for(Application::factory())
        ->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);

    $this
        ->withResourceType('businesses')
        ->doUpdate([
            'type' => 'businesses',
            'id' => (string) $business->getKey(),
            'attributes' => [
                'nature_of_business' => 'businessy things',
                'lender' => [
                    'pepper' => [
                        'industry' => (string) IndustryType::mining(),
                    ],
                ],
            ],
        ])
        ->tap(function (TestResponse $r) {
            expect($r->json('data.attributes.lender.pepper.mainBusinessActivity'))->toBe('businessy things');
            expect($r->json('data.attributes.lender.pepper.industry'))->toBe(IndustryType::mining()->value);
        })
        ->assertStatus(Response::HTTP_OK);

    tap($business->fresh(), function (Business $business) {
        expect($business->lender->pepper->mainBusinessActivity)->toBe('businessy things');

        EnumAssertions::assertSameEnum(IndustryType::mining(), $business->lender->pepper->industry);
    });
});

it('accepts abn null values', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->create();

    $this
        ->withResourceType('businesses')
        ->doCreate([
            'type' => 'businesses',
            'attributes' => [
                'abn-number' => null,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])->assertStatus(Response::HTTP_CREATED);
});
