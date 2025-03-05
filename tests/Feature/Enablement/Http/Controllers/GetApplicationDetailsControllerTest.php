<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetApplicationDetailsController;
use App\Enums\LivingExpenseType;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Models\Application\Reference;

use App\Nodifi\Enum\Values\Frequency;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetApplicationDetailsController::class, function () {
    beforeEach(function () {
        $this->actor = $this->resolveActor('user');

        $this->application = Application::factory()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        $this->application->expenses()->saveMany([
            Expense::factory()->renterAgent()->create(),
            Expense::factory()->renterPrivate()->create(),
            Expense::factory()->boarder()->create(),
            Expense::factory()->employerProvided()->create(),
            Expense::factory()->livingWithParents()->create(),
        ]);

        $this->primaryPerson = $this->application->people->first();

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

        tap(Reference::factory()->create(), function (Reference $reference) {
            $this->application->references()->save($reference);
        });
    });

    it('authorises the endpoint', function () {
        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('returns a bad request if the application is not for consumer/individual', function () {
        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $application->guid,
        ]))->assertBadRequest();
    });

    it('returns application data correctly', function () {
        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->tap(
                fn ($response) => expect($response->json())
                    ->id->toBe($this->application->id)
                    ->and($response->json('applicants.0'))
                    ->personDetails->personalDetails->not->toBeEmpty()
                    ->personDetails->citizenshipInformation->not->toBeEmpty()
                    ->personDetails->idInformation->not->toBeEmpty()
                    ->personDetails->creditInformation->not->toBeEmpty()
                    ->personDetails->addressHistory->not->toBeEmpty()
                    ->currentIncomes->{0}->kind->name->toBe('PAYG Employment')
                    ->currentIncomes->{0}->situation->toBe('Current')
                    ->currentIncomes->{0}->monthlyAmount->not->toBeNull()
                    ->previousIncomes->toBeEmpty()

                    ->and($response->json('generalExpenses'))
                    ->totalExpenses->value->not->toBe('0.00')
                    ->propertyExpenses->bodyCorporateStrataLandTax->value->toBe('1133.12')
                    ->utilityExpenses->electricity->value->toBe('1546.22')

                    ->and($response->json('assetsLiabilities'))
                    ->primary->id->toBe($this->primaryPerson->id)
                    ->primary->name->toBe($this->primaryPerson->display_name)

                    ->and($response->json('references'))
                    ->toHaveCount(1)
            );
    });

    it('handles a commercial individual application', function () {
        Passport::actingAs($this->actor);

        $application = Application::factory()
            ->commercialIndividual()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(
                fn ($response) => expect($response->json())
                    ->id->toBe($application->id)
                    ->and($response->json('applicants.0'))
                    ->personDetails->personalDetails->not->toBeEmpty()
                    ->personDetails->citizenshipInformation->not->toBeEmpty()
                    ->personDetails->idInformation->not->toBeEmpty()
                    ->personDetails->creditInformation->not->toBeEmpty()
                    ->personDetails->addressHistory->not->toBeEmpty()
            );
    });

    it('handles a consumer nbs application', function () {
        Passport::actingAs($this->actor);

        $application = Application::factory()
            ->consumerIndividualNbs()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(
                fn ($response) => expect($response->json())
                    ->id->toBe($application->id)
                    ->applicants->toHaveCount(2)
            );
    });

    it('does not show orphaned people', function () {
        Passport::actingAs($this->actor);

        $application = Application::factory()
            ->consumerIndividualNbs()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        $application->people()->save(Person::factory()->applicant()->create());

        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(
                fn ($response) => expect($response->json())
                    ->id->toBe($application->id)
                    ->applicants->toHaveCount(2)
            );
    });

    it('shows monthly values for accommodation expenses', function () {
        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->tap(
                function ($response) {
                    expect($response->json())
                        ->id->toBe($this->application->id)
                        ->and($response->json('generalExpenses'))
                        ->accommodationExpenses->renterAgent->value->toBe('1733.33')
                        ->accommodationExpenses->renterPrivate->value->toBe('975.00')
                        ->accommodationExpenses->boarder->value->toBe('900.00')
                        ->accommodationExpenses->employerProvided->value->toBe('5347.33')
                        ->accommodationExpenses->livingWithParents->value->toBe('541.67');
                }
            );
    });

    it('will sum multiple monthly values for all accommodation expenses', function () {
        Passport::actingAs($this->actor);

        $this->application->expenses()->saveMany([
            Expense::factory()->renterAgent()->create(),
            Expense::factory()->renterPrivate()->create(),
            Expense::factory()->boarder()->create(),
            Expense::factory()->employerProvided()->create(),
            Expense::factory()->livingWithParents()->create(),
        ]);

        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->tap(
                function ($response) {
                    expect($response->json())
                        ->id->toBe($this->application->id)
                        ->and($response->json('generalExpenses'))
                        ->accommodationExpenses->renterAgent->value->toBe('3466.66')
                        ->accommodationExpenses->renterPrivate->value->toBe('1950.00')
                        ->accommodationExpenses->boarder->value->toBe('1800.00')
                        ->accommodationExpenses->employerProvided->value->toBe('10694.66')
                        ->accommodationExpenses->livingWithParents->value->toBe('1083.34');
                }
            );
    });

    it('shows general expense. rent & board and total monthly expenses', function () {
        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.application-details', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->tap(
                function ($response) {
                    expect($response->json())
                        ->id->toBe($this->application->id)
                        ->and($response->json('generalExpenses'))
                        ->totalExpensesExcludingAccommodation->value->toBe('3812.46')
                        ->accommodationExpenses->totalExpenses->value->toBe('9497.33')
                        ->totalExpenses->value->toBe('12176.67');
                }
            );
    });
});
