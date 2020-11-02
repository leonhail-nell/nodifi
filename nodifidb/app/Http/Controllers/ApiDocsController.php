<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiDocsController extends Controller
{

	const PATH = '/api/docs/v1';
	const DATA_PATH_WINDOWS = 'Resources\Views\Api-Docs\Resources';
	const DATA_PATH_LINUX 	= 'resources/views/api-docs/resources';

	const RESOURCES =[

		    [
			    'page' => 'resource-addresses',
		    	'plural' 	=> "addresses",
				'singular' 	=> "address",
			],
		    [
			    'page' => 'resource-applications',
		    	'plural' 	=> "applications",
				'singular' 	=> "application",
			],
		    [
			    'page' => 'resource-assets',
		    	'plural' 	=> "assets",
				'singular' 	=> "asset",
			],
		    [
			    'page' => 'resource-businesses',
		    	'plural' 	=> "businesses",
				'singular' 	=> "business",
			],
			[
			    'page' => 'resource-expenses',
		    	'plural' 	=> "expenses",
				'singular' 	=> "expense",
			],
			[
			    'page' => 'resource-groups',
		    	'plural' 	=> "groups",
				'singular' 	=> "group",
			],
			[
			    'page' => 'resource-incomes',
		    	'plural' 	=> "incomes",
				'singular' 	=> "income",
			],
			[
			    'page' => 'resource-kinds',
		    	'plural' 	=> "kinds",
				'singular' 	=> "kind",
			],
			[
			    'page' => 'resource-liabilities',
		    	'plural' 	=> "liabilities",
				'singular' 	=> "liability",
			],
		    [
			    'page' => 'resource-loans',
		    	'plural' 	=> "loans",
				'singular' 	=> "loan",
			],
			[
			    'page' => 'resource-occupancies',
		    	'plural' 	=> "occupancies",
				'singular' 	=> "occupancy",
			],
		    [
			    'page' => 'resource-parts',
		    	'plural' 	=> "parts",
				'singular' 	=> "part",
			],
		    [
			    'page' => 'resource-people',
		    	'plural' 	=> "people",
				'singular' 	=> "person",
			],
			[
			    'page' => 'resource-purchases',
		    	'plural' 	=> "purchases",
				'singular' 	=> "purchase",
			],
			[
			    'page' => 'resource-references',
		    	'plural' 	=> "references",
				'singular' 	=> "reference",
			],
			[
			    'page' => 'resource-users',
		    	'plural' 	=> "users",
				'singular' 	=> "user",
			],

	];

	const MENU = [

		// Getting Started

		[
		    'heading' 	=> "Getting Started",
		    'items' 	=> 	[
				[
			    	'label'		=> "Introduction",
			    	'url'		=> "introduction",
				],
			    [
			    	'label'		=> "Authentication",
			    	'url'		=> "authentication",
				],
			    [
			    	'label'		=> "Resources",
			    	'url'		=> "resources",
				],
			    [
			    	'label'		=> "Relationships",
			    	'url'		=> "relationships",
				],
			    [
			    	'label'		=> "Filtering",
			    	'url'		=> "filtering",
				],
			    [
			    	'label'		=> "Sorting",
			    	'url'		=> "sorting",
				],
			    [
			    	'label'		=> "Pagination",
			    	'url'		=> "pagination",
				]
			]
		],
		[
		    'heading' 	=> "Resources",
		    'items' 	=> 	[
			    [
			    	'label' 	=> "Addresses",
			    	'url' 	=> "resource-addresses",
				],
			    [
			    	'label' 	=> "Applications",
			    	'url' 		=> "resource-applications"
				],
			    [
			    	'label' 	=> "Assets",
			    	'url' 		=> "resource-assets"
				],
			    [
			    	'label' 	=> "Businesses",
			    	'url' 		=> "resource-businesses"
				],
				[
			    	'label' 	=> "Expenses",
			    	'url' 		=> "resource-expenses"
				],
				[
			    	'label' 	=> "Groups",
			    	'url' 		=> "resource-groups"
				],
				[
			    	'label' 	=> "Incomes",
			    	'url' 		=> "resource-incomes"
				],
				[
			    	'label' 	=> "Kinds",
			    	'url' 		=> "resource-kinds"
				],
				[
			    	'label' 	=> "Liabilities",
			    	'url' 		=> "resource-liabilities"
				],
			    [
					'label' 	=> "Loans",
			    	'url' 		=> "resource-loans"
				],
				[
					'label' 	=> "Occupancies",
					'url' 		=> "resource-occupancies"
				],
			    [
					'label' 	=> "Parts",
			    	'url' 		=> "resource-parts"
				],
			    [
			    	'label' 	=> "People",
			    	'url' 		=> "resource-people"
				],
				[
			    	'label' 	=> "Purchases",
			    	'url' 		=> "resource-purchases"
				],
				[
			    	'label' 	=> "References",
			    	'url' 		=> "resource-references"
				],
				[
			    	'label' 	=> "Users",
			    	'url' 		=> "resource-users"
				],
			]
		]
	];

     /**
     * Show the docs
     *
     * @return Response
     */
    public function index()
    {
        //return view('api-docs.index');

         return redirect('/api/docs/v1/introduction');
    }
    public function page($page)
    {
	    $data = [
		    'menu' 			=> self::MENU,
		    'path' 			=> self::PATH,
		    'page' 			=> 'api-docs.pages.'.$page,
		    'next-page'		=> self::getNextPage($page),
		    'prev-page'		=> self::getPrevPage($page),
	    ];

	    if (substr($page, 0, 9) == 'resource-') {

		    $data['examples'] = $this->getExamples($page);
		    $data['resource'] = $this->getResourceForPage($page);
	    }

        return view("api-docs.index", compact(['data']));
    }
    protected function getExamples($page) {

	    $resource = $this->getResourceForPage($page);

	    $examples = [
		    'post' =>
		    [
			    'id'				=> 'example-post',
				'method' 			=> 'Post',
			    'endpoint-dynamic' 	=> $resource['plural'],
			    'endpoint' 			=> $resource['plural'],
			    'description' 		=> 'Creates a '.$resource['singular'].' record.',
		    	'request' 			=> $resource['plural'].'/post-request.json',
		    	'response' 			=> $resource['plural'].'/response-one.json',
		    	'status'			=> '201 Created',
	    	],
		    'get-all' =>
		    [
			    'id'				=> 'example-get-all',
				'method' 			=> 'Get',
			    'endpoint-dynamic' 	=> $resource['plural'],
			    'endpoint' 			=> $resource['plural'],
			    'description' 		=> 'Gets all '.$resource['singular'].' records.',
		    	'request' 			=> null,
		    	'response' 			=> $resource['plural'].'/response-many.json',
		    	'status'			=> '200 OK',
	    	],
		    'get-one' =>
		    [
			    'id'				=> 'example-get-one',
				'method' 			=> 'Get',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Gets a '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> null,
		    	'response' 			=> $resource['plural'].'/response-one.json',
		    	'status'			=> '200 OK',
	    	],
		    'patch' =>
		    [
			    'id'				=> 'example-patch',
				'method' 			=> 'Patch',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Updates a '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> $resource['plural'].'/patch-request.json',
		    	'response' 			=> $resource['plural'].'/response-one.json',
		    	'status'			=> '200 OK',
	    	],
		    'delete' =>
		    [
			    'id'				=> 'example-delete',
				'method' 			=> 'Delete',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Deletes a '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> null,
		    	'response' 			=> null,
		    	'status'			=> '204 No Content',
	    	],
	    ];


		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

		foreach($examples as &$example) {

			// get request json
		    if ($example['request']) {

				$fullPath = base_path($path) . "/" . $example['request'];

				$example['request'] = file_get_contents($fullPath);
			}

		    // get response json

		    if ($example['response']) {

		        $fullPath = base_path($path)."/".$example['response'];

			    $example['response'] = file_get_contents($fullPath);
		    }
	    }

		//$json = json_decode($jsonContents, true);

		return $examples;
	}

    protected function getResourceForPage($page) {

	    $resources = self::RESOURCES;

	    foreach($resources as $resource) {
		    if ($resource['page'] == $page) {
			    return $resource;
		    }
	    }

    }

    /*
	*
	* helpers - menu items and pages
	*
	*/

    public static function getMenuItemForPage($page) {

	    $blockIndex = 0;

	    $menu = self::MENU;

	    foreach($menu as $menuBlock) {

	    	$itemIndex = 0;

		    foreach($menuBlock['items'] as $menuItem) {

			    if ($page == $menuItem['url']) {

					return [
							'block-index' => $blockIndex,
							'item-index' => $itemIndex,
							];

			    }

				$itemIndex++;
		    }

		    $blockIndex++;
	    }

    }
/*
    public static function getMenuItem($blockIndex, $itemIndex) {

    }
*/
    public static function getNextPage($page) {

	    $menu = self::MENU;

	    $menuItem = self::getMenuItemForPage($page);

	    $blockIndex = $menuItem['block-index'];
	    $itemIndex = $menuItem['item-index'];

	    if ($menuItem['item-index'] == count($menu[$blockIndex]['items'])-1) {

		    // is last item in block

			if ($menuItem['block-index'] == count($menu)-1) {

		    	// is last item in last block

		    	return [
			    		'url' => null,
		    			'btn-class' => 'disabled'
		    			];

		    } else {

			    // get first item in next block

			    return [
			    	'url' => $menu[$blockIndex+1]['items'][0]['url'],
			    	'btn-class' => ''
			    ];
		    }

	    } else {

		    // get next item in block

			return [
				'url' => $menu[$blockIndex]['items'][$itemIndex+1]['url'],
				'btn-class' => ''
			];

	    }

    }
    public static function getPrevPage($page) {

	    $menu = self::MENU;

	    $menuItem = self::getMenuItemForPage($page);

	    $blockIndex = $menuItem['block-index'];
	    $itemIndex = $menuItem['item-index'];

	    if ($menuItem['item-index'] == 0) {

		    // is first item in block

			if ($menuItem['block-index'] == 0) {

		    	// is first item in first block

		    	return [
			    		'url' => null,
		    			'btn-class' => 'disabled'
		    			];

		    } else {

			    // get last item in previous block

			    return [
			    	'url' => $menu[$blockIndex-1]['items'][ count($menu[$blockIndex-1]['items'])-1 ]['url'],
			    	'btn-class' => ''
			    ];
		    }

	    } else {

		    // get previous item in block

			return [
				'url' => $menu[$blockIndex]['items'][$itemIndex-1]['url'],
				'btn-class' => ''
			];

	    }

    }
}
