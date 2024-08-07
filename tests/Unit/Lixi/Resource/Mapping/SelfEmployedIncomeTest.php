<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps self employed income', function () {
    $income = new BusinessIncome($this->fixture('self-employed-income'));

    Assert::assertArraySubset([
        'end_date' => '2016-07-05',
        'start_date' => '2009-04-04',
        'gross_annual_income' => 100000.00,
        'income_situation' => 'Previous',
        'reporting_period' => 'Previous FY',
    ], $income->toNodifi());
});
