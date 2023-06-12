<?php

namespace Database\Seeders;

use Database\Seeders\Lenders\LenderQuoteAlgorithmSeeder;
use Database\Seeders\Lenders\LenderSeeder;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PermissionsTableSeeder::class);
        $this->call(RolesTableSeeder::class);
        $this->call(KindsTableSeeder::class);
        $this->call(FieldsTableSeeder::class);
        $this->call(ValidationRulesTableSeeder::class);
        $this->call(EventsTableSeeder::class);
        $this->call(SoftwaresTableSeeeder::class);
        $this->call(MappingsTableSeeder::class);
        $this->call(TermSeeder::class);
        $this->call(LenderSeeder::class);
        $this->call(ConnectorTypesSeeder::class);
        $this->call(LenderQuoteAlgorithmSeeder::class);
        $this->call(AssistersTableSeeder::class);
    }
}
