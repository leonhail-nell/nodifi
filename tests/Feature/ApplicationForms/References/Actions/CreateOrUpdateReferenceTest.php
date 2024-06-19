<?php

declare(strict_types=1);

use App\ApplicationForms\References\Actions\CreateOrUpdateReference;
use App\Data\Applications\AddressData;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Relationship;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNotNull;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('creates a reference', function () {
    /** @var CreateOrUpdateReference $action */
    $action = app(CreateOrUpdateReference::class);

    $reference = $action->__invoke(
        application: Application::factory()->create(),
        kind: Kinds\Reference::business(),
        relationship: Relationship::landlordReAgent(),
        name: 'name',
        businessName: 'businessName',
        phone: 'phone',
        email: 'email',
        address: AddressData::fromAddress(Address::factory()->create()),
    );

    assertNotNull($reference);
    assertNotNull($reference->address);
    assertDatabaseCount('references', 1);
    assertEquals(YesNo::Yes->value, $reference->is_business);
});

it('updates an existing reference', function () {
    /** @var CreateOrUpdateReference $action */
    $action = app(CreateOrUpdateReference::class);

    $application = Application::factory()->create();

    $reference = tap(Reference::factory()->create([
        'application_id' => $application->id,
        'kind_id' => Kinds\Reference::personal(),
        'relationship' => Relationship::workColleague(),
        'name' => 'name',
        'is_business' => YesNo::No->value,
        'business_name' => 'businessName',
        'phone' => 'phone',
        'email' => 'email',
    ]), function (Reference $reference) use ($application) {
        $application->references()->save($reference);
    });

    $reference = $action->__invoke(
        application: $application,
        kind: Kinds\Reference::personal(),
        relationship: Relationship::workColleague(),
        name: 'bob',
        businessName: 'bobs business',
        phone: '0400000000',
        email: 'bob@test.com',
        address: AddressData::fromAddress(Address::factory()->create()),
        reference: $reference,
    );

    assertNotNull($reference);
    assertDatabaseCount('references', 1);
    assertEquals(YesNo::No->value, $reference->is_business);
    assertEquals('bob', $reference->name);
    assertEquals('bobs business', $reference->business_name);
    assertEquals('0400000000', $reference->phone);
    assertEquals('bob@test.com', $reference->email);
});
