<?php

namespace Database\Seeders\Tenant\App;

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Models\Application\Lender;
use App\User;
use Illuminate\Database\Seeder;

class ScenarioSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            $user = User::firstWhere('email', 'john@ultimo.finance');

            Lead::factory()->tickNFlick()->createQuietly();
            Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id])->loan->update(['actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Plenti->value)->id]);
            Application::factory()->consumerJoint()->create(['owner_user_id' => $user->id])->loan->update(['actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper->value)->id]);
            Application::factory()->commercialEntity()->create(['owner_user_id' => $user->id])->loan->update(['actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Westpac->value)->id]);
            Application::factory()->commercialSoleTrader()->create(['owner_user_id' => $user->id])->loan->update(['actual_lender_id' => Lender::firstWhere('slug', LenderSlug::BankOfQueensland->value)->id]);
        }
    }
}
