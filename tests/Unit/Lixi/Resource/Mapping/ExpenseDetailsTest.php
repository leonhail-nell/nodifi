<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps expense details', function () {
    $expenseDetails = new ExpenseDetails($this->fixture('expense-details'));

    Assert::assertArraySubset([
        'living_expenses' => [
            'Family_5163095' => [
                'kind_id' => '11-16',
                'living_child_care_fees' => 100.00,
                'living_education' => 65.00,
                'living_food_and_clothing' => 325.00,
                'living_insurance' => 261.00,
                'living_lifestyle' => 741.00,
                'living_other_living_expenses' => 966.33,
                'living_transport' => 1596.99,
                'living_tv_and_communications' => 50.00,
                'living_utilities_and_rates' => 1363.00,
                'payment_amount' => 5468.32,
                'payment_frequency' => 'Monthly',
            ],
        ],
        'other_commitments' => [
            'Family_5163095' => [
                'kind_id' => '11-16',
                'payment_amount' => 50.00,
                'payment_frequency' => 'Monthly',
                'living_family_maintenance' => 50.00,
            ],
        ],
    ], $expenseDetails->toNodifi());
});

it('correctly handles no expenses', function () {
    $expenseDetails = new ExpenseDetails();

    expect($expenseDetails->toNodifi())->toBe([
        'living_expenses' => [],
        'other_commitments' => [],
        'accommodation_expenses' => [],
    ]);
});
