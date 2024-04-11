<?php

namespace Database\Seeders\Tenant\App;

use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Database\Seeder;

class ScenarioSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            $users = User::all()->filter(fn (User $u) => ! $u->hasRole(RoleName::Admin));

            foreach ($users as $user) {
                Lead::factory()->tickNFlick()->createQuietly();
                Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);
                Application::factory()->consumerJoint()->create(['owner_user_id' => $user->id]);
                Application::factory()->commercialEntity()->create(['owner_user_id' => $user->id]);
                Application::factory()->commercialSoleTrader()->create(['owner_user_id' => $user->id]);
            }
        }
    }
}
