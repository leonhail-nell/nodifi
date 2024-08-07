<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps a liability', function () {
    $liability = new Liability($this->fixture('liability'));

    Assert::assertArraySubset([
        'kind_id' => '13-24',
        'to_be_paid_out' => 'No',
        'amount_financed' => 1500000.0,
        'financial_institution' => 'Other',
        'other_institution' => 'Adelaide Bank',
    ], $liability->toNodifi());

    expect($liability->monthlyRepaymentAmount())->toBe(5000.00);
});
