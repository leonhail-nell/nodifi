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
                'email'    => 'dave.longbottom@positivegroup.com.au',
                'username' => 'dave',
                'password' => 'WTCan2f*ckw!',
            ],
            [
                'email'    => 'juan.garcia@positivegroup.com.au',
                'username' => 'jpaoloag',
                'password' => 'PpoRq(?A0PqM',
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

            CommonHelpers::truncateTable('users', $staticIdSeeder = true);

            foreach ($users as $user)
            {
                $this->encryptPassword($user);

                DB::table('users')->insert($user);
            }
        }
        
    }
	
	private function integrityCheckUsers($users) {
		
		foreach ($users as $user) {
			
			// check all fields exists
			
			if (!$user['email']) {
	        	throw new \Exception("Error: no email for user. See CentralUserSeeder.");
	        }
	        if (!$user['username']) {
	        	throw new \Exception("Error: no username for user. See CentralUserSeeder.");
	        }
	        if (!$user['password']) {
	        	throw new \Exception("Error: no password for user. See CentralUserSeeder.");
	        }
        
		    // check password strength
		       
	    	if (strlen($user['password']) < 12) {
		        throw new \Exception("Error: Password for '".$user['username']."' must be at least 12 characters.");
		    }
		
		    if (!preg_match("#[0-9]+#", $user['password'])) {
		        throw new \Exception("Error: Password for '".$user['username']."' must include at least one number.");
		    }
		
		    if (!preg_match("#[a-zA-Z]+#", $user['password'])) {
		        throw new \Exception("Error: Password for '".$user['username']."' must include at least one letter.");
		    }  
	        
	        if (!preg_match('/[^a-zA-Z\d]/', $user['password'])) {
		        throw new \Exception("Error: Password for '".$user['username']."' must include at least one special character.");
	        }
	    }
	}
	
    private function encryptPassword(&$user)
    {
        $username = $user['username'];
        $user['password'] = Hash::make($user['password']);
    }
}
