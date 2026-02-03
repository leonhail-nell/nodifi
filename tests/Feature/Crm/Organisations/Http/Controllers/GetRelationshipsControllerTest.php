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
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');
    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
});

it('can get organisation relationships', function () {
    $user = User::factory()->newcrm()->create();

    $organisation = Organisation::factory()
        ->wineBrothers($user->defaultGroup)
        ->create();

    $response = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.relationships', [
                'organisation' => $organisation->id,
            ]),
        )
        ->assertOk();

    // Test overall structure
    expect($response->json())
        ->connectedOrganisations->toBeArray()
        ->connectedOrganisations->toHaveCount(3)
        ->relatedEntities->toBeArray()
        ->relatedEntities->toHaveCount(3)
        ->professionalContacts->toBeArray()
        ->professionalContacts->toHaveCount(2);

    // Test Connected Organisations
    // Wine Brothers is partner of Grapes Group
    expect($response->json('connectedOrganisations.0'))
        ->edgeKind->toBe('3-7')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Partner of')
        ->title->toBe('Grapes Group Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Partnership', 'ABN 12 345 678 905');

    // Wine Brothers is beneficial owner of Grapes Co.
    expect($response->json('connectedOrganisations.1'))
        ->edgeKind->toBe('3-3')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Beneficial Owner of')
        ->title->toBe('Grapes Co. Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Company', 'ABN 12 345 678 903', 'ACN 345 678 901');

    // Wine Brothers is trustee of Wine Brothers Trust
    expect($response->json('connectedOrganisations.2'))
        ->edgeKind->toBe('3-13')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Trustee of')
        ->title->toBe('Wine Brothers Trust Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Unit Trust', 'ABN 12 345 678 902');

    // Test Related Entities
    // George Riddler as accountant
    expect($response->json('relatedEntities.0'))
        ->edgeKind->toBe('3-17')
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Accountant for')
        ->title->toBe('George Riddler')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('0400 000 000', 'george.riddler@email.test')
        ->children->toBeArray()
        ->children->toHaveCount(0);

    // Sally Riddler as solicitor
    expect($response->json('relatedEntities.1'))
        ->edgeKind->toBe('3-16')
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Solicitor for')
        ->title->toBe('Sally Riddler')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('0400 000 000', 'sally.riddler@email.test')
        ->children->toBeArray()
        ->children->toHaveCount(0);

    // Ultimo Accounting as guarantor
    expect($response->json('relatedEntities.2'))
        ->edgeKind->toBe('3-5')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Guarantor for')
        ->title->toBe('Ultimo Accounting Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Company', 'ABN 12 345 678 906', 'ACN 345 678 902')
        ->children->toBeArray()
        ->children->toHaveCount(1);

    // Test Ultimo Accounting's primary contact (Tony Ultimo)
    expect($response->json('relatedEntities.2.children.0'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('')
        ->title->toBe('Tony Ultimo')
        ->titleSuffix->toBe('Primary Contact')
        ->subtitles->toContain('0400 000 000', 'tony.ultimo@email.test');

    // Test Professional Contacts
    // Ultimo Law as solicitor
    expect($response->json('professionalContacts.0'))
        ->edgeKind->toBe('3-16')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('')
        ->title->toBe('Ultimo Law Pty Ltd')
        ->titleSuffix->toBe('Solicitor')
        ->subtitles->toContain('Company', 'ABN 12 345 678 907', 'ACN 345 678 903')
        ->children->toBeArray()
        ->children->toHaveCount(2);

    // Test Ultimo Law contacts
    expect($response->json('professionalContacts.0.children.0'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('')
        ->title->toBe('Kelly Ultimo')
        ->titleSuffix->toBe('Primary Contact')
        ->subtitles->toContain('0400 000 000', 'kelly.ultimo@email.test');

    expect($response->json('professionalContacts.0.children.1'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('')
        ->title->toBe('Olivia Johnson')
        ->titleSuffix->toBe('Key Contact')
        ->subtitles->toContain('0400 000 000', 'olivia.johnson@email.test');

    // Ultimo Accounting as accountant
    expect($response->json('professionalContacts.1'))
        ->edgeKind->toBe('3-17')
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('')
        ->title->toBe('Ultimo Accounting Pty Ltd')
        ->titleSuffix->toBe('Accountant')
        ->subtitles->toContain('Company', 'ABN 12 345 678 906', 'ACN 345 678 902')
        ->children->toBeArray()
        ->children->toHaveCount(2);

    // Test Ultimo Accounting contacts
    expect($response->json('professionalContacts.1.children.0'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('')
        ->title->toBe('Tony Ultimo')
        ->titleSuffix->toBe('Primary Contact')
        ->subtitles->toContain('0400 000 000', 'tony.ultimo@email.test');

    expect($response->json('professionalContacts.1.children.1'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('')
        ->title->toBe('Liam Smith')
        ->titleSuffix->toBe('Key Contact')
        ->subtitles->toContain('0400 000 000', 'liam.smith@email.test');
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

    // Add the accountant to the organisation with a key individual.
    AddCrmPart::make($this->brokerGroup)
        ->add($accountant)
        ->to($this->organisation)
        ->as(Kinds\Part::accountant())
        ->withChildKeyIndividuals($keyIndividual)
        ->save();

    // The key individual must also be in the part graph as a key contact.
    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($accountant)
        ->as(Kinds\Part::keyContact())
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
            uri: route('api.v2.organisations.relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk();

    expect($response->json('professionalContacts.0.children'))
        ->toHaveCount(2);

    expect($response->json('professionalContacts.0.children.0'))
        ->nodeId->toBe($primaryContact->id);

    expect($response->json('professionalContacts.0.children.1'))
        ->nodeId->toBe($keyIndividual->id);

    // $notAKeyIndividual should be returned as a professional contact of $accountant.
    $response = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships', [
                'organisation' => $accountant->id,
            ]),
        )
        ->assertOk();

    expect($response->json('professionalContacts'))
        ->toHaveCount(1);

    expect($response->json('professionalContacts.0'))
        ->nodeId->toBe($notAKeyIndividual->id);
});

it('returns children of related entities sorted by priority with primary contact first', function () {
    $relatedOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $primaryContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Primary',
            'middle_name' => null,
            'last_name' => 'Contact',
        ]);

    $keyContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Key',
            'middle_name' => null,
            'last_name' => 'Contact',
        ]);

    // Add the organisation as a related entity (e.g., accountant for)
    AddCrmPart::make($this->brokerGroup)
        ->add($this->organisation)
        ->to($relatedOrganisation)
        ->as(Kinds\Part::accountant())
        ->withParentKeyIndividuals($primaryContact, $keyContact)
        ->save();

    // Add key contact (priority null) first
    AddCrmPart::make($this->brokerGroup)
        ->add($keyContact)
        ->to($relatedOrganisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    // Add primary contact (priority 1) second - should still appear first in results
    AddCrmPart::make($this->brokerGroup)
        ->add($primaryContact)
        ->to($relatedOrganisation)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    $response = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk();

    expect($response->json('relatedEntities.0.children'))
        ->toHaveCount(2);

    // Primary contact (priority 1) should be first
    expect($response->json('relatedEntities.0.children.0'))
        ->nodeId->toBe($primaryContact->id)
        ->title->toBe('Primary Contact')
        ->titleSuffix->toBe('Primary Contact');

    // Key contact (no priority) should be second
    expect($response->json('relatedEntities.0.children.1'))
        ->nodeId->toBe($keyContact->id)
        ->title->toBe('Key Contact');
});

it('returns children of professional contacts sorted by priority with primary contact first', function () {
    $professionalContactOrg = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $primaryContact = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Primary',
            'middle_name' => null,
            'last_name' => 'Professional',
        ]);

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Key',
            'middle_name' => null,
            'last_name' => 'Individual',
        ]);

    // Add the professional contact organisation with a key individual
    AddCrmPart::make($this->brokerGroup)
        ->add($professionalContactOrg)
        ->to($this->organisation)
        ->as(Kinds\Part::accountant())
        ->withChildKeyIndividuals($keyIndividual)
        ->save();

    // Add key individual to the professional contact org as a key contact (no priority)
    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($professionalContactOrg)
        ->as(Kinds\Part::keyContact())
        ->save();

    // Add primary contact (priority 1) - should appear first
    AddCrmPart::make($this->brokerGroup)
        ->add($primaryContact)
        ->to($professionalContactOrg)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    $response = actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.organisations.relationships', [
                'organisation' => $this->organisation->id,
            ]),
        )
        ->assertOk();

    expect($response->json('professionalContacts.0.children'))
        ->toHaveCount(2);

    // Primary contact (priority 1) should be first
    expect($response->json('professionalContacts.0.children.0'))
        ->nodeId->toBe($primaryContact->id)
        ->title->toBe('Primary Professional')
        ->titleSuffix->toBe('Primary Contact');

    // Key individual (no priority) should be second
    expect($response->json('professionalContacts.0.children.1'))
        ->nodeId->toBe($keyIndividual->id)
        ->title->toBe('Key Individual')
        ->titleSuffix->toBe('Key Contact');
});
