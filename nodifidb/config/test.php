<?php

$parentsPart = ['loans', 'businesses'];
$childrenPart = ['businesses', 'people', 'references'];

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

	    'flex-config'     => 'phpunit tests\Unit\Flex\ConfigurationTest.php',
	    'flex-rel'        => 'phpunit tests\Unit\Flex\RelationshipsTest.php',
		'flex-rel-status'    => 'phpunit tests\Unit\Flex\StatusRelationshipTest.php',
		'flex-api-cud'       => 'phpunit tests\Feature\Api\CUDTest',
		'flex-api-filtering' => 'phpunit tests\Feature\Api\FilteringTest',
		'flex-api-included'  => 'phpunit tests\Feature\Api\IncludedResourcesTest', // fail
		'flex-api-links'     => 'phpunit tests\Feature\Api\LinksTest',
		'flex-api-pagination'=> 'phpunit tests\Feature\Api\PaginationTest',
		'flex-api-sorting'   => 'phpunit tests\Feature\Api\SortingTest',

	    // fam

	    'fam-rel' 			=> 'phpunit tests\Unit\FAM\RelationshipsTest.php',
	    'fam-parts' 			=> 'phpunit tests\Feature\Fam\PartsTest.php',
	    'fam-parts-structure' => 'phpunit tests\Feature\Fam\PartsStructureTest.php',
	],

	// API REQUESTS
	'api' => [
		'relationships' => [
			'references' => [
				'person' => 'people',
				'address' => 'addresses',
			],
			'users' => [
				'groups' => 'groups',
			],
			'parts' => [
				'application' => 'applications',
				'kind' => 'kinds',
				// get random part parent/child
				'parent' => $parentsPart[mt_rand(0, count($parentsPart) - 1)],
				'child' => $childrenPart[mt_rand(0, count($childrenPart) - 1)],
			],
		],
	],
	// TEST SPECIFIC
	'filtering' => [
		'blacklist' => [
			'users' => ['password'],
		],
	],
	'sorting' => [
		'blacklist' => [
			'users' => ['password'],
		],
	],
];
