<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Models\Application\ReferralHub;
use Illuminate\Database\Seeder;

class ReferralHubSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            ReferralHub::factory()->createMany(3);
        }
    }
}
