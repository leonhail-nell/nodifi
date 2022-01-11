<?php

namespace Database\Seeds\Tenant\Dev\Iselect1\Seeders;

use Database\Seeds\Tenant\UserSeeder;

class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {
        if (config('app.env') === 'production') {
            echo "\nNote: Iselect1 UsersTableSeeder only runs on dev env (is for testing only)\n\n";

            return [];
        } else {
            return [

                [
                    'active'			=> '1',
                    'username' 			=> 'iselect1.user1',
                    'email'    			=> 'nodifi.iselect1.user1@iselect.com.au',
                    'password' 			=> 'KAxMYb21',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 0,
                    ],
                ],

                // internal admin users (for our developers)

                [
                    'active'			=> '1',
                    'username' 			=> 'dev.user1',
                    'email'    			=> 'dev.positivegroup@gmail.com',
                    'password' 			=> 'VTm;p<M4yme+',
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
                    'password' 			=> 'F2MbqXh-0Q^-',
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
