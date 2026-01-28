<?php

declare(strict_types=1);

namespace Tests\Feature\BankStatements\Http\Controllers;

use App\BankStatements\Data\BankStatementsPayload\Payload;
use App\BankStatements\Enums\StatementPeriod;
use App\BankStatements\Jobs\UploadBankStatementsFilesToBox;
use App\BankStatements\Notifications\BankStatementsReceived;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;
use Vinkla\Hashids\Facades\Hashids;

use function Pest\Laravel\post;

uses(TenantedTestCase::class, HasPayloads::class);

beforeEach(function () {
    Storage::fake();
    Queue::fake();
    Notification::fake();

    Date::setTestNow('2025-02-28 02:34:56');

    config(['services.bank_statements.auth.username' => 'username']);
    config(['services.bank_statements.auth.password' => 'secret']);
});

it('creates a new callback record when the callback is revieved', function () {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = $application
        ->people
        ->first();

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $hashedId = Hashids::encode($bankStatement->id);

    test()
        ->withHeaders(test()->authenticateBasic())
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => "TEST-{$hashedId}-mycrmid",
        ])
        ->assertNoContent();

    expect($bankStatement->refresh()->callbacks->first()->created_at->timestamp)
        ->not->toBeNull()
        ->toBe(now()->timestamp);

    Notification::assertCount(0);
});

it('stores the raw data in the database as encrypted json', function () {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = $application
        ->people
        ->first();

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $hashedId = Hashids::encode($bankStatement->id);

    test()
        ->withHeaders(test()->authenticateBasic())
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => "TEST-{$hashedId}",
            ...payloadFiles(),
        ])
        ->assertNoContent();

    expect($bankStatement->refresh()->callback)
        ->raw_data->not->toBeNull()
        ->raw_data->toBe(test()->fixture('bank-statements/lmaa-lee-testing-bank-of-statements', false))
        ->referral_code->toBe('TEST')
        ->asDto()->toBeInstanceOf(Payload::class);

    Notification::assertSentTo($application->owner, BankStatementsReceived::class);
});

it('does not override data if the same bank statement request callback is recieved a second time', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $person = $application
        ->people
        ->first();

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $hashedId = Hashids::encode($bankStatement->id);

    Date::setTestNow('2025-02-28 02:34:56');

    test()
        ->withHeaders(test()->authenticateBasic())
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => "TEST-{$hashedId}",
            ...payloadFiles(),
        ])
        ->assertNoContent();

    Date::setTestNow('2025-03-01 02:34:56');

    post(route('api.v2.bank-statements.callback'), [
        'referrerCode' => "TEST-{$hashedId}",
        ...payloadFiles(),
    ])->assertNoContent();

    // It has stored the second record.
    expect(BankStatementCallback::count())->toBe(2);

    // It uses the original record.
    expect($bankStatement->refresh()->callback)
        ->created_at->timestamp->toBe(Date::parse('2025-02-28 02:34:56')->timestamp)
        ->raw_data->toBe(test()->fixture('bank-statements/lmaa-lee-testing-bank-of-statements', false));

    Notification::assertNothingSent();
});

it('records a record even if we fail to find the relevant bank statements request', function () {
    test()
        ->withHeaders(test()->authenticateBasic())
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => 'TEST-notabankstatement',
            ...payloadFiles(),
        ])
        ->assertNoContent();

    expect(BankStatementCallback::count())->toBeOne();

    expect(BankStatementCallback::first())
        ->created_at->timestamp->toBe(Date::parse('2025-02-28 02:34:56')->timestamp)
        ->raw_data->toBe(test()->fixture('bank-statements/lmaa-lee-testing-bank-of-statements', false));

    Notification::assertNothingSent();
});

it('records a record even if we fail to find the relevant JSON data', function () {
    test()
        ->withHeaders(test()->authenticateBasic())
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => 'TEST-notabankstatement',
        ])
        ->assertNoContent();

    expect(BankStatementCallback::count())->toBeOne();

    expect(BankStatementCallback::first())
        ->created_at->timestamp->toBe(Date::parse('2025-02-28 02:34:56')->timestamp)
        ->raw_data->toBeNull();

    Notification::assertNothingSent();
});

