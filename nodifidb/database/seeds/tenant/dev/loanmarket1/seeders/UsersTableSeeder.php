<?php

namespace Database\Seeds\Tenant\Dev\Loanmarket1\Seeders;

use Database\Seeds\Tenant\UserSeeder;


class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {	
	    
	    if (config('app.env') === "production") {
	        
		    echo "\nNote: Loanmarket1 UsersTableSeeder only runs on dev env (is for testing only)\n\n";
	    	
	    	return [];
	    	
        } else {
	    
	        return array(
				[
					'username' => 'loanmarket1.user1',
					//'role_id'  => '', // roles are on another branch (not yet merged to master)
					'email'    => 'nodifi.loanmarket1.user1@loanmarket1.com.au',
					'password' => 'cw3MHzKN',
				],
	        );
	    }
    }
}






