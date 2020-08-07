<?php

return [
	
	/*
	*
	*	Run these tests via artisan
	*
	* 	run all tests 'php artisan test'
	*
	*	run specific test - 'php artisan test {test}' e.g. 'php artisan test config'
	*
	*/
	
    'flex-config' 		=> 'phpunit tests\Unit\Flex\ConfigurationTest.php',
    'flex-rel' 			=> 'phpunit tests\Unit\Flex\RelationshipsTest.php',
    'flex-rel-status' 	=> 'phpunit tests\Unit\Flex\StatusRelationshipTest.php'
];
