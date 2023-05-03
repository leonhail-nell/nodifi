<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Api\Proxies\Nodifi\GlassesGuideController;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Inertia\Inertia;

class GlassGuidePageController
{
    public function __construct(private GlassesGuideController $controller)
    {
        $this->controller = $controller;
     }

    public function __invoke(GlassGuidePageRequest $request)
    {
        return Inertia::render('GlassGuidePage', [
            'years' => $this->getYears(),
            'manufacturers' => Inertia::lazy(fn () => $this->getManufacturers($request->year)),
            'models' => Inertia::lazy(fn () => $this->getModels($request->year, $request->manufacturer)),
            'variants' => Inertia::lazy(fn () => $this->getVariants($request->year, $request->manufacturer, $request->model)),
            'autoDetails' => Inertia::lazy(fn () => $this->getAutoDetails($request->year, $request->manufacturer, $request->model, $request->variant)),
            'kmAdjustment' => Inertia::lazy(fn () => $this->getKmAdjustment($request->actualkm, $request->averagekm, $request->nvic)),
            'vehicleSpecification' => Inertia::lazy(fn () => $this->getAutoDetailsSpecification($request->nvic)),
        ]);
    }

    private function getYears(): SupportCollection
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => ['end-point' => 'GetListOfYears', 'params' => ['model-type-code' => 'A']],
                ],
                'type' => 'glasses-guides',
            ],
        ]);
        $res = $this->controller->run($req);

        return collect($res['data']['attributes']['output'])->map(function ($item, $index) {
            return [
                'id' => $index,
                'value' => $item,
            ];
        });
    }

    private function getManufacturers(?string $year): SupportCollection
    {
        if (! $year) {
            return collect();
        }

        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetListOfMakesYearFromTo',
                        'params' => [
                            'model-type-code' => 'A',
                            'year-from' => $year,
                            'year-to' => $year,
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ],
        ]);
        $res = $this->controller->run($req);

        return collect($res['data']['attributes']['output'])->map(function ($item) {
            return [
                'id' => $item['id'],
                'value' => $item['name'],
            ];
        });
    }

    private function getModels(?string $year, ?string $manufacturer): SupportCollection
    {
        if (! $year || ! $manufacturer) {
            return collect();
        }

        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetListOfModelsYearFromTo',
                        'params' => [
                            'model-type-code' => 'A',
                            'manufacturer-code' => $manufacturer,
                            'year-from' => $year,
                            'year-to' => $year,
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ],
        ]);
        $res = $this->controller->run($req);

        return collect($res['data']['attributes']['output'])->map(function ($item) {
            return [
                'id' => $item['id'],
                'value' => $item['name'],
            ];
        });
    }

    private function getVariants(?string $year, ?string $manufacturer, ?string $model): SupportCollection
    {
        if (! $year || ! $manufacturer || ! $model) {
            return collect();
        }

        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetListOfVariants',
                        'params' => [
                            'family-code' => $model,
                            'manufacturer-code' => $manufacturer,
                            'model-type-code' => 'A',
                            'year-create' => $year,
                            'year-from' => $year,
                            'year-to' => $year,
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ],
        ]);
        $res = $this->controller->run($req);

        return collect($res['data']['attributes']['output'])->map(function ($item) {
            return [
                'id' => $item['id'],
                'value' => $item['name'],
            ];
        });
    }

    private function getAutoDetails(?string $year, ?string $manufacturer, ?string $model, ?string $variant): SupportCollection
    {
        if (! $year || ! $manufacturer || ! $model) {
            return collect();
        }

        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetAutoDetailsSpeByMake',
                        'params' => [
                            'model' => $model,
                            'make' => $manufacturer,
                            'model-type-code' => 'A',
                            'year-create' => $year,
                            'variant-name' => $variant,
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ],
        ]);
        $res = $this->controller->run($req);

        return collect($res['data']['attributes']['output']);
    }

    private function getKmAdjustment($actualKm, $averageKm, $nvic)
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetKilometerAdjustment',
                        'params' => [
                            'actual-km' => $actualKm,
                            'average-km' => $averageKm,
                            'model-type-code' => 'A',
                            'nvic' => $nvic,
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ],
        ]);
        $res = $this->controller->run($req);
        $kmAdjustment = $res['data']['attributes']['output'];

        return $kmAdjustment;
    }

    private function getAutoDetailsSpecification($nvic)
    {
        $req = Request::create('', '', [
            'data' => [
                'attributes' => [
                    'input' => [
                        'end-point' => 'GetAutoDetailsSpecification',
                        'params' => [
                            'nvic' => $nvic,
                        ],
                    ],
                ],
                'type' => 'glasses-guides',
            ],
        ]);
        $res = $this->controller->run($req);
        $specification = $res['data']['attributes']['output'];

        return $specification;
    }
}
