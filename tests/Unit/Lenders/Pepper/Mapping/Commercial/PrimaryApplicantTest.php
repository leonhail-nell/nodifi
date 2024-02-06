<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Address as CommercialAddress;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Addresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Income;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('maps primary applicant for a commercial entity', function () {
    $app = Application::factory()->commercialEntity()->create();
    $app->primaryBusiness()->update([
        'abn_number' => '89105230019',
        'acn_number' => '105230019',
        'nature_of_business' => 'Financial aggregation services',
        'lender' => [
            'pepper' => [
                'industry' => IndustryType::FinancialAndInsuranceServices->value,
            ],
        ],
    ]);

    $applicant = PrimaryApplicant::fromApplication($app);

    expect($applicant->abnContinuity)->toBeInstanceOf(AbnContinuity::class);
    expect($applicant->mainBusinessActivity)->toBe('Financial aggregation services');
    expect($applicant->abn)->toBe('89105230019');
    expect($applicant->acn)->toBe('105230019');
    expect($applicant->addresses)->toBeNull();
    expect($applicant->isAbnContinuityRequired)->toBeFalse();
    expect($applicant->industry)->toBe(IndustryType::FinancialAndInsuranceServices);

    EnumAssertions::assertSameEnum(ApplicantType::entity(), $applicant->applicantType);

    expect(Arr::except($applicant->toArray(), [
        'applicantId', // This changes every time and will break the snapshot
    ]))->toMatchSnapshot();
});

it('maps registered business address for a commercial entity', function () {
    $app = Application::factory()->commercialEntity()->create();
    $app->primaryBusiness()->update([
        'abn_number' => '89105230019',
        'acn_number' => '105230019',
        'nature_of_business' => 'Financial aggregation services',
        'lender' => [
            'pepper' => [
                'industry' => IndustryType::FinancialAndInsuranceServices->value,
            ],
        ],
    ]);
    $app->primaryBusiness()->addresses()->save(Address::factory()->for($app)->business()->create());

    $applicant = PrimaryApplicant::fromApplication($app);

    expect($applicant->addresses)->toBeInstanceOf(Addresses::class);
    expect($applicant->addresses->tradingAddress)->toBeInstanceOf(CommercialAddress::class);

    tap($applicant->addresses->tradingAddress, function (CommercialAddress $address) {
        expect($address->postalAddressSameAsTrading)->toBeTrue();
        expect($address->registeredAddressSameAsTrading)->toBeTrue();

        expect($address->addressLine1)->toBe('262 Marion Road');
        expect($address->suburb)->toBe('Netley');
        expect($address->postcode)->toBe('5037');

        expect($address->countryCode->is('AUS'))->toBeTrue();

        EnumAssertions::assertSameEnum(State::SA(), $address->state);
    });
});

it('accepts null abn and acn for a commercial applicant', function () {
    $app = Application::factory()->commercialEntity()->create();
    $app->primaryBusiness()->update([
        'abn_number' => null,
        'acn_number' => null,
    ]);

    $applicant = PrimaryApplicant::fromApplication($app);

    expect($applicant->abn)->toBeNull();
    expect($applicant->acn)->toBeNull();
});

it('maps a primary applicant for a self employed person', function () {
    $app = Application::factory()->commercialIndividual()->create();
    $app->primaryApplicant()->incomes()->save(
        Income::factory([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
        ])->currentSelfEmployed()->for($app)->create()
    );

    $applicant = PrimaryApplicant::fromApplication($app);

    expect($applicant->abnContinuity)->toBeInstanceOf(AbnContinuity::class);
    expect($applicant->mainBusinessActivity)->toBe('Financial aggregation services');
    expect($applicant->abn)->toBe('89105230019');
    expect($applicant->addresses)->toBeNull();
    expect($applicant->acn)->toBeNull();
    expect($applicant->isAbnContinuityRequired)->toBeFalse();
    expect($applicant->industry)->toBe(IndustryType::FinancialAndInsuranceServices);

    EnumAssertions::assertSameEnum(ApplicantType::entity(), $applicant->applicantType);

    expect(Arr::except($applicant->toArray(), [
        'applicantId', // This changes every time and will break the snapshot
    ]))->toMatchSnapshot();
});

it('maps trading address for a self employed person', function () {
    $app = Application::factory()->commercialIndividual()->create();
    $app->primaryApplicant()->incomes()->save(
        Income::factory([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
        ])->currentSelfEmployed()->for($app)
            ->for(Address::factory()->business()->for($app))->create()
    );

    $applicant = PrimaryApplicant::fromApplication($app);

    expect($applicant->addresses)->toBeInstanceOf(Addresses::class);
    expect($applicant->addresses->tradingAddress)->toBeInstanceOf(CommercialAddress::class);

    tap($applicant->addresses->tradingAddress, function (CommercialAddress $address) {
        expect($address->postalAddressSameAsTrading)->toBeTrue();
        expect($address->registeredAddressSameAsTrading)->toBeTrue();

        expect($address->addressLine1)->toBe('262 Marion Road');
        expect($address->suburb)->toBe('Netley');
        expect($address->postcode)->toBe('5037');

        expect($address->countryCode->is('AUS'))->toBeTrue();

        EnumAssertions::assertSameEnum(State::SA(), $address->state);
    });
});

it('accepts null abn and acn from a self employed person', function () {
    $app = Application::factory()->commercialIndividual()->create();
    $app->primaryApplicant()->incomes()->save(
        Income::factory([
            'abn' => null,
        ])->currentSelfEmployed()->for($app)->create()
    );

    $applicant = PrimaryApplicant::fromApplication($app);

    expect($applicant->abn)->toBeNull();
    expect($applicant->acn)->toBeNull();
});

it('handles invalid industry', function () {
    $app = Application::factory()->commercialEntity()->create();
    $app->primaryBusiness()->update([
        'abn_number' => '89105230019',
        'acn_number' => '105230019',
        'nature_of_business' => 'Financial aggregation services',
        'lender' => [
            'pepper' => [
                'industry' => 'this is a test',
            ],
        ],
    ]);

    $applicant = PrimaryApplicant::fromApplication($app);

    expect($applicant->industry)->toBeNull();

});

it('correctly maps pepper industry', function () {
    $app = Application::factory()->commercialEntity()->create();
    $app->primaryBusiness()->update([
        'abn_number' => '89105230019',
        'acn_number' => '105230019',
        'nature_of_business' => 'Financial aggregation services',
        'lender' => [
            'pepper' => [
                'industry' => 'FINANCIAL AND INSURANCE SERVICES',
            ],
        ],
    ]);

    $applicant = PrimaryApplicant::fromApplication($app);

    expect($applicant->industry)->toBe(IndustryType::FinancialAndInsuranceServices);
});
