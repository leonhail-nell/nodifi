<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds as Kinds;
use App\Nodifi\Enum\Values\Relationship;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('authorises the endpoint', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Application::factory()->create();

    getJson(route('api.v2.applications.forms.references.index', [
        'application' => $application->guid,
    ]))->assertForbidden();
});

it('returns the correct json structure for multiple records', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = tap(Application::factory()->withReferences()->create([
        'owner_user_id' => $actor->id,
    ]), fn (Application $application) => $application->references()->save(
        Reference::factory()->make()
    ));

    getJson(route('api.v2.applications.forms.references.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJsonStructure([
            '*' => [
                'id',
                'kind',
                'address',
                'email',
                'businessName',
                'phone',
                'relationship',
            ],
        ]);
});

it('returns the correct data', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    $reference = tap(Reference::make([
        'is_business' => YesNo::Yes->value,
        'date' => '2020-06-01',
        'kind' => Kinds\Reference::landlord(),
        'relationship' => (string) Relationship::landlordPrivate(),
        'name' => 'Quentin Jacobi',
        'business_name' => 'Bugers Accountants Co',
        'email' => 'quentin.jacobi@burgers.test',
        'phone' => '0404899180',
    ]), function (Reference $reference) use ($application) {
        $application->references()->save($reference);
        $reference->address()->associate(Address::create([
            'street_number' => '16',
            'street_name' => 'Wicklow',
            'street_type' => 'Avenue',
            'suburb' => 'Athelstone',
            'state' => 'South Australia',
            'postcode' => '5006',
        ]))->save();
    });

    getJson(route('api.v2.applications.forms.references.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json->first(fn (AssertableJson $json) => $json
            ->where('id', $reference->id)
            ->where('kind', $reference->kind)
            ->where('name', $reference->name)
            ->where('address', [
                'id' => $reference->address->id,
                'streetNumber' => $reference->address->street_number,
                'streetName' => $reference->address->street_name,
                'streetType' => $reference->address->street_type,
                'suburb' => $reference->address->suburb,
                'state' => $reference->address->state,
                'postcode' => $reference->address->postcode,
                'country' => $reference->address->country,
                'fullAddress' => $reference->address->fullAddress(),
                'addressLine1' => $reference->address->address_line1,
                'addressLine2' => $reference->address->address_line2,
            ])
            ->where('email', $reference->email)
            ->where('businessName', $reference->business_name)
            ->where('phone', $reference->phone)
            ->where('relationship', $reference->relationship)
        ));
});
