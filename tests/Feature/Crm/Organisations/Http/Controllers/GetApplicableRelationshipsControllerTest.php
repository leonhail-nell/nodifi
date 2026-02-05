<?php

declare(strict_types=1);

use App\Crm\Enums\EntityType;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);
    $this->broker->save();

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
});

it('can get applicable relationships for authenticated user, ordered by name', function () {
    $newestOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Newest Organisation',
        ]);

    $middleIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Middle',
            'middle_name' => null,
            'last_name' => 'Individual',
        ]);

    $oldestOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Oldest Organisation',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toBeArray()
            ->data->toHaveCount(3)
            ->data->{0}->id->toBe((string) $middleIndividual->id)
            ->data->{0}->title->toBe('Middle Individual')
            ->data->{0}->entityType->toBe(EntityType::Individual->value)
            ->data->{1}->id->toBe((string) $newestOrg->id)
            ->data->{1}->title->toBe('Newest Organisation')
            ->data->{1}->entityType->toBe(EntityType::Organisation->value)
            ->data->{2}->id->toBe((string) $oldestOrg->id)
            ->data->{2}->title->toBe('Oldest Organisation')
            ->data->{2}->entityType->toBe(EntityType::Organisation->value)
            ->meta->toHaveKeys(['current_page', 'total', 'per_page', 'last_page'])
        );
});

it('excludes the current organisation from results', function () {
    $otherOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Other Organisation',
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Doe',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect(collect($response->json('data'))->pluck('id'))
            ->toContain((string) $otherOrg->id)
            ->toContain((string) $individual->id)
            ->not->toContain((string) $this->organisation->id)
        );
});

it('excludes archived organisations and individuals', function () {
    $activeOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Active Organisation',
            'archived_at' => null,
        ]);

    $archivedOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Archived Organisation',
            'archived_at' => now(),
        ]);

    $activeIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Active',
            'middle_name' => null,
            'last_name' => 'Individual',
            'archived_at' => null,
        ]);

    $archivedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Archived',
            'middle_name' => null,
            'last_name' => 'Individual',
            'archived_at' => now(),
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect(collect($response->json('data'))->pluck('id'))
            ->toContain((string) $activeOrg->id)
            ->toContain((string) $activeIndividual->id)
            ->not->toContain((string) $archivedOrg->id)
            ->not->toContain((string) $archivedIndividual->id)
        );
});

it('returns organisations with correct data structure', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
            'business_name' => 'Test Business',
            'abn' => '12345678901',
            'acn' => '123456789',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->{0}->id->toBe((string) $organisation->id)
            ->data->{0}->title->toBe('Test Company Pty Ltd')
            ->data->{0}->subtitles->toBeArray()
            ->data->{0}->subtitles->toContain('ABN 12 345 678 901')
            ->data->{0}->subtitles->toContain('ACN 123 456 789')
            ->data->{0}->roles->toBeArray()
            ->data->{0}->entityType->toBe(EntityType::Organisation->value)
            ->data->{0}->applicableIndividuals->toBeArray()
            ->data->{0}->applicableOrganisations->toBeArray()
        );
});

it('returns individuals with correct data structure', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => AustralianPhoneNumber::make('0412345678'),
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->{0}->id->toBe((string) $individual->id)
            ->data->{0}->title->toBe('John Doe')
            ->data->{0}->subtitles->toBeArray()
            ->data->{0}->subtitles->toContain('john@example.com')
            ->data->{0}->subtitles->toContain('0412 345 678')
            ->data->{0}->roles->toBeArray()
            ->data->{0}->entityType->toBe(EntityType::Individual->value)
            ->data->{0}->applicableIndividuals->toBeArray()
            ->data->{0}->applicableOrganisations->toBeArray()
        );
});

it('paginates results with default page size', function () {
    // Create enough entities to trigger pagination
    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->count(10)
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->count(10)
        ->create();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['data', 'links', 'meta'])
            ->meta->toHaveKeys(['current_page', 'total', 'per_page', 'last_page'])
            ->meta->total->toBe(20)
            ->meta->current_page->toBe(1)
            ->data->toHaveCount(15)
        );
});

