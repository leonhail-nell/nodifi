<?php

declare(strict_types=1);

namespace App\Autograb\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class VehicleData extends Data
{
    public function __construct(
        public string $id,
        public string $region,
        public string $title,
        public string $year,
        public string $make,
        public string $model,
        public ?string $badge,
        public ?string $series,
        #[MapInputName('model_year')]
        public ?string $modelYear,
        #[MapInputName('release_month')]
        public ?int $releaseMonth,
        #[MapInputName('release_year')]
        public ?int $releaseYear,
        #[MapInputName('body_type')]
        public string $bodyType,
        #[MapInputName('body_config')]
        public ?string $bodyConfig,
        public string $transmission,
        #[MapInputName('transmission_type')]
        public string $transmissionType,
        public ?string $wheelbase,
        #[MapInputName('wheelbase_type')]
        public ?string $wheelbaseType,
        public string $fuel,
        #[MapInputName('fuel_type')]
        public string $fuelType,
        public string $engine,
        #[MapInputName('engine_type')]
        public string $engineType,
        public string $drive,
        #[MapInputName('drive_type')]
        public string $driveType,
        #[MapInputName('num_doors')]
        public ?int $numDoors,
        #[MapInputName('num_seats')]
        public ?int $numSeats,
        #[MapInputName('num_gears')]
        public ?int $numGears,
        #[MapInputName('num_cylinders')]
        public ?int $numCylinders,
        #[MapInputName('capacity_cc')]
        public ?int $capacityCc,
        #[MapInputName('power_kw')]
        public ?int $powerKw,
        #[MapInputName('torque_nm')]
        public ?int $torqueNm,
        public ?int $range,
        public ?float $rrp,
        public array $options,
    ) {}
}
