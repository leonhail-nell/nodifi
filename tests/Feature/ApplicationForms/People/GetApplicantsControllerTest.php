<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('only returns people who are attached directly to the loan', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);

    $application = Application::factory()->consumerNonBorrowingSpouse()->create([
        'owner_user_id' => $actor->id,
    ]);

    AddApplicationPart::make($application)
        ->add(Business::factory()->primaryCompanyBusiness()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $application->people()->save(Person::factory()->make());

    getJson(route('api.v2.applications.forms.people.applicants', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) use ($application) {
            expect($response->json())
                ->toHaveCount(2)
                ->{0}->entity->id->toBe($application->primaryApplicant()->id)
                ->{1}->entity->id->toBe($application->getNonBorrower()->id);
        });
});

it('only returns the primary applicant for commercial individual application', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);

    $application = Application::factory()->commercialIndividual()->create([
        'owner_user_id' => $actor->id,
    ]);

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Part::guarantor())
        ->save();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Part::guarantor())
        ->save();

    getJson(route('api.v2.applications.forms.people.applicants', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) use ($application) {
            expect($response->json())
                ->toHaveCount(1)
                ->{0}->entity->id->toBe($application->primaryApplicant()->id);
        });
});

it('ignores any individual SPVs if attached to the loan', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);

    $application = Application::factory()->commercialIndividual()->create([
        'owner_user_id' => $actor->id,
    ]);

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    getJson(route('api.v2.applications.forms.people.applicants', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) use ($application) {
            expect($response->json())
                ->toHaveCount(1)
                ->{0}->entity->id->toBe($application->primaryApplicant()->id);
        });
});