it('can return a second page of results', function () {
    // Create 20 entities to ensure we have a second page
    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->count(10)
        ->sequence(fn ($sequence) => [
            'legal_name' => sprintf('Organisation %02d', $sequence->index + 1),
        ])
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->count(10)
        ->sequence(fn ($sequence) => [
            'first_name' => sprintf('Person %02d', $sequence->index + 1),
            'last_name' => 'Test',
        ])
        ->create();

    // Get first page
    $firstPageResponse = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'page' => 1,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->current_page->toBe(1)
            ->meta->total->toBe(20)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(15)
        );

    // Get second page
    $secondPageResponse = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'page' => 2,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->current_page->toBe(2)
            ->meta->total->toBe(20)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(5)
        );

    // Verify different entities are returned on each page
    $firstPageIds = collect($firstPageResponse->json('data'))->pluck('id');
    $secondPageIds = collect($secondPageResponse->json('data'))->pluck('id');

    expect($firstPageIds->intersect($secondPageIds))->toBeEmpty();
});

it('returns applicable organisations for an individual', function () {
    Organisation::factory()
        ->wineBrothers($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'filter' => 'Judy Thompson',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json('data.0'))
            ->applicableOrganisations->toHaveCount(1)
            ->applicableOrganisations->{0}->title->toBe('Grapes Co. Pty Ltd')
        );
});

it('returns applicable individuals for an organisation', function () {
    Organisation::factory()
        ->wineBrothers($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'filter' => 'Wine Brothers Pty Ltd',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json('data.0'))
            ->applicableIndividuals->toHaveCount(1)
            ->applicableIndividuals->{0}->title->toBe('Sarah Wine')
        );
});

it('filters by organisation legal name using filter parameter', function () {
    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
            'business_name' => 'Some Business',
        ]);

    $nonMatchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Different Company Ltd',
            'business_name' => 'Other Business',
        ]);

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Test',
            'last_name' => 'Person',
        ]);

    $nonMatchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Different',
            'last_name' => 'Person',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'filter' => 'test',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect(collect($response->json('data'))->pluck('id'))
            ->toContain((string) $matchingOrg->id)
            ->toContain((string) $matchingIndividual->id)
            ->not->toContain((string) $nonMatchingOrg->id)
            ->not->toContain((string) $nonMatchingIndividual->id)
        );
});

it('filters by individual first and last name using filter parameter', function () {
    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    $nonMatchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'filter' => 'john smith',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect(collect($response->json('data'))->pluck('id'))
            ->toContain((string) $matchingIndividual->id)
            ->not->toContain((string) $nonMatchingIndividual->id)
        );
});

it('filters by entityType to return only organisations', function () {
    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Organisation 1',
        ]);

    $organisation2 = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Organisation 2',
        ]);

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'entityType' => EntityType::Organisation->value,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($organisation1, $organisation2, $individual1, $individual2) {
            $data = $response->json('data');
            $entityIds = collect($data)->pluck('id');
            $entityTypes = collect($data)->pluck('entityType')->unique();

            expect($entityIds)
                ->toContain((string) $organisation1->id)
                ->toContain((string) $organisation2->id)
                ->not->toContain((string) $individual1->id)
                ->not->toContain((string) $individual2->id);

            expect($entityTypes)
                ->toHaveCount(1)
                ->toContain(EntityType::Organisation->value);
        });
});

it('filters by entityType to return only individuals', function () {
    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Organisation 1',
        ]);

    $organisation2 = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Organisation 2',
        ]);

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'entityType' => EntityType::Individual->value,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($organisation1, $organisation2, $individual1, $individual2) {
            $data = $response->json('data');
            $entityIds = collect($data)->pluck('id');
            $entityTypes = collect($data)->pluck('entityType')->unique();

            expect($entityIds)
                ->not->toContain((string) $organisation1->id)
                ->not->toContain((string) $organisation2->id)
                ->toContain((string) $individual1->id)
                ->toContain((string) $individual2->id);

            expect($entityTypes)
                ->toHaveCount(1)
                ->toContain(EntityType::Individual->value);
        });
});

