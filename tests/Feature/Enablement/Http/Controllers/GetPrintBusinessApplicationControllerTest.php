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

uses(TenantedTestCase::class);

it('returns the applications structures, businesses, and people', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()
        ->owned($actor)
        ->commercialEntity()
        ->create();

    $application->parts()->delete();

    $applicantPart = AddApplicationPart::make($application)
        ->add($applicant = Business::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($application)
        ->add($director = Person::factory()->create())
        ->toLoan()
        ->as(Part::director())
        ->save();

    $businessSpv = AddApplicationPart::make($application)
        ->add($business = Business::factory()->create())
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    $businessSpv->update([
        'metadata->purpose' => 'Third Party Guarantor',
    ]);

    $personSpv = AddApplicationPart::make($application)
        ->add($person = Person::factory()->create())
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    $personSpv->update([
        'metadata->purpose' => 'Beneficial Owner',
    ]);

    getJson(route('api.v2.applications.enablement.print-business-application.show', [
        'application' => $application->guid,
    ]))
        ->assertJsonCount(3, 'structures')
        ->assertJsonCount(2, 'businesses')
        ->assertJsonCount(2, 'people')
        ->assertOk()
        ->assertJson([
            'structures' => [
                [
                    'id' => $applicantPart->id,
                    'title' => 'Primary Borrower',
                ],
                [
                    'id' => $businessSpv->id,
                    'title' => 'Third Party Guarantor',
                ],
                [
                    'id' => $personSpv->id,
                    'title' => 'Beneficial Owner',
                ],
            ],
            'businesses' => [
                [
                    'id' => $applicant->id,
                    'title' => $application->primaryBusiness()->display_name,
                ],
                [
                    'id' => $business->id,
                    'title' => $business->display_name,
                ],
            ],
            'people' => [
                [
                    'id' => $director->id,
                    'title' => $director->display_name,
                ],
                [
                    'id' => $person->id,
                    'title' => $person->display_name,
                ],
            ],
        ]);
});
