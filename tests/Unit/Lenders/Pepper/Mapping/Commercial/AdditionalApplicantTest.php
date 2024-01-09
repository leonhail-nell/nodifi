<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicant;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\RelationshipType;
use App\Models\Application\Application;
use Database\Seeders\Tests\PepperCommercialApplicationTestSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

beforeEach(function () {
    $this->travelTo('2022-11-01');

    $this->seed(PepperCommercialApplicationTestSeeder::class);

    $this->application = Application::firstWhere('guid', PepperCommercialApplicationTestSeeder::APPLICATION_SECURED);
});

it('correctly maps additional applicants individual business', function () {
    $details = AdditionalApplicant::fromPart($this->application->primaryBusiness()->childParts->first());

    EnumAssertions::assertSameEnum(ApplicantType::individual(), $details->applicantType);

    expect($details->relationshipType->value)->toBe(RelationshipType::guarantor->value);

    expect(
        Arr::except(
            $details->toArray(),
            [
                'addresses.currentAddress.addressId', 'applicantAssets.0.applicantAssetId',
                'applicantId', 'liabilities.0.liabilityId', 'personalDetails.applicantId',
                'relatedApplicants',
            ]
        )
    )->toMatchSnapshot();
});

it('correctly maps additional applicants entity', function () {
    $details = AdditionalApplicant::fromPart($this->application->primaryBusiness()->childParts->last());

    EnumAssertions::assertSameEnum(ApplicantType::entity(), $details->applicantType);

    expect($details->relationshipType->value)->toBe(RelationshipType::trustee->value);

    expect(
        Arr::except(
            $details->toArray(),
            [
                'addresses.tradingAddress.addressId', 'applicantAssets.0.applicantAssetId',
                'applicantId', 'liabilities.0.liabilityId', 'personalDetails.applicantId',
                'relatedApplicants',
            ]
        )
    )->toMatchSnapshot();
});

it('correctly sets related applicants business', function () {
    $details = AdditionalApplicant::fromPart($this->application->primaryBusiness()->childParts->first());

    expect(count($relatedApplicants = $details->toArray()['relatedApplicants']))->toBe(1);
    expect(Str::contains($relatedApplicants[0], '-businesses-'))->toBeTrue();
    expect($relatedApplicants[0])->toBe($this->application->primaryBusiness()->application->primaryBusiness()->external_identifier);
});
