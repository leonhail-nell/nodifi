<?php

declare(strict_types=1);

namespace App\Nodifi\GlassGuide;

use App\Data\GlassGuide\AutoDetailsData;
use App\Data\GlassGuide\AutoDetailsSpecificationData;
use App\Data\GlassGuide\KilometersAdjustmentData;
use App\Data\GlassGuide\ManufacturerData;
use App\Data\GlassGuide\ModelData;
use App\Data\GlassGuide\VariantData;
use App\Nodifi\GlassGuide\Contracts\Client;
use App\Nodifi\GlassGuide\Exceptions\ClientException;
use RicorocksDigitalAgency\Soap\Facades\Soap;
use RicorocksDigitalAgency\Soap\Response\Response;
use SimpleXMLElement;

class GlassGuideClient implements Client
{
    const SOAP_NAMESPACE = 'http://microsoft.com/webservices/';

    const AUTHENTICATION_HEADER_KEY = 'AuthHeader';

    const AUTHENTICATION_USERNAME_KEY = 'Username';

    const AUTHENTICATION_PASSWORD_KEY = 'Password';

    const MODEL_TYPE_CODE = 'A';

    private Response $response;

    private bool $unwrapPayload = false;

    private string $functionName = '';

    private array $functionPayload = [];

    public function __construct(
        private string $baseUrl,
        private string $username,
        private string $password
    ) {
    }

    public function getYears(): array
    {
        return $this->name('GetListOfYears')
            ->payload(['ModelTypeCode' => static::MODEL_TYPE_CODE])
            ->send()
            ->readXml(fn ($year) => (string) $year->YearCreate);
    }

    public function getManufacturers(string $year): array
    {
        return $this->name('GetListOfMakesYearFromTo')
            ->payload([
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'YearFrom' => $year,
                'YearTo' => $year,
            ])
            ->send()
            ->readXml(fn ($manufacturer) => ManufacturerData::from([
                'code' => (string) $manufacturer->code,
                'name' => (string) $manufacturer->name,
            ]), 'name');
    }

    public function getModels(string $year, string $manufacturerCode): array
    {
        return $this->name('GetListOfModelsYearFromTo')
            ->payload([
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'ManufacturerCode' => $manufacturerCode,
                'YearFrom' => $year,
                'YearTo' => $year,
            ])
            ->send()
            ->readXml(fn ($model) => ModelData::from([
                'code' => (string) $model->Code,
                'name' => (string) (isset($model->Name)) ? $model->Name : $model->NAME,
            ]), 'name');
    }

    public function getVariants(string $year, string $manufacturerCode, string $modelCode): array
    {
        return $this->name('GetListOfVariants')
            ->payload([
                'FamilyCode' => $modelCode,
                'ManufacturerCode' => $manufacturerCode,
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'YearCreate' => $year,
                'YearFrom' => $year,
                'YearTo' => $year,
            ])
            ->send()
            ->readXml(fn ($variant) => VariantData::from([
                'name' => (string) $variant->Name,
            ]), 'name');
    }

    public function getAutoDetails(string $year, string $manufacturerCode, string $modelCode, string $variantName = ''): array
    {
        return $this->name('GetAutoDetailsSpeByMake')
            ->payload([
                'model' => $modelCode,
                'make' => $manufacturerCode,
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'yearCreate' => $year,
                'variantName' => $variantName,
            ])
            ->send()
            ->readXml(fn ($autoDetail) => AutoDetailsData::from([
                'nvic' => (string) $autoDetail->NVIC_CUR,
                'model' => (string) $autoDetail->NVIC_MODEL,
                'name' => (string) $autoDetail->ModelName,
                'rrp' => (string) $autoDetail->RRP,
                'year' => (string) $autoDetail->YearCreate,
                'tradeLow' => (string) $autoDetail->TradeLow,
                'trade' => (string) $autoDetail->Trade,
                'retail' => (string) $autoDetail->Retail,
                'classCode' => (string) $autoDetail->ClassCode,
                'className' => (string) $autoDetail->ClassName,
                'releaseDate' => (string) $autoDetail->ReleaseDate,
                'averageKilometers' => intval((string) $autoDetail->AVERAGEKM),
                'averageKilometersFor' => intval((string) $autoDetail->AVERAGEKMFOR),
                'averageKilometersThen' => intval((string) $autoDetail->AVERAGEKMTHEN),
            ]), 'name');
    }

