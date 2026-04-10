<?php

declare(strict_types=1);

use App\Crm\Data\IntroducerData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Organisations\Actions\UpdateOrganisation;
use App\Enums\TrustType;
use App\Jobs\Crm\SyncOrganisationWithMyCrmJob;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\User;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(UpdateOrganisation::class, function () {
    it('updates organisation entity type', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create();

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::partnership(),
        );

        expect($updated)
            ->kind_id->toEqual(Kinds\Business::partnership());
    });

    it('updates organisation ABN', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'abn' => '11111111111',
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            abn: '22222222222',
        );

        expect($updated)
            ->abn->toBe('22222222222');
    });

    it('updates organisation ACN', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'acn' => '111111111',
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            acn: '222222222',
        );

        expect($updated)
            ->acn->toBe('222222222');
    });

    it('updates organisation legal name', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'legal_name' => 'Old Company Pty Ltd',
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            legalName: 'New Company Pty Ltd',
        );

        expect($updated)
            ->legal_name->toBe('New Company Pty Ltd');
    });

    it('updates organisation business name', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'business_name' => 'Old Business',
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            businessName: 'New Business',
        );

        expect($updated)
            ->business_name->toBe('New Business');
    });

    it('updates organisation phone number', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'phone' => AustralianPhoneNumber::make('0400000000'),
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            phone: '0411111111',
        );

        expect($updated)
            ->phone->value()->toBe('0411111111');
    });

    it('sets phone to null when empty string provided', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'phone' => AustralianPhoneNumber::make('0400000000'),
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            phone: '',
        );

        expect($updated)
            ->phone->toBeNull();
    });

    it('sets phone to null when null provided', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'phone' => AustralianPhoneNumber::make('0400000000'),
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            phone: null,
        );

        expect($updated)
            ->phone->toBeNull();
    });

    it('updates multiple fields simultaneously', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'abn' => '11111111111',
                'acn' => '111111111',
                'legal_name' => 'Old Company Pty Ltd',
                'business_name' => 'Old Business',
                'phone' => AustralianPhoneNumber::make('0400000000'),
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::partnership(),
            abn: '22222222222',
            acn: '222222222',
            legalName: 'New Partnership',
            businessName: 'New Business',
            phone: '0411111111',
        );

        expect($updated)
            ->kind_id->toEqual(Kinds\Business::partnership())
            ->abn->toBe('22222222222')
            ->acn->toBe('222222222')
            ->legal_name->toBe('New Partnership')
            ->business_name->toBe('New Business')
            ->phone->value()->toBe('0411111111');
    });

    it('sets fields to null when null provided', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'abn' => '11111111111',
                'acn' => '111111111',
                'legal_name' => 'Test Company Pty Ltd',
                'business_name' => 'Test Business',
                'phone' => AustralianPhoneNumber::make('0400000000'),
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            abn: null,
            acn: null,
            legalName: null,
            businessName: null,
            phone: null,
        );

        expect($updated)
            ->abn->toBeNull()
            ->acn->toBeNull()
            ->legal_name->toBeNull()
            ->business_name->toBeNull()
            ->phone->toBeNull();
    });

    it('returns refreshed organisation instance', function () {
        $group = Group::factory()->create();
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'legal_name' => 'Original Name',
            ]);

        $updated = app(UpdateOrganisation::class)->__invoke(
            organisation: $organisation,
            entityType: Kinds\Business::company(),
            legalName: 'Updated Name',
        );

        // Verify the returned instance has fresh data from database
        expect($updated)
            ->toBeInstanceOf(Organisation::class)
            ->id->toBe($organisation->id)
            ->legal_name->toBe('Updated Name');

        // Verify database was actually updated
        expect($organisation->fresh())
            ->legal_name->toBe('Updated Name');
    });

    describe('introducer fields', function () {
        it('updates an organisation with introducer fields', function () {
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->company()
                ->create();

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                introducer: new IntroducerData(
                    agreementType: IntroducerAgreementType::PrivatePaid,
                    category: IntroducerCategory::Accountant,
                    otherCategory: null,
                    primaryEmail: 'accounts@introducer.test',
                    secondaryEmail: 'accounts2@introducer.test',
                    bankAccountName: 'Introducer Co Trust',
                    bankAccountBsb: '062-000',
                    bankAccountNumber: '12345678',
                ),
            );

            expect($updated)
                ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
                ->introducer_category->toBe(IntroducerCategory::Accountant)
                ->introducer_other_category->toBeNull()
                ->introducer_primary_email->toBe('accounts@introducer.test')
                ->introducer_secondary_email->toBe('accounts2@introducer.test')
                ->introducer_bank_account_name->toBe('Introducer Co Trust')
                ->introducer_bank_account_bsb->toBe('062-000')
                ->introducer_bank_account_number->toBe('12345678');
        });

        it('does not overwrite existing introducer fields when no introducer is provided', function () {
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->company()
                ->create([
                    'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
                    'introducer_primary_email' => 'accounts@introducer.test',
                ]);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Name',
            );

            expect($updated)
                ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
                ->introducer_primary_email->toBe('accounts@introducer.test');
        });
    });

    describe('trust type handling', function () {
        it('updates trust type when entity type is Trust', function () {
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->trust()
                ->create([
                    'trust_type' => TrustType::DiscretionaryTrust,
                ]);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::trust(),
                trustType: TrustType::UnitTrust,
            );

            expect($updated)
                ->trust_type->toBe(TrustType::UnitTrust)
                ->kind_id->toEqual(Kinds\Business::trust());
        });

        it('sets trust type to null when entity type changes from Trust to Company', function () {
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->trust()
                ->create([
                    'trust_type' => TrustType::DiscretionaryTrust,
                ]);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                trustType: TrustType::UnitTrust, // Should be ignored
            );

            expect($updated)
                ->trust_type->toBeNull()
                ->kind_id->toEqual(Kinds\Business::company());
        });

        it('sets trust type to null when entity type changes from Trust to Partnership', function () {
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->trust()
                ->create([
                    'trust_type' => TrustType::UnitTrust,
                ]);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::partnership(),
                trustType: TrustType::DiscretionaryTrust, // Should be ignored
            );

            expect($updated)
                ->trust_type->toBeNull()
                ->kind_id->toEqual(Kinds\Business::partnership());
        });

        it('ignores trust type when entity type is Company', function () {
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->company()
                ->create();

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                trustType: TrustType::DiscretionaryTrust, // Should be ignored
            );

            expect($updated)
                ->trust_type->toBeNull()
                ->kind_id->toEqual(Kinds\Business::company());
        });

        it('ignores trust type when entity type is Partnership', function () {
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->partnership()
                ->create();

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::partnership(),
                trustType: TrustType::UnitTrust, // Should be ignored
            );

            expect($updated)
                ->trust_type->toBeNull()
                ->kind_id->toEqual(Kinds\Business::partnership());
        });

        it('preserves null trust type when entity type remains Trust but no trust type provided', function () {
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->trust()
                ->create([
                    'trust_type' => null,
                ]);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::trust(),
                trustType: null,
            );

            expect($updated)
                ->trust_type->toBeNull()
                ->kind_id->toEqual(Kinds\Business::trust());
        });
    });

    describe('MyCRM sync', function () {
        it('dispatches sync job when organisation has mycrm_id and owner has mycrm_id', function () {
            Bus::fake();

            $owner = User::factory()->create(['mycrm_id' => '98765']);
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedBy($owner)
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => 12345678]);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Company Name',
            );

            Bus::assertDispatched(SyncOrganisationWithMyCrmJob::class, fn ($job) => $job->organisation->is($updated));
        });

        it('dispatches sync job when updating organisation without mycrm_id and owner has mycrm_id', function () {
            Bus::fake();

            $owner = User::factory()->create(['mycrm_id' => '98765']);
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedBy($owner)
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => null]);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Company Name',
            );

            Bus::assertDispatched(SyncOrganisationWithMyCrmJob::class, fn ($job) => $job->organisation->is($updated));
        });

        it('does dispatches sync job when owner lacks mycrm_id but makes no changes', function () {
            Bus::fake();

            $owner = User::factory()->create(['mycrm_id' => null]);
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedBy($owner)
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => 12345678]);

            app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Company Name',
            );

            Bus::assertDispatched(SyncOrganisationWithMyCrmJob::class);
        });

        it('dispatches sync job and local update succeeds even when MyCRM would fail', function () {
            Bus::fake();

            $owner = User::factory()->create(['mycrm_id' => '98765']);
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedBy($owner)
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => 12345678, 'legal_name' => 'Original Name']);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Company Name',
            );

            expect($updated->legal_name)->toBe('Updated Company Name');

            Bus::assertDispatched(SyncOrganisationWithMyCrmJob::class, fn ($job) => $job->organisation->is($updated));
        });

        it('dispatches sync job for organisation without mycrm_id even when MyCRM would fail', function () {
            Bus::fake();

            $owner = User::factory()->create(['mycrm_id' => '98765']);
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedBy($owner)
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => null, 'legal_name' => 'Original Name']);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Company Name',
            );

            expect($updated->legal_name)->toBe('Updated Company Name');

            Bus::assertDispatched(SyncOrganisationWithMyCrmJob::class, fn ($job) => $job->organisation->is($updated));
        });
    });
});
