<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Api\Proxies\Nodifi\GlassesGuideController;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GlassesGuidePageController extends Controller {
    public function index(Request $request, GlassesGuideController $controller)
    {
        return Inertia::render('GlassesGuide/IndexPage', [
            'years' => $this->getYears($controller),
            'manufacturers' => Inertia::lazy(function () use ($controller, $request) {
                return $this->getManufacturers($request, $controller);
            }),
            'models' => Inertia::lazy(function () use ($controller, $request) {
                return $this->getModels($request, $controller);
            }),
            'variants' => Inertia::lazy(function () use ($controller, $request) {
                return $this->getVariants($request, $controller);
            }),
            'autoDetails' => Inertia::lazy(function () use ($controller, $request) {
                return $this->getAutoDetails($request, $controller);
            }),
            'kmAdjustment' => Inertia::lazy(function () use ($controller, $request) {
                return $this->getKmAdjustment($request, $controller);
            }),
        ]);
    }

    private function getYears(GlassesGuideController $controller)
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => ['end-point' => 'GetListOfYears', 'params' => ['model-type-code' => 'A']]
                ],
                'type' => 'glasses-guides',
            ]
        ]);
        $res = $controller->run($req);
        return $res['data']['attributes']['output'];
    }

    private function getManufacturers(Request $request, GlassesGuideController $controller)
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetListOfMakesYearFromTo',
                        'params' => [
                            'model-type-code' => 'A',
                            'year-from' => $request->input('year'),
                            'year-to' => $request->input('year')
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ]
        ]);
        $res = $controller->run($req);
        $manufacturers = $res['data']['attributes']['output'];
        return $manufacturers;
    }

    private function getModels(Request $request, GlassesGuideController $controller)
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetListOfModelsYearFromTo',
                        'params' => [
                            'model-type-code' => 'A',
                            'manufacturer-code' => $request->input('manufacturer'),
                            'year-from' => $request->input('year'),
                            'year-to' => $request->input('year')
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ]
        ]);
        $res = $controller->run($req);
        $models = $res['data']['attributes']['output'];
        return $models;
    }

    private function getVariants(Request $request, GlassesGuideController $controller)
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetListOfVariants',
                        'params' => [
                            'family-code' => $request->input('model'),
                            'manufacturer-code' => $request->input('manufacturer'),
                            'model-type-code' => 'A',
                            'year-create' => $request->input('year'),
                            'year-from' => $request->input('year'),
                            'year-to' => $request->input('year'),
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ]
        ]);
        $res = $controller->run($req);
        $variants = $res['data']['attributes']['output'];
        return $variants;
    }

    private function getAutoDetails(Request $request, GlassesGuideController $controller)
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetAutoDetailsSpeByMake',
                        'params' => [
                            'model' => $request->input('model'),
                            'make' => $request->input('manufacturer'),
                            'model-type-code' => 'A',
                            'year-create' => $request->input('year'),
                            'variant-name' => $request->input('variantName') ?? null
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ]
        ]);
        $res = $controller->run($req);
        $autoDetails = $res['data']['attributes']['output'];
        return $autoDetails;
    }

    private function getKmAdjustment(Request $request, GlassesGuideController $controller)
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetKilometerAdjustment',
                        'params' => [
                            'actual-km' => $request->input('actual-km'),
                            'average-km' => $request->input('average-km'),
                            'model-type-code' => 'A',
                            'nvic' => $request->input('nvic'),
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ]
        ]);
        $res = $controller->run($req);
        $kmAdjustment = $res['data']['attributes']['output'];
        return $kmAdjustment;
    }
}
