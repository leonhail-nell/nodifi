<?php

declare(strict_types=1);

use App\BankStatements\Actions\StoreBankStatementsFiles;
use App\BankStatements\Jobs\UploadBankStatementsFilesToBox;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Storage::fake();
    Queue::fake();
});

it('stores files on disk', function () {
    $request = BankStatementRequest::factory()
        ->withApplication()
        ->withRecipient()
        ->create();

    $callback = $request
        ->callbacks()
        ->save(BankStatementCallback::factory()->create());

    app(StoreBankStatementsFiles::class)->__invoke($callback, collect([
        UploadedFile::fake()->create('LMAA-LeeTesting--bank_of_statements-1734-v2.json', 219),
        UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf', 32),
        UploadedFile::fake()->create('LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf', 34),
        UploadedFile::fake()->create('LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf', 34),
        UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf', 38),
        UploadedFile::fake()->create('LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf', 38),
        UploadedFile::fake()->create('LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf', 38),
        UploadedFile::fake()->create('t-LMBB---testcentrelink---1748827934-e.pdf', 131),
        UploadedFile::fake()->create('t-LMBB--incomestatement-testcentrelink---1748827934-e.pdf', 75),
        UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.html', 131),
        UploadedFile::fake()->create('V3-LMBB--bank_of_statements--6769.pdf', 395),
    ]));

    Storage::assertCount("bank-statement-callbacks/{$callback->id}", 11);

    Storage::assertExists("{$callback->storageDirectory()}/LMAA-LeeTesting--bank_of_statements-1734-v2.json");
    Storage::assertExists("{$callback->storageDirectory()}/LMBB-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-03_05_2025-1748827968-e.pdf");
    Storage::assertExists("{$callback->storageDirectory()}/LMBB-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-03_05_2025-1748827968-e.pdf");
    Storage::assertExists("{$callback->storageDirectory()}/LMBB-mary_jones-transaction_account-bank_of_statements-456789-03_05_2025-1748827968-e.pdf");
    Storage::assertExists("{$callback->storageDirectory()}/LMBB-TL-mary_jones_and_tom_jones-credit_card-bank_of_statements-4165 XXXX XXXX 7654-1748827968.pdf");
    Storage::assertExists("{$callback->storageDirectory()}/LMBB-TL-mary_jones_and_tom_jones-savings_account-bank_of_statements-945315-1748827968.pdf");
    Storage::assertExists("{$callback->storageDirectory()}/LMBB-TL-mary_jones-transaction_account-bank_of_statements-456789-1748827968.pdf");
    Storage::assertExists("{$callback->storageDirectory()}/t-LMBB---testcentrelink---1748827934-e.pdf");
    Storage::assertExists("{$callback->storageDirectory()}/t-LMBB--incomestatement-testcentrelink---1748827934-e.pdf");
    Storage::assertExists("{$callback->storageDirectory()}/V3-LMBB--bank_of_statements--6769.html");
    Storage::assertExists("{$callback->storageDirectory()}/V3-LMBB--bank_of_statements--6769.pdf");
});

it('dispatches the job to upload the files to box', function () {
    $request = BankStatementRequest::factory()
        ->withApplication()
        ->withRecipient()
        ->create();

    $callback = $request
        ->callbacks()
        ->save(BankStatementCallback::factory()->create());

    app(StoreBankStatementsFiles::class)->__invoke($callback, collect([
        UploadedFile::fake()->create('LMAA-LeeTesting--bank_of_statements-1734-v2.json', 219),
    ]));

    Queue::assertPushed(UploadBankStatementsFilesToBox::class);
});

it('only dispatches the job if there are files to process', function () {
    $request = BankStatementRequest::factory()
        ->withApplication()
        ->withRecipient()
        ->create();

    $callback = $request
        ->callbacks()
        ->save(BankStatementCallback::factory()->create());

    app(StoreBankStatementsFiles::class)->__invoke($callback, collect([]));

    Queue::assertNotPushed(UploadBankStatementsFilesToBox::class);
});
