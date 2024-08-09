<?php

declare(strict_types=1);

use App\Nodifi\Enum\Kinds\Expense;
use Tests\TestCase;

uses(TestCase::class);

it('resolves residential situation from expense kinds', function (string $kindId, string $residentialSituation) {
    expect(Expense::from($kindId)->toResidentialSituation()->value)->toBe($residentialSituation);
})->with([
    'Boarder' => [
        '11-3',
        'Boarder',
    ],
    'Employer Provided' => [
        '11-4',
        'Employer Provided',
    ],
    'Living With Parents' => [
        '11-5',
        'Living With Parents',
    ],
    'Mortgage - Owner Occupied' => [
        '11-6',
        'Mortgage - Owner Occupied',
    ],
    'Own Outright' => [
        '11-7',
        'Own Outright',
    ],
    'Renter - Agent' => [
        '11-8',
        'Renter - Agent',
    ],
    'Renter - Private' => [
        '11-9',
        'Renter - Private',
    ],
]);

it('fails on an invalid mapping', function () {
    Expense::storeCard()->toResidentialSituation();
})->throws(RuntimeException::class);
