<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use Tests\TestCase;

uses(TestCase::class);

describe(Input::class, function () {
    it('accepts date of birth in Y-m-d format', function () {
        expect(Input::fromArray([
            'date_of_birth' => '1970-01-01',
        ]))->dateOfBirth->toDateString()->toBe('1970-01-01');
    });

    it('accepts date of birth in d/m/Y format', function () {
        expect(Input::fromArray([
            'date_of_birth' => '01/01/1970',
        ]))->dateOfBirth->toDateString()->toBe('1970-01-01');
    });

    it('handles unexpected date of birth format', function () {
        expect(Input::fromArray([
            'date_of_birth' => 'spaghetti',
        ]))->dateOfBirth->toBeNull();
    });

    it('handles blank date of birth', function () {
        expect(Input::fromArray([
            'date_of_birth' => '',
        ]))->dateOfBirth->toBeNull();
    });

    it('handles credit score', function (
        bool $hasCreditScore,
        mixed $creditScore,
        bool $expectedHasCreditScore,
        int $expectedCreditScore,
    ) {
        expect(Input::fromArray([
            'has_credit_score' => $hasCreditScore,
            'credit_score_range' => $creditScore,
        ]))
            ->hasCreditScore->toBe($expectedHasCreditScore)
            ->creditScoreRange->toBe($expectedCreditScore);
    })->with([
        'Has credit score' => [true, 800, true, 800],
        'Has no credit score' => [false, 123, false, 0],
        'Valid string value' => [true, '123', true, 123],
        'Zero value' => [true, 0, true, 0],
        'Null value' => [true, null, true, 0],
        'Empty string value' => [true, '', true, 0],
    ]);
});
