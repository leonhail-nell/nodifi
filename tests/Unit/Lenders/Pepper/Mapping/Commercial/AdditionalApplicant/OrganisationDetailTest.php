<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\OrganisationDetail;
use App\Lenders\Integrations\Pepper\Enum\Commercial\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\Title;
use App\Lenders\Integrations\Pepper\Enum\Commercial\YesNo;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('correctly maps organisation details', function () {
    $business = Business::factory()->create([
        'kind_id' => (string) BusinessKind::trust(),
        'abn_number' => '85661663681',
        'acn_number' => '661663681',
        'nature_of_business' => 'Test Business',
        'registered_business_name' => 'Quantum and Time Inc',
        'business_phone_number' => '0298765432',
        'date_registered_abn' => '2010-10-02',
        'lender' => [
            'pepper' => [
                'industry' => IndustryType::FinancialAndInsuranceServices->value,
                'previousIndustry' => IndustryType::AccommodationAndFoodServices->value,
                'title' => Title::director,
                'firstName' => 'The First Name',
                'lastName' => 'The Last Name',
                'mobile' => '0498765432',
                'email' => 'the.email@test.com',
                'isAuthorisedSignatory' => YesNo::yes,
            ],
        ],
    ]);

    expect(
        OrganisationDetail::fromBusiness($business)->toArray()
    )->toMatchSnapshot();
});

it('ommits authorised signatory details to null if not authorised', function () {
    $business = Business::factory()->create([
        'kind_id' => (string) BusinessKind::trust(),
        'abn_number' => '85661663681',
        'acn_number' => '280127683',
        'nature_of_business' => 'Test Business',
        'registered_business_name' => 'Quantum and Time Inc',
        'business_phone_number' => '0298765432',
        'date_registered_abn' => '2010-10-02',
        'lender' => [
            'pepper' => [
                'industry' => IndustryType::FinancialAndInsuranceServices->value,
                'previousIndustry' => IndustryType::AccommodationAndFoodServices->value,
                'title' => Title::director,
                'firstName' => 'The First Name',
                'lastName' => 'The Last Name',
                'mobile' => '0498765432',
                'email' => 'the.email@test.com',
                'isAuthorisedSignatory' => YesNo::no,
            ],
        ],
    ]);

    $this->assertArrayNotHasKey('authorisedSignatoryDetails', OrganisationDetail::fromBusiness($business)->toArray());
});
