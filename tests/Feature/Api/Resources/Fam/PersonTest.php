<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
);

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('cannot create a people resource with invalid credit score', function ($comprehensiveCreditScore) {
    $this
        ->withResourceType('people')
        ->doCreate([
            'type' => 'people',
            'attributes' => [
                'comprehensive_credit_score' => $comprehensiveCreditScore,
            ],
        ])
        ->assertStatus(422);

    $this->assertDatabaseCount(Person::class, 0);
})->with('invalidCreditScoreDataProvider');

it('cannot update a people resource with invalid credit score', function ($comprehensiveCreditScore) {
    /** @var \App\Models\Application\Person $person */
    $person = Person::factory()->create([
        'comprehensive_credit_score' => 800,
    ]);

    $this
        ->withResourceType('people')
        ->doUpdate([
            'type' => 'people',
            'id' => (string) $person->getKey(),
            'attributes' => [
                'comprehensive_credit_score' => $comprehensiveCreditScore,
            ],
        ])
        ->assertStatus(422);

    expect($person->fresh()->comprehensive_credit_score)->toBe(800);
})->with('invalidCreditScoreDataProvider');

it('can create a people resource with valid credit score', function (?int $comprehensiveCreditScore) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('people')
        ->doCreate([
            'type' => 'people',
            'attributes' => [
                'first_name' => 'John',
                'middle_name' => 'Jonah',
                'last_name' => 'Jameson',
                'comprehensive_credit_score' => $comprehensiveCreditScore,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(201);

    expect(Person::where([
        'first_name' => 'John',
        'middle_name' => 'Jonah',
        'last_name' => 'Jameson',
    ])->value('comprehensive_credit_score'))->toBe($comprehensiveCreditScore);
})->with('validCreditScoreDataProvider');

it('can update a people resource with valid credit score', function (?int $comprehensiveCreditScore) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Person $person */
    $person = Person::factory()->create([
        'application_id' => (string) $application->getKey(),
        'comprehensive_credit_score' => 500,
    ]);

    $this
        ->withResourceType('people')
        ->doUpdate([
            'type' => 'people',
            'id' => (string) $person->getKey(),
            'attributes' => [
                'comprehensive_credit_score' => $comprehensiveCreditScore,
            ],
        ])
        ->assertStatus(200);

    expect($person->fresh()->comprehensive_credit_score)->toBe($comprehensiveCreditScore);
})->with('validCreditScoreDataProvider');

it('will check the valid medicare colour of card enum values', function (?string $colour) {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'medicare_colour_of_card' => $colour,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertJson([
            'data' => [
                'attributes' => [
                    'medicare-colour-of-card' => $colour,
                ],
            ],
        ]);
})->with('medicareColourOfCardProvider');

it('will check the valid country enum values', function (?string $country, int $status) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();
    $this
        ->withResourceType('people')
        ->doCreate([
            'type' => 'people',
            'attributes' => [
                'first-name' => 'John',
                'middle-name' => 'Jonah',
                'last-name' => 'Jameson',
                'passport-country-of-issue' => $country,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus($status);
})->with('validCountriesDataProvider');

it('can create a people resource with first name and last name only', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('people')
        ->doCreate([
            'type' => 'people',
            'attributes' => [
                'first_name' => 'John',
                'last_name' => 'Jameson',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(201);

    expect(Person::where([
        'first_name' => 'John',
        'last_name' => 'Jameson',
    ])->exists())->toBeTrue();
});

dataset('invalidCreditScoreDataProvider', function () {
    yield 'Invalid Negative Integer' => [-1000];

    yield 'Invalid Positive Integer' => [1201];

    yield 'String' => ['Average'];

    yield 'Float' => [1.20];
});

dataset('validCreditScoreDataProvider', function () {
    yield 'Negative Integer' => [-999];

    yield 'Positive Integer' => [1200];

    yield 'Value between -999 and 1200' => [850];

    yield 'Null' => [null];
});

dataset('medicareColourOfCardProvider', function () {
    yield 'Green' => ['Green'];

    yield 'Blue' => ['Blue'];

    yield 'Yellow' => ['Yellow'];

    yield 'Null' => [null];
});

dataset('validCountriesDataProvider', function () {
    return [
        'Australia' => ['Australia', 201],
        'Indonesia' => ['Indonesia', 201],
        'Philippines' => ['Philippines', 201],
        'South Korea' => ['South Korea', 201],
        'Invalid' => ['Invalid', 422],
        'Null' => [null, 201],
    ];
});
