<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\LoanType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can convert an application', function () {
    $application = Application::factory()->commercialEntity()->create();

    /** @var \App\Models\Application\Person $person */
    $person = $application->people()->save(
        Person::factory()->make()
    );

    $part = $application->parts()->save(
        Part::factory()->director()->make()
    );

    $part->parent()->associate($application->loan);
    $part->child()->associate($person);
    $part->save();

    $child = $application->parts()->whereIn('priority', [0, null])->skip(0)->first();

    $data = [
        'application-type' => 'Consumer - Individual',
        'loan-type' => LoanType::unsecured(),
        'application-id' => $application->id,
        'applicant-1-id' => $child->child_partable_id,
    ];

    $this
        ->postJson(route('run-service', 'convert'), [
            'data' => $data,
        ])
        ->assertOk()
        ->assertJsonSchema('schemas/services/convert-application.json');
});

it('resets personal loan reason for applications converted to secured', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->loan->update(['loan_type' => 'Unsecured']);

    /** @var \App\Models\Application\Person $person */
    $person = $application->people()->save(
        Person::factory()->make()
    );

    $part = $application->parts()->save(
        Part::factory()->director()->make()
    );

    $part->parent()->associate($application->loan);
    $part->child()->associate($person);
    $part->save();

    $child = $application->parts()->whereIn('priority', [0, null])->skip(0)->first();

    $data = [
        'application-type' => 'Consumer - Individual',
        'loan-type' => LoanType::assetFinance(),
        'application-id' => $application->id,
        'applicant-1-id' => $child->child_partable_id,
    ];

    $this
        ->postJson(route('run-service', 'convert'), [
            'data' => $data,
        ])
        ->assertOk()
        ->assertJsonSchema('schemas/services/convert-application.json');

    expect($application->refresh()->loan->personal_loan_reason)->toBeNull();
});
