<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Tests\TestCase;
use Tests\Unit\Lixi\Resource\Ownership;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies owners', function () {
    tap(new Ownership(), function (Ownership $ownership) {
        expect($ownership->ownership([
            new Owner([
                'x_Party' => 'First',
                'percent' => 50.00,
            ]),
            new Owner([
                'x_Party' => 'Second',
                'percent' => 50.00,
            ]),
        ])->toArray())->toBe([
            'First' => 50.00,
            'Second' => 50.00,
        ]);
    });
});
