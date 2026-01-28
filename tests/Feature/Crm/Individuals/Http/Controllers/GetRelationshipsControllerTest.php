<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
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

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
});

it('can get individual relationships', function () {
    // Create test entities
    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Acme Corp Pty Ltd',
            'business_name' => 'Acme Corp',
        ]);

    $organisation2 = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Beta Trust Pty Ltd',
            'business_name' => 'Beta Trust',
        ]);

    $organisation3 = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Charlie Holdings Pty Ltd',
            'business_name' => 'Charlie Holdings',
        ]);

    $organisation4 = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Delta Enterprises Pty Ltd',
            'business_name' => 'Delta Enterprises',
        ]);

    $relatedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Alice',
            'middle_name' => null,
            'last_name' => 'Johnson',
        ]);

    $relatedOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Delta Accounting Pty Ltd',
            'business_name' => 'Delta Accounting',
        ]);

    $primaryContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Bob',
            'middle_name' => null,
            'last_name' => 'Smith',
        ]);

    $professionalContactOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'legal_name' => 'Echo Law Pty Ltd',
            'business_name' => 'Echo Law',
        ]);

    $professionalContactInd = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Fiona',
            'middle_name' => null,
            'last_name' => 'Green',
        ]);

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'George',
            'middle_name' => null,
            'last_name' => 'White',
        ]);

    // Set up Connected Entities (organisations where individual plays a role)
    // Individual is partner of organisation1
    AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($organisation1)
        ->as(Kinds\Part::partner())
        ->save();

    // Individual is beneficial owner of organisation2
    AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($organisation2)
        ->as(Kinds\Part::beneficialOwner())
        ->save();

    // Individual is trustee of organisation3
    AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($organisation3)
        ->as(Kinds\Part::trustee())
        ->save();

    // Individual is director of organisation4
    AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($organisation4)
        ->as(Kinds\Part::director())
        ->save();

    // Set up Related Entities (entities where individual provides services)
    // Individual is accountant for related individual
    AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($relatedIndividual)
        ->as(Kinds\Part::accountant())
        ->save();

    // Individual is solicitor for related organisation
    AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($relatedOrganisation)
        ->as(Kinds\Part::solicitor())
        ->save();

    // Add primary contact to related organisation
    AddCrmPart::make($this->brokerGroup)
        ->add($primaryContact)
        ->to($relatedOrganisation)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    // Set up Professional Contacts (entities that provide services to individual)
    // Organisation provides accounting services to individual
    AddCrmPart::make($this->brokerGroup)
        ->add($professionalContactOrg)
        ->to($this->individual)
        ->as(Kinds\Part::accountant())
        ->withKeyIndividuals($keyIndividual)
        ->save();

    // Key individual must be in the part graph
    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($professionalContactOrg)
        ->as(Kinds\Part::accountant())
        ->save();

    // Individual provides legal services to individual
    AddCrmPart::make($this->brokerGroup)
        ->add($professionalContactInd)
        ->to($this->individual)
        ->as(Kinds\Part::solicitor())
        ->save();

    $response = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships', [
                'individual' => $this->individual->id,
            ]),
        )
        ->assertOk();

    // Test overall structure
    expect($response->json())
        ->connectedOrganisations->toBeArray()
        ->connectedOrganisations->toHaveCount(4)
        ->relatedEntities->toBeArray()
        ->relatedEntities->toHaveCount(2)
        ->professionalContacts->toBeArray()
        ->professionalContacts->toHaveCount(2);

    // Test Connected Entities
    // Individual is partner of Acme Corp
    expect($response->json('connectedOrganisations.0'))
        ->edgeKind->toBe('3-7')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Partner of')
        ->title->toBe('Acme Corp Pty Ltd')
        ->titleSuffix->toBe('');

    // Individual is beneficial owner of Beta Trust
    expect($response->json('connectedOrganisations.1'))
        ->edgeKind->toBe('3-3')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Beneficial Owner of')
        ->title->toBe('Beta Trust Pty Ltd')
        ->titleSuffix->toBe('');

    // Individual is trustee of Charlie Holdings
    expect($response->json('connectedOrganisations.2'))
        ->edgeKind->toBe('3-13')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Trustee of')
        ->title->toBe('Charlie Holdings Pty Ltd')
        ->titleSuffix->toBe('');

    // Individual is director of Delta Enterprises
    expect($response->json('connectedOrganisations.3'))
        ->edgeKind->toBe('3-4')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Director of')
        ->title->toBe('Delta Enterprises Pty Ltd')
        ->titleSuffix->toBe('');

    // Test Related Entities
    // Alice Johnson
    expect($response->json('relatedEntities.0'))
        ->edgeKind->toBe('3-17')
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Accountant for')
        ->title->toBe('Alice Johnson')
        ->titleSuffix->toBe('')
        ->children->toBeArray()
        ->children->toHaveCount(0);

    // Delta Accounting with primary contact
    expect($response->json('relatedEntities.1'))
        ->edgeKind->toBe('3-16')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Solicitor for')
        ->title->toBe('Delta Accounting Pty Ltd')
        ->titleSuffix->toBe('')
        ->children->toBeArray()
        ->children->toHaveCount(1);

    // Test primary contact of related organisation
    expect($response->json('relatedEntities.1.children.0'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('')
        ->title->toBe('Bob Smith')
        ->titleSuffix->toBe('Primary Contact');

    // Test Professional Contacts (sorted alphabetically)
    // Echo Law
    expect($response->json('professionalContacts.0'))
        ->edgeKind->toBe('3-17')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('')
        ->title->toBe('Echo Law Pty Ltd')
        ->titleSuffix->toBe('Accountant')
        ->children->toBeArray()
        ->children->toHaveCount(1);

    // Test key individual in professional contact
    expect($response->json('professionalContacts.0.children.0'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('')
        ->title->toBe('George White')
        ->titleSuffix->toBe('Accountant');

    // Fiona Green (individual professional contact)
    expect($response->json('professionalContacts.1'))
        ->edgeKind->toBe('3-16')
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('')
        ->title->toBe('Fiona Green')
        ->titleSuffix->toBe('Solicitor')
        ->children->toBeArray()
        ->children->toHaveCount(0);
});

it('returns key individuals and primary contacts as children for professional contacts', function () {
    $accountant = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $primaryContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $notAKeyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    // Add the accountant to the individual with a key individual.
    AddCrmPart::make($this->brokerGroup)
        ->add($accountant)
        ->to($this->individual)
        ->as(Kinds\Part::accountant())
        ->withKeyIndividuals($keyIndividual)
        ->save();

    // The key individual must also be in the part graph.
    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($accountant)
        ->as(Kinds\Part::accountant())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($notAKeyIndividual)
        ->to($accountant)
        ->as(Kinds\Part::accountant())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyContact)
        ->to($accountant)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($primaryContact)
        ->to($accountant)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    // $keyIndividual and $primaryContact should be returned as a child of $accountant.
    $response = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships', [
                'individual' => $this->individual->id,
            ]),
        )
        ->assertOk();

    expect($response->json('professionalContacts.0.children'))
        ->toHaveCount(2);

    expect($response->json('professionalContacts.0.children.0'))
        ->nodeId->toBe($primaryContact->id);

    expect($response->json('professionalContacts.0.children.1'))
        ->nodeId->toBe($keyIndividual->id);

    // $keyIndividual and $notAKeyIndividual should be returned as a professional contact of $accountant.
    $response = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships', [
                'organisation' => $accountant->id,
            ]),
        )
        ->assertOk();

    expect($response->json('professionalContacts'))
        ->toHaveCount(2);

    expect($response->json('professionalContacts.0'))
        ->nodeId->toBe($keyIndividual->id);

    expect($response->json('professionalContacts.1'))
        ->nodeId->toBe($notAKeyIndividual->id);
});

it('returns empty arrays when individual has no relationships', function () {
    $response = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships', [
                'individual' => $this->individual->id,
            ]),
        )
        ->assertOk();

    expect($response->json())
        ->connectedOrganisations->toBeArray()
        ->connectedOrganisations->toHaveCount(0)
        ->relatedEntities->toBeArray()
        ->relatedEntities->toHaveCount(0)
        ->professionalContacts->toBeArray()
        ->professionalContacts->toHaveCount(0);
});
