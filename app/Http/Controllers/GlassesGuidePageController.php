<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Api\Proxies\Nodifi\GlassesGuideController;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class GlassesGuidePageController extends Controller
{
    public function __construct(private GlassesGuideController $controller)
    {
        $this->controller = $controller;
     }

    public function index(Request $request, GlassesGuideController $controller)
    {
        $data = $request->validate([
            'year' => 'sometimes',
            'manufacturer' => 'sometimes',
            'model' => 'sometimes',
            'variant' => 'sometimes',
            'nvic' => 'sometimes',
            'actual-km' => 'sometimes',
            'average-km' => 'sometimes',
        ]);

        $years = Cache::store('file')->remember('glasses-guide.years', 8600, fn () => $this->getYears());
        $selectedYear = $years->first(fn ($item) => $item['value'] === data_get($data, 'year'));

        $manufacturers = Cache::store('file')->remember(vsprintf('glasses-guide.manufacturers.%s', [data_get($data, 'year')]), 8600, function () use ($data) {
            return $this->getManufacturers(data_get($data, 'year'));
        });

        $selectedManufacturer = $manufacturers->first(fn ($item) => $item['id'] === data_get($data, 'manufacturer'));

        $models = Cache::store('file')->remember(vsprintf('glasses-guide.models.%s.%s', [data_get($data, 'year'), data_get($data, 'manufacturer')]), 8600, function () use ($data) {
            return $this->getModels(data_get($data, 'year'), data_get($data, 'manufacturer'));
        });

        $selectedModel = $models->first(fn ($item) => $item['id'] === data_get($data, 'model'));

        $variants = Cache::store('file')->remember(vsprintf('glasses-guide.variants.%s.%s.%s', [data_get($data, 'year'), data_get($data, 'manufacturer'), data_get($data, 'model')]), 8600, function () use ($data) {
            return $this->getVariants(data_get($data, 'year'), data_get($data, 'manufacturer'), data_get($data, 'model'));
        });

        $selectedVariant = $variants->first(fn ($item) => $item['value'] === data_get($data, 'variant'));

        $autoDetails = Cache::store('file')->remember(vsprintf('glasses-guide.autoDetails.%s.%s.%s.%s', [data_get($data, 'year'), data_get($data, 'manufacturer'), data_get($data, 'model'), data_get($data, 'variant')]), 8600, function () use ($data) {
            return $this->getAutoDetails(data_get($data, 'year'), data_get($data, 'manufacturer'), data_get($data, 'model'), data_get($data, 'variant'));
        });

        $selectedVehicle = $autoDetails->first(fn ($item) => $item['nvic-cur'] === data_get($data, 'nvic'));

        return Inertia::render('GlassesGuide/IndexPage', [
            'selectedYear' => $selectedYear,
            'selectedManufacturer' => $selectedManufacturer,
            'selectedModel' => $selectedModel,
            'selectedVariant' => $selectedVariant,
            'selectedVehicle' => $selectedVehicle,
            'years' => $this->getYears(),
            'manufacturers' => $manufacturers,
            'models' => $models,
            'variants' => $variants,
            'autoDetails' => $autoDetails,
            'kmAdjustment' => Inertia::lazy(function () use ($data) {
                return $this->getKmAdjustment(data_get($data, 'actual-km'), data_get($data, 'average-km'), data_get($data, 'nvic'));
            }),
            'vehicleSpecification' => Inertia::lazy(function () use ($data) {
                return $this->getAutoDetailsSpecification(data_get($data, 'nvic'));
            }),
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
