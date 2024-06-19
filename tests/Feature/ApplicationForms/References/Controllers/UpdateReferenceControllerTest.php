<?php

declare(strict_types=1);

use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Relationship;
use App\Nodifi\Enum\Values\State;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patch;
use function Pest\Laravel\patchJson;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNotNull;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $this->application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    $this->reference = Reference::factory()
        ->for(Address::factory()->create([
            'street_number' => '123',
            'street_name' => 'Test St',
            'street_type' => 'St',
            'suburb' => 'Test Suburb',
            'state' => State::victoria()->value,
            'postcode' => '3000',
            'country' => Country::afghanistan()->value,
        ]))
        ->create([
            'application_id' => $this->application->id,
            'kind_id' => Kinds\Reference::accountant()->value,
            'relationship' => Relationship::accountant()->value,
            'business_name' => 'Accountant Business',
            'is_business' => YesNo::Yes,
            'name' => 'Bob Smith',
            'phone' => '0404899180',
            'email' => 'bob.smith@test.com',
        ]);
});

it('authorises the endpoint', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Application::factory()->create();

    $reference = tap(Reference::factory()->create(), function (Reference $reference) use ($application) {
        $application->references()->save($reference);
    });

    patch(
        uri: route('api.v2.applications.forms.references.update', [
            'application' => $application->guid,
            'reference' => $reference,
        ]),
        data: [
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
        ]
    )
        ->assertForbidden();
});

it('updates the record', function () {
    $data = [
        'kindId' => Kinds\Reference::business()->value,
        'relationship' => Relationship::landlordReAgent()->value,
        'businessName' => 'Burger Co',
        'name' => 'George Smith',
        'phone' => '0404123456',
        'email' => 'george.smith@test.com',
        'address' => [
            'streetNumber' => '456',
            'streetName' => 'Smith St',
            'streetType' => 'Av',
            'suburb' => 'Smith Suburb',
            'state' => State::southAustralia()->value,
            'postcode' => '5000',
            'country' => Country::australia()->value,
        ],
    ];

    $result = patch(route('api.v2.applications.forms.references.update', [
        'application' => $this->application->guid,
        'reference' => $this->reference->id,
    ]), $data)->assertOk();

    $reference = Reference::find($result->json('id'));

    assertNotNull($reference);
    assertEquals($data['kindId'], $reference->kind_id);
    assertEquals($data['relationship'], $reference->relationship);
    assertEquals($data['name'], $reference->name);
    assertEquals($data['phone'], $reference->phone);
    assertEquals($data['email'], $reference->email);
    assertEquals($data['address']['streetNumber'], $reference->address->street_number);
    assertEquals($data['address']['streetName'], $reference->address->street_name);
    assertEquals($data['address']['streetType'], $reference->address->street_type);
    assertEquals($data['address']['suburb'], $reference->address->suburb);
    assertEquals($data['address']['state'], $reference->address->state);
    assertEquals($data['address']['postcode'], $reference->address->postcode);
    assertEquals($data['address']['country'], $reference->address->country);
});

it('asserts shape of response', function () {
    patchJson(
        uri: route('api.v2.applications.forms.references.update', [
            'application' => $this->application->guid,
            'reference' => $this->reference->id,
        ]),
        data: [
            'kindId' => Kinds\Reference::landlord()->value,
            'relationship' => Relationship::landlordReAgent()->value,
        ]
    )
        ->assertOk()
        ->assertJsonStructure(ReferenceData::structure());
});
