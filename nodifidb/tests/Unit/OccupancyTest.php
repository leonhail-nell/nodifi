<?php

namespace Tests\Unit;

use App\Models\Application\Occupancy;
use Resources;
use Tests\TenantedTestCase;

class OccupancyTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_current_occupancy()
    {
        /** @var \App\Models\Application\Occupancy $current */
        $current = factory(Occupancy::class)->state('current')->create();

        /** @var \App\Models\Application\Occupancy $other */
        $previous = factory(Occupancy::class)->state('previous')->create();

        /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\Occupancy> $occupancies */
        $occupancies = Resources::getModel('occupancies')::current()->get();

        $this->assertTrue($occupancies->contains('id', $current->id));
        $this->assertTrue($current->isCurrent());

        $this->assertFalse($occupancies->contains('id', $previous->id));
        $this->assertFalse($previous->isCurrent());
    }

    /** @test */
    public function it_identifies_the_previous_occupancy()
    {
        /** @var \App\Models\Application\Occupancy $current */
        $current = factory(Occupancy::class)->state('current')->create();

        /** @var \App\Models\Application\Occupancy $other */
        $previous = factory(Occupancy::class)->state('previous')->create();

        /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\Occupancy> $occupancies */
        $occupancies = Resources::getModel('occupancies')::previous()->get();

        $this->assertFalse($occupancies->contains('id', $current->id));
        $this->assertFalse($current->isPrevious());

        $this->assertTrue($occupancies->contains('id', $previous->id));
        $this->assertTrue($previous->isPrevious());
    }

    /** @test */
    public function it_identifies_rental_property()
    {
        tap(factory(Occupancy::class)->state('owner-occupied')->create(), function (Occupancy $occupancy) {
            $this->assertFalse($occupancy->isRental());
        });

        tap(factory(Occupancy::class)->state('renting-agent')->create(), function (Occupancy $occupancy) {
            $this->assertTrue($occupancy->isRental());
        });

        tap(factory(Occupancy::class)->state('renting-private')->create(), function (Occupancy $occupancy) {
            $this->assertTrue($occupancy->isRental());
        });
    }

    /** @test */
    public function it_ensures_correct_rental_identification()
    {
        tap(factory(Occupancy::class)->state('renting-agent')->create([
            'residential_category' => 'Owner Occupied',
        ]), function (Occupancy $occupancy) {
            $this->assertFalse($occupancy->isRental());
        });
    }
}
