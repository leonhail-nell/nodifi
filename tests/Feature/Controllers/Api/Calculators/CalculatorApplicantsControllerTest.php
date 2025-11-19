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
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

beforeEach(function () {
    $this->application = Application::factory()->withLoan()->owned(test()->resolveActor('user'))->create();

    // Primary borrower.
    AddApplicationPart::make($this->application)
        ->add($this->applicant = Business::factory()->has(Asset::factory())->companyPartner()->create([
            'registered_business_name' => 'A Business',
            'business_legal_name' => null,
        ]))
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->partnerTrust1 = Business::factory()->has(Liability::factory())->trust()->create([
            'registered_business_name' => 'B Business',
            'business_legal_name' => null,
        ]))
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->partnerTrust2 = Business::factory()->trust()->create([
            'registered_business_name' => 'C Business',
            'business_legal_name' => null,
        ]))
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->partnerIndividual = Person::factory()->create([
            'first_name' => 'A Individual',
        ]))
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->trustee = Business::factory()->companyTrustee()->create([
            'registered_business_name' => 'D Trustee',
            'business_legal_name' => null,
        ]))
        ->to($this->partnerTrust1)
        ->as(Kinds\Part::partner())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->directorOfTrustee = Person::factory()->create([
            'first_name' => 'B Director',
        ]))
        ->to($this->trustee)
        ->as(Kinds\Part::director())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->director1OfPartnerTrust2 = Person::factory()->create([
            'first_name' => 'C Director',
        ]))
        ->to($this->partnerTrust2)
        ->as(Kinds\Part::director())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->director2OfPartnerTrust2 = Person::factory()->create([
            'first_name' => 'D Director',
        ]))
        ->to($this->partnerTrust2)
        ->as(Kinds\Part::director())
        ->save();

    // Special purpose vehicles 1.
    AddApplicationPart::make($this->application)
        ->add($this->spv1 = Business::factory()->trust()->create([
            'registered_business_name' => 'E Special Purpose Vehicle',
            'business_legal_name' => null,
        ]))
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->partnerIndividual)
        ->to($this->spv1)
        ->as(Kinds\Part::trustee())
        ->save();

    // Special purpose vehicle 2.
    AddApplicationPart::make($this->application)
        ->add($this->spv2 = Business::factory()->trust()->create([
            'registered_business_name' => 'F Special Purpose Vehicle',
            'business_legal_name' => null,
        ]))
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->partnerTrust2)
        ->to($this->spv2)
        ->as(Kinds\Part::partner())
        ->save();

    // Key contact.
    AddApplicationPart::make($this->application)
        ->add($this->keyContact = Person::factory()->create([
            'first_name' => 'E Key Contact',
        ]))
        ->toLoan()
        ->as(Kinds\Part::keyContact())
        ->save();
});

describe(CalculatorApplicantsController::class, function () {
    it('returns correct applicants for the given calculators', function (
        CalculatorType $type,
        int $applicantCount,
    ) {
        actingAs(test()->application->owner);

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
            11,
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
            11,
        ],
        'Weighted average lease expiry' => [
            CalculatorType::WeightedAverageLeaseExpiry,
            11,
        ],
        'Tenancy schedule' => [
            CalculatorType::TenancySchedule,
            6,
        ],
    ]);

    it('provides whether an applicant has assets or liabilities associated to them', function () {
        actingAs(test()->application->owner);

        getJson(
            uri: route('api.v2.applications.calculators.possible-applicants', [test()->application, CalculatorType::TenancySchedule])
        )
            ->assertOk()
            ->tap(function (TestResponse $response): void {
                expect($response)
                    ->toHaveDataStructure(CalculatorApplicantsData::class)
                    ->and($response->json())
                    ->availableApplicants->toHaveCount(6)
                    ->availableApplicants->{0}->hasAssetsOrLiabilities->toBeTrue()
                    ->availableApplicants->{1}->hasAssetsOrLiabilities->toBeTrue()
                    ->availableApplicants->{2}->hasAssetsOrLiabilities->toBeFalse();
            });
    });

    it('orders by kind id then name ascending', function () {
        actingAs(test()->application->owner);

        getJson(
            uri: route('api.v2.applications.calculators.possible-applicants', [test()->application, CalculatorType::StatementOfPosition])
        )
            ->assertOk()
            ->tap(function (TestResponse $response): void {
                expect($response)
                    ->toHaveDataStructure(CalculatorApplicantsData::class)
                    ->and($response->json())
                    ->availableApplicants->toHaveCount(11)
                    // Individuals
                    ->availableApplicants->{0}->name->toBe($this->partnerIndividual->display_name)
                    ->availableApplicants->{0}->kind->id->toBe(\App\Enums\Kind::Person->value)
                    ->availableApplicants->{1}->name->toBe($this->directorOfTrustee->display_name)
                    ->availableApplicants->{1}->kind->id->toBe(\App\Enums\Kind::Person->value)
                    ->availableApplicants->{2}->name->toBe($this->director1OfPartnerTrust2->display_name)
                    ->availableApplicants->{2}->kind->id->toBe(\App\Enums\Kind::Person->value)
                    ->availableApplicants->{3}->name->toBe($this->director2OfPartnerTrust2->display_name)
                    ->availableApplicants->{3}->kind->id->toBe(\App\Enums\Kind::Person->value)
                    ->availableApplicants->{4}->name->toBe($this->keyContact->display_name)
                    ->availableApplicants->{4}->kind->id->toBe(\App\Enums\Kind::Person->value)

                    // Businesses
                    ->availableApplicants->{5}->name->toBe($this->applicant->display_name)
                    ->availableApplicants->{5}->kind->id->toBe(\App\Enums\Kind::Business->value)
                    ->availableApplicants->{6}->name->toBe($this->partnerTrust1->display_name)
                    ->availableApplicants->{6}->kind->id->toBe(\App\Enums\Kind::Business->value)
                    ->availableApplicants->{7}->name->toBe($this->partnerTrust2->display_name)
                    ->availableApplicants->{7}->kind->id->toBe(\App\Enums\Kind::Business->value)
                    ->availableApplicants->{8}->name->toBe($this->trustee->display_name)
                    ->availableApplicants->{8}->kind->id->toBe(\App\Enums\Kind::Business->value)
                    ->availableApplicants->{9}->name->toBe($this->spv1->display_name)
                    ->availableApplicants->{9}->kind->id->toBe(\App\Enums\Kind::Business->value)
                    ->availableApplicants->{10}->name->toBe($this->spv2->display_name)
                    ->availableApplicants->{10}->kind->id->toBe(\App\Enums\Kind::Business->value);
            });
    });
});
