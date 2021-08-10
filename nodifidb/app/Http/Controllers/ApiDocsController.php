<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use App\Models\Application\Kind;

class ApiDocsController extends Controller
{
	const DATA_PATH_WINDOWS = 'Resources\Views\Api-Docs\Resources';
	const DATA_PATH_LINUX 	= 'resources/views/api-docs/resources';

	private static $PATH;
	private static $MENU;
	private static $RESOURCES;
	private static $PICKLIST;
	private static $PICKLIST_MAPPING;
	private static $SERVICES_FIELDS;

	public function __construct()
	{
		self::$PATH             = config('api.docs.path');
		self::$MENU             = config('api.docs.menu');
		self::$RESOURCES        = config('api.docs.resources');
		self::$PICKLIST         = config('values');
		self::$PICKLIST_MAPPING = config('api.docs.picklist-mapping');
		self::$SERVICES_FIELDS  = config('api.docs.services-fields');
	}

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
		    'menu' 			=> $this->getMenuWithClass(self::$MENU, $page),
		    'path' 			=> self::$PATH,
		    'page' 			=> 'api-docs.pages.'.$page,
		    'next-page'		=> self::getNextPage($page),
		    'prev-page'		=> self::getPrevPage($page),
		    'values'		=> self::getValues(),
			'tenant-url'	=> URL::to('/'),
			'api-url'		=> URL::to('/api/'.config('api.version')),
	    ];

	    $data['resource'] = $this->getResourceForPage($page);

		// specific use for kinds resource as the scope of this is vast
		if ($data['resource']) {
			if ($data['resource']['plural'] == 'kinds') {
				$kinds = $this->getKinds();
				$data['kinds'] = $this->buildTree($kinds, []);
			}

		    if ($data['resource']['build-examples']) {
			    $data['examples'] = $this->getExamples($page, $data['resource']['build-examples']);
		    }
	    }

        return view("api-docs.index", compact(['data']));
    }

	private function getKinds()
	{
		return Kind::orderByRaw('CONVERT(id, UNSIGNED) asc')->get()->toArray();
	}

	private function buildTree(array $elements, array $branch, $parentKindId=null)
	{
        // group elements by parents if it does not comes on the parameters
        if (empty($branch)) {
            $branch = array();

            foreach ($elements as $element) {
                $branch[$element["parent_kind_id"]][$element["id"]] = $element;
            }
        }

		$mark_up = '';

        // echo the childs referenced by the parentId parameter
        if (isset($branch[$parentKindId])) {
            $mark_up .= "<ul>";

            foreach ($branch[$parentKindId] as $keyBranch => $itemBranch) {
				if(!isset($itemBranch['parent_kind_id'])) {
					$mark_up .= "<strong>".$itemBranch['name']." Kinds</strong>";
					$mark_up .= "<li><span class='kind-id-label'>id: </span><span class='kind-id-value'>".$itemBranch['id']."</span> | <span class='kind-name-label'>name: </span><span class='kind-name-value'>".$itemBranch['name']."</span>";
				} else {
					$mark_up .= "<li><span class='kind-id-label'>id: </span><span class='kind-id-value'>".$itemBranch['id']."</span> | <span class='kind-name-label'>name: </span><span class='kind-name-value'>".$itemBranch['name']."</span>";
				}
                $mark_up .= $this->buildTree($elements, $branch, $itemBranch["id"]); // iterate with the actual Id to check if this record have childs
                $mark_up .= "</li>";
            }

            $mark_up .= "</ul>";
        }

		return $mark_up;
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

		$resources = collect(self::$RESOURCES);

		return $resources->where('page', $page)->first();
    }

    /*
	*
	* helpers - menu items and pages
	*
	*/

    public static function getMenuItemForPage($page) {

	    $blockIndex = 0;

	    $menu = self::$MENU;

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

	    $menu = self::$MENU;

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

	    $menu = self::$MENU;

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
			'mapping' 		  => self::$PICKLIST_MAPPING,
			'picklist' 		  => self::$PICKLIST,
			'services-fields' => self::$SERVICES_FIELDS,
		];
	}

}
