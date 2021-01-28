<?php

namespace Database\Seeds\Tenant\Dev\Iselect1\Seeders;

use Database\Seeds\Tenant\UserSeeder;


class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {	
	    
	    if (config('app.env') === "production") {
	        
		    echo "\nNote: Iselect1 UsersTableSeeder only runs on dev env (is for testing only)\n\n";
	    	
	    	return [];
	    	
        } else {
	    
	        return array(
				[
					'username' => 'iselect1.user1',
					//'role_id'  => '', // roles are on another branch (not yet merged to master)
					'email'    => 'nodifi.iselect1.user1@iselect.com.au',
					'password' => 'KAxMYb21',
				],
	        );
	    }
    }
}






