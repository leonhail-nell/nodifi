<?php

namespace Tests\Feature;

use App\Console\Commands\ExpirePrivacyDisclosures;
use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Facades\Artisan;
use Tests\TenantedTestCase;

class ExpireOldPrivacyDisclosuresTest extends TenantedTestCase
{
    /** @test */
    public function it_expires_old_privacy_disclosures()
    {
        $current = PrivacyDisclosure::factory()->current()->create();
        $expiring = PrivacyDisclosure::factory()->expiring()->create();

        Artisan::call(ExpirePrivacyDisclosures::class);

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'id' => $expiring->id,
            'status' => PrivacyDisclosureStatus::Current->name,
        ]);

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'id' => $current->id,
            'status' => PrivacyDisclosureStatus::Current->name,
        ]);

        $this->travel(1)->day();

        Artisan::call(ExpirePrivacyDisclosures::class);

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'id' => $current->id,
            'status' => PrivacyDisclosureStatus::Current->name,
        ]);

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'id' => $expiring->id,
            'status' => PrivacyDisclosureStatus::Expired->name,
        ]);
    }
}
