<?php

declare(strict_types=1);

use App\Lenders\Integrations\Plenti\DataTransferObjects\Debt\Unsecured;
use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use App\Nodifi\Enum\Values\Lookups\Plenti\Provider;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lenders', 'SubmitApplication', 'SubmitApplicationDTO');

it('correctly formats credit card debt', function () {
    tap((new Unsecured([
        'type' => DebtType::creditCard(),
        'balance' => 500,
        'limit' => 1000,
        'interestRate' => '11.5',
        'isConsolidated' => true,
        'isClosed' => true,
        'provider' => Provider::westpac(),
    ]))->toArray(), function ($data) {
        expect($data['balance'])->toBe('500');
        expect($data['interestRate'])->toBe(11.5);
        expect($data['isClosed'])->toBeTrue();
        expect($data['isConsolidated'])->toBeTrue();
        expect($data['limit'])->toBe('1000');
        expect($data['provider'])->toBe('Westpac');
        expect($data['type'])->toBe('CreditCard');
    });
});

it('correctly formats personal loan debt', function () {
    tap((new Unsecured([
        'type' => DebtType::personalLoan(),
        'balance' => 500,
        'claimedMonthlyRepayment' => 10,
        'interestRate' => '11.5',
    ]))->toArray(), function ($data) {
        expect($data['balance'])->toBe('500');
        expect($data['interestRate'])->toBe(11.5);
        expect($data['claimedMonthlyRepayment'])->toBe('10');
        expect($data['limit'])->toBe('0');
        expect($data['type'])->toBe('PersonalLoan');
        expect($data['isClosed'])->toBeFalse();
        expect($data['isConsolidated'])->toBeFalse();

        $this->assertArrayNotHasKey('provider', $data);
    });
});

it('correctly formats car debt', function () {
    tap((new Unsecured([
        'type' => DebtType::car(),
        'balance' => 500,
        'claimedLoanAmount' => 50,
        'claimedMonthlyRepayment' => 10,
        'limit' => 1000,
        'interestRate' => '11.5',
    ]))->toArray(), function ($data) {
        expect($data['balance'])->toBe('500');
        expect($data['interestRate'])->toBe(11.5);
        expect($data['claimedMonthlyRepayment'])->toBe('10');
        expect($data['limit'])->toBe('1000');
        expect($data['type'])->toBe('Car');
        expect($data['isClosed'])->toBeFalse();
        expect($data['isConsolidated'])->toBeFalse();

        $this->assertArrayNotHasKey('provider', $data);
    });
});

it('correctly formats overdraft debt', function () {
    tap((new Unsecured([
        'type' => DebtType::overdraft(),
        'balance' => 500,
        'limit' => 1000,
        'claimedMonthlyRepayment' => 10,
        'interestRate' => '11.5',
        'isConsolidated' => true,
        'isClosed' => true,
    ]))->toArray(), function ($data) {
        expect($data['balance'])->toBe('500');
        expect($data['limit'])->toBe('1000');
        expect($data['interestRate'])->toBe(11.5);
        expect($data['claimedMonthlyRepayment'])->toBe('10');
        expect($data['type'])->toBe('Overdraft');
        expect($data['isClosed'])->toBeTrue();
        expect($data['isConsolidated'])->toBeTrue();

        $this->assertArrayNotHasKey('provider', $data);
    });
});
