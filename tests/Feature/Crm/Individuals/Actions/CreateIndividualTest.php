<?php

declare(strict_types=1);

use App\Crm\Individuals\Actions\CreateIndividual;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('throws if attempting to create an individual without acknowledging duplicates', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    expect(fn () => app(CreateIndividual::class)->__invoke(
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
    ))->toThrow(UnacknowledgedDuplicateIndividualException::class);
});

it('creates an individual', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    expect(app(CreateIndividual::class)->__invoke(
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        middleName: 'King',
        preferredName: 'Jonny',
        phone: '0445786315',
        email: 'individual@example.test',
    ))
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->middle_name->toBe('King')
        ->preferred_name->toBe('Jonny')
        ->display_name->toBe('John (Jonny) King Smith')
        ->phone->value()->toBe('0445786315')
        ->email->toBe('individual@example.test');
});

it('creates a duplicate individual if acknowledged', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'individual1@example.test',
        ]);

    expect(app(CreateIndividual::class)->__invoke(
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        duplicatesChecked: true,
        email: 'individual2@example.test',
    ))
        ->toBeInstanceOf(Individual::class)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith')
        ->display_name->toBe('John Smith')
        ->email->toBe('individual2@example.test');
});
