<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

it('returns orphaned people', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor->id,
    ]);

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Part::nonBorrowingSpouse())
        ->save();

    $application->people()->save($orphan = Person::factory()->create());

    getJson(route('api.v2.applications.forms.people.orphaned-people', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($orphan) {
            expect($response->json())
                ->toHaveCount(1)
                ->{0}->id->toBe($orphan->id);
        });
});
