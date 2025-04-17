<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\CreditReport;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

describe(CreditReport::class, function () {
    it('maps credit score to nodifi fields', function (string $source, string $expected) {
        expect(new CreditReport([
            'riskScore' => 900,
            'source' => $source,
        ]))->toNodifi()->toMatchArray([
            $expected => 900,
        ]);
    })->with([
        'Loan Options - Equifax Comprehensive Score' => ['Equifax Comprehensive Score', 'comprehensive_credit_score'],
        'Loan Options - Equifax One Score' => ['Equifax One Score', 'one_score'],
        'Loan Options - Veda One Score' => ['Equifax Veda Score', 'one_to_one_score'],
    ]);
});
