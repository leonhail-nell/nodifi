<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

describe(Term::class, function () {
    it('converts loan term to months', function (?string $units, ?int $duration, int $expeted) {
        $term = new Term([
            '@TotalTermUnits' => $units,
            '@TotalTermDuration' => $duration,
        ]);

        expect($term)->toMonths()->toBe($expeted);
    })->with([
        'Days' => ['Days', 365, 12],
        'Weeks' => ['Weeks', 104, 24],
        'Months' => ['Months', 48, 48],
        'Years' => ['Years', 6, 72],
        'No value' => [null, null, 0],
    ]);
});