it('creates a record even if no identifier is given', function () {
    test()
        ->withHeaders(test()->authenticateBasic())
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => 'TEST-notabankstatement',
            ...payloadFiles(),
        ])->assertNoContent();

    expect(BankStatementCallback::count())->toBeOne();

    expect(BankStatementCallback::first())
        ->created_at->timestamp->toBe(Date::parse('2025-02-28 02:34:56')->timestamp)
        ->raw_data->toBe(test()->fixture('bank-statements/lmaa-lee-testing-bank-of-statements', false));

    Notification::assertNothingSent();
});

it('does not store malformed json', function () {
    test()
        ->withHeaders(test()->authenticateBasic())
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => 'TEST-notabankstatement',
            'fileCount' => 1,
            'file1' => new UploadedFile(
                base_path('tests/Fixtures/bank-statements/invalid-json.json'),
                'invalid-json.json',
                'application/json',
                null,
                true,
            ),
        ])
        ->assertNoContent();

    expect(BankStatementCallback::count())->toBeOne();

    expect(BankStatementCallback::first())
        ->created_at->timestamp->toBe(Date::parse('2025-02-28 02:34:56')->timestamp)
        ->raw_data->toBeNull()
        ->asDto()->toBeNull();

    Notification::assertNothingSent();
});

it('blocks standard users', function () {
    test()
        ->actingAs(test()->resolveActor('user'))
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => 'TEST-1234',
        ])
        ->assertUnauthorized();

    expect(BankStatementCallback::count())->toBe(0);

    Notification::assertNothingSent();
});

it('blocks unathenticated requests', function () {
    test()
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => 'TEST-1234',
        ])
        ->assertUnauthorized();

    expect(BankStatementCallback::count())->toBe(0);

    Notification::assertNothingSent();
});

it('blocks requests with an incorrect password', function () {
    test()
        ->post(
            uri: route('api.v2.bank-statements.callback'),
            data: [
                'referrerCode' => 'TEST-1234',
            ],
            headers: [
                'Authorization' => 'Basic '.base64_encode('username:wrong_password'),
            ])
        ->assertUnauthorized();

    expect(BankStatementCallback::count())->toBe(0);

    Notification::assertNothingSent();
});

it('blocks requests with an incorrect username', function () {
    test()
        ->post(
            uri: route('api.v2.bank-statements.callback'),
            data: [
                'referrerCode' => 'TEST-1234',
            ],
            headers: [
                'Authorization' => 'Basic '.base64_encode('wrong_user:secret'),
            ])
        ->assertUnauthorized();

    expect(BankStatementCallback::count())->toBe(0);

    Notification::assertNothingSent();
});

it('saves files to storage', function () {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = $application
        ->people
        ->first();

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $hashedId = Hashids::encode($bankStatement->id);

    test()
        ->withHeaders(test()->authenticateBasic())
        ->post(route('api.v2.bank-statements.callback'), [
            'referrerCode' => "TEST-{$hashedId}",
            ...payloadFiles(),
        ])
        ->assertNoContent();

    Storage::assertCount($bankStatement->refresh()->callback->storageDirectory(), 11);
    Queue::assertPushed(UploadBankStatementsFilesToBox::class);

    Notification::assertSentTo($application->owner, BankStatementsReceived::class);
});

function payloadFiles()
{
    return [
        'fileCount' => 11,
        'file1' => new UploadedFile(
            base_path('tests/Fixtures/bank-statements/lmaa-lee-testing-bank-of-statements.json'),
            'LMAA-LeeTesting--bank_of_statements-1734-v2.json',
            'application/json',
            null,
            true,
        ),
        'file2' => UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf', 32),
        'file3' => UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf', 34),
        'file4' => UploadedFile::fake()->create('LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf', 34),
        'file5' => UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf', 38),
        'file6' => UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf', 38),
        'file7' => UploadedFile::fake()->create('LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf', 38),
        'file8' => UploadedFile::fake()->create('t-LMBB---testcentrelink---1748827934-e.pdf', 131),
        'file9' => UploadedFile::fake()->create('t-LMBB--incomestatement-testcentrelink---1748827934-e.pdf', 75),
        'file10' => UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.html', 131),
        'file11' => UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.pdf', 395),
    ];
}
