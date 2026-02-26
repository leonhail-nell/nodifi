<?php

declare(strict_types=1);

namespace App\Autograb\Resources;

use App\Autograb\Data\ValuationPredictionData;
use App\Autograb\Data\VehicleData;
use App\Autograb\Data\VehiclePhotoData;
use App\Autograb\Exceptions\AutograbException;
use App\Autograb\Requests\GetVehicleByRegoRequest;
use App\Autograb\Requests\GetVehicleByVinRequest;
use App\Autograb\Requests\GetVehiclePhotosRequest;
use App\Autograb\Requests\GetVehicleRequest;
use App\Autograb\Requests\SearchVehiclesRequest;
use App\Autograb\Requests\ValuationPredictRequest;
use Saloon\Http\BaseResource;
use Saloon\Http\Request;
use Saloon\Http\Response as SaloonResponse;

class Vehicles extends BaseResource
{
    /** @return VehicleData[] */
    public function search(
        string $region = 'au',
        ?string $make = null,
        ?string $model = null,
        ?string $badge = null,
        ?string $series = null,
        ?string $year = null,
        ?string $transmission = null,
        ?string $body = null,
        ?string $bodyStyle = null,
        ?string $fuel = null,
        ?string $engine = null,
        ?string $wheelbase = null,
    ): array {
        $response = $this->request(new SearchVehiclesRequest(
            region: $region,
            make: $make,
            model: $model,
            badge: $badge,
            series: $series,
            year: $year,
            transmission: $transmission,
            body: $body,
            bodyStyle: $bodyStyle,
            fuel: $fuel,
            engine: $engine,
            wheelbase: $wheelbase,
        ));

        return array_map(
            fn (array $vehicle) => VehicleData::from($vehicle),
            $response->json('vehicles') ?? [],
        );
    }

    public function get(string $vehicleId): VehicleData
    {
        return VehicleData::from(
            $this->request(new GetVehicleRequest(vehicleId: $vehicleId))->json('vehicle'),
        );
    }

    public function getByVin(string $vin): VehicleData
    {
        return VehicleData::from(
            $this->request(new GetVehicleByVinRequest(vin: $vin))->json('vehicle'),
        );
    }

    public function getByRego(string $rego, string $state): VehicleData
    {
        return VehicleData::from(
            $this->request(new GetVehicleByRegoRequest(rego: $rego, state: $state))->json('vehicle'),
        );
    }

    public function valuate(
        string $vehicleId,
        string $region = 'au',
        ?int $kms = null,
        ?int $conditionScore = null,
        ?string $state = null,
        ?string $stateForPricing = null,
        ?string $vin = null,
        ?string $rego = null,
        ?float $rrpAdjustment = null,
        ?float $rrpOverwrite = null,
    ): ValuationPredictionData {
        $response = $this->request(new ValuationPredictRequest(
            vehicleId: $vehicleId,
            region: $region,
            kms: $kms,
            conditionScore: $conditionScore,
            state: $state,
            stateForPricing: $stateForPricing,
            vin: $vin,
            rego: $rego,
            rrpAdjustment: $rrpAdjustment,
            rrpOverwrite: $rrpOverwrite,
        ));

        $prediction = $response->json('prediction');
        $prediction['rrp'] = $response->json('rrp');

        return ValuationPredictionData::from($prediction);
    }

    public function photos(string $vehicleId, string $region = 'au'): VehiclePhotoData
    {
        $response = $this->request(new GetVehiclePhotosRequest(
            vehicleId: $vehicleId,
            region: $region,
        ));

        $images = collect($response->json('images') ?? [])
            ->filter(fn (array $image) => in_array($image['match_confidence'] ?? null, ['high', 'medium']))
            ->sortBy([
                fn (array $image) => $image['match_confidence'] === 'high' ? 0 : 1,
                fn (array $image) => ($image['type'] ?? null) === 'stock' ? 0 : 1,
            ])
            ->first();

        return VehiclePhotoData::from(['url' => $images['url'] ?? null]);
    }

    private function request(Request $request): SaloonResponse
    {
        $response = $this->connector->send($request);

        throw_if(
            $response->serverError(),
            AutograbException::failed($response->body())
        );

        if ($response->json('error')) {
            throw AutograbException::tooManyVehicles();
        }

        return $response;
    }
}
