<?php

namespace Tests\Unit\Models;

use App\Models\Application\Occupancy;
use Tests\TenantedTestCase;

class OccupancyTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_current_occupancy(): void
    {
        /** @var \App\Models\Application\Occupancy $current */
        $current = Occupancy::factory()->current()->create();

        /** @var \App\Models\Application\Occupancy $other */
        $previous = Occupancy::factory()->previous()->create();

        $occupancies = Occupancy::current()->get();

        $this->assertTrue($occupancies->contains('id', $current->id));
        $this->assertTrue($current->isCurrent());

        $this->assertFalse($occupancies->contains('id', $previous->id));
        $this->assertFalse($previous->isCurrent());
    }

    /** @test */
    public function it_identifies_the_previous_occupancy(): void
    {
        /** @var \App\Models\Application\Occupancy $current */
        $current = Occupancy::factory()->current()->create();

        /** @var \App\Models\Application\Occupancy $other */
        $previous = Occupancy::factory()->previous()->create();

        $occupancies = Occupancy::previous()->get();

        $this->assertFalse($occupancies->contains('id', $current->id));
        $this->assertFalse($current->isPrevious());

        $this->assertTrue($occupancies->contains('id', $previous->id));
        $this->assertTrue($previous->isPrevious());
    }

    /** @test */
    public function it_identifies_rental_property(): void
    {
        tap(Occupancy::factory()->ownerOccupied()->create(), function (Occupancy $occupancy) {
            $this->assertFalse($occupancy->isRental());
        });

        tap(Occupancy::factory()->rentingAgent()->create(), function (Occupancy $occupancy) {
            $this->assertTrue($occupancy->isRental());
        });

        tap(Occupancy::factory()->rentingPrivate()->create(), function (Occupancy $occupancy) {
            $this->assertTrue($occupancy->isRental());
        });
    }

    /** @test */
    public function it_ensures_correct_rental_identification(): void
    {
        tap(Occupancy::factory()->rentingAgent()->create([
            'residential_category' => 'Owner Occupied',
        ]), function (Occupancy $occupancy) {
            $this->assertFalse($occupancy->isRental());
        });
    }
}
