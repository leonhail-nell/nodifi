<?php

declare(strict_types=1);

namespace App\Nodifi\GlassGuide\Contracts;

use App\Data\GlassGuide\AutoDetailsData;
use App\Data\GlassGuide\AutoDetailsSpecificationData;
use App\Data\GlassGuide\KilometersAdjustmentData;
use App\Data\GlassGuide\ManufacturerData;
use App\Data\GlassGuide\ModelData;
use App\Data\GlassGuide\VariantData;

interface Client
{
    /**
     * Get available years from Glass's Guide.
     *
     * @return string[] The years.
     */
    public function getYears(): array;

    /**
     * Get car manufacturers for the given year.
     *
     * @return ManufacturerData[] The manufacturers.
     */
    public function getManufacturers(string $year): array;

    /**
     * Get car models for the given year and manufacturer.
     *
     * @return ModelData[] The models.
     */
    public function getModels(string $year, string $manufacturerCode): array;

    /**
     * Get car variants for the given year, manufacturer, and model.
     *
     * @return VariantData[] The variants.
     */
    public function getVariants(string $year, string $manufacturerCode, string $modelCode): array;

    /**
     * Get car types for the given data.
     *
     * @return AutoDetailsData[] The cars.
     */
    public function getAutoDetails(string $year, string $manufacturerCode, string $modelCode, string $variantName = ''): array;

    /**
     * Get detailed data for a car type.
     */
    public function getAutoDetailsSpecification(string $nvic): AutoDetailsSpecificationData;

    /**
     * Get adjustment details.
     */
    public function getKilometersAdjustment(string $nvic, int $averageKilometers, int $actualKilometers): KilometersAdjustmentData;
}
