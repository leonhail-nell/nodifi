<?php

declare(strict_types=1);

use App\Calculators\Controllers\CalculatorApplicantsController;
use App\Calculators\Data\CalculatorApplicantsData;
use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

beforeEach(function () {
    $this->application = Application::factory()->withLoan()->owned(test()->resolveActor('user'))->create();

    // Primary borrower.
    AddApplicationPart::make($this->application)
        ->add($this->applicant = Business::factory()->has(Asset::factory())->companyPartner()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($this->application)
        ->add($partnerTrust1 = Business::factory()->has(Liability::factory())->trust()->create())
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->partnerTrust2 = Business::factory()->trust()->create())
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($partnerIndividual = Person::factory()->create())
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($trustee = Business::factory()->companyTrustee()->create())
        ->to($partnerTrust1)
        ->as(Kinds\Part::partner())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($directorOfTrustee = Person::factory()->create())
        ->to($trustee)
        ->as(Kinds\Part::director())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($director1OfPartnerTrust2 = Person::factory()->create())
        ->to($this->partnerTrust2)
        ->as(Kinds\Part::director())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($director2OfPartnerTrust2 = Person::factory()->create())
        ->to($this->partnerTrust2)
        ->as(Kinds\Part::director())
        ->save();

    // Special purpose vehicles 1.
    AddApplicationPart::make($this->application)
        ->add($this->spv1 = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($partnerIndividual)
        ->to($this->spv1)
        ->as(Kinds\Part::trustee())
        ->save();

    // Special purpose vehicle 2.
    AddApplicationPart::make($this->application)
        ->add($spv2 = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->partnerTrust2)
        ->to($spv2)
        ->as(Kinds\Part::partner())
        ->save();

    // Key contact.
    AddApplicationPart::make($this->application)
        ->add($this->keyContact = Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::keyContact())
        ->save();
});

describe(CalculatorApplicantsController::class, function () {
    it('returns correct applicants for the given calculators', function (
        CalculatorType $type,
        int $applicantCount,
    ) {
        Passport::actingAs(test()->application->owner);

        getJson(
            uri: route('api.v2.applications.calculators.possible-applicants', [test()->application, $type])
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($applicantCount) {
                expect($response)
                    ->toHaveDataStructure(CalculatorApplicantsData::class)
                    ->and($response->json())
                    ->availableApplicants->toHaveCount($applicantCount);
            });
    })->with([
        'Business activity statement' => [
            CalculatorType::BusinessActivityStatement,
            6,
        ],
        'Financial scorecard' => [
            CalculatorType::FinancialScorecard,
            6,
        ],
        'Statement of position' => [
            CalculatorType::StatementOfPosition,
            11,
        ],
        'Business plan' => [
            CalculatorType::BusinessPlan,
            6,
        ],
        'Property development funding worksheet' => [
            CalculatorType::PropertyDevelopmentFundingWorksheet,
            6,
        ],
        'Weighted average lease expiry' => [
            CalculatorType::WeightedAverageLeaseExpiry,
            6,
        ],
        'Tenancy schedule' => [
            CalculatorType::TenancySchedule,
            6,
        ],
    ]);

    it('provides whether an applicant has assets or liabilities associated to them', function () {
        Passport::actingAs(test()->application->owner);

        getJson(
            uri: route('api.v2.applications.calculators.possible-applicants', [test()->application, CalculatorType::StatementOfPosition])
        )
            ->assertOk()
            ->tap(function (TestResponse $response): void {
                expect($response)
                    ->toHaveDataStructure(CalculatorApplicantsData::class)
                    ->and($response->json())
                    ->availableApplicants->toHaveCount(11)
                    ->availableApplicants->{0}->hasAssetsOrLiabilities->toBeTrue()
                    ->availableApplicants->{1}->hasAssetsOrLiabilities->toBeTrue()
                    ->availableApplicants->{2}->hasAssetsOrLiabilities->toBeFalse();
            });
    });
});
