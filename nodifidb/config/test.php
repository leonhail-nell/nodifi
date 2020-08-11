<?php

return [
	'settings' => [
		'timeout' => env('TEST_SETTINGS_TIMEOUT', 3600), // default to 1 hour
		'paths' => [
			'phpunit' => env('TEST_SETTINGS_PATHS_PHPUNIT', 'phpunit'),
		]
	],
	/*
	*
	*	Run these tests via artisan
	*
	* 	run all tests 'php artisan test'
	*
	*	run specific test - 'php artisan test {test}' e.g. 'php artisan test config'
	*
	*/
	'commands' => [

		// flex
		
	    'flex-config' 		=> 'phpunit tests\Unit\Flex\ConfigurationTest.php',
	    'flex-rel' 			=> 'phpunit tests\Unit\Flex\RelationshipsTest.php',
	    'flex-rel-status' 	=> 'phpunit tests\Unit\Flex\StatusRelationshipTest.php',
	    
	    // fam
	    
	    'fam-rel' 			=> 'phpunit tests\Unit\FAM\RelationshipsTest.php'
    ]
];


