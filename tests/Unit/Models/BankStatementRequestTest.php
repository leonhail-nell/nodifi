<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Models', 'BankStatements');

describe(class_basename(BankStatementRequest::class), function () {
    it('calculates a request has expired', function () {
        $bsr = BankStatementRequest::factory()
            ->sentTo(Person::factory()->create())
            ->forApplication(Application::factory()->create())
            ->create([
                'expires_at' => Date::create(2000),
            ]);

        expect($bsr->is_expired)->toBeTrue();
    });

    it('can construct a bank statement request for individuals', function () {
        $application = Application::factory()->create();
        $person = Person::factory()->create();

        $request = BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->withIndividualSubjects(collect([$person]));

        expect($request)
            ->toBeInstanceOf(BankStatementRequest::class)
            ->individuals->toContainOnlyInstancesOf(Person::class);
    });

    it('can construct a bank statement request for a business', function () {
        $application = Application::factory()->create();
        $person = Person::factory()->create();
        $business = Business::factory()->create();

        $request = BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->withBusinessSubject($business);

        expect($request)
            ->toBeInstanceOf(BankStatementRequest::class)
            ->business->not->toBeNull();
    });

    it('can change configuration for a bank statement request', function () {
        $application = Application::factory()->create();
        $person = Person::factory()->create();

        $request = BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$person]));

        expect($request)->statement_period->toBe(StatementPeriod::ThreeHundredAndSixtyFiveDays);
    });

    it('returns the first multibank callback that was recieved and excludes other data', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->create();

        $person = $application->people->first();

        $bankStatement = tap(BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays))
            ->save();

        Date::setTestNow('2025-04-04');

        // Callbacks that have been recieved since the original callback are omitted.
        $bankStatement->callbacks()->save(BankStatementCallback::factory()
            ->withRawData('bank-statements/bank-of-statements-90-days')
            ->create([
                'id' => 111,
            ])
        );

        Date::setTestNow('2025-03-03');

        $bankStatement->callbacks()->save(BankStatementCallback::factory()
            ->withRawData('bank-statements/bank-of-statements-90-days')
            ->create([
                'id' => 222,
            ])
        );

        Date::setTestNow('2025-02-02');

        // Callbacks with no data are omitted.
        $bankStatement->callbacks()->save(BankStatementCallback::factory()
            ->create([
                'id' => 333,
            ])
        );

        Date::setTestNow('2025-01-01');

        // Centrelink data is omitted.
        config(['services.bank_statements.centrelink.referral_code' => 'LMDD']);
        $bankStatement->callbacks()->save(BankStatementCallback::factory()
            ->withRawData('bank-statements/centrelink')
            ->create([
                'id' => 444,
            ])
        );

        expect($bankStatement->callback->id)->toBe(222);
    });

    it('creates an external reference', function (?string $mycrmId, string $expected) {
        config(['hashids.connections.main.salt' => 'foobar']);

        $application = Application::factory()
            ->grouped([
                'mycrm_id' => $mycrmId,
            ])
            ->create();

        $bankStatement = BankStatementRequest::factory()
            ->forApplication($application)
            ->withRecipient()
            ->create([
                'id' => '1060005645869875200',
            ]);

        expect($bankStatement->external_reference)->toBe($expected);
    })->with([
        ['9999', 'J3L3KrqNBrD6-9999'],
        ['motorscout', 'J3L3KrqNBrD6-motorscout'],
        [null, 'J3L3KrqNBrD6'],
        ['', 'J3L3KrqNBrD6'],
    ]);

    it('generates a title for a callback', function () {
        config(['services.bank_statements.centrelink.referral_code' => 'LMDD']);

        $bankStatement = BankStatementRequest::factory()
            ->withApplication()
            ->withRecipient()
            ->create([
                'id' => '1060005645869875200',
            ]);

        $bankStatement->withIndividualSubjects(collect([
            Person::factory()->create([
                'first_name' => 'John',
                'middle_name' => null,
                'last_name' => 'Doe',
            ]),
        ]));

        $bankStatement->withBusinessSubject(Business::factory()->create([
            'business_legal_name' => 'My Business',
        ]));

        $bankStatement->callbacks()->saveMany([
            $one = BankStatementCallback::factory()->withRawData()->create([
                'created_at' => Date::parse('2020-01-03'),
            ]),
            $two = BankStatementCallback::factory()->withRawCentrelinkData()->create([
                'created_at' => Date::parse('2020-01-01'),
            ]),
            $three = BankStatementCallback::factory()->withRawData()->create([
                'created_at' => Date::parse('2020-01-02'),
            ]),
        ]);

        expect($one->fresh()->title)->toBe('03 - John Doe and My Business');
        expect($two->title)->toBe('01 - Centrelink - John Doe and My Business');
        expect($three->title)->toBe('02 - John Doe and My Business');
    });
});
