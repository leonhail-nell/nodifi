<?php

declare(strict_types=1);

use App\Equifax\Enums\Product;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

it('returns list of equifax products', function () {
    $actor = $this->resolveActor('user');
    getJson(
        uri: route('api.v2.equifax-reports.products.index'),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function ($response) {
            expect($data = $response->json())
                ->toHaveCount(6)
                ->toMatchSnapshot()
                ->and($data)
                ->{0}->title->toBe(Product::ScoreSeeker->value)
                ->{1}->title->toBe(Product::EquifaxApply->value)
                ->{2}->title->toBe(Product::EquifaxCommercialApply->value)
                ->{3}->title->toBe(Product::CompanyFileCurrent->value)
                ->{4}->title->toBe(Product::PPSRSearch->value)
                ->{5}->title->toBe(Product::CompanyBeneficialOwnership->value);
        });
});

it('returns null price', function () {
    $actor = $this->resolveActor('user');
    getJson(
        uri: route('api.v2.equifax-reports.products.index'),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json())
                ->{2}->title->toBe(Product::EquifaxCommercialApply->value)
                ->{2}->price->not->toBeNull();
        });
});
