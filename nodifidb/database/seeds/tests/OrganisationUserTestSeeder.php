<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganisationUserTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(LocalUserSeeder::class);
        $this->call(OrganisationsTableSeeder::class);

        DB::table('organisation_user')->insert([
            [
                'organisation_id' => 1,
                'user_id'         => 1
            ]
        ]);
    }
}