    public function getKilometersAdjustment(string $nvic, int $averageKilometers, int $actualKilometers): KilometersAdjustmentData
    {
        return $this->name('GetKilometerAdjustment')
            ->payload([
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'NVIC' => $nvic,
                'ActualKM' => $actualKilometers,
                'AverageKM' => $averageKilometers,
            ])
            ->send()
            ->unwrap()
            ->readXml(fn ($adjustment) => KilometersAdjustmentData::from([
                'adjustmentAmount' => intval((string) $adjustment->AdjustmentAmount),
                'adjustedActual' => intval((string) $adjustment->AdjustedActualKM),
            ]));
    }

    public function getAutoDetailsSpecification(string $nvic): AutoDetailsSpecificationData
    {
        return $this->name('GetAutoDetailsSpecification')
            ->payload(['NVIC' => $nvic])
            ->send()
            ->unwrap()
            ->readXml(fn ($spec) => AutoDetailsSpecificationData::from([
                'modelTypeCode' => (string) $spec->ModelTypeCode,
                'nvicModel' => (string) $spec->NVIC_Model,
                'manufacturerCode' => (string) $spec->ManufacturerCode,
                'familyCode' => (string) $spec->FamilyCode,
                'variantCode' => (string) $spec->VariantCode,
                'seriesCode' => (string) $spec->SeriesCode,
                'segmentCode' => (string) $spec->SegmentCode,
                'classCode' => (string) $spec->ClassCode,
                'countryCode' => (string) $spec->CountryCode,
                'releaseDate' => (string) $spec->ReleaseDate,
                'marketingModelCode' => (string) $spec->MarketingModelCode,
                'manufacturerName' => (string) $spec->ManufacturerName,
                'className' => (string) $spec->ClassName,
                'segmentName' => (string) $spec->SegmentName,
                'familyName' => (string) $spec->FamilyName,
                'variantName' => (string) $spec->VariantName,
                'seriesName' => (string) $spec->SeriesName,
                'countryName' => (string) $spec->CountryName,
                'bodyName' => (string) $spec->BodyName,
                'engineConfigName' => (string) $spec->Engine_Configuration,
                'ccName' => (string) $spec->CCName,
                'engineName' => (string) $spec->EngineName,
                'transmissionName' => (string) $spec->TransmissionName,
                'modelName' => (string) $spec->ModelName,
                'averageKilometers' => intval((string) $spec->AVERAGEKM),
                'averageKilometersFor' => intval((string) $spec->AVERAGEKMFOR),
                'averageKilometersThen' => intval((string) $spec->AVERAGEKMTHEN),
                'nvic' => (string) $spec->NVIC_CUR,
                'rrp' => (string) $spec->RRP,
                'year' => (string) $spec->YearCreate,
                'tradeLow' => (string) $spec->TradeLow,
                'trade' => (string) $spec->Trade,
                'retail' => (string) $spec->Retail,
                'valveGearName' => (string) $spec->ValveGearName,
                'numberOfValves' => intval((string) $spec->NumberOfValves),
                'compressionRatio' => (string) $spec->CompressionRatio,
                'bore' => (string) $spec->Bore,
                'stroke' => (string) $spec->Stroke,
                'kilowatts' => (string) $spec->KW,
                'kilowattsRpm' => (string) $spec->KWRpm,
                'torque' => (string) $spec->Torque,
                'torqueRpm' => (string) $spec->TorqueRpm,
                'fuelName' => (string) $spec->FuelName,
                'capacity' => (string) $spec->Capacity,
                'cityConsumption' => (string) $spec->CityConsumption,
                'highwayConsumption' => (string) $spec->HighwayConsumption,
                'drivenWheelsName' => (string) $spec->DrivenWheelsName,
                'gearFinalRatio' => (string) $spec->GearFinalRatio,
                'wheelRimsFront' => (string) $spec->WheelRimsfront,
                'wheelRimsRear' => (string) $spec->WheelRimsRear,
                'tyresFront' => (string) $spec->TyresFront,
                'tyresRear' => (string) $spec->TyresRear,
                'vinLocationName' => (string) $spec->VINLocationName,
                'vinNumber' => (string) $spec->VINNumber,
                'vinCompPlateCode' => (string) $spec->VINCompPlateCode,
                'numberOfDoors' => intval((string) $spec->NoOfDoors),
                'height' => (string) $spec->Height,
                'length' => (string) $spec->Length,
                'width' => (string) $spec->Width,
                'groundClearance' => (string) $spec->GroundClearance,
                'wheelBase' => (string) $spec->WheelBase,
                'gcm' => (string) $spec->GCM,
                'gvm' => (string) $spec->GVM,
                'kerbWeight' => (string) $spec->KerbWeight,
                'turningCircle' => (string) $spec->TurningCircle,
                'trackFront' => (string) $spec->TrackFront,
                'trackRear' => (string) $spec->TrackRear,
                'towCapacityBraked' => (string) $spec->TowCapBraked,
                'towCapacityUnbraked' => (string) $spec->TowCapUnBraked,
                'numberOfSeats' => intval((string) $spec->NumberOfSeats),
                'payload' => (string) $spec->PayLoad,
                'steeringName' => (string) $spec->SteeringName,
                'frontBrakes' => (string) $spec->FrontBrakes,
                'rearBrakes' => (string) $spec->RearBrakes,
                'frontSuspension' => (string) $spec->SuspensionFront,
                'rearSuspension' => (string) $spec->SuspensionRear,
                'serviceMonths' => (string) $spec->Service_Months,
                'serviceKilometers' => (string) $spec->Service_KMS,
                'co2Emission' => (string) $spec->CO2Emission,
                'ancapSafetyRating' => (string) $spec->ANCAP,
                'overallRating' => (string) $spec->OverAllRating,
                'greenhouse' => (string) $spec->GreenHouse,
                'airPollution' => (string) $spec->AirPollution,
                'mth' => (string) $spec->MTH,
            ]), 'name');
    }

