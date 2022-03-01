<?php

$parentsPart = ['loans', 'businesses'];
$childrenPart = ['businesses', 'people', 'references'];

return [
    'settings' => [
        'timeout' => env('TEST_SETTINGS_TIMEOUT', 3600), // default to 1 hour
        'paths' => [
            'phpunit' => env('TEST_SETTINGS_PATHS_PHPUNIT', 'phpunit'),
        ],
    ],

    /*
     * * Run test commands via artisan.
     * * List all tests - 'php artisan test list'
     * * Run all tests - 'php artisan test'
     * * Run specific test - 'php artisan test {id|test}' e.g. 'php artisan test config' | 'php artisan test 1'
     *
     * * Test settings are configurations used in your test files.
     */

    'tests' => [

        // flex

        'flex-config' => [
            'command' => 'phpunit tests\Unit\Flex\ConfigurationTest.php',
            'settings' => [],
        ],
        'flex-rel' => [
            'command' => 'phpunit tests\Unit\Flex\RelationshipsTest.php',
            'settings' => [],
        ],
        'flex-rel-status' => [
            'command' => 'phpunit tests\Unit\Flex\StatusRelationshipTest.php',
            'settings' => [],
        ],

        // jsonapi

        'flex-api-cud' => [
            'command' => 'phpunit tests\Feature\Api\JsonApi\CUDTest',
            'settings' => [],
        ],
        'flex-api-filtering' => [
            'command' => 'phpunit tests\Feature\Api\JsonApi\FilteringTest',
            'settings' => [
                'blacklist' => [
                    'users' => ['password'],
                    'validation-rules' => ['data'],
                ],
            ],
        ],
        'flex-api-included' => [
            'command' => 'phpunit tests\Feature\Api\JsonApi\IncludedResourcesTest',
            'settings' => [],
        ],
        'flex-api-links' => [
            'command' => 'phpunit tests\Feature\Api\JsonApi\LinksTest',
            'settings' => [],
        ],
        'flex-api-pagination' => [
            'command' => 'phpunit tests\Feature\Api\JsonApi\PaginationTest',
            'settings' => [],
        ],
        'flex-api-sorting' => [
            'command' => 'phpunit tests\Feature\Api\JsonApi\SortingTest',
            'settings' => [
                'blacklist' => [
                    'users' => ['password'],
                    'validation-rules' => ['data'],
                ],
            ],
        ],

        // fam

        'fam-rel' => [
            'command' => 'phpunit tests\Unit\FAM\RelationshipsTest.php',
            'settings' => [],
        ],
        'fam-parts' => [
            'command' => 'phpunit tests\Feature\Fam\PartsTest.php',
            'settings' => [],
        ],
        'fam-parts-structure' => [
            'command' => 'phpunit tests\Feature\Fam\PartsStructureTest.php',
            'settings' => [],
        ],
        'fam-val' => [
            'command' => 'phpunit tests\Unit\FAM\ValidationTest.php',
            'settings' => [],
        ],
        'fam-val-rel' => [
            'command' => 'phpunit tests\Unit\Fam\ValidationResourcesRelationshipTest.php',
            'settings' => [],
        ],
        'fam-val-ok' => [
            'command' => 'phpunit tests\Unit\FAM\ValidationOKTest.php',
            'settings' => [],
        ],

        // val

        'val-related-req' => [
            'command' => 'phpunit tests\Unit\Validators\RelatedRequiredTest.php',
            'settings' => [],
        ],
        'val-related-req-by-kinds' => [
            'command' => 'phpunit tests\Unit\Validators\RelatedRequiredByKindsTest.php',
            'settings' => [],
        ],
        'val-related-kinds-req-by-kinds' => [
            'command' => 'phpunit tests\Unit\Validators\RelatedKindsRequiredByKindsTest.php',
            'settings' => [],
        ],
        'val-child-kind-req' => [
            'command' => 'phpunit tests\Unit\Validators\ChildKindRequiredTest.php',
            'settings' => [],
        ],
        'val-part-kind' => [
            'command' => 'phpunit tests\Unit\PartKindValidatorTest.php',
            'settings' => [],
        ],

        // api

        'api-non-strict-rules' => [
            'command' => 'phpunit tests\Feature\Api\NonStrictRulesTest.php',
            'settings' => [],
        ],
        'api-strict-rules' => [
            'command' => 'phpunit tests\Feature\Api\StrictRulesTest.php',
            'settings' => [],
        ],
        'api-strict-related-required' => [
            'command' => 'phpunit tests\Feature\Api\StrictRelatedRequiredTest.php',
            'settings' => [],
        ],
        'api-null-fields' => [
            'command' => 'phpunit tests\Feature\Api\NullFieldsTest.php',
            'settings' => [],
        ],

    ],

    // API REQUESTS

    'api' => [
        'relationships' => [
            'applications'=> ['group'       => 'groups'],
            'addresses'   => ['application' => 'applications'],
            'boxes'       => ['application' => 'applications'],
            'businesses'  => ['application' => 'applications'],
            'expenses'    => ['application' => 'applications'],
            'incomes'     => ['application' => 'applications'],
            'liabilities' => ['application' => 'applications'],
            'loans'       => ['application' => 'applications'],
            'occupancies' => ['application' => 'applications'],
            'people'      => ['application' => 'applications'],
            'purchases'   => ['application' => 'applications'],
            'assets' => [
                'application' => 'applications',
                'kind' => 'kinds',
            ],
            'references' => [
                'application' => 'applications',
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
];
