<?php

namespace App\Http\Controllers;

use App\Http\Helpers\CommonHelpers;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class ApiDocsController extends Controller
{
    const DATA_PATH_WINDOWS = 'Resources\Views\Api-Docs\Resources';
    const DATA_PATH_LINUX = 'resources/views/api-docs/resources';

    private static $PATH;
    private static $MENU;
    private static $RESOURCES;
    private static $PICKLIST;
    private static $PICKLIST_MAPPING;
    private static $SERVICES_FIELDS;

    public function __construct()
    {
        self::$PATH = config('api.docs.path');
        self::$MENU = config('api.docs.menu');
        self::$RESOURCES = config('api.docs.resources');
        self::$PICKLIST = config('values');
        self::$PICKLIST_MAPPING = config('api.docs.picklist-mapping');
        self::$SERVICES_FIELDS = config('api.docs.services-fields');
    }

    /**
     * Show the docs.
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
            'menu' 			                => $this->getMenuWithClass(self::$MENU, $page),
            'path' 			                => self::$PATH,
            'page' 			                => 'api-docs.pages.'.$page,
            'next-page'		                => self::getNextPage($page),
            'prev-page'		                => self::getPrevPage($page),
            'values'		                => self::getValues(),
            'reference-resource-values'		=> self::getReferenceResourceValues(),
            'tenant-url'	                => URL::to('/'),
            'api-url'		                => URL::to('/api/'.config('api.version')),
        ];

        $data['resource'] = $this->getResourceForPage($page);

        if ($data['resource']) {
            if ($data['resource']['build-examples']) {
                $data['examples'] = $this->getExamples($page, $data['resource']['build-examples']);
            }
            $data['resource']['auto-set-fields'] = $this->getAutoSetFields($page);
        }

        return view('api-docs.index', compact(['data']));
    }

    protected function getMenuWithClass($menu, $page)
    {
        foreach ($menu as &$menuBlock) {
            $menuBlock = $this->getMenuBlock($menuBlock, $page);
        }

        return $menu;
    }

    protected function getMenuBlock($menuBlock, $page)
    {
        foreach ($menuBlock['items'] as &$menuItem) {
            if (isset($menuItem['url'])) {
                if ($menuItem['url'] == $page) {
                    $menuItem['class'] = 'active';
                } else {
                    $menuItem['class'] = '';
                }
            } else {
                $menuItem = $this->getMenuBlock($menuItem, $page);
            }
        }

        return $menuBlock;
    }

    protected function getExamples($page, $keys)
    {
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

        foreach ($examples as &$example) {

            // get request json
            if ($example['request']) {
                $fullPath = base_path($path).'/'.$example['request'];

                $example['request'] = file_get_contents($fullPath);
            }

            // get response json

            if ($example['response']) {
                $fullPath = base_path($path).'/'.$example['response'];

                $example['response'] = file_get_contents($fullPath);
            }
        }

        //$json = json_decode($jsonContents, true);

        return $examples;
    }

    protected function getResourceForPage($page)
    {
        $resources = collect(self::$RESOURCES);

        return $resources->where('page', $page)->first();
    }
    
    /**
     * NOTE: we can update this method whenever we'll have another auto set field values in other resources.
     */
    protected function getAutoSetFields(string $page): array
    {
        switch($page){
            case 'resource-applications':
                return [
                    [
                        'field-name' => 'guid',
                        'value' => 'e89082c4-6297-4f49-ae14-dd8b2b61aa5d',
                        'when' => 'Upon creation but <strong>CANNOT BE</strong> editted in all application process.'
                    ],
                    [
                        'field-name' => 'status',
                        'value' => ApplicationStatus::draft()->value,
                        'when' => 'Upon creation but <strong>CAN BE</strong> editted throughout the application process.'
                    ],
                    [
                        'field-name' => 'stage',
                        'value' => ApplicationStage::active()->value,
                        'when' => 'Upon creation but <strong>CAN BE</strong> editted throughout the application process.'
                    ]
                ];
                break;
            default:
                return [];
                break;
                
        }
    }

    /*
     *
     * helpers - menu items and pages
     *
     */

    public static function getMenuItemForPage($page)
    {
        $blockIndex = 0;

        $menu = self::$MENU;

        foreach ($menu as $menuBlock) {
            $itemIndex = 0;

            foreach ($menuBlock['items'] as $menuItem) {
                if (isset($menuItem['url'])) {
                    if ($page == $menuItem['url']) {
                        return [
                                'block-index' => $blockIndex,
                                'item-index' => $itemIndex,
                                ];
                    }
                } else {
                    $subItemIndex = 0;

                    foreach ($menuItem['items'] as $subItem) {
                        if ($page == $subItem['url']) {
                            return [
                                    'block-index' => $blockIndex,
                                    'item-index' => $itemIndex,
                                    'sub-item-index' => $subItemIndex,
                                    ];
                        }
                        $subItemIndex++;
                    }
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
    public static function getNextPage($page)
    {
        $menu = self::$MENU;

        $menuItem = self::getMenuItemForPage($page);

        $blockIndex = $menuItem['block-index'];
        $itemIndex = $menuItem['item-index'];
        $subItemIndex = $menuItem['sub-item-index'] ?? 0;

        if ($menuItem['item-index'] == count($menu[$blockIndex]['items']) - 1) {

            // is last item in block

            if ($menuItem['block-index'] == count($menu) - 1) {

                // is last item in last block

                return [
                        'url' => null,
                        'btn-class' => 'disabled',
                        ];
            } else {

                // get first item in next block

                if (isset($menu[$blockIndex + 1]['items'][0]['url'])) {
                    if (isset($menu[$blockIndex]['items'][$itemIndex]['items'][$subItemIndex + 1])) {
                        return [
                            'url' => $menu[$blockIndex]['items'][$itemIndex]['items'][$subItemIndex + 1]['url'],
                            'btn-class' => '',
                        ];
                    } else {
                        return [
                            'url' => $menu[$blockIndex + 1]['items'][0]['url'],
                            'btn-class' => '',
                        ];
                    }
                } else {
                    return [
                        'url' => $menu[$blockIndex + 1]['items'][0]['items'][0]['url'],
                        'btn-class' => '',
                    ];
                }
            }
        } else {

            // get next item in block

            if (isset($menu[$blockIndex]['items'][$itemIndex]['items'][$subItemIndex + 1])) {
                return [
                    'url' => $menu[$blockIndex]['items'][$itemIndex]['items'][$subItemIndex + 1]['url'],
                    'btn-class' => '',
                ];
            } else {
                if (isset($menu[$blockIndex]['items'][$itemIndex + 1]['items'])) {
                    return [
                        'url' => $menu[$blockIndex]['items'][$itemIndex + 1]['items'][0]['url'],
                        'btn-class' => '',
                    ];
                } else {
                    return [
                        'url' => $menu[$blockIndex]['items'][$itemIndex + 1]['url'],
                        'btn-class' => '',
                    ];
                }
            }
        }
    }

    public static function getPrevPage($page)
    {
        $menu = self::$MENU;

        $menuItem = self::getMenuItemForPage($page);

        $blockIndex = $menuItem['block-index'];
        $itemIndex = $menuItem['item-index'];
        $subItemIndex = $menuItem['sub-item-index'] ?? 0;

        if ($menuItem['item-index'] == 0) {

            // is first item in block

            if ($menuItem['block-index'] == 0) {

                // is first item in first block

                return [
                        'url' => null,
                        'btn-class' => 'disabled',
                        ];
            } else {

                // get last item in previous block

                if (isset($menu[$blockIndex]['items'][$itemIndex]['items']) && $subItemIndex != 0) {
                    return [
                        'url' => $menu[$blockIndex]['items'][$itemIndex]['items'][$subItemIndex - 1]['url'],
                        'btn-class' => '',
                    ];
                } else {
                    if (isset($menu[$blockIndex - 1]['items'][count($menu[$blockIndex - 1]['items']) - 1]['url'])) {
                        return [
                            'url' => $menu[$blockIndex - 1]['items'][count($menu[$blockIndex - 1]['items']) - 1]['url'],
                            'btn-class' => '',
                        ];
                    } else {
                        return [
                            'url' => $menu[$blockIndex - 1]['items'][0]['items'][count($menu[$blockIndex - 1]['items'][0]['items']) - 1]['url'],
                            'btn-class' => '',
                        ];
                    }
                }
            }
        } else {

            // get previous item in block
            if (isset($menu[$blockIndex]['items'][$itemIndex]['items']) && $subItemIndex != 0) {
                return [
                    'url' => $menu[$blockIndex]['items'][$itemIndex]['items'][$subItemIndex - 1]['url'],
                    'btn-class' => '',
                ];
            } else {
                if (isset($menu[$blockIndex]['items'][$itemIndex - 1]['items'])) {
                    return [
                        'url' => $menu[$blockIndex]['items'][$itemIndex - 1]['items'][count($menu[$blockIndex]['items'][$itemIndex - 1]['items']) - 1]['url'],
                        'btn-class' => '',
                    ];
                } else {
                    return [
                        'url' => $menu[$blockIndex]['items'][$itemIndex - 1]['url'],
                        'btn-class' => '',
                    ];
                }
            }
        }
    }

    public static function getValues()
    {
        return [
            'mapping' 		  => self::$PICKLIST_MAPPING,
            'picklist' 		  => DataHelpers::flattenToEndNodeArrays(self::$PICKLIST, '.'),
            'services-fields' => self::$SERVICES_FIELDS,
        ];
    }

    public static function getReferenceResourceValues()
    {
        return [
            'lenders'           => Resources::getModel('lenders')->get(),
            'lender-slugs'      => Resources::getModel('lender-quote-algorithms')->pluck('slug'),
        ];
    }
}
