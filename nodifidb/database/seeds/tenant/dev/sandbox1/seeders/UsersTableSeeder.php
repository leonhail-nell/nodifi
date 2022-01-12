<?php

namespace Database\Seeds\Tenant\Dev\Sandbox1\Seeders;

use Database\Seeds\Tenant\UserSeeder;

class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {
        if (config('app.env') === 'production') {
            echo "\nNote: Sandbox1 UsersTableSeeder only runs on dev env (is for testing only)\n\n";

            return [];
        } else {
            return [
                [
                    'active'			=> '1',
                    'username' 			=> 'jitterbit.user1',
                    'role_id'  			=> '5-1', // 'registered' role
                    'email'    			=> 'jitterbit.user1@nodifi.com.au',
                    'password' 			=> 'D7#`$N(|~ps$',
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'autocx.user1',
                    'role_id'  			=> '5-1', // 'registered' role
                    'email'    			=> 'autocx.user1@nodifi.com.au',
                    'password' 			=> 'uGwB+c!66WGG',
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'gforces.user1',
                    'role_id'  			=> '5-1', // 'registered' role
                    'email'    			=> 'gforces.user1@nodifi.com.au',
                    'password' 			=> 'zSj>6wvje%5G',
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'finweb.user1',
                    'role_id'  			=> '5-1', // 'registered' role
                    'email'    			=> 'finweb.user1@nodifi.com.au',
                    'password' 			=> 'NiaLeIQ9wb?1',
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'motorscout.user1',
                    'role_id'  			=> '5-1', // 'registered' role
                    'email'    			=> 'motorscout.user1@nodifi.com.au',
                    'password' 			=> '1]2T;2qk2Q,Y',
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'acacia.user1',
                    'role_id'  			=> '5-1', // 'registered' role
                    'email'    			=> 'acacia.user1@nodifi.com.au',
                    'password' 			=> 'z[(V~J/L?@2a',
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
            ];
        }
    }
}
