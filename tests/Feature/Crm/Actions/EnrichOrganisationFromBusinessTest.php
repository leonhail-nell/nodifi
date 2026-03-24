<?php

declare(strict_types=1);

use App\Crm\Actions\EnrichOrganisationFromBusiness;
use App\Jobs\Crm\SyncOrganisationWithMyCrmJob;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(EnrichOrganisationFromBusiness::class, function () {
    it('fills blank abn from business', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'phone' => null,
        ]);
        $business = Business::factory()->withApplication()->create([
            'abn_number' => '12345678901',
            'business_phone_number' => null,
        ]);

        $changed = app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($changed)->toBeTrue()
            ->and($organisation->fresh()->abn)->toBe('12345678901');

        Bus::assertDispatched(function (SyncOrganisationWithMyCrmJob $job) use ($organisation) {
            expect($job->organisation->is($organisation))->toBeTrue();

            return true;
        });
    });

    it('fills blank acn from business', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'acn' => null,
            'abn' => null,
            'phone' => null,
        ]);
        $business = Business::factory()->withApplication()->create([
            'acn_number' => '123456789',
            'abn_number' => null,
            'business_phone_number' => null,
        ]);

        app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($organisation->fresh()->acn)->toBe('123456789');
    });

    it('fills blank legal_name from business_legal_name', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'legal_name' => null,
            'abn' => null,
            'phone' => null,
        ]);
        $business = Business::factory()->withApplication()->create([
            'business_legal_name' => 'Acme Pty Ltd',
            'abn_number' => null,
            'business_phone_number' => null,
        ]);

        app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($organisation->fresh()->legal_name)->toBe('Acme Pty Ltd');
    });

    it('fills blank business_name from registered_business_name', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'business_name' => null,
            'abn' => null,
            'phone' => null,
        ]);
        $business = Business::factory()->withApplication()->create([
            'registered_business_name' => 'Acme Trading',
            'abn_number' => null,
            'business_phone_number' => null,
        ]);

        app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($organisation->fresh()->business_name)->toBe('Acme Trading');
    });

    it('fills blank phone from business_phone_number', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'phone' => null,
            'abn' => null,
        ]);
        $business = Business::factory()->withApplication()->create([
            'business_phone_number' => '0398765432',
            'abn_number' => null,
        ]);

        app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($organisation->fresh()->phone)->not->toBeNull();
    });

    it('fills blank abn_registration_date and gst_registration_date', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn_registration_date' => null,
            'gst_registration_date' => null,
            'abn' => null,
            'phone' => null,
        ]);
        $business = Business::factory()->withApplication()->create([
            'date_registered_abn' => Date::parse('2015-01-01'),
            'date_registered_gst' => Date::parse('2015-06-01'),
            'abn_number' => null,
            'business_phone_number' => null,
        ]);

        app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($organisation->fresh()->abn_registration_date)->toEqual(Date::parse('2015-01-01'))
            ->and($organisation->fresh()->gst_registration_date)->toEqual(Date::parse('2015-06-01'));
    });

    it('fills blank business_background from notes and website from website', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'business_background' => null,
            'website' => null,
            'abn' => null,
            'phone' => null,
        ]);
        $business = Business::factory()->withApplication()->create([
            'notes' => 'Some background info',
            'website' => 'https://example.test',
            'abn_number' => null,
            'business_phone_number' => null,
        ]);

        app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($organisation->fresh()->business_background)->toBe('Some background info')
            ->and($organisation->fresh()->website)->toBe('https://example.test');
    });

    it('does not overwrite existing organisation fields', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => '99999999999',
            'legal_name' => 'Existing Legal Name',
            'business_name' => 'Existing Business',
            'phone' => AustralianPhoneNumber::make('0398765432'),
            'acn' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
            'business_background' => null,
            'website' => null,
        ]);
        $business = Business::factory()->withApplication()->create([
            'abn_number' => '12345678901',
            'business_legal_name' => 'New Legal Name',
            'registered_business_name' => 'New Business',
            'business_phone_number' => '0412345678',
            'acn_number' => null,
            'date_registered_abn' => null,
            'date_registered_gst' => null,
            'notes' => null,
            'website' => null,
        ]);

        $changed = app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($changed)->toBeFalse()
            ->and($organisation->fresh()->abn)->toBe('99999999999')
            ->and($organisation->fresh()->legal_name)->toBe('Existing Legal Name');

        Bus::assertNotDispatched(SyncOrganisationWithMyCrmJob::class);
    });

    it('returns false and does not dispatch when nothing needs updating', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $organisation = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => '99999999999',
            'legal_name' => 'Existing Legal Name',
        ]);
        $business = Business::factory()->withApplication()->create([
            'abn_number' => null,
            'acn_number' => null,
            'business_legal_name' => null,
            'registered_business_name' => null,
            'business_phone_number' => null,
            'date_registered_abn' => null,
            'date_registered_gst' => null,
            'notes' => null,
            'website' => null,
        ]);

        $changed = app(EnrichOrganisationFromBusiness::class)->__invoke($organisation, $business);

        expect($changed)->toBeFalse();

        Bus::assertNotDispatched(SyncOrganisationWithMyCrmJob::class);
    });
});
