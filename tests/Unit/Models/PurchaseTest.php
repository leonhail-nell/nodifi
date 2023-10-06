<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as KindsPurchase;
use Tests\TenantedTestCase;

class PurchaseTest extends TenantedTestCase
{
    /** @test */
    public function it_generates_formatted_description_for_motor_vehicles()
    {
        $p = Purchase::factory()
            ->motorVehicle()
            ->withApplication()
            ->create(['year_of_manufacture' => '2023', 'make' => 'Tesla', 'model' => '3', 'variant' => 'Long Range']);

        $this->assertSame('2023 Tesla 3 Long Range', $p->formatted_description);
    }

    public function it_uses_kind_name_for_not_motor_vehicle()
    {
        $p = Purchase::factory()
            ->boatTrailered()
            ->withApplication()
            ->create();

        $this->assertSame(KindsPurchase::boatTrailered()->value, $p->formatted_description);
    }
}
