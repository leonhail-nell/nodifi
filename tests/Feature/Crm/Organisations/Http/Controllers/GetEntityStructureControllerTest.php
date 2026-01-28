<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();
});

it('can get organisation entity structure', function () {
    $user = User::factory()->newcrm()->create();

    $group = $user->defaultGroup;

    $wineBrothers = Organisation::factory()
        ->wineBrothers($group)
        ->create();

    $response = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure', [
                'organisation' => $wineBrothers->id,
            ]),
        )
        ->assertOk();

    expect($response->json())
        ->edgeId->toBe('')
        ->edgeKind->toBeNull()
        ->nodeId->toBe($wineBrothers->id)
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('')
        ->title->toBe('Wine Brothers Pty Ltd')
        ->titleSuffix->toBe('This Contact')
        ->subtitles->toBeArray()
        ->subtitles->toContain('Partnership', 'ABN 12 345 678 901')
        ->children->toBeArray()
        ->children->toHaveCount(3);

    // Test first child (Jason Thompson - Director)
    expect($response->json('children.0'))
        ->edgeKind->toBe('3-4')
        ->entityType->toBe('Individual')
        ->title->toBe('Jason Thompson')
        ->titleSuffix->toBe('Director')
        ->subtitles->toContain('0400 000 000', 'jason.thompson@email.test')
        ->children->toBeArray()
        ->children->toHaveCount(0);

    // Test second child (Wine Brothers Trust - Partner)
    expect($response->json('children.1'))
        ->edgeKind->toBe('3-7')
        ->entityType->toBe('Organisation')
        ->title->toBe('Wine Brothers Trust Pty Ltd')
        ->titleSuffix->toBe('Partner')
        ->subtitles->toContain('Unit Trust', 'ABN 12 345 678 902')
        ->children->toBeArray()
        ->children->toHaveCount(2);

    // Test Wine Brothers Trust child (Grapes Co. - Trustee)
    expect($response->json('children.1.children.0'))
        ->edgeKind->toBe('3-13')
        ->entityType->toBe('Organisation')
        ->title->toBe('Grapes Co. Pty Ltd')
        ->titleSuffix->toBe('Trustee')
        ->subtitles->toContain('Company', 'ABN 12 345 678 903', 'ACN 345 678 901')
        ->children->toBeArray()
        ->children->toHaveCount(2);

    // Test Wine Brothers Trust child (Wine Brothers - Trustee)
    expect($response->json('children.1.children.1'))
        ->edgeKind->toBe('3-13')
        ->entityType->toBe('Organisation')
        ->title->toBe('Wine Brothers Pty Ltd')
        ->titleSuffix->toBe('Trustee')
        ->subtitles->toContain('Partnership', 'ABN 12 345 678 901')
        ->children->toBeArray()
        ->children->toHaveCount(0); // No children as this is a cyclic dependency.

    // Test Grapes Co. child (Judy Thompson - Director)
    expect($response->json('children.1.children.0.children.0'))
        ->edgeKind->toBe('3-4')
        ->entityType->toBe('Individual')
        ->title->toBe('Judy Thompson')
        ->titleSuffix->toBe('Director')
        ->subtitles->toContain('0400 000 000', 'judy.thompson@email.test')
        ->children->toBeArray()
        ->children->toHaveCount(0);

    // Test Grapes Co. child (Wine Brothers - Beneficial Owner)
    expect($response->json('children.1.children.0.children.1'))
        ->edgeKind->toBe('3-3')
        ->entityType->toBe('Organisation')
        ->title->toBe('Wine Brothers Pty Ltd')
        ->titleSuffix->toBe('Beneficial Owner')
        ->subtitles->toContain('Partnership', 'ABN 12 345 678 901')
        ->children->toBeArray()
        ->children->toHaveCount(0); // No children as this is a cyclic dependency.

    // Test third child (Grapes Pty Ltd - Partner)
    expect($response->json('children.2'))
        ->edgeKind->toBe('3-7')
        ->entityType->toBe('Organisation')
        ->title->toBe('Grapes Pty Ltd')
        ->titleSuffix->toBe('Partner')
        ->subtitles->toContain('Discretionary Trust', 'ABN 12 345 678 904')
        ->children->toBeArray()
        ->children->toHaveCount(2);

    // Test Grapes Pty Ltd children (George and Sally Riddler - Directors)
    expect($response->json('children.2.children.0'))
        ->edgeKind->toBe('3-4')
        ->entityType->toBe('Individual')
        ->title->toBe('George Riddler')
        ->titleSuffix->toBe('Director')
        ->subtitles->toContain('0400 000 000', 'george.riddler@email.test')
        ->children->toHaveCount(0);

    expect($response->json('children.2.children.1'))
        ->edgeKind->toBe('3-4')
        ->entityType->toBe('Individual')
        ->title->toBe('Sally Riddler')
        ->titleSuffix->toBe('Director')
        ->subtitles->toContain('0400 000 000', 'sally.riddler@email.test')
        ->children->toHaveCount(0);
});

it('stops when a cyclic dependency is encountered', function () {
    $user = User::factory()->newcrm()->create();

    $group = $user->defaultGroup;

    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['legal_name' => 'The Root Organisation']);
    $organisation2 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation3 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation4 = Organisation::factory()->ownedByBrokerGroup($group)->create();

    AddCrmPart::make($group)
        ->add($organisation1)
        ->to($organisation2)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation2)
        ->to($organisation3)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation3)
        ->to($organisation4)
        ->as(Kinds\Part::guarantor())
        ->save();

    // Close the circle by linking org 4 back to org 1.
    AddCrmPart::make($group)
        ->add($organisation4)
        ->to($organisation1)
        ->as(Kinds\Part::guarantor())
        ->save();

    $response = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure', [
                'organisation' => $organisation1->id,
            ]),
        )
        ->assertOk();

    expect($response->json('children.0.children.0.children.0.children.0'))
        ->title->toBe('The Root Organisation')
        ->children->toBeEmpty();
});

it('only returns nodes connected by relevant edges', function () {
    $user = User::factory()->newcrm()->create();

    $group = $user->defaultGroup;

    $wineBrothers = Organisation::factory()
        ->wineBrothers($group)
        ->create();

    // Attach a key contact, which should not display in the part tree.
    AddCrmPart::make($wineBrothers->owningBrokerGroup)
        ->add(Individual::factory()
            ->ownedByBrokerGroup($group)
            ->create()
        )
        ->to($wineBrothers)
        ->as(Kinds\Part::keyContact())
        ->save();

    $response = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure', [
                'organisation' => $wineBrothers->id,
            ]),
        )
        ->assertOk();

    expect($response->json())
        ->children->toHaveCount(3);
});
