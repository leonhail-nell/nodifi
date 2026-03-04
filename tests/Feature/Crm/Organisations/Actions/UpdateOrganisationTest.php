<?php

declare(strict_types=1);

use App\Crm\Organisations\Actions\UpdateOrganisation;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Contacts\CreateEntityContactRequest;
use App\MyCRM\Requests\Contacts\UpdateEntityContactRequest;
use App\Nodifi\Enum\Kinds;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Exceptions;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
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
        it('updates MyCRM entity when organisation has mycrm_id and owner has mycrm_id', function () {
            config(['services.mycrm.sync_enabled' => true]);

            test()->withoutDefer();

            $mockedClient = test()->mycrmClient([
                GetClientCredentialsTokenRequest::class => MockResponse::make([
                    'access_token' => 'test_access_token',
                ], status: 200),
                UpdateEntityContactRequest::class => MockResponse::make(status: 204),
            ]);

            app()->instance(MyCrm::class, $mockedClient);

            $owner = User::factory()->create(['mycrm_id' => '98765']);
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

            $mockedClient->getMockClient()->assertSent(UpdateEntityContactRequest::class);
        });

        it('creates entity in MyCRM when updating organisation without mycrm_id and owner has mycrm_id', function () {
            config(['services.mycrm.sync_enabled' => true]);

            test()->withoutDefer();

            $owner = User::factory()->create(['mycrm_id' => '98765']);
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedBy($owner)
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => null]);

            $mockedClient = test()->mycrmClient([
                GetClientCredentialsTokenRequest::class => MockResponse::make([
                    'access_token' => 'test_access_token',
                ], status: 200),
                CreateEntityContactRequest::class => MockResponse::make([
                    'entityId' => 777,
                ], status: 201),
            ]);

            app()->instance(MyCrm::class, $mockedClient);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Company Name',
            );

            $mockedClient->getMockClient()->assertSent(CreateEntityContactRequest::class);

            expect($updated->mycrm_id)->toBe(777);
        });

        it('does not sync to MyCRM when owner lacks mycrm_id', function () {
            // Mock MyCRM client to ensure no requests are sent
            app()->instance(MyCrm::class, $mockedClient = test()->mycrmClient([]));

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

            // Assert no MyCRM requests were sent
            $mockedClient->getMockClient()->assertNothingSent();
        });

        it('continues local update when MyCRM update fails', function () {
            config(['services.mycrm.sync_enabled' => true]);

            test()->withoutDefer();

            Exceptions::fake();

            $owner = User::factory()->create(['mycrm_id' => '98765']);
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedBy($owner)
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => 12345678, 'legal_name' => 'Original Name']);

            $mockedClient = test()->mycrmClient([
                GetClientCredentialsTokenRequest::class => MockResponse::make([
                    'access_token' => 'test_access_token',
                ], status: 200),
                UpdateEntityContactRequest::class => MockResponse::make([
                    'error' => 'Internal Server Error',
                ], status: 500),
            ]);

            app()->instance(MyCrm::class, $mockedClient);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Company Name',
            );

            expect($updated->legal_name)->toBe('Updated Company Name');
            expect($updated->mycrm_id)->toBe(12345678);

            Exceptions::assertReportedCount(1);
        });

        it('continues local update when MyCRM create fails for organisation without mycrm_id', function () {
            config(['services.mycrm.sync_enabled' => true]);

            test()->withoutDefer();

            Exceptions::fake();

            $owner = User::factory()->create(['mycrm_id' => '98765']);
            $group = Group::factory()->create();
            $organisation = Organisation::factory()
                ->ownedBy($owner)
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => null, 'legal_name' => 'Original Name']);

            $mockedClient = test()->mycrmClient([
                GetClientCredentialsTokenRequest::class => MockResponse::make([
                    'access_token' => 'test_access_token',
                ], status: 200),
                CreateEntityContactRequest::class => MockResponse::make([
                    'error' => 'Internal Server Error',
                ], status: 500),
            ]);

            app()->instance(MyCrm::class, $mockedClient);

            $updated = app(UpdateOrganisation::class)->__invoke(
                organisation: $organisation,
                entityType: Kinds\Business::company(),
                legalName: 'Updated Company Name',
            );

            expect($updated->legal_name)->toBe('Updated Company Name');
            expect($updated->mycrm_id)->toBeNull();

            Exceptions::assertReportedCount(1);
        });
    });
});
