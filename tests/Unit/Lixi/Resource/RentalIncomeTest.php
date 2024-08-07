<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('calculates monthly rental income', function () {
    $income = new RentalIncome([
        '@RentalAmount' => 500.00,
        '@Frequency' => 'Weekly',
    ]);

    expect($income->toMonthly())->toBe(2166.67);
});
