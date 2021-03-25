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

		        // test users 1 - 10

				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user1',
					'email'    			=> 'nodifi.user1@nodifi.com.au',
					'password' 			=> 'n-8]LX$\n%D]',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user2',
					'email'    			=> 'nodifi.user2@nodifi.com.au',
					'password' 			=> '10z@9M)WWUwD',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user3',
					'email'    			=> 'nodifi.user3@nodifi.com.au',
					'password' 			=> '9OzVa9*+hR0r',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user4',
					'email'    			=> 'nodifi.user4@nodifi.com.au',
					'password' 			=> '6]C(9t#/2Zy3',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user5',
					'email'    			=> 'nodifi.user5@nodifi.com.au',
					'password' 			=> 'PXQ5>4V.BDhH',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user6',
					'email'    			=> 'nodifi.user6@nodifi.com.au',
					'password' 			=> 'Y97%$jb;MtDt',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user7',
					'email'    			=> 'nodifi.user7@nodifi.com.au',
					'password' 			=> 'q*W},&cU:08b',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user8',
					'email'    			=> 'nodifi.user8nodifi.com.au',
					'password' 			=> 'VVV?J%m{5vz|',
						'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user9',
					'email'    			=> 'nodifi.user9nodifi.com.au',
					'password' 			=> '6Uu:m0f2BbNJ',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user10',
					'email'    			=> 'nodifi.user10@nodifi.com.au',
					'password' 			=> 'U[QF9zUc18-m',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],

				// test users 11 - 20

				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user11',
					'email'    			=> 'nodifi.user11@nodifi.com.au',
					'password' 			=> 'T6UJ*jm,?v0K',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user12',
					'email'    			=> 'nodifi.user12@nodifi.com.au',
					'password' 			=> '8f;h|C]Olwk@',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user13',
					'email'    			=> 'nodifi.user13@nodifi.com.au',
					'password' 			=> 'EO0^<?pf>qe&',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user14',
					'email'    			=> 'nodifi.user14@nodifi.com.au',
					'password' 			=> 'Ac4vX;|L1+fQ',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user15',
					'email'    			=> 'nodifi.user15@nodifi.com.au',
					'password' 			=> 'kR.Hk,Fd6iKt',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user16',
					'email'    			=> 'nodifi.user16@nodifi.com.au',
					'password' 			=> 'O?L6iaz{F1.8',
						'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user17',
					'email'    			=> 'nodifi.user17@nodifi.com.au',
					'password' 			=> 'M%_p&obBOo4X',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user18',
					'email'    			=> 'nodifi.user18@nodifi.com.au',
					'password' 			=> 'eP:-;\N$0L{%',
						'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user19',
					'email'    			=> 'nodifi.user19@nodifi.com.au',
					'password' 			=> 'tZKT2;nb;Q6p',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user20',
					'email'    			=> 'nodifi.user20@nodifi.com.au',
					'password' 			=> '1N{Dv3AZpGtD',
						'user_settings'		=> [
						'bid' => 0,
						'b2b' => 1,
					],
				],

				// test users 21 - 30

				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user21',
					'email'    			=> 'nodifi.user21@nodifi.com.au',
					'password' 			=> 'yYxt2*3QotEk',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user22',
					'email'    			=> 'nodifi.user22@nodifi.com.au',
					'password' 			=> 'i*FdC25aDFxe',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user23',
					'email'    			=> 'nodifi.user23@nodifi.com.au',
					'password' 			=> 'LoaBM4W7T@x7',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user24',
					'email'    			=> 'nodifi.user24@nodifi.com.au',
					'password' 			=> 'yn4%KXTa*8a3',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user25',
					'email'    			=> 'nodifi.user25@nodifi.com.au',
					'password' 			=> 'Vfy8LoX4@N8$',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user26',
					'email'    			=> 'nodifi.user26@nodifi.com.au',
					'password' 			=> '!TknyB!%4jPR',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user27',
					'email'    			=> 'nodifi.user27@nodifi.com.au',
					'password' 			=> 'q*3kJ@tCnMhb',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user28',
					'email'    			=> 'nodifi.user28@nodifi.com.au',
					'password' 			=> 'dPJPdJ@zAD8D',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user29',
					'email'    			=> 'nodifi.user29@nodifi.com.au',
					'password' 			=> '$n@*r%F2kFef',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user30',
					'email'    			=> 'nodifi.user30@nodifi.com.au',
					'password' 			=> '2JpBpW*vXU5@',
					'user_settings'		=> [
						'bid' => 1,
						'b2b' => 1,
					]
				],

				// test users 31 - 35

				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user31',
					'email'    			=> 'nodifi.user31@nodifi.com.au',
					'password' 			=> 'Cbz7L6AMTq&P',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 0,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user32',
					'email'    			=> 'nodifi.user32@nodifi.com.au',
					'password' 			=> 'dib!qdPvv7#B',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 0,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user33',
					'email'    			=> 'nodifi.user33@nodifi.com.au',
					'password' 			=> 'mgPbNo@7M%c3',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 0,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user34',
					'email'    			=> 'nodifi.user34@nodifi.com.au',
					'password' 			=> 'cwH9E@L9th4W',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 0,
					]
				],
				[
					'organisation_id'	=> '1',
					'username' 			=> 'nodifi.user35',
					'email'    			=> 'nodifi.user35@nodifi.com.au',
					'password' 			=> '4p9p^Prbs*wF',
					'user_settings'		=> [
						'bid' => 0,
						'b2b' => 0,
					]
				],
	        );
	    }
    }
}
