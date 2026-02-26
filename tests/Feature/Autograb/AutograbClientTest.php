<?php

declare(strict_types=1);

use App\Autograb\Autograb;
use App\Autograb\Data\FacetItemData;
use App\Autograb\Data\ValuationPredictionData;
use App\Autograb\Data\VehicleData;
use App\Autograb\Data\VehiclePhotoData;
use App\Autograb\Exceptions\AutograbException;
use App\Autograb\Requests\GetFacetsRequest;
use App\Autograb\Requests\GetVehicleByRegoRequest;
use App\Autograb\Requests\GetVehicleByVinRequest;
use App\Autograb\Requests\GetVehiclePhotosRequest;
use App\Autograb\Requests\GetVehicleRequest;
use App\Autograb\Requests\SearchVehiclesRequest;
use App\Autograb\Requests\ValuationPredictRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TestCase;

uses(TestCase::class);

describe(Autograb::class, function () {
    it('can get facets for makes', function () {
        Saloon::fake([
            GetFacetsRequest::class => MockResponse::fixture('autograb/get-facets-makes'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $facets = $autograb->facets()->get(facet: 'make');

        expect($facets)->toBeArray()->toHaveCount(5);
        expect($facets[0])->toBeInstanceOf(FacetItemData::class);
        expect($facets[0]->value)->toBe('Abarth');
        expect($facets[0]->count)->toBe(47);
        expect($facets[2]->value)->toBe('Alfa Romeo');
        expect($facets[2]->count)->toBe(713);
    });

    it('can get facets for models filtered by make', function () {
        Saloon::fake([
            GetFacetsRequest::class => MockResponse::fixture('autograb/get-facets-models'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $facets = $autograb->facets()->get(facet: 'model', make: 'Toyota');

        expect($facets)->toBeArray()->toHaveCount(3);
        expect($facets[0])->toBeInstanceOf(FacetItemData::class);
        expect($facets[0]->value)->toBe('4Runner');
        expect($facets[0]->count)->toBe(41);
        expect($facets[1]->value)->toBe('86');
        expect($facets[1]->count)->toBe(72);
    });

    it('can get facets for badges filtered by make and model', function () {
        Saloon::fake([
            GetFacetsRequest::class => MockResponse::fixture('autograb/get-facets-badges'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $facets = $autograb->facets()->get(facet: 'badge', make: 'Toyota', model: 'Corolla');

        expect($facets)->toBeArray()->toHaveCount(6);
        expect($facets[0]->value)->toBe('SE Ltd');
        expect($facets[0]->count)->toBe(6);
        expect($facets[2]->value)->toBe('Sprint');
        expect($facets[2]->count)->toBe(3);
    });

    it('can search vehicles', function () {
        Saloon::fake([
            SearchVehiclesRequest::class => MockResponse::fixture('autograb/search-vehicles'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $vehicles = $autograb->vehicles()->search(region: 'nz', make: 'Toyota', model: 'Corolla', badge: 'Sprint');

        expect($vehicles)->toBeArray()->toHaveCount(3);
        expect($vehicles[0])->toBeInstanceOf(VehicleData::class);
        expect($vehicles[0]->id)->toBe('5364630897557504');
        expect($vehicles[0]->title)->toBe('1997 Toyota Corolla Sprint Manual');
        expect($vehicles[0]->year)->toBe('1997');
        expect($vehicles[0]->make)->toBe('Toyota');
        expect($vehicles[0]->model)->toBe('Corolla');
        expect($vehicles[0]->badge)->toBe('Sprint');
        expect($vehicles[0]->bodyType)->toBe('Hatchback');
        expect($vehicles[0]->transmission)->toBe('Manual');
        expect($vehicles[0]->fuelType)->toBe('Petrol');
        expect($vehicles[0]->driveType)->toBe('Front Wheel Drive');
        expect($vehicles[0]->numDoors)->toBe(5);
        expect($vehicles[0]->numSeats)->toBe(5);
        expect($vehicles[0]->capacityCc)->toBe(1587);
    });

    it('throws when too many vehicles returned', function () {
        Saloon::fake([
            SearchVehiclesRequest::class => MockResponse::fixture('autograb/search-vehicles-too-many'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $autograb->vehicles()->search(region: 'au');
    })->throws(AutograbException::class, 'Too many vehicles');

    it('can get a vehicle by VIN', function () {
        Saloon::fake([
            GetVehicleByVinRequest::class => MockResponse::fixture('autograb/get-vehicle-by-vin'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $vehicle = $autograb->vehicles()->getByVin('5YJ3E1EA1MF000001');

        expect($vehicle)->toBeInstanceOf(VehicleData::class);
        expect($vehicle->id)->toBe('4568590518845440');
        expect($vehicle->region)->toBe('au');
        expect($vehicle->title)->toBe('2021 Tesla Model 3 Rear-Wheel Drive Auto');
        expect($vehicle->year)->toBe('2021');
        expect($vehicle->make)->toBe('Tesla');
        expect($vehicle->model)->toBe('Model 3');
        expect($vehicle->badge)->toBe('Rear-Wheel Drive');
        expect($vehicle->series)->toBeNull();
        expect($vehicle->bodyType)->toBe('Sedan');
        expect($vehicle->fuel)->toBe('Electric');
        expect($vehicle->driveType)->toBe('Rear Wheel Drive');
        expect($vehicle->numCylinders)->toBeNull();
        expect($vehicle->capacityCc)->toBeNull();
        expect($vehicle->options)->toHaveCount(3);
    });

    it('can get a vehicle by registration', function () {
        Saloon::fake([
            GetVehicleByRegoRequest::class => MockResponse::fixture('autograb/get-vehicle-by-rego'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $vehicle = $autograb->vehicles()->getByRego('ABC123', 'NSW');

        expect($vehicle)->toBeInstanceOf(VehicleData::class);
        expect($vehicle->id)->toBe('5655899674771456');
        expect($vehicle->region)->toBe('au');
        expect($vehicle->title)->toBe('2017 Toyota Hilux SR5 Auto 4x4 Double Cab');
        expect($vehicle->make)->toBe('Toyota');
        expect($vehicle->model)->toBe('Hilux');
        expect($vehicle->badge)->toBe('SR5');
        expect($vehicle->series)->toBe('GUN126R');
        expect($vehicle->numCylinders)->toBe(4);
        expect($vehicle->capacityCc)->toBe(2755);
    });

    it('can get a vehicle by id', function () {
        Saloon::fake([
            GetVehicleRequest::class => MockResponse::fixture('autograb/get-vehicle'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $vehicle = $autograb->vehicles()->get('5655899674771456');

        expect($vehicle)->toBeInstanceOf(VehicleData::class);
        expect($vehicle->id)->toBe('5655899674771456');
        expect($vehicle->region)->toBe('au');
        expect($vehicle->title)->toBe('2017 Toyota Hilux SR5 Auto 4x4 Double Cab');
        expect($vehicle->year)->toBe('2017');
        expect($vehicle->make)->toBe('Toyota');
        expect($vehicle->model)->toBe('Hilux');
        expect($vehicle->badge)->toBe('SR5');
        expect($vehicle->series)->toBe('GUN126R');
        expect($vehicle->modelYear)->toBe('MY17');
        expect($vehicle->releaseMonth)->toBe(7);
        expect($vehicle->releaseYear)->toBe(2015);
        expect($vehicle->bodyType)->toBe('Utility');
        expect($vehicle->bodyConfig)->toBe('Dual Cab');
        expect($vehicle->transmission)->toBe('Sports Automatic');
        expect($vehicle->transmissionType)->toBe('Automatic');
        expect($vehicle->fuel)->toBe('Diesel');
        expect($vehicle->fuelType)->toBe('Diesel');
        expect($vehicle->driveType)->toBe('Four Wheel Drive');
        expect($vehicle->numDoors)->toBe(4);
        expect($vehicle->numSeats)->toBe(5);
        expect($vehicle->numGears)->toBe(6);
        expect($vehicle->numCylinders)->toBe(4);
        expect($vehicle->capacityCc)->toBe(2755);
        expect($vehicle->powerKw)->toBe(130);
        expect($vehicle->torqueNm)->toBe(450);
        expect($vehicle->range)->toBe(1127);
        expect($vehicle->rrp)->toBe(65000.00);
    });

    it('can get photos for a vehicle', function () {
        Saloon::fake([
            GetVehiclePhotosRequest::class => MockResponse::fixture('autograb/get-vehicle-photos'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $photo = $autograb->vehicles()->photos('5655899674771456');

        expect($photo)->toBeInstanceOf(VehiclePhotoData::class);
        expect($photo->url)->toBe('https://images.autograb.com.au/vehicles/stock/toyota-hilux-sr5-2017-high.jpg');
    });

    it('can valuate a vehicle', function () {
        Saloon::fake([
            ValuationPredictRequest::class => MockResponse::fixture('autograb/valuation-predict'),
        ]);

        /** @var Autograb $autograb */
        $autograb = app(Autograb::class);
        $prediction = $autograb->vehicles()->valuate(vehicleId: '5655899674771456', kms: 85000);

        expect($prediction)->toBeInstanceOf(ValuationPredictionData::class);
        expect($prediction->id)->toBe('val_abc123');
        expect($prediction->vehicleId)->toBe('5655899674771456');
        expect($prediction->kms)->toBe(85000);
        expect($prediction->price)->toBe(32500.00);
        expect($prediction->score)->toBe(0.92);
        expect($prediction->retailPrice)->toBe(35000.00);
        expect($prediction->tradePrice)->toBe(30000.00);
        expect($prediction->adjustment)->toBeNull();
        expect($prediction->rrp)->toBe(65000.00);
    });
});
