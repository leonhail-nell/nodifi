<?php

declare(strict_types=1);

use App\Lenders\Integrations\Plenti\DataTransferObjects\Loan\Unsecured;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lenders', 'SubmitApplication', 'SubmitApplicationDTO');

it('correctly formats an unsecured loan', function () {
    tap((new Unsecured([
        'amount' => 5000,
        'purpose' => 'DebtConsolidation',
        'term' => 36,
        'purposeReason' => 'I will not be displayed',
    ]))->toArray(), function (array $data) {
        $this->assertArrayNotHasKey('purposeReason', $data);

        expect($data['amount'])->toBe(5000);
        expect($data['purpose'])->toBe('DebtConsolidation');
        expect($data['term'])->toBe('36');
    });
});

it('correctly formats an unsecured loan for other purpose', function () {
    tap((new Unsecured([
        'amount' => 2001,
        'purpose' => 'Other',
        'term' => 12,
        'purposeReason' => 'I will be displayed',
    ]))->toArray(), function (array $data) {
        expect($data['amount'])->toBe(2001);
        expect($data['purpose'])->toBe('Other');
        expect($data['term'])->toBe('12');
        expect($data['purposeReason'])->toBe('I will be displayed');
    });
});
