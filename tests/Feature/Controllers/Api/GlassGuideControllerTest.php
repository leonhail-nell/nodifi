<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api;

use RicorocksDigitalAgency\Soap\Facades\Soap;
use RicorocksDigitalAgency\Soap\Response\Response;
use Tests\TenantedTestCase;

class GlassGuideControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_unauthorized_for_years_endpoint(): void
    {
        $this
            ->getJson(route('api.v2.glass-guide.years'))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_returns_unauthorized_for_manufacturers_endpoint(): void
    {
        $this
            ->getJson(route('api.v2.glass-guide.manufacturers'))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_returns_unauthorized_for_models_endpoint(): void
    {
        $this
            ->getJson(route('api.v2.glass-guide.models'))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_returns_unauthorized_for_variants_endpoint(): void
    {
        $this
            ->getJson(route('api.v2.glass-guide.variants'))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_returns_unauthorized_for_auto_details_endpoint(): void
    {
        $this
            ->getJson(route('api.v2.glass-guide.auto-details'))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_returns_unauthorized_for_vehicle_specification_endpoint(): void
    {
        $this
            ->getJson(route('api.v2.glass-guide.vehicle-specification'))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_returns_unauthorized_for_kilometer_adjustment_endpoint(): void
    {
        $this
            ->getJson(route('api.v2.glass-guide.kilometer-adjustment'))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_returns_years(): void
    {
        $this->fakeSoapRequest('GetListOfYears(A)');

        $this
            ->getJson(route('api.v2.glass-guide.years'),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->assertJsonStructure([]);
    }

    /** @test */
    public function it_returns_manufacturers(): void
    {
        $this->fakeSoapRequest('GetListOfMakesyearFromTo(A,2022,2022)');

        $this
            ->getJson(route('api.v2.glass-guide.manufacturers', ['year' => 2020]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->assertJsonStructure([
                '*' => [
                    'code',
                    'name',
                ],
            ]);
    }

    /** @test */
    public function it_returns_models(): void
    {
        $this->fakeSoapRequest('GetListOfModelsYearFromTo(A,TOY,2022,2022)');

        $this
            ->getJson(route('api.v2.glass-guide.models', [
                'year' => 2020,
                'manufacturer' => 'AUD',
            ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->assertJsonStructure([
                '*' => [
                    'code',
                    'name',
                ],
            ]);
    }

    /** @test */
    public function it_returns_variants(): void
    {
        $this->fakeSoapRequest('GetListOfVariants(CAM,TOY,A,2022,2022,2022)');

        $this
            ->getJson(route('api.v2.glass-guide.variants', [
                'year' => 2020,
                'manufacturer' => 'AUD',
                'model' => 'A1-',
            ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->assertJsonStructure([
                '*' => [
                    'name',
                ],
            ]);
    }

    /** @test */
    public function it_returns_auto_details(): void
    {
        $this->fakeSoapRequest('GetAutoDetailsSpeByMake(CAM,TOY,A,2022,ASCENT + SAT NAV HYBRID)');

        $this
            ->getJson(route('api.v2.glass-guide.auto-details', [
                'year' => 2020,
                'manufacturer' => 'AUD',
                'model' => 'A1-',
            ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->assertJsonStructure([
                '*' => [
                    'nvic',
                    'model',
                    'name',
                    'rrp',
                    'year',
                    'tradeLow',
                    'trade',
                    'retail',
                    'classCode',
                    'className',
                    'releaseDate',
                    'averageKilometers',
                    'averageKilometersFor',
                    'averageKilometersThen',
                    'calculatedKilometers',
                ],
            ]);
    }

    /** @test */
    public function it_returns_vehicle_specification(): void
    {
        $this->fakeSoapRequest('GetAutoDetailsSpecification(08XK22)');

        $this
            ->getJson(route('api.v2.glass-guide.vehicle-specification', [
                'nvic' => '06BN20',
            ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->assertJsonStructure([
                'modelTypeCode',
                'nvicModel',
                'manufacturerCode',
                'familyCode',
                'variantCode',
                'seriesCode',
                'segmentCode',
                'classCode',
                'countryCode',
                'releaseDate',
                'marketingModelCode',
                'manufacturerName',
                'className',
                'segmentName',
                'familyName',
                'variantName',
                'seriesName',
                'countryName',
                'bodyName',
                'engineConfigName',
                'ccName',
                'engineName',
                'transmissionName',
                'modelName',
                'nvic',
                'rrp',
                'year',
                'tradeLow',
                'trade',
                'retail',
                'valveGearName',
                'numberOfValves',
                'compressionRatio',
                'bore',
                'stroke',
                'kilowatts',
                'kilowattsRpm',
                'torque',
                'torqueRpm',
                'fuelName',
                'capacity',
                'cityConsumption',
                'highwayConsumption',
                'drivenWheelsName',
                'gearFinalRatio',
                'wheelRimsFront',
                'wheelRimsRear',
                'tyresFront',
                'tyresRear',
                'vinLocationName',
                'vinNumber',
                'vinCompPlateCode',
                'numberOfDoors',
                'height',
                'length',
                'width',
                'groundClearance',
                'wheelBase',
                'gcm',
                'gvm',
                'kerbWeight',
                'turningCircle',
                'trackFront',
                'trackRear',
                'towCapacityBraked',
                'towCapacityUnbraked',
                'numberOfSeats',
                'payload',
                'steeringName',
                'frontBrakes',
                'rearBrakes',
                'frontSuspension',
                'rearSuspension',
                'serviceMonths',
                'serviceKilometers',
                'co2Emission',
                'ancapSafetyRating',
                'overallRating',
                'greenhouse',
                'airPollution',
                'mth',
                'averageKilometers',
                'averageKilometersFor',
                'averageKilometersThen',
                'calculatedKilometers',
            ]);
    }

    /** @test */
    public function it_returns_kilometer_adjustment(): void
    {
        $this->fakeSoapRequest('GetKilometerAdjustment(A,08XI22,15,12)');

        $this
            ->getJson(route('api.v2.glass-guide.kilometer-adjustment', [
                'nvic' => '06BN20',
                'averagekm' => '42000',
                'actualkm' => '42000',
            ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->assertJsonStructure([
                'adjustmentAmount',
                'adjustedActual',
            ]);
    }

    private function fakeSoapRequest(string $fixture): void
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode(
                    $this->fixture(sprintf('glass-guide/%s', $fixture))
                ))
            ),
        ]);
    }
}
