<?php

namespace Database\Seeds\Tenant\Nodifi\Seeders;

use Database\Seeds\Tenant\UserSeeder;


class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {	
	    
	    if (config('app.env') === "production") {
	        
		    echo "\nNote: Nodifi UsersTableSeeder only runs on dev env (is for testing only)\n\n";
	    	
	    	return [];
	    	
        } else {
	    
	        return array(
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user1',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user1@nodifi.com.au',
					'password' 			=> 'n-8]LX$\n%D]',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user2',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user2@nodifi.com.au',
					'password' 			=> '10z@9M)WWUwD',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user3',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user3@nodifi.com.au',
					'password' 			=> '9OzVa9*+hR0r',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user4',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user4@nodifi.com.au',
					'password' 			=> '6]C(9t#/2Zy3',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user5',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user5@nodifi.com.au',
					'password' 			=> 'PXQ5>4V.BDhH',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user6',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user6@nodifi.com.au',
					'password' 			=> 'Y97%$jb;MtDt',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user7',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user7@nodifi.com.au',
					'password' 			=> 'q*W},&cU:08b',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user8',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user8nodifi.com.au',
					'password' 			=> 'VVV?J%m{5vz|',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user9',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user9nodifi.com.au',
					'password' 			=> '6Uu:m0f2BbNJ',
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user10',
					'role_id'  			=> '5-1', // 'registered' role
					'email'    			=> 'nodifi.user10@nodifi.com.au',
					'password' 			=> 'U[QF9zUc18-m',
				],
	        );
	    }
    }
}






