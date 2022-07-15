<?php

use App\Http\Helpers\CommonHelpers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Helpers\CentralUserHelpers;

/**
 * * Run using this command:.
 *
 * * php artisan db:seed --database=central --class=CentralUserSeeder
 */
class CentralUserSeeder extends Seeder
{
    private function users()
    {
        /*
         * note:
         *
         * ADD YOUR USERS HERE.
         * Users will only be added if not already existing (using 'username' to check)
         *
         * Passwords
         * --------------------------------------------------------------------------------------------------
         * The password is generated at random with the intention of it being replaced (for security reasons). 
         * To set the password, after this seeder runs, do the following in CLI:
         * //// art tinker
         * //// >>>  Hash::make('YOUR PASSWORD HERE');
         * Manually copy the hashed output into the password field for this user in the central database
         * Especially on PROD env, the password must be STRONG and UNIQUE against all other environments
         * 
         */

        return [
            [
                'username' => 'admin.developer', // for the team to use
                'email'    => 'dave.longbottom@nodifi.com.au',
            ],
            [
                'username' => 'dave.longbottom',
                'email'    => 'dave.longbottom@nodifi.com.au',
            ],
            [
                'username' => 'michael.dyrynda',
                'email'    => 'michael.dyrynda@nodifi.com.au',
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

        $this->integrityCheckUsers($users);

        if (DB::connection()->getDatabaseName() !== config('database.connections.central.database')) {
            throw new \Exception('Cannnot Run. Central Database Seeder ONLY.');
        } else {
            
            foreach ($users as $user) {
                
                $existingUser = DB::table('users')->where('username', $user['username'])->first();

                if (!$existingUser) {
                    $user['password'] = Hash::make(CentralUserHelpers::randomPassword());
                    DB::table('users')->insert($user);
                }
            }
        }
    }

    private function integrityCheckUsers($users)
    {
        foreach ($users as $user) {

            // check all fields exists

            if (! $user['email']) {
                throw new \Exception('Error: no email for user. See CentralUserSeeder.');
            }
            if (! $user['username']) {
                throw new \Exception('Error: no username for user. See CentralUserSeeder.');
            }
        }
    }
}
