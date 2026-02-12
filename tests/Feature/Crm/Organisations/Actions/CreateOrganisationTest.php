<?php

declare(strict_types=1);

use App\Crm\Organisations\Actions\CreateOrganisation;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CreateOrganisation::class, function () {
    it('throws if attempting to create an organisation without acknowledging duplicates', function () {
        $owner = User::factory()->create();

        $brokerGroup = Group::factory()
            ->newcrm()
            ->create();

        Organisation::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'legal_name' => 'Same Business Pty Ltd',
                'business_name' => 'Same Business',
            ]);

        expect(fn () => app(CreateOrganisation::class)->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $brokerGroup,
            entityType: Kinds\Business::company(),
            legalName: 'Same Business Pty Ltd',
            businessName: 'Same Business',
        ))->toThrow(UnacknowledgedDuplicateOrganisationException::class);
    });

    it('throws if strict ABN duplicate exists even when duplicates are acknowledged', function () {
        $owner = User::factory()->create();

        $brokerGroup = Group::factory()
            ->newcrm()
            ->create();

        Organisation::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'abn' => '12345678901',
            ]);

        expect(fn () => app(CreateOrganisation::class)->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $brokerGroup,
            entityType: Kinds\Business::company(),
            abn: '12345678901',
            duplicatesChecked: true,
        ))->toThrow(UnacknowledgedDuplicateOrganisationException::class);
    });

    it('throws if strict ACN duplicate exists even when duplicates are acknowledged', function () {
        $owner = User::factory()->create();

        $brokerGroup = Group::factory()
            ->newcrm()
            ->create();

        Organisation::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'acn' => '123456789',
            ]);

        expect(fn () => app(CreateOrganisation::class)->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $brokerGroup,
            entityType: Kinds\Business::company(),
            acn: '123456789',
            duplicatesChecked: true,
        ))->toThrow(UnacknowledgedDuplicateOrganisationException::class);
    });

    it('creates an organisation', function () {
        $owner = User::factory()->create();

        $brokerGroup = Group::factory()
            ->newcrm()
            ->create();

        expect(app(CreateOrganisation::class)->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $brokerGroup,
            entityType: Kinds\Business::company(),
            trustType: null,
            abn: '12345678901',
            acn: '123456789',
            legalName: 'Test Business Pty Ltd',
            businessName: 'Test Business',
        ))
            ->toBeInstanceOf(Organisation::class)
            ->owning_user_id->toBe($owner->id)
            ->owning_broker_group_id->toBe($brokerGroup->id)
            ->kind_id->toBe(Kinds\Business::company()->value)
            ->abn->toBe('12345678901')
            ->acn->toBe('123456789')
            ->legal_name->toBe('Test Business Pty Ltd')
            ->business_name->toBe('Test Business');
    });

    it('creates an organisation with trust type', function () {
        $owner = User::factory()->create();

        $brokerGroup = Group::factory()
            ->newcrm()
            ->create();

        expect(app(CreateOrganisation::class)->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $brokerGroup,
            entityType: Kinds\Business::trust(),
            trustType: TrustType::DiscretionaryTrust,
        ))
            ->toBeInstanceOf(Organisation::class)
            ->kind_id->toBe(Kinds\Business::trust()->value)
            ->trust_type->toBe(TrustType::DiscretionaryTrust);
    });

    it('creates a duplicate organisation if acknowledged', function () {
        $owner = User::factory()->create();

        $brokerGroup = Group::factory()
            ->newcrm()
            ->create();

        Organisation::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'abn' => '11111111111',
                'legal_name' => 'Existing Business Pty Ltd',
            ]);

        expect(app(CreateOrganisation::class)->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $brokerGroup,
            entityType: Kinds\Business::company(),
            abn: '22222222222',
            legalName: 'Existing Business Pty Ltd',
            duplicatesChecked: true,
        ))
            ->toBeInstanceOf(Organisation::class)
            ->abn->toBe('22222222222')
            ->legal_name->toBe('Existing Business Pty Ltd');
    });

    describe('trust type handling', function () {
        it('sets trust type when entity type is Trust', function () {
            $owner = User::factory()->create();
            $group = Group::factory()->create();

            $organisation = app(CreateOrganisation::class)->__invoke(
                ownedByUser: $owner,
                ownedByBrokerGroup: $group,
                entityType: Kinds\Business::trust(),
                duplicatesChecked: true,
                trustType: TrustType::DiscretionaryTrust,
                legalName: 'Test Trust',
            );

            expect($organisation)
                ->trust_type->toBe(TrustType::DiscretionaryTrust)
                ->kind_id->toBe(Kinds\Business::trust()->value);
        });

        it('sets trust type to null when entity type is Company', function () {
            $owner = User::factory()->create();
            $group = Group::factory()->create();

            $organisation = app(CreateOrganisation::class)->__invoke(
                ownedByUser: $owner,
                ownedByBrokerGroup: $group,
                entityType: Kinds\Business::company(),
                duplicatesChecked: true,
                trustType: TrustType::DiscretionaryTrust, // Should be ignored
                legalName: 'Test Company',
            );

            expect($organisation)
                ->trust_type->toBeNull()
                ->kind_id->toBe(Kinds\Business::company()->value);
        });

        it('sets trust type to null when entity type is Partnership', function () {
            $owner = User::factory()->create();
            $group = Group::factory()->create();

            $organisation = app(CreateOrganisation::class)->__invoke(
                ownedByUser: $owner,
                ownedByBrokerGroup: $group,
                entityType: Kinds\Business::partnership(),
                duplicatesChecked: true,
                trustType: TrustType::UnitTrust, // Should be ignored
                legalName: 'Test Partnership',
            );

            expect($organisation)
                ->trust_type->toBeNull()
                ->kind_id->toBe(Kinds\Business::partnership()->value);
        });
    });
});
