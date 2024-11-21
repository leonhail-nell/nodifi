<?php

declare(strict_types=1);

use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Relationship;
use App\Nodifi\Enum\Values\State;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNotNull;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->data = [
        'kindId' => Kinds\Reference::accountant()->value,
        'relationship' => Relationship::accountant()->value,
        'businessName' => 'Accountant Business',
        'name' => 'Bob Smith',
        'phone' => '0404899180',
        'email' => 'bob.smith@test.com',
        'address' => [
            'streetNumber' => '123',
            'streetName' => 'Test St',
            'streetType' => 'St',
            'suburb' => 'Test Suburb',
            'state' => State::victoria()->value,
            'postcode' => '3000',
            'country' => Country::afghanistan()->value,
        ],
    ];
});

it('authorises the endpoint', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Application::factory()->create();

    getJson(route('api.v2.applications.forms.references.store', [
        'application' => $application->guid,
    ]))
        ->assertForbidden();
});

it('successfully creates record', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    $result = postJson(route('api.v2.applications.forms.references.store', [
        'application' => $application->guid,
    ]), $this->data)
        ->assertCreated();

    $reference = Reference::find($result->json('id'));

    assertNotNull($reference);
    assertEquals($this->data['kindId'], $reference->kind_id);
    assertEquals($this->data['relationship'], $reference->relationship);
    assertEquals($this->data['businessName'], $reference->business_name);
    assertEquals($this->data['name'], $reference->name);
    assertEquals($this->data['phone'], $reference->phone);
    assertEquals($this->data['email'], $reference->email);
    assertEquals($this->data['address']['streetNumber'], $reference->address->street_number);
    assertEquals($this->data['address']['streetName'], $reference->address->street_name);
    assertEquals($this->data['address']['streetType'], $reference->address->street_type);
    assertEquals($this->data['address']['suburb'], $reference->address->suburb);
    assertEquals($this->data['address']['state'], $reference->address->state);
    assertEquals($this->data['address']['postcode'], $reference->address->postcode);
    assertEquals($this->data['address']['country'], $reference->address->country);
    assertDatabaseCount('references', 1);
});

it('asserts shape of response', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    postJson(route('api.v2.applications.forms.references.store', [
        'application' => $application->guid,
    ]), $this->data)
        ->assertCreated()
        ->assertJsonStructure(ReferenceData::structure());
});

it('requires kindId', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    postJson(route('api.v2.applications.forms.references.store', [
        'application' => $application->guid,
    ]), [
        'relationship' => Relationship::accountant()->value,
        'businessName' => 'Accountant Business',
        'name' => 'Bob Smith',
        'phone' => '0404899180',
        'email' => 'bob.smith@test.com',
        'address' => [
            'streetNumber' => '123',
            'streetName' => 'Test St',
            'streetType' => 'St',
            'suburb' => 'Test Suburb',
            'state' => State::victoria()->value,
            'postcode' => '3000',
            'country' => Country::afghanistan()->value,
        ],
    ])
        ->assertUnprocessable()
        ->assertValidationFields('kindId');
});

it('accepts null relationship when kindId is accountant', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    postJson(route('api.v2.applications.forms.references.store', [
        'application' => $application->guid,
    ]), [
        'kindId' => Kinds\Reference::accountant()->value,
        'relationship' => null,
        'businessName' => 'Accountant Business',
        'name' => 'Bob Smith',
        'phone' => '0404899180',
        'email' => 'bob.smith@test.com',
        'address' => [
            'streetNumber' => '123',
            'streetName' => 'Test St',
            'streetType' => 'St',
            'suburb' => 'Test Suburb',
            'state' => State::victoria()->value,
            'postcode' => '3000',
            'country' => Country::afghanistan()->value,
        ],
    ])
        ->assertCreated();
});

it('requires relationship when kindId is business', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    postJson(route('api.v2.applications.forms.references.store', [
        'application' => $application->guid,
    ]), [
        'kindId' => Kinds\Reference::business()->value,
        'relationship' => null,
        'businessName' => 'Accountant Business',
        'name' => 'Bob Smith',
        'phone' => '0404899180',
        'email' => 'bob.smith@test.com',
        'address' => [
            'streetNumber' => '123',
            'streetName' => 'Test St',
            'streetType' => 'St',
            'suburb' => 'Test Suburb',
            'state' => State::victoria()->value,
            'postcode' => '3000',
            'country' => Country::afghanistan()->value,
        ],
    ])
        ->assertUnprocessable()
        ->assertValidationFields('relationship');
});
