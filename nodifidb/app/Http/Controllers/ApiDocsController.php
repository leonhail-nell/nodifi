<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiDocsController extends Controller
{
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
		    'resource' => $this->getResource()
	    ];
	    
        return view("api-docs.index", compact(['data']));
    }
    protected function getResource() {
	    
	    return [
/*
		    'name' => 'addresses',
		    'requests' => [
			    // get this auto from json doc
			    [
				    'method' => 'post',
				    'endpoint' => 'addresses'
			    	'json' => 'file path here',
			    ]
		    ],
		    'relationships' => [
			    // get this auto from json doc
		    ],
*/
	    ];
    }
}
