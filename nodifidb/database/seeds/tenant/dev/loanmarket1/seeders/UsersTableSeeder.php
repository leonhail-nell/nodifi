<?php

namespace Database\Seeds\Tenant\Dev\Loanmarket1\Seeders;

use Database\Seeds\Tenant\UserSeeder;

class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {
        if (config('app.env') === 'production') {
            echo "\nNote: Loanmarket1 UsersTableSeeder only runs on dev env (is for testing only)\n\n";

            return [];
        } else {
            return [
                [
                    'active'			=> '1',
                    'username' 			=> 'loanmarket1.user1',
                    'email'    			=> 'nodifi.loanmarket1.user1@loanmarket1.com.au',
                    'password' 			=> 'cw3MHzKN',
                    'roles'				=> ['5-1'], // registered
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'loanmarket1.user2',
                    'email'    			=> 'nodifi.loanmarket1.user2@loanmarket1.com.au',
                    'password' 			=> 'oA|_NA9}',
                    'roles'				=> ['5-1'], // registered
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                ],

                // internal admin users (for our developers)

                [
                    'active'			=> '1',
                    'username' 			=> 'dev.user1',
                    'email'    			=> 'dev.positivegroup@gmail.com',
                    'password' 			=> '2>BANs|C%cHH',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'active'			=> '1',
                    'username' 			=> 'dev.user2',
                    'email'    			=> 'dev2.positivegroup@gmail.com',
                    'password' 			=> 'lsoB^G!h4anx',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
            ];
        }
    }
}
