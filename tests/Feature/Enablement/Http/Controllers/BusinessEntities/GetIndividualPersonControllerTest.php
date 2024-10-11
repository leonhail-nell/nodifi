<?php

declare(strict_types=1);

use App\Enablement\Data\Responses\IndividualPersonData;
use App\Enablement\Http\Controllers\BusinessEntities\GetIndividualPersonController;
use App\Enums\LivingExpenseType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetIndividualPersonController::class, function () {
    beforeEach(function () {
        $this->actor = $this->resolveActor('user');

        $this->application = Application::factory()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        $this->application->expenses->first()->livingExpenses()->create([
            'type' => LivingExpenseType::Electricity,
            'amount' => 356.82,
            'frequency' => Frequency::weekly(),
        ]);

        $this->application->expenses->first()->livingExpenses()->create([
            'type' => LivingExpenseType::BodyCorporateStrataLandTax,
            'amount' => 1133.12,
            'frequency' => Frequency::monthly(),
        ]);

        $this->primaryPerson = $this->application->people->first();
    });

    it('authorises the endpoint', function () {
        getJson(route('api.v2.applications.enablement.business-entities.person', [
            'application' => $this->application->guid,
            'person' => $this->application->people->first()->id,
        ]))->assertUnauthorized();
    });

    it('returns the individual person data details', function () {
        Date::setTestNow('2024-06-25');

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.business-entities.person', [
            'application' => $this->application->guid,
            'person' => $this->primaryPerson,
        ]))
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(IndividualPersonData::class)
                    ->and($response->json())
                    ->id->toBe($this->primaryPerson->id)

                    ->and($response->json('personDetails.personalDetails'))
                    ->mobileNumber->toBe($this->primaryPerson->mobile_phone)
                    ->otherPhone->toBe($this->primaryPerson->other_phone)
                    ->email->toBe($this->primaryPerson->email)
                    ->dateOfBirth->toBe($this->primaryPerson->date_of_birth->format('Y-m-d'))
                    ->gender->toBe($this->primaryPerson->gender)
                    ->maritalStatus->toBe($this->primaryPerson->marital_status)
                    ->dependants->numberOfDependants->toBe($this->primaryPerson->number_of_dependants)

                    ->and($response->json('personDetails.citizenshipInformation'))
                    ->visaType->toBe($this->primaryPerson->visa)
                    ->primaryCountryOfCitizenship->toBe($this->primaryPerson->primary_country_of_citizenship)
                    ->secondaryCountryOfCitizenship->toBe($this->primaryPerson->secondary_country_of_citizenship)
                    ->visaExpiryDate->toBe($this->primaryPerson->visa_expiry_date->format('Y-m-d'))

                    ->and($response->json('personDetails.idInformation'))
                    ->driversLicence->licenceNumber->toBe($this->primaryPerson->drivers_licence_number)
                    ->driversLicence->state->toBe($this->primaryPerson->drivers_licence_state)
                    ->driversLicence->expiryDate->toBe($this->primaryPerson->drivers_licence_expiry->format('Y-m-d'))
                    ->passport->number->toBe($this->primaryPerson->passport_number)
                    ->passport->issueDate->toBe($this->primaryPerson->passport_issue_date->format('Y-m-d'))
                    ->passport->expiryDate->toBe($this->primaryPerson->passport_expiry->format('Y-m-d'))
                    ->passport->country->toBe($this->primaryPerson->passport_country)
                    ->medicare->number->toBe($this->primaryPerson->medicare_number)
                    ->medicare->expiryDate->toBe($this->primaryPerson->medicare_expiry->format('Y-m-d'))
                    ->medicare->cardPosition->toEqual($this->primaryPerson->medicare_position_on_card)
                    ->medicare->cardType->toBe($this->primaryPerson->medicare_colour_of_card->value)

                    ->and($response->json('personDetails.creditInformation'))
                    ->comprehensiveCreditScore->toBe((string) $this->primaryPerson->comprehensive_credit_score)
                    ->oneScore->toBe((string) $this->primaryPerson->one_score)
                    ->oneToOneScore->toBe((string) $this->primaryPerson->one_to_one_score)
                    ->negativeDataScore->toBe((string) $this->primaryPerson->negative_data_score)
                    ->creditDefaults->toBe($this->primaryPerson->credit_status)
                    ->bankruptcyClaimed->toBe($this->primaryPerson->bankruptcy_claimed->value)
                    ->bankruptcyPart9->toBe($this->primaryPerson->bankruptcy_is_part_9)
                    ->bankruptcyDeclaredDate->toBe($this->primaryPerson->bankruptcy_declared_date->format('Y-m-d'))
                    ->bankruptcyDischargedDate->toBe($this->primaryPerson->bankruptcy_discharge_date->format('Y-m-d'))

                    ->and($response->json('personDetails.addressHistory'))
                    ->totalOccupancyTime->toBe('2 years, 9 months')
                    ->addresses->toHaveCount(2)

                    ->and($response->json('currentIncomes'))
                    ->{0}->id->toBe($this->primaryPerson->incomes->first()->id)
                    ->{0}->situation->toBe($this->primaryPerson->incomes->first()->income_situation)
                    ->{0}->startDate->toBe($this->primaryPerson->incomes->first()->start_date->format('Y-m-d'))
                    ->{0}->endDate->toBe($this->primaryPerson->incomes->first()->end_date->format('Y-m-d'))

                    ->and($response->json('generalExpenses'))
                    ->totalExpenses->value->toBe('2679.34')
                    ->propertyExpenses->bodyCorporateStrataLandTax->value->toBe('1133.12')
                    ->utilityExpenses->electricity->value->toBe('1546.22')

                    ->and($response->json('assetsLiabilities'))
                    ->id->toBe($this->primaryPerson->id)
                    ->name->toBe($this->primaryPerson->display_name)
            );
    });
});
