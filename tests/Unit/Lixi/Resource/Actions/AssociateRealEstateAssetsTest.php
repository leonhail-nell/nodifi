<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\AssociateRealEstateAssets;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates real estate asset with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-3f2553ca-5ee8-4ea1-aa31-0d62b3d1bb05-mortgage-liability')));

    $traveler->setFamResource(
        'Family_5163101',
        ($person = $application->people()->create())->getKey()
    );

    $this->invokeAction(AssociateRealEstateAssets::class, $traveler);

    // Owner occupied mortgage
    expect($application->assets()->where([
        'kind_id' => '10-16',
        'asset_description' => 'Owner Primary',
        'asset_value' => 500000.00,
    ])
        ->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))
        ->whereHas('expenses', fn ($q) => $q->where([
            'kind_id' => '11-6',
            'payment_amount' => 3500.00,
            'payment_frequency' => 'Monthly',
            'financial_institution' => 'Other',
            'other_institution' => 'ANZ Australia',
        ]))
        ->whereHas('liabilities', fn ($q) => $q->where([
            'kind_id' => '13-21',
            'liability_description' => 'Owner Occupied - Residential',
            'amount_financed' => 390000.00,
            'amount_owing' => 386999.00,
            'financial_institution' => 'Other',
            'other_institution' => 'ANZ Australia',
            'loan_account_number' => '123456789',
        ]))
        ->exists())->toBeTrue();
});

it('does not associate a real estate asset with no kind', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439-kindless-real-estate-asset')));

    $traveler->setFamResource(
        'Family_5163091',
        ($personOne = $application->people()->create())->getKey()
    );

    $traveler->setFamResource(
        'Family_5163092',
        ($personTwo = $application->people()->create())->getKey()
    );

    $this->invokeAction(AssociateRealEstateAssets::class, $traveler);

    // Owner occupied asset with no kind
    expect($application->assets()->where([
        'asset_description' => 'Owner Primary',
        'asset_value' => 2000000.00,
        'description_other' => 'Owns',
    ])
        ->doesntExist())->toBeTrue();
});
