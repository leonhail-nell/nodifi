<?php

declare(strict_types=1);

use App\Crm\Actions\EnrichIndividualFromPerson;
use App\Jobs\Crm\SyncIndividualWithMyCrmJob;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(EnrichIndividualFromPerson::class, function () {
    it('fills blank phone from person mobile_phone', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create(['phone' => null]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'mobile_phone' => '0412345678',
        ]);

        $changed = app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($changed)->toBeTrue()
            ->and($individual->fresh()->phone->value())->toBe('0412345678');

        Bus::assertDispatched(function (SyncIndividualWithMyCrmJob $job) use ($individual) {
            expect($job->individual->is($individual))->toBeTrue();

            return true;
        });
    });

    it('fills blank email from person', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create(['email' => null]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'email' => 'john@example.test',
            'mobile_phone' => null,
        ]);

        app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($individual->fresh()->email)->toBe('john@example.test');
    });

    it('fills blank date_of_birth from person', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create(['date_of_birth' => null]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'date_of_birth' => Date::parse('1990-05-15'),
            'mobile_phone' => null,
        ]);

        app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($individual->fresh()->date_of_birth)->toEqual(Date::parse('1990-05-15'));
    });

    it('fills blank middle_name from person', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create(['middle_name' => null]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'middle_name' => 'David',
            'mobile_phone' => null,
        ]);

        app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($individual->fresh()->middle_name)->toBe('David');
    });

    it('promotes is_sole_trader from false to true when person is sole trader', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'is_sole_trader' => false,
            'phone' => null,
        ]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'is_sole_trader' => true,
            'mobile_phone' => null,
        ]);

        app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($individual->fresh()->is_sole_trader)->toBeTrue();
    });

    it('does not demote is_sole_trader from true when person is not sole trader', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'is_sole_trader' => true,
            'phone' => null,
            'email' => null,
            'date_of_birth' => null,
            'middle_name' => null,
            'abn' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
        ]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'is_sole_trader' => false,
            'mobile_phone' => null,
            'email' => null,
            'date_of_birth' => null,
            'middle_name' => null,
            'abn' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
        ]);

        $changed = app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($changed)->toBeFalse()
            ->and($individual->fresh()->is_sole_trader)->toBeTrue();

        Bus::assertNotDispatched(SyncIndividualWithMyCrmJob::class);
    });

    it('fills blank abn fields from person', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'abn' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
            'phone' => null,
        ]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'abn' => '12345678901',
            'abn_registration_date' => Date::parse('2015-01-01'),
            'gst_registration_date' => Date::parse('2015-06-01'),
            'mobile_phone' => null,
        ]);

        app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        $refreshed = $individual->fresh();
        expect($refreshed->abn)->toBe('12345678901')
            ->and($refreshed->abn_registration_date)->toEqual(Date::parse('2015-01-01'))
            ->and($refreshed->gst_registration_date)->toEqual(Date::parse('2015-06-01'));
    });

    it('does not overwrite existing individual fields', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'email' => 'existing@example.test',
            'phone' => AustralianPhoneNumber::make('0498765432'),
            'abn' => '99999999999',
            'date_of_birth' => null,
            'middle_name' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
        ]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'email' => 'new@example.test',
            'mobile_phone' => '0412345678',
            'abn' => '12345678901',
            'date_of_birth' => null,
            'middle_name' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
        ]);

        $changed = app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($changed)->toBeFalse()
            ->and($individual->fresh()->email)->toBe('existing@example.test')
            ->and($individual->fresh()->phone->value())->toBe('0498765432')
            ->and($individual->fresh()->abn)->toBe('99999999999');

        Bus::assertNotDispatched(SyncIndividualWithMyCrmJob::class);
    });

    it('returns false and does not dispatch when nothing needs updating', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'email' => 'john@example.test',
            'phone' => AustralianPhoneNumber::make('0412345678'),
        ]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'email' => null,
            'mobile_phone' => null,
            'other_phone' => null,
            'middle_name' => null,
            'date_of_birth' => null,
            'abn' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
            'is_sole_trader' => false,
        ]);

        $changed = app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($changed)->toBeFalse();

        Bus::assertNotDispatched(SyncIndividualWithMyCrmJob::class);
    });

    it('dispatches sync job after updating multiple fields', function () {
        Bus::fake();

        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'phone' => null,
            'email' => null,
            'middle_name' => null,
        ]);
        $person = Person::factory()->for(Application::factory()->create())->create([
            'mobile_phone' => '0412345678',
            'email' => 'john@example.test',
            'middle_name' => 'David',
        ]);

        $changed = app(EnrichIndividualFromPerson::class)->__invoke($individual, $person);

        expect($changed)->toBeTrue();

        Bus::assertDispatched(SyncIndividualWithMyCrmJob::class, fn ($job) => $job->individual->is($individual));
    });
});
