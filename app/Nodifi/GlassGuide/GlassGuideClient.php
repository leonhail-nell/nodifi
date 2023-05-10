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
        return $this
            ->name('GetListOfYears')
            ->payload(['ModelTypeCode' => static::MODEL_TYPE_CODE])
            ->send()
            ->readXml(fn ($year) => (string) $year->YearCreate);
    }

    public function getManufacturers(string $year): array
    {
        return $this
            ->name('GetListOfMakesYearFromTo')
            ->payload([
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'YearFrom' => $year,
                'YearTo' => $year,
            ])
            ->send()
            ->readXml(fn ($manufacturer) => ManufacturerData::fromXml($manufacturer), 'name');
    }

    public function getModels(string $year, string $manufacturerCode): array
    {
        return $this
            ->name('GetListOfModelsYearFromTo')
            ->payload([
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'ManufacturerCode' => $manufacturerCode,
                'YearFrom' => $year,
                'YearTo' => $year,
            ])
            ->send()
            ->readXml(fn ($model) => ModelData::fromXml($model), 'name');
    }

    public function getVariants(string $year, string $manufacturerCode, string $modelCode): array
    {
        return $this
            ->name('GetListOfVariants')
            ->payload([
                'FamilyCode' => $modelCode,
                'ManufacturerCode' => $manufacturerCode,
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'YearCreate' => $year,
                'YearFrom' => $year,
                'YearTo' => $year,
            ])
            ->send()
            ->readXml(fn ($variant) => VariantData::fromXml($variant), 'name');
    }

    public function getAutoDetails(string $year, string $manufacturerCode, string $modelCode, string $variantName = ''): array
    {
        return $this
            ->name('GetAutoDetailsSpeByMake')
            ->payload([
                'model' => $modelCode,
                'make' => $manufacturerCode,
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'yearCreate' => $year,
                'variantName' => $variantName,
            ])
            ->send()
            ->readXml(fn ($autoDetail) => AutoDetailsData::fromXml($autoDetail), 'name');
    }

    public function getKilometersAdjustment(string $nvic, int $averageKilometers, int $actualKilometers): KilometersAdjustmentData
    {
        return $this
            ->name('GetKilometerAdjustment')
            ->payload([
                'ModelTypeCode' => static::MODEL_TYPE_CODE,
                'NVIC' => $nvic,
                'ActualKM' => $actualKilometers,
                'AverageKM' => $averageKilometers,
            ])
            ->send()
            ->unwrap()
            ->readXml(fn ($adjustment) => KilometersAdjustmentData::fromXml($adjustment));
    }

    public function getAutoDetailsSpecification(string $nvic): AutoDetailsSpecificationData
    {
        return $this
            ->name('GetAutoDetailsSpecification')
            ->payload(['NVIC' => $nvic])
            ->send()
            ->unwrap()
            ->readXml(fn ($spec) => AutoDetailsSpecificationData::fromXml($spec), 'name');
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

        $result = collect($data)->map($mapFn)->sortBy($sortByKey);

         return tap(
             ($this->unwrapPayload) ? $result->first() : array_values($result->all()),
             fn () => $this->unwrapPayload = false
         );
    }
}
