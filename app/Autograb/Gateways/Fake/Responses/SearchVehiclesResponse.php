<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class SearchVehiclesResponse extends AutograbResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        return $this->isFacetsSearchRequest();
    }

    public function data(): array
    {
        $make = $this->getQueryParam('make') ?? 'Toyota';
        $model = $this->getQueryParam('model') ?? 'Hilux';
        $badge = $this->getQueryParam('badge') ?? 'SR5';
        $year = $this->getQueryParam('year');

        $vehicles = [
            [
                'id' => '5655899674771456',
                'region' => 'au',
                'title' => "2017 {$make} {$model} {$badge} Auto 4x4 Double Cab",
                'year' => '2017',
                'make' => $make,
                'model' => $model,
                'badge' => $badge,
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
                'options' => [],
            ],
            [
                'id' => '6033133967245312',
                'region' => 'au',
                'title' => "2018 {$make} {$model} {$badge} Auto 4x4 Double Cab",
                'year' => '2018',
                'make' => $make,
                'model' => $model,
                'badge' => $badge,
                'series' => 'GUN126R',
                'model_year' => 'MY18',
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
                'options' => [],
            ],
            [
                'id' => '6563011892346880',
                'region' => 'au',
                'title' => "2019 {$make} {$model} {$badge} Auto 4x4 Double Cab",
                'year' => '2019',
                'make' => $make,
                'model' => $model,
                'badge' => $badge,
                'series' => 'GUN126R',
                'model_year' => 'MY19',
                'release_month' => 8,
                'release_year' => 2018,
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
                'options' => [],
            ],
        ];

        if ($year) {
            $vehicles = array_values(array_filter($vehicles, fn (array $v) => $v['year'] === $year));
        }

        return [
            'success' => true,
            'vehicles' => $vehicles,
            'total' => count($vehicles),
        ];
    }
}
