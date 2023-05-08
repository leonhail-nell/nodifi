<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Concerns\HasOwners;
use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Tests\TestCase;

class OwnershipTest extends TestCase
{
    /** @test */
    public function it_identifies_owners(): void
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
}

class Ownership
{
    use HasOwners;
}
