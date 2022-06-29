<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Concerns\HasOwners;
use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Tests\TestCase;

class OwnershipTest extends TestCase
{
    /** @test */
    public function it_identifies_owners()
    {
        tap(new Ownership, function (Ownership $ownership) {
            $this->assertSame([
                'First' => 50.00,
                'Second' => 50.00,
            ], $ownership->ownership([
                new Owner([
                    'x_Party' => 'First',
                    'percent' => 50.00,
                ]),
                new Owner([
                    'x_Party' => 'Second',
                    'percent' => 50.00,
                ]),
            ])->toArray());
        });
    }

    /** @test */
    public function it_ignores_owners_with_no_ownership_by_default()
    {
        tap(new Ownership, function (Ownership $ownership) {
            $this->assertSame([
                'Second' => 100.00,
            ], $ownership->ownership([
                new Owner([
                    'x_Party' => 'First',
                    'percent' => 0.00,
                ]),
                new Owner([
                    'x_Party' => 'Second',
                    'percent' => 100.00,
                ]),
            ])->toArray());
        });
    }

    /** @test */
    public function it_returns_no_ownership_on_request()
    {
        tap(new Ownership, function (Ownership $ownership) {
            $this->assertSame([
                'First' => 0.00,
                'Second' => 100.00,
            ], $ownership->ownership([
                new Owner([
                    'x_Party' => 'First',
                    'percent' => 0.00,
                ]),
                new Owner([
                    'x_Party' => 'Second',
                    'percent' => 100.00,
                ]),
            ], true)->toArray());
        });
    }
}

class Ownership
{
    use HasOwners;
}
