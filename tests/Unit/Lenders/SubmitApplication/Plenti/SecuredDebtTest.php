<?php

declare(strict_types=1);

use App\Lenders\Integrations\Plenti\DataTransferObjects\Debt\Secured;
use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lenders', 'SubmitApplication', 'SubmitApplicationDTO');

it('correctly formats credit card debt', function () {
    tap((new Secured([
        'type' => DebtType::creditCard(),
        'balance' => 500,
        'payoffFullEveryMonth' => true,
        'limit' => 1000,
    ]))->toArray(), function ($data) {
        expect($data['balance'])->toBe('500');
        expect($data['limit'])->toBe('1000');
        expect($data['payoffFullEveryMonth'])->toBeTrue();
        expect($data['type'])->toBe('CreditCard');
    });
});

it('correctly formats personal loan debt', function () {
    tap((new Secured([
        'type' => DebtType::personalLoan(),
        'balance' => 500,
        'claimedMonthlyRepayment' => 10,
        'limit' => 1000,
        'claimedLoanAmount' => 50,
    ]))->toArray(), function ($data) {
        expect($data['balance'])->toBe('500');
        expect($data['claimedMonthlyRepayment'])->toBe('10');
        expect($data['type'])->toBe('PersonalLoan');
        expect($data['limit'])->toBe('1000');
        expect($data['claimedLoanAmount'])->toBe('50');
    });
});
