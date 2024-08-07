<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies the net monthly rental income', function () {
    $asset = new RealEstateAsset([
        'RentalIncome' => [
            [
                '@RentalAmount' => 500.00,
                '@Frequency' => 'Weekly',
            ],
            [
                '@RentalAmount' => 500.00,
                '@Frequency' => 'Monthly',
            ],
        ],
    ]);

    expect($asset->monthlyIncome())->toBe(2666.67);
});

it('ignores non controlling owners', function () {
    $asset = new RealEstateAsset([
        'PercentOwned' => [
            'Owner' => [
                [
                    '@Percent' => 75.00,
                    '@x_Party' => 'ABC_123',
                ],
                [
                    '@Percent' => 25.00,
                    '@x_Party' => 'DEF_456',
                ],
                [
                    '@Percent' => 0.00,
                    '@x_Party' => 'GHI_789',
                ],
            ],
        ],
    ]);

    expect($asset->ownership($asset->percentOwned->owner)->toArray())->toBe([
        'ABC_123' => 75.00,
        'DEF_456' => 25.00,
    ]);
});
