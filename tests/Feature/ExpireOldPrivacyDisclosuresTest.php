<?php

declare(strict_types=1);

use App\Console\Commands\ExpirePrivacyDisclosures;
use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Facades\Artisan;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('expires old privacy disclosures', function () {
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
});
