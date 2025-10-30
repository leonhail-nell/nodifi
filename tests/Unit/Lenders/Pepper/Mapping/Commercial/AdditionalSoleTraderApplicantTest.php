<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicant;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\RelationshipType;
use App\Models\Application\Application;
use Database\Seeders\Tests\PepperCommercialSoleTraderApplicationTestSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

beforeEach(function () {
    $this->travelTo('2022-11-01');

    $this->seed(PepperCommercialSoleTraderApplicationTestSeeder::class);

    $this->application = Application::firstWhere('guid', PepperCommercialSoleTraderApplicationTestSeeder::APPLICATION_SECURED);
});

it('correctly maps additional applicants individual person', function () {
    $application = Application::firstWhere('guid', PepperCommercialSoleTraderApplicationTestSeeder::APPLICATION_SECURED);

    $details = AdditionalApplicant::fromPerson($application->primaryApplicant());

    EnumAssertions::assertSameEnum(ApplicantType::individual(), $details->applicantType);

    expect($details->relationshipType->value)->toBe(RelationshipType::proprietor->value);

    expect(
        Arr::except(
            $details->toArray(),
            [
                'addresses.currentAddress.addressId', 'applicantAssets.0.applicantAssetId',
                'applicantId', 'liabilities.0.liabilityId', 'personalDetails.applicantId',
                'relatedApplicants', 'owner',
            ]
        )
    )->toMatchSnapshot();
});

it('correctly sets related applicants person', function () {
    $application = Application::firstWhere('guid', PepperCommercialSoleTraderApplicationTestSeeder::APPLICATION_SECURED);

    $details = AdditionalApplicant::fromPerson($application->primaryApplicant());

    expect(count($relatedApplicants = $details->toArray()['relatedApplicants']))->toBe(1);
    expect(Str::contains($relatedApplicants[0], '-incomes-'))->toBeTrue();
    expect($relatedApplicants[0])->toBe($application->primaryApplicant()->currentIncome()->external_identifier);
});
