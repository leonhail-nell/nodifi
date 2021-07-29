<?php

use Database\Seeds\Tenant\Loanmarket\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Loanmarket\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Loanmarket\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Loanmarket\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Loanmarket\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

class LoanmarketDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Loan Market';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(OrganisationsTableSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(ThemesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);
        $this->call(UsersTableSeeder::class);
    }
}
