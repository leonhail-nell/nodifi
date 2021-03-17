<?php

use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * * Run using this command:
 *
 * * php artisan db:seed --database=central --class=CentralUserSeeder
 */

class CentralUserSeeder extends Seeder
{
    private function users()
    {
        /**
         * note:
         *
         * * ADD YOUR USERS HERE.
         * * Every re-run of this seeder will truncate the current users and replace them with the ones in the array below.
         * * Similar to how reference seeders with static IDs work
         *
         * ALWAYS USE STRONG PASSWORDS. THESE USERS WILL BE SEEDED ON PRODUCTION
         */
        return [
            [
                'email'    => 'dave@positivelendingsolutions.com.au',
                'username' => 'dave',
                'password' => 's3cr3t',
            ],
            [
                'email'    => 'juan.garcia@positivegroup.com.au',
                'username' => 'jpaoloag',
                'password' => null,
            ],
        ];
    }

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = $this->users();
		
		if (!$user['email']) {
        	throw new \Exception("Error: no email for user. See CentralUserSeeder.");
        }
        if (!$user['username']) {
        	throw new \Exception("Error: no username for user. See CentralUserSeeder.");
        }
        if (!$user['password']) {
        	throw new \Exception("Error: no password for user. See CentralUserSeeder.");
        }
		
		
/*
        if (DB::connection()->getDatabaseName() !== config('database.connections.central.database')) {

            throw new RuntimeException('Cannnot Run. Central Database Seeder ONLY.');

        } else {

            CommonHelpers::truncateTable('users', $staticIdSeeder = true);

            foreach ($users as $user)
            {
                $this->encryptPassword($user);

                DB::table('users')->insert($user);
            }
        }
        
*/
    }

    private function encryptPassword(&$user)
    {
        $username = $user['username'];
        $user['password'] = Hash::make($user['password']);
    }
}
