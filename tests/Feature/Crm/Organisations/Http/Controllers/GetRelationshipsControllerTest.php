<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Organisation;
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
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Partner of')
        ->title->toBe('Grapes Group Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Partnership', 'ABN 12 345 678 905');

    // Wine Brothers is beneficial owner of Grapes Co.
    expect($response->json('connectedOrganisations.1'))
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Beneficial Owner of')
        ->title->toBe('Grapes Co. Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Company', 'ABN 12 345 678 903', 'ACN 345 678 901');

    // Wine Brothers is trustee of Wine Brothers Trust
    expect($response->json('connectedOrganisations.2'))
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Trustee of')
        ->title->toBe('Wine Brothers Trust Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Unit Trust', 'ABN 12 345 678 902');

    // Test Related Entities
    // George Riddler as accountant
    expect($response->json('relatedEntities.0'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Accountant for')
        ->title->toBe('George Riddler')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('0400 000 000', 'george.riddler@email.test')
        ->children->toBeArray()
        ->children->toHaveCount(0);

    // Sally Riddler as solicitor
    expect($response->json('relatedEntities.1'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Solicitor for')
        ->title->toBe('Sally Riddler')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('0400 000 000', 'sally.riddler@email.test')
        ->children->toBeArray()
        ->children->toHaveCount(0);

    // Ultimo Accounting as guarantor
    expect($response->json('relatedEntities.2'))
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
        ->titlePrefix->toBe('Primary Contact')
        ->title->toBe('Tony Ultimo')
        ->titleSuffix->toBe('Key Contact')
        ->subtitles->toContain('0400 000 000', 'tony.ultimo@email.test');

    // Test Professional Contacts
    // Ultimo Law as solicitor
    expect($response->json('professionalContacts.0'))
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Solicitor for')
        ->title->toBe('Ultimo Law Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Company', 'ABN 12 345 678 907', 'ACN 345 678 903')
        ->children->toBeArray()
        ->children->toHaveCount(2);

    // Test Ultimo Law contacts
    expect($response->json('professionalContacts.0.children.0'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Primary Contact')
        ->title->toBe('Kelly Ultimo')
        ->titleSuffix->toBe('Key Contact')
        ->subtitles->toContain('0400 000 000', 'kelly.ultimo@email.test');

    expect($response->json('professionalContacts.0.children.1'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Solicitor')
        ->title->toBe('Olivia Johnson')
        ->titleSuffix->toBe('Solicitor')
        ->subtitles->toContain('0400 000 000', 'olivia.johnson@email.test');

    // Ultimo Accounting as accountant
    expect($response->json('professionalContacts.1'))
        ->entityType->toBe('Organisation')
        ->titlePrefix->toBe('Accountant for')
        ->title->toBe('Ultimo Accounting Pty Ltd')
        ->titleSuffix->toBe('')
        ->subtitles->toContain('Company', 'ABN 12 345 678 906', 'ACN 345 678 902')
        ->children->toBeArray()
        ->children->toHaveCount(2);

    // Test Ultimo Accounting contacts
    expect($response->json('professionalContacts.1.children.0'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Primary Contact')
        ->title->toBe('Tony Ultimo')
        ->titleSuffix->toBe('Key Contact')
        ->subtitles->toContain('0400 000 000', 'tony.ultimo@email.test');

    expect($response->json('professionalContacts.1.children.1'))
        ->entityType->toBe('Individual')
        ->titlePrefix->toBe('Accountant')
        ->title->toBe('Liam Smith')
        ->titleSuffix->toBe('Accountant')
        ->subtitles->toContain('0400 000 000', 'liam.smith@email.test');
});
