<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiDocsController extends Controller
{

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
		    'path' => "/api/docs/v1",
		    'page' => 'api-docs.pages.'.$page,
	    ];

	    if (substr($page, 0, 9) == 'resource-') {

		    $data['examples'] = $this->getExamples($page);
		    $data['resource'] = $this->getResourceForPage($page);
	    }

        return view("api-docs.index", compact(['data']));
    }
    protected function getResourceForPage($page) {

	    $resources = self::RESOURCES;

	    foreach($resources as $resource) {
		    if ($resource['page'] == $page) {
			    return $resource;
		    }
	    }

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

}
