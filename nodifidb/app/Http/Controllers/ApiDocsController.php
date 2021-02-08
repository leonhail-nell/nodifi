<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiDocsController extends Controller
{

	const PATH = '/api/docs/v1';
	const DATA_PATH_WINDOWS = 'Resources\Views\Api-Docs\Resources';
	const DATA_PATH_LINUX 	= 'resources/views/api-docs/resources';

	const RESOURCES =[

		    [
			    'page' 				=> 'resource-addresses',
		    	'plural' 			=> "addresses",
				'singular' 			=> "address",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
		    [
			    'page' 				=> 'resource-abn-lookups',
		    	'plural' 			=> "ABN Lookups",
				'singular' 			=> "ABN Lookup",
				'build-examples' 	=> null,
			],
		    [
			    'page' 				=> 'resource-applications',
		    	'plural' 			=> "applications",
				'singular' 			=> "application",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
		    [
			    'page' 				=> 'resource-assets',
		    	'plural' 			=> "assets",
				'singular' 			=> "asset",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
		    [
			    'page' 				=> 'resource-businesses',
		    	'plural' 			=> "businesses",
				'singular' 			=> "business",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
			[
			    'page' 				=> 'resource-expenses',
		    	'plural' 			=> "expenses",
				'singular' 			=> "expense",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
			[
			    'page' 				=> 'resource-groups',
		    	'plural' 			=> "groups",
				'singular' 			=> "group",
				'build-examples' 	=> ['get-all', 'get-one'],
			],
		    [
			    'page' 				=> 'resource-glasses-guides',
		    	'plural' 			=> "Glasses Guides",
				'singular' 			=> "Glasses Guide",
				'build-examples' 	=> null,
			],
			[
			    'page' 				=> 'resource-incomes',
		    	'plural' 			=> "incomes",
				'singular' 			=> "income",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
			[
			    'page' 				=> 'resource-kinds',
		    	'plural' 			=> "kinds",
				'singular' 			=> "kind",
				'build-examples' 	=> ['get-all', 'get-one'],
			],
			[
			    'page' 				=> 'resource-liabilities',
		    	'plural' 			=> "liabilities",
				'singular' 			=> "liability",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
		    [
			    'page' 				=> 'resource-loans',
		    	'plural' 			=> "loans",
				'singular' 			=> "loan",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
			[
			    'page' 				=> 'resource-occupancies',
		    	'plural' 			=> "occupancies",
				'singular' 			=> "occupancy",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
		    [
			    'page'				=> 'resource-parts',
		    	'plural' 			=> "parts",
				'singular' 			=> "part",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
		    [
			    'page' 				=> 'resource-people',
		    	'plural' 			=> "people",
				'singular' 			=> "person",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
			[
			    'page' 				=> 'resource-purchases',
		    	'plural' 			=> "purchases",
				'singular' 			=> "purchase",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
		    [
			    'page' 				=> 'resource-quotes',
		    	'plural' 			=> "quotes",
				'singular' 			=> "quote",
				'build-examples' 	=> null,
			],
			[
			    'page' 				=> 'resource-references',
		    	'plural' 			=> "references",
				'singular' 			=> "reference",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
			[
			    'page' 				=> 'resource-salesforce-cases',
		    	'plural' 			=> "salesforce cases",
				'singular' 			=> "salesforce case",
				'build-examples' 	=> ['post', 'get-all', 'get-one', 'patch', 'delete'],
			],
			[
			    'page' 				=> 'resource-users',
		    	'plural' 			=> "users",
				'singular' 			=> "user",
				'build-examples' 	=> ['get-all', 'get-one'],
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
				],
			    [
			    	'label'		=> "Templates",
			    	'url'		=> "templates",
				],
			]
		],
		[
		    'heading' 	=> "Validation",
		    'items' 	=> 	[
			    [
			    	'label'		=> "Values",
			    	'url'		=> "values",
				],
			]
		],
		[
		    'heading' 	=> "Resources",
		    'items' 	=> 	[
			    [
			    	'label' 	=> "Addresses",
			    	'url' 		=> "resource-addresses",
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
			    	'label' 	=> "Salesforce Cases",
			    	'url' 		=> "resource-salesforce-cases"
				],
				[
			    	'label' 	=> "Users",
			    	'url' 		=> "resource-users"
			    ],
			]
		],
		[
		    'heading' 	=> "Services",
		    'items' 	=> 	[
			    [
			    	'label' 	=> "ABN Lookups",
			    	'url' 		=> "resource-abn-lookups"
				],
			    [
			    	'label' 	=> "Glasses Guides",
			    	'url' 		=> "resource-glasses-guides"
				],
			    [
			    	'label' 	=> "Quotes",
			    	'url' 		=> "resource-quotes"
				],
			]
		],

	];

	/**
	 * Resource => [ field => picklist ]
	 */
	const PICKLIST_MAPPING = array(
		'Addresses' => [
			'state'   => 'states',
			'country' => 'countries',
		],
		'Assets' => [
			'financial_institution' => 'financial_institutions',
		],
		'Businesses' => [
			'deposit_available'            => 'boolean',
			'last_tax_return_available'    => 'boolean',
			'cash_flow_forecast_available' => 'boolean',
		],
		'Expenses' => [
			'expense_group'         => 'expense_groups',
			'payment_frequency'     => 'frequencies',
			'financial_institution' => 'financial_institutions',
		],
		'Incomes' => [
			'employment_job_status'      => 'employment_job_statuses',
			'employment_on_probation'    => 'boolean',
			'income_period'              => 'limited_frequencies',
			'income_situation'           => 'income_situations',
			'income_verification_method' => 'income_verification_methods',
			'no_income_reason'           => 'no_income_reasons',
			'reporting_period'           => 'reporting_periods',
			'same_industry'              => 'boolean',
		],
		'Liabilities' => [
			'mortgage_structure'    => 'mortgage_structures',
			'financial_institution' => 'financial_institutions',
		],
		'Loan' => [
			'lead_purpose'                => 'lead_purposes',
			'requested_payment_frequency' => 'limited_frequencies',
			'sale_type'                   => 'sale_types',
			'personal_loan_reason'        => 'personal_loan_reasons',
		],
		'Person' => [
			'gender'                           => 'genders',
			'secondary_country_of_citizenship' => 'countries',
			'drivers_licence_state'            => 'states',
			'credit_status'                    => 'credit_statuses',
			'marital_status'                   => 'marital_statuses',
			'primary_country_of_citizenship'   => 'countries',
			'visa'							   => 'visas'
		],
		'Purchase' => [
			'condition'          => 'conditions',
			'registration_state' => 'states',
		],
		'Reference' => [
			'relationship' => 'relationships',
		],
	);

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
		$user = Auth::user();
		if ( !$user ) {
			return redirect('login');
		}
		/**
		 * note:
		 * * uncomment when roles are applied
		 */
		// else if ($user->roles()->whereIn('id', ['1-1', '7-1'])->doesntExist()) {
			// return redirect('api');
		// }

	    $data = [
		    'menu' 			=> self::getMenuWithClass(self::MENU, $page),
		    'path' 			=> self::PATH,
		    'page' 			=> 'api-docs.pages.'.$page,
		    'next-page'		=> self::getNextPage($page),
		    'prev-page'		=> self::getPrevPage($page),
		    'values'		=> self::getValues(),
	    ];

	    $data['resource'] = $this->getResourceForPage($page);

		if ($data['resource']) {
		    if ($data['resource']['build-examples']) {
			    $data['examples'] = $this->getExamples($page, $data['resource']['build-examples']);
		    }
	    }

        return view("api-docs.index", compact(['data']));
    }

    protected function getMenuWithClass($menu, $page) {

	    foreach($menu as &$menuBlock) {

		    foreach($menuBlock['items'] as &$menuItem) {

			    if ($menuItem['url'] == $page) {

				    $menuItem['class'] = 'active';

			    } else {

				    $menuItem['class'] = '';
			    }
			}

		}

	    return $menu;
    }

    protected function getExamples($page, $keys) {

	    $resource = $this->getResourceForPage($page);

	    $examples = [];

	    if (in_array('post', $keys)) {

		    $examples['post'] = [
			    'id'				=> 'example-post',
				'method' 			=> 'Post',
			    'endpoint-dynamic' 	=> $resource['plural'],
			    'endpoint' 			=> $resource['plural'],
			    'description' 		=> 'Creates a '.$resource['singular'].' record.',
		    	'request' 			=> $resource['plural'].'/post-request.json',
		    	'response' 			=> $resource['plural'].'/response-one.json',
		    	'status'			=> '201 Created',
	    	];

		}

	    if (in_array('get-all', $keys)) {

		    $examples['get-all'] = [
			    'id'				=> 'example-get-all',
				'method' 			=> 'Get',
			    'endpoint-dynamic' 	=> $resource['plural'],
			    'endpoint' 			=> $resource['plural'],
			    'description' 		=> 'Gets all '.$resource['singular'].' records.',
		    	'request' 			=> null,
		    	'response' 			=> $resource['plural'].'/response-many.json',
		    	'status'			=> '200 OK',
	    	];
		}

	    if (in_array('get-one', $keys)) {

		    $examples['get-one'] = [
			    'id'				=> 'example-get-one',
				'method' 			=> 'Get',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Gets a '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> null,
		    	'response' 			=> $resource['plural'].'/response-one.json',
		    	'status'			=> '200 OK',
			];
		}

	    if (in_array('patch', $keys)) {

		    $examples['patch'] = [
			    'id'				=> 'example-patch',
				'method' 			=> 'Patch',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Updates a '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> $resource['plural'].'/patch-request.json',
		    	'response' 			=> $resource['plural'].'/response-one.json',
		    	'status'			=> '200 OK',
	    	];
	    }

	    if (in_array('delete', $keys)) {

		    $examples['delete'] = [
			    'id'				=> 'example-delete',
				'method' 			=> 'Delete',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Deletes a '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> null,
		    	'response' 			=> null,
		    	'status'			=> '204 No Content',
	    	];
	    }

		$path = CommonHelpers::isWindows() ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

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

    public static function getValues() {

	    // notes we should include some sort of mapping as to what fields use these values

	    return [
			'mapping' => self::PICKLIST_MAPPING,
			'picklist' => config('values')
		];
	}

}
