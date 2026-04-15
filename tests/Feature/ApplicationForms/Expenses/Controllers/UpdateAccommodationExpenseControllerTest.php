<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($this->actor);

    $this->expense = Expense::factory()->for($this->application)->create();
});

it('updates an expense', function () {
    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => Kinds\Expense::boarder()->value,
            'paymentAmount' => '123.45',
            'paymentFrequency' => Frequency::weekly()->value,
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->kind->id->toBe(Kinds\Expense::boarder()->value)
                ->frequency->toBe(Frequency::weekly()->value)
                ->amount->value->toBe('123.45')
                ->monthlyAmount->value->toBe('534.95');
        });
});

it('partially updates data', function () {
    $this->expense->update([
        'kind_id' => Kinds\Expense::boarder()->value,
        'payment_amount' => '222.22',
        'payment_frequency' => Frequency::weekly()->value,
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => Kinds\Expense::boarder()->value,
            'paymentAmount' => '123.45',
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->kind->id->toBe(Kinds\Expense::boarder()->value)
                ->frequency->toBe(Frequency::weekly()->value)
                ->amount->value->toBe('123.45')
                ->monthlyAmount->value->toBe('534.95');
        });
});

it('sets the assigned people', function (
    array $initial,
    array $updated,
) {
    $this->expense->update([
        'kind_id' => Kinds\Expense::boarder()->value,
        'payment_frequency' => Frequency::weekly()->value,
    ]);

    Person::factory()
        ->for($this->application)
        ->individualTrustee()
        ->create(['id' => '1']);
    Person::factory()
        ->for($this->application)
        ->individualTrustee()
        ->create(['id' => '2']);

    $this->expense->people()->sync($initial);

    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => Kinds\Expense::boarder()->value,
            'people' => $updated,
        ]
    )->assertOk();

    expect($this->expense->people->map->id->toArray())->toEqualCanonicalizing($updated);
})->with([
    [
        'initial' => ['1', '2'],
        'updated' => ['1'],
    ],
    [
        'initial' => ['2'],
        'updated' => ['1', '2'],
    ],
    [
        'initial' => ['2'],
        'updated' => ['1', '2'],
    ],
]);

it('validates the assigning of people', function (
    array $initial,
    array|string $updated,
    array $errors,
) {
    $this->expense->update([
        'kind_id' => Kinds\Expense::boarder()->value,
        'payment_frequency' => Frequency::weekly()->value,
    ]);

    Person::factory()->for($this->application)->create(['id' => '1']);
    Person::factory()->for($this->application)->create(['id' => '2']);
    Person::factory()->for($this->application)->create(['id' => '3']);
    Person::factory()->create(['id' => '99']);

    $this->expense->people()->sync($initial);

    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => Kinds\Expense::boarder()->value,
            'people' => $updated,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(...$errors);

    expect($this->expense->people->map->id->toArray())->toEqualCanonicalizing($initial);
})->with([
    [
        'initial' => ['1', '2'],
        'updated' => ['1', '2', '3'],
        'errors' => ['people'],
    ],
    [
        'initial' => ['1', '2'],
        'updated' => '1',
        'errors' => ['people'],
    ],
    [
        'initial' => ['2', '1'],
        'updated' => ['1', '4'],
        'errors' => ['people.1'],
    ],
    [
        'initial' => ['2', '1'],
        'updated' => ['1', 4],
        'errors' => ['people.1'],
    ],
    [
        'initial' => ['2', '1'],
        'updated' => ['1', '99'],
        'errors' => ['people.1'],
    ],
    [
        'initial' => ['2', '1'],
        'updated' => ['1', '1'],
        'errors' => [
            'people.0',
            'people.1',
        ],
    ],
]);

it('validates the payload', function () {
    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => 'foo',
            'paymentAmount' => 'bar',
            'paymentFrequency' => 'baz',
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'kind',
            'paymentAmount',
            'paymentFrequency'
        );
});

it('fails if the expense is not a valid kind', function () {
    $this->expense->update([
        'kind_id' => Kinds\Expense::livingExpenses()->value,
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => Kinds\Expense::boarder()->value,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'expense'
        );
});

it('sets the kind if its null', function () {
    $this->expense->update([
        'kind_id' => null,
        'payment_frequency' => Frequency::weekly()->value,
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => Kinds\Expense::boarder()->value,
        ]
    )->assertOk();

    expect($this->expense->refresh())->kind_id->toBe(Kinds\Expense::boarder()->value);
});

it('saves the residential situation', function () {
    $occupancy = Occupancy::factory()->withAddress()->create();

    $person = Person::factory()->for($this->application)->create();
    $occupancy->person()->associate($person)->save();
    $this->expense->people()->save($person);
    $this->expense->address()->associate($occupancy->address)->save();

    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => Kinds\Expense::boarder()->value,
        ]
    )->assertOk();

    expect($occupancy->refresh()->residential_situation)->toBe(ResidentialSituation::boarder()->value);
});

it('saves the residential situation when the occupancy does not exist', function () {
    patchJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.update', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
        data: [
            'kind' => Kinds\Expense::boarder()->value,
        ]
    )->assertOk();
});