    private function name($functionName): self
    {
        $this->functionName = $functionName;

        return $this;
    }

    private function payload(array $payload): self
    {
        $this->functionPayload = $payload;

        return $this;
    }

    private function unwrap(): self
    {
        $this->unwrapPayload = true;

        return $this;
    }

    private function send(): self
    {
        $this->response = Soap::to($this->baseUrl)
            ->withHeaders($this->headers())
            ->call($this->functionName, $this->functionPayload);

        return $this;
    }

    private function headers()
    {
        return Soap::header()
            ->name(static::AUTHENTICATION_HEADER_KEY)
            ->namespace(static::SOAP_NAMESPACE)
            ->data([
                static::AUTHENTICATION_USERNAME_KEY => $this->username,
                static::AUTHENTICATION_PASSWORD_KEY => $this->password,
            ]);
    }

    private function readXml(callable $mapFn, string $sortByKey = ''): mixed
    {
        $unwrappedResponse = $this->response->{sprintf('%sResult', $this->functionName)};
        throw_unless(
            filled($unwrappedResponse) && isset($unwrappedResponse->any),
            ClientException::failed()
        );

        $simpleXml = new SimpleXMLElement($unwrappedResponse->any);
        $data = $simpleXml->xpath('//NewDataSet/Table');
        throw_unless(
            is_array($data) && count($data) > 0,
            ClientException::failed()
        );

        ray($data);

        $result = collect($data)->map($mapFn)->sortBy($sortByKey);

         return tap(
             ($this->unwrapPayload) ? $result->first() : array_values($result->all()),
             fn () => $this->unwrapPayload = false
         );
    }
}
