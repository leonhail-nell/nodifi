<?php

declare(strict_types=1);

use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Tests\TestCase;

uses(TestCase::class);

it('can_check_if_property_owner', function (string $enum, bool $expected) {
    $this->assertEquals($expected, ResidentialSituation::from($enum)->isPropertyOwner());
})->with(function () {
    yield [
        'Mortgage - Owner Occupied',
        true,
    ];

    yield [
        'Own Outright',
        true,
    ];

    yield [
        'Employer Provided',
        false,
    ];

    yield [
        'Renter - Agent',
        false,
    ];

    yield [
        'Renter - Private',
        false,
    ];

    yield [
        'Living With Parents',
        false,
    ];

    yield [
        'Boarder',
        false,
    ];
});

it('maps to expense kind', function ($situation, $expense) {
    expect($situation()->toExpenseKind()->value)->toBe($expense()->value);
})->with(function () {
    yield [
        fn () => ResidentialSituation::mortgageOwnerOccupied(),
        fn () => Expense::mortgageOwnerOccupied(),
    ];

    yield [
        fn () => ResidentialSituation::ownOutright(),
        fn () => Expense::ownOutright(),
    ];

    yield [
        fn () => ResidentialSituation::employerProvided(),
        fn () => Expense::employerProvided(),
    ];

    yield [
        fn () => ResidentialSituation::renterAgent(),
        fn () => Expense::renterAgent(),
    ];

    yield [
        fn () => ResidentialSituation::renterPrivate(),
        fn () => Expense::renterPrivate(),
    ];

    yield [
        fn () => ResidentialSituation::livingWithParents(),
        fn () => Expense::livingWithParents(),
    ];

    yield [
        fn () => ResidentialSituation::livingWithParents(),
        fn () => Expense::livingWithParents(),
    ];

    yield [
        fn () => ResidentialSituation::boarder(),
        fn () => Expense::boarder(),
    ];
});
