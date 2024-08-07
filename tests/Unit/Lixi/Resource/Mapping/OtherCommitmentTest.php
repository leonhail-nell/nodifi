<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps an other commitment', function () {
    $otherCommitment = new OtherCommitment($this->fixture('other-commitment'));

    Assert::assertArraySubset([
        'kind_id' => '11-16',
        'expense_group' => 'Other Expense',
        'payment_amount' => 50.00,
        'payment_frequency' => 'Monthly',
        'ownership' => [
            'Family_5163095' => 100.00,
        ],
    ], $otherCommitment->toNodifi());
});
