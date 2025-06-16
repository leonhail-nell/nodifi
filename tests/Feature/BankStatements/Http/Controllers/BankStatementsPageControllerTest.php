<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\Enums\AuState;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\User;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;
use Vinkla\Hashids\Facades\Hashids;

uses(TenantedTestCase::class);

it('returns broker and group information with the page', function () {
    $actor = User::factory()->create([
        'first_name' => 'Happy',
        'last_name' => 'Lucky',
        'email' => 'happy@lucky.test',
        'phone' => '0412345678',
    ]);

    $application = Application::factory()
        ->owned($actor)
        ->grouped([
            'name' => 'Happy Group',
            'email' => 'happy@group.test',
            'phone' => '81234567',
            'address' => '123 Fake Street',
            'suburb' => 'Springfield',
            'state' => AuState::SA,
            'postcode' => '1234',
        ])
        ->create();

    $person = Person::factory()->create([
        'first_name' => 'One',
        'middle_name' => 'Two',
        'last_name' => 'Three',
    ]);

    $business = Business::factory()->create([
        'business_legal_name' => 'Four',
    ]);

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]))
        ->withBusinessSubject($business);

    config(['services.bank_statements' => [
        'multibank' => [
            'iframe_url' => 'https://testing-multibank.test/',
            'referral_code_90_days' => 'foo',
            'referral_code_180_days' => 'bar',
            'referral_code_365_days' => 'baz',
        ],
        'centrelink' => [
            'iframe_url' => 'https://testing-centrelink.test/',
            'referral_code' => 'lorem',
        ],
    ]]);

    test()
        ->actingAs($actor)
        ->get(route('bank-statements', ['hashId' => Hashids::encode($bankStatement->id)]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('BankStatements')
            ->where('multibankIframeUrl', fn ($value) => str_contains($value, 'https://testing-multibank.test/baz-'))
            ->where('centrelinkIframeUrl', fn ($value) => str_contains($value, 'https://testing-centrelink.test/lorem-'))
            ->where('businesses', ['Four'])
            ->where('individuals', ['One Two Three'])
            ->where('brandColour', '#212121')
            ->where('brandLogo', '')
            ->where('brokerName', 'Happy Lucky')
            ->where('brokerEmail', 'happy@lucky.test')
            ->where('brokerPhone', '0412 345 678')
            ->where('groupName', 'Happy Group')
            ->where('groupEmail', 'happy@group.test')
            ->where('groupPhone', '8123 4567')
            ->where('groupAddress', '123 Fake Street, Springfield, South Australia 1234')
            ->where('isInvalid', false)
            ->where('isComplete', false)
        );
});
