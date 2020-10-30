<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiDocsController extends Controller
{
	
	const DATA_PATH_WINDOWS = 'resources\views\api-docs\resources';
	const DATA_PATH_LINUX 	= 'resources/views/api-docs/resources';
	
	
     /**
     * Show the docs
     *
     * @return Response
     */
    public function index()
    {
        return view('api-docs.index');
    }
    public function page($page)
    {
	    $data = [
		    'path' => "/api/docs/v1",
		    'page' => 'api-docs.pages.'.$page,
		    'examples' => $this->getExamples($page)
	    ];
	    
        return view("api-docs.index", compact(['data']));
    }
    protected function getResourceForPage($page) {
	    
	    $resources = [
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
	    ];
	    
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
			    'description' 		=> 'Creates an '.$resource['singular'].' record.',
		    	'request' 			=> $resource['plural'].'/post-request.json',
		    	'response' 			=> $resource['plural'].'/response-one.json',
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
	    	],
		    'get-one' =>
		    [
			    'id'				=> 'example-get-one',
				'method' 			=> 'Get',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Gets an '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> null,
		    	'response' 			=> $resource['plural'].'/response-one.json',
	    	],
		    'patch' =>
		    [
			    'id'				=> 'example-patch',
				'method' 			=> 'Patch',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Updates an '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> $resource['plural'].'/patch-request.json',
		    	'response' 			=> $resource['plural'].'/response-one.json',
	    	],
		    'delete' =>
		    [
			    'id'				=> 'example-delete',
				'method' 			=> 'Delete',
			    'endpoint-dynamic' 	=> $resource['plural'].'/{id}',
			    'endpoint' 			=> $resource['plural'].'/1',
			    'description' 		=> 'Deletes an '.$resource['singular'].' record specified by {id}.',
		    	'request' 			=> null,
		    	'response' 			=> $resource['plural'].'/response-one.json',
	    	],
	    ];
	    
	    
		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;
		
		foreach($examples as &$example) {
			
			// get request json
			
	        $fullPath = base_path($path)."/".$example['request'];
	        
		    $example['request'] = file_get_contents($fullPath);
		    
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
