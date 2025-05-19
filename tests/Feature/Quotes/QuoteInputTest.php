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

    it('calculates abn registered term when date is provided', function () {
        test()->travelTo('2025-05-19');

        expect(Input::fromArray([
            'abn_registered_term' => '01/07/2020',
        ]))->abnRegisteredTerm->toBe(4.882191780821918);
    });

    it('uses abn registered term if provided', function () {
        test()->travelTo('2025-05-19');

        expect(Input::fromArray([
            'abn_registered_term' => 4.019283746,
        ]))->abnRegisteredTerm->toBe(4.019283746);
    });

    it('calculates gst registered term when date is provided', function () {
        test()->travelTo('2025-05-19');

        expect(Input::fromArray([
            'gst_registered_term' => '01/07/2020',
        ]))->gstRegisteredTerm->toBe(4.882191780821918);
    });

    it('uses gst registered term if provided', function () {
        test()->travelTo('2025-05-19');

        expect(Input::fromArray([
            'gst_registered_term' => 4.019283746,
        ]))->gstRegisteredTerm->toBe(4.019283746);
    });
});
