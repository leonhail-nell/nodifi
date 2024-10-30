<?php

declare(strict_types=1);

use App\Enums\ConsumerAsset\CustomerPriority;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Part;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies the bid filename', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Person $primaryPerson */
    $primaryPerson = $application->people()->save(
        Person::factory()->primaryPerson()->make()
    );

    /** @var \App\Models\Application\Part $partPriorityOne */
    $partPriorityOne = $application->parts()->save(
        Part::factory()->individualPriority1()->make()
    );

    $partPriorityOne->parent()->associate($application->loan);
    $partPriorityOne->child()->associate($primaryPerson);
    $partPriorityOne->save();

    $application->bid()->save(
        $bid = Bid::factory()->make([
            'updated_at' => '2023-10-09 10:46:10',
        ])
    );

    $this->assertSame('Game Plan-Jane Smith-20231009104610.pdf', $bid->bidFilename);
});

it('identifies bid borrowers', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Person $primaryPerson */
    $primaryPerson = $application->people()->save(
        Person::factory()->primaryPerson()->make([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'janesmith@test.com',
        ])
    );

    /** @var \App\Models\Application\Part $part */
    $part = $application->parts()->save(
        Part::factory()->individualPriority1()->make()
    );

    $part->parent()->associate($application->loan);
    $part->child()->associate($primaryPerson);
    $part->save();

    $application->bid()->save(
        $bid = Bid::factory()->make()
    );

    tap($bid->borrowers()->first(), function (Person $person) {
        $this->assertSame('Jane', $person->first_name);
        $this->assertSame('Smith', $person->last_name);
        $this->assertSame('janesmith@test.com', $person->email);
    });
});

it('parses customer priorities as typed data', function ($value, $expected) {
    expect(Bid::factory()->make([
        'customer_priorities_ratings' => $value,
    ])->customer_priorities?->toArray())->toBe($expected);
})->with([
    'Expected Data' => [
        'value' => '[Low Early Payout Fees,Loan Flexibility,Maximum Pre-Approval Limit,Fast Settlement,Lowest Repayments]',
        'expected' => [
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowestRepayments,
        ],
    ],
    'Missing Data' => [
        'value' => '[Low Early Payout Fees,Loan Flexibility,Fast Settlement,Lowest Repayments]',
        'expected' => [
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowestRepayments,
        ],
    ],
    'Garbled Data' => [
        'value' => 'asdf7*(&)',
        'expected' => [],
    ],
    'Too Many Commas' => [
        'value' => '[Low Early Payout Fees,Loan Flexibility,Fast Settlement,,,,Lowest Repayments]',
        'expected' => [
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowestRepayments,
        ],
    ],
    'Missing Brackets' => [
        'value' => 'Low Early Payout Fees,Loan Flexibility,Fast Settlement,Lowest Repayments]',
        'expected' => [
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowestRepayments,
        ],
    ],
    'Wrong Enum Values' => [
        'value' => '[Low Early Payout Fees,Loan Flexibility,asdfas,Fast Settlement,Lowest Repayments,akosdfgh]',
        'expected' => [
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowestRepayments,
        ],
    ],
    'Duplicate Enum Values' => [
        'value' => '[Low Early Payout Fees,Low Early Payout Fees]',
        'expected' => [
            CustomerPriority::LowEarlyPayoutFees,
        ],
    ],
    'Null' => [
        'value' => null,
        'expected' => null,
    ],
]);

it('sets customer priorities from collection', function ($value, $expected) {
    $bid = Bid::factory()->create();

    $bid->customer_priorities = $value ? collect($value) : $value;

    $bid->save();

    expect($bid->customer_priorities?->toArray())->toBe($value);
    expect($bid->customer_priorities_ratings)->toBe($expected);

    $bid = Bid::factory()->create();

    $bid->update([
        'customer_priorities' => $value ? collect($value) : $value,
    ]);

    expect($bid->customer_priorities?->toArray())->toBe($value);
    expect($bid->customer_priorities_ratings)->toBe($expected);
})->with([
    'Expected Data' => [
        'value' => [
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowestRepayments,
        ],
        'expected' => '[Low Early Payout Fees,Loan Flexibility,Maximum Pre-Approval Limit,Fast Settlement,Lowest Repayments]',
    ],
    'Duplicate Data' => [
        'value' => [
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowestRepayments,
        ],
        'expected' => '[Low Early Payout Fees,Loan Flexibility,Maximum Pre-Approval Limit,Fast Settlement,Lowest Repayments]',
    ],
    'With Nulls' => [
        'value' => [
            CustomerPriority::LowEarlyPayoutFees,
            null,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowestRepayments,
        ],
        'expected' => '[Low Early Payout Fees,Loan Flexibility,Maximum Pre-Approval Limit,Fast Settlement,Lowest Repayments]',
    ],
    'Null' => [
        'value' => null,
        'expected' => null,
    ],
]);

it('sets customer priorities from empty collection', function () {
    $bid = Bid::factory()->create();

    $bid->customer_priorities = collect();

    $bid->save();

    expect($bid->customer_priorities?->toArray())->toBe([]);
    expect($bid->customer_priorities_ratings)->toBe('[]');

    $bid = Bid::factory()->create();
});

it('can find the most recent primary bid lender', function () {
    $bid = Bid::factory()->create();

    $bid->bidLenders()->save(
        BidLender::factory()->create([
            'created_at' => '2024-01-01 00:00:00',
        ])
    );

    $bid->bidLenders()->save(
        BidLender::factory()->create([
            'created_at' => '2024-01-02 00:00:00',
        ])
    );

    expect($bid->bidLenders->count())->toBe(2)
        ->and($bid->primary_lender->created_at->format('Y-m-d'))->toBe('2024-01-02');
});
