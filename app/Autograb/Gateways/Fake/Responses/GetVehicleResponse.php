<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class GetVehicleResponse extends AutograbResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        return $this->isVehicleRequest();
    }

    public function data(): array
    {
        $vehicleId = $this->getVehicleIdFromUrl() ?? '5655899674771456';

        return [
            'vehicle' => [
                'id' => $vehicleId,
                'region' => 'au',
                'title' => '2017 Toyota Hilux SR5 Auto 4x4 Double Cab',
                'year' => '2017',
                'make' => 'Toyota',
                'model' => 'Hilux',
                'badge' => 'SR5',
                'series' => 'GUN126R',
                'model_year' => 'MY17',
                'release_month' => 7,
                'release_year' => 2015,
                'body_type' => 'Utility',
                'body_config' => 'Dual Cab',
                'transmission' => 'Sports Automatic',
                'transmission_type' => 'Automatic',
                'wheelbase' => null,
                'wheelbase_type' => null,
                'fuel' => 'Diesel',
                'fuel_type' => 'Diesel',
                'engine' => 'Piston',
                'engine_type' => 'Piston',
                'drive' => '4x4 Dual Range',
                'drive_type' => 'Four Wheel Drive',
                'num_doors' => 4,
                'num_seats' => 5,
                'num_gears' => 6,
                'num_cylinders' => 4,
                'capacity_cc' => 2755,
                'power_kw' => 130,
                'torque_nm' => 450,
                'range' => 1127,
                'rrp' => 65000.00,
                'options' => [],
            ],
            'success' => true,
        ];
    }
}
