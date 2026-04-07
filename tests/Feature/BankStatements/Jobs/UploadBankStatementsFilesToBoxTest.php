<?php

declare(strict_types=1);

use App\BankStatements\Jobs\UploadBankStatementsFilesToBox;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Box;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Queue::fake()->except([
        CreateFoldersForApplication::class,
        UploadBankStatementsFilesToBox::class,
    ]);
    Storage::fake();

    $this->app->singleton(Configuration::class, fn () => Configuration::forSymmetricSigner(
        new Blake2b(),
        InMemory::base64Encoded('MXQwTUJIMTdnTzBsRGpVcHhDVmpNcE1JSnB4VkJkMjg=') // This was generated with base64_encode(Str::random(32))
    ));
});

it('stores files for a bank statements callback', function () {
    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
    ]);

    $request = BankStatementRequest::factory()
        ->withApplication()
        ->withRecipient()
        ->create();

    $callback = $request
        ->callbacks()
        ->save(BankStatementCallback::factory()->create());

    $request->application->box()->save(Box::factory()->create());

    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMAA-LeeTesting--bank_of_statements-1734-v2.json', 219), 'LMAA-LeeTesting--bank_of_statements-1734-v2.json');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf', 32), 'LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf', 34), 'LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf', 34), 'LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf', 38), 'LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf', 38), 'LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf', 38), 'LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('t-LMBB---testcentrelink---1748827934-e.pdf', 131), 't-LMBB---testcentrelink---1748827934-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('t-LMBB--incomestatement-testcentrelink---1748827934-e.pdf', 75), 't-LMBB--incomestatement-testcentrelink---1748827934-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.html', 131), 'V3-LMBB--bank_of_statements--6769.html');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.pdf', 395), 'V3-LMBB--bank_of_statements--6769.pdf');

    UploadBankStatementsFilesToBox::dispatchSync($callback);

    Saloon::assertSentCount(14);
});

it('stores remaining files when a single file fails to upload', function () {
    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('box-response-error'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
    ]);

    $request = BankStatementRequest::factory()
        ->withApplication()
        ->withRecipient()
        ->create();

    $callback = $request
        ->callbacks()
        ->save(BankStatementCallback::factory()->create());

    $request->application->box()->save(Box::factory()->create());

    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMAA-LeeTesting--bank_of_statements-1734-v2.json', 219), 'LMAA-LeeTesting--bank_of_statements-1734-v2.json');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf', 32), 'LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf', 34), 'LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf', 34), 'LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf', 38), 'LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf', 38), 'LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf', 38), 'LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('t-LMBB---testcentrelink---1748827934-e.pdf', 131), 't-LMBB---testcentrelink---1748827934-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('t-LMBB--incomestatement-testcentrelink---1748827934-e.pdf', 75), 't-LMBB--incomestatement-testcentrelink---1748827934-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.html', 131), 'V3-LMBB--bank_of_statements--6769.html');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.pdf', 395), 'V3-LMBB--bank_of_statements--6769.pdf');

    UploadBankStatementsFilesToBox::dispatchSync($callback);

    Saloon::assertSentCount(14);
});

it('does not upload any files if there is no application', function () {
    $callback = BankStatementCallback::factory()->create();

    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMAA-LeeTesting--bank_of_statements-1734-v2.json', 219), 'LMAA-LeeTesting--bank_of_statements-1734-v2.json');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf', 32), 'LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf', 34), 'LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf', 34), 'LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf', 38), 'LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf', 38), 'LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf', 38), 'LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('t-LMBB---testcentrelink---1748827934-e.pdf', 131), 't-LMBB---testcentrelink---1748827934-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('t-LMBB--incomestatement-testcentrelink---1748827934-e.pdf', 75), 't-LMBB--incomestatement-testcentrelink---1748827934-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.html', 131), 'V3-LMBB--bank_of_statements--6769.html');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.pdf', 395), 'V3-LMBB--bank_of_statements--6769.pdf');

    UploadBankStatementsFilesToBox::dispatchSync($callback);

    Saloon::assertSentCount(0);
});

it('creates a box folder if the application does not have one', function () {
    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_nodifi_cloud'),
        MockResponse::fixture('create_box_folder_tenant'),
        MockResponse::fixture('create_box_folder_applications'),
        MockResponse::fixture('create_box_folder_partner'),
        MockResponse::fixture('create_box_folder_group'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
        MockResponse::fixture('upload_testfile'),
    ]);

    $request = BankStatementRequest::factory()
        ->forApplication(Application::factory()->createQuietly())
        ->withRecipient()
        ->create();

    $callback = $request
        ->callbacks()
        ->save(BankStatementCallback::factory()->create());

    $request->application->box()->delete();

    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMAA-LeeTesting--bank_of_statements-1734-v2.json', 219), 'LMAA-LeeTesting--bank_of_statements-1734-v2.json');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf', 32), 'LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf', 34), 'LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf', 34), 'LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf', 38), 'LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf', 38), 'LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf', 38), 'LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('t-LMBB---testcentrelink---1748827934-e.pdf', 131), 't-LMBB---testcentrelink---1748827934-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('t-LMBB--incomestatement-testcentrelink---1748827934-e.pdf', 75), 't-LMBB--incomestatement-testcentrelink---1748827934-e.pdf');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.html', 131), 'V3-LMBB--bank_of_statements--6769.html');
    Storage::putFileAs($callback->storageDirectory(), UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.pdf', 395), 'V3-LMBB--bank_of_statements--6769.pdf');

    UploadBankStatementsFilesToBox::dispatchSync($callback);

    Saloon::assertSentCount(19);

    expect($request->application->refresh()->box)->not->toBeNull();
});
