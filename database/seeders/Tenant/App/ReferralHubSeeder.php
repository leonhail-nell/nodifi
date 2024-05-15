<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use Illuminate\Database\Seeder;

class ReferralHubSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            $group = Group::where('slug', 'lmg-asset-finance')->first();

            ReferralHub::factory()->open()->create([
                'group_id' => $group->id,
                'name' => $group->name,
            ]);
        }
    }
}
