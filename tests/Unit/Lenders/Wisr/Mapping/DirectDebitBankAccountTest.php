<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\DirectDebitBankAccount;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly maps direct debit bank account object', function () {
    $application = Application::factory()->create();
    $loan = $application->loan()->save(
        Loan::factory()->make([
            'bank_account_name' => 'FactoryBank',
            'bank_account_number' => '263692563',
            'bank_bsb_number' => '085436',
        ])
    );

    expect(
        DirectDebitBankAccount::fromModel($loan)->toArray()
    )->toMatchSnapshot();
});

it('cleans bank account name to acceptable characters', function (string $accoutName, string $expected) {
    $application = Application::factory()->create();
    $loan = $application->loan()->save(
        Loan::factory()->make([
            'bank_account_name' => $accoutName,
            'bank_account_number' => '263692563',
            'bank_bsb_number' => '085436',
        ])
    );

    expect(DirectDebitBankAccount::fromModel($loan)->toArray()['accountName'])->toBe($expected);
})->with('accountNameValueProvider');

dataset('accountNameValueProvider', function () {
    return [
        'Invalid String' => ['Factory & Bank -+343 Test name', 'Factory  Bank - Test name'],
        'Valid String Only' => ['Factory Name', 'Factory Name'],
        'Invalid String Only' => ['*&%^$#+++_', ''],
    ];
});