it('combines filter and entityType parameters', function () {
    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
        ]);

    $nonMatchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Different Company Ltd',
        ]);

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Test',
            'last_name' => 'Person',
        ]);

    $nonMatchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Different',
            'last_name' => 'Individual',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'filter' => 'test',
                'entityType' => EntityType::Organisation->value,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($matchingOrg, $nonMatchingOrg, $matchingIndividual, $nonMatchingIndividual) {
            $data = $response->json('data');
            $entityIds = collect($data)->pluck('id');
            $entityTypes = collect($data)->pluck('entityType')->unique();

            expect($entityIds)
                ->toContain((string) $matchingOrg->id)
                ->not->toContain((string) $nonMatchingOrg->id)
                ->not->toContain((string) $matchingIndividual->id) // Excluded by entityType filter
                ->not->toContain((string) $nonMatchingIndividual->id);

            expect($entityTypes)
                ->toHaveCount(1)
                ->toContain(EntityType::Organisation->value);
        });
});

it('validates entityType parameter with invalid enum value', function () {
    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'entityType' => 'InvalidEntityType',
            ]),
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['entityType']);
});

it('only returns entities in the user broker group', function () {
    Individual::factory()->ownedByBrokerGroup(Group::factory()->create())->create();

    Organisation::factory()->ownedByBrokerGroup(Group::factory()->create())->create();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json('data'))
            ->toHaveCount(0)
        );
});

it('only returns key contacts as applicable individuals for an organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
        ]);

    $keyContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Key',
            'middle_name' => null,
            'last_name' => 'Contact',
        ]);

    $nonKeyContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Non Key',
            'middle_name' => null,
            'last_name' => 'Person',
        ]);

    // Add the key contact to the organisation
    AddCrmPart::make($this->brokerGroup)
        ->add($keyContact)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    // Add a non-key contact (e.g., director) to the organisation
    AddCrmPart::make($this->brokerGroup)
        ->add($nonKeyContact)
        ->to($organisation)
        ->as(Kinds\Part::director())
        ->save();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'filter' => 'Test Company',
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($keyContact, $nonKeyContact) {
            $organisationData = collect($response->json('data'))->first();

            expect($organisationData)
                ->applicableIndividuals->toHaveCount(1);

            expect($organisationData['applicableIndividuals'][0])
                ->nodeId->toBe($keyContact->id)
                ->title->toBe('Key Contact');

            // Verify non-key contact is not included
            $applicableIds = collect($organisationData['applicableIndividuals'])->pluck('nodeId');
            expect($applicableIds)->not->toContain($nonKeyContact->id);
        });
});

it('excludes primary contacts (priority 1) from applicable individuals for an organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
        ]);

    $primaryContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Primary',
            'middle_name' => null,
            'last_name' => 'Contact',
        ]);

    $secondaryContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Secondary',
            'middle_name' => null,
            'last_name' => 'Contact',
        ]);

    $thirdContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Third',
            'middle_name' => null,
            'last_name' => 'Contact',
        ]);

    // Add primary contact with priority 1 (should be excluded)
    AddCrmPart::make($this->brokerGroup)
        ->add($primaryContact)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    // Add secondary contact with priority 2 (should be included)
    AddCrmPart::make($this->brokerGroup)
        ->add($secondaryContact)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->withPriority(2)
        ->save();

    // Add third contact with no priority (should be included)
    AddCrmPart::make($this->brokerGroup)
        ->add($thirdContact)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'filter' => 'Test Company',
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($secondaryContact, $thirdContact) {
            expect($response->json('data.0'))
                ->applicableIndividuals->toHaveCount(2)
                ->applicableIndividuals->{0}->nodeId->toBe($secondaryContact->id)
                ->applicableIndividuals->{0}->title->toBe('Secondary Contact')
                ->applicableIndividuals->{1}->nodeId->toBe($thirdContact->id)
                ->applicableIndividuals->{1}->title->toBe('Third Contact');
        });
});

it('returns businessKind for organisations', function () {
    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->company()
        ->create([
            'legal_name' => 'Company Organisation',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->partnership()
        ->create([
            'legal_name' => 'Partnership Organisation',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->trust()
        ->create([
            'legal_name' => 'Trust Organisation',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'entityType' => EntityType::Organisation->value,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json('data'))
                ->{0}->businessKind->toEqual(Kinds\Business::company()->value)
                ->{1}->businessKind->toEqual(Kinds\Business::partnership()->value)
                ->{2}->businessKind->toEqual(Kinds\Business::trust()->value);
        });
});

it('returns null businessKind for individuals', function () {
    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Doe',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships.applicable-relationships', [
                'organisation' => $this->organisation->id,
                'entityType' => EntityType::Individual->value,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json('data'))
                ->{0}->businessKind->toBeNull();
        });
});
