<?php

namespace Database\Seeders\Tenant\App;

use Illuminate\Database\Seeder;

class AppTenantSeeder extends Seeder
{
    const TENANT_NAME = 'App';

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(OrganisationsTableSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(ThemesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(ScenarioSeeder::class);
        $this->call(ReferralHubAgreementTermsSeeder::class);
        $this->call(FormulaSeeder::class);
        $this->call(ReferralHubSeeder::class);
    }
}
