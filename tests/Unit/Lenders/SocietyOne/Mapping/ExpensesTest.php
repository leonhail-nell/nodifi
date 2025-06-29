<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Expenses;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-SocietyOne', 'Lenders-SocietyOne-Mapping');

describe(Expenses::class, function () {
    it('maps living expenses correctly', function () {
        expect(Expenses::fromModel($this->application)->livingExpenses->toFloat())->toBe(1_000.00);
    });
});
