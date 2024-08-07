<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps a living expense', function () {
    $livingExpense = new LivingExpense($this->fixture('living-expense'));

    expect($livingExpense->toNodifi())->toBe([
        'living_child_care_fees' => 100.00,
    ]);
});
