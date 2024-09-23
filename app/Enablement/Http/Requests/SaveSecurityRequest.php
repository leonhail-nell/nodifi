<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Enums\AuState;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Kind;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\Condition;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSecurityRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'kindId' => [
                'required',
                Rule::exists(Kind::class, 'id')->where('resource', 'purchases'),
            ],
            'vendorDetails' => [
                'nullable',
                'array',
            ],
            'vendorDetails.isVendorFound' => [
                'boolean',
            ],
            'vendorDetails.type' => [
                'nullable',
                Rule::enum(VendorType::class),
            ],
            'vendorDetails.business' => [
                'nullable',
                'string',
                'max:255',
            ],
            'vendorDetails.name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'vendorDetails.contactName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'vendorDetails.phone' => [
                'nullable',
                new AustralianPhone(),
            ],
            'vendorDetails.email' => [
                'nullable',
                'string',
                'email',
                'max:255',
            ],
            ...Ruleset::address('vendorDetails.address.'),
            'securityDetails' => [
                'nullable',
                'array',
            ],
            'securityDetails.condition' => [
                'nullable',
                new AcceptedEnum(Condition::class),
            ],
            'securityDetails.nvic' => [
                'nullable',
                'string',
                'max:20',
            ],
            'securityDetails.yearOfManufacture' => [
                'nullable',
                'string',
            ],
            'securityDetails.make' => [
                'nullable',
                'string',
                'max:255',
            ],
            'securityDetails.model' => [
                'nullable',
                'string',
                'max:255',
            ],
            'securityDetails.variant' => [
                'nullable',
                'string',
                'max:128',
            ],
            'priceDetails' => [
                'nullable',
                'array',
            ],
            'priceDetails.purchasePrice' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'priceDetails.cashDeposit' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'priceDetails.tradeInAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'priceDetails.tradeInDescription' => [
                'nullable',
                'string',
                'max:255',
            ],
            'priceDetails.payoutAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'priceDetails.payoutTo' => [
                'nullable',
                'string',
                'max:50',
            ],
            'additionalDetails' => [
                'nullable',
                'array',
            ],
            'additionalDetails.hin' => [
                'nullable',
                'string',
                'max:14',
            ],
            'additionalDetails.vin' => [
                'nullable',
                'string',
                'max:22',
            ],
            'additionalDetails.engineNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'additionalDetails.registrationNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'additionalDetails.registrationState' => [
                'nullable',
                Rule::enum(AuState::class),
            ],
            'additionalDetails.buildDate' => [
                'nullable',
                'string',
                'date',
            ],
            'additionalDetails.complianceDate' => [
                'nullable',
                'string',
                'date',
            ],
            'additionalDetails.colour' => [
                'nullable',
                'string',
                'max:100',
            ],
            'additionalDetails.bodyType' => [
                'nullable',
                Rule::enum(BodyType::class),
            ],
            'additionalDetails.transmission' => [
                'nullable',
                Rule::enum(Transmission::class),
            ],
            'additionalDetails.odometer' => [
                'nullable',
                'numeric',
            ],
            'additionalDetails.hours' => [
                'nullable',
                'numeric',
            ],
            'additionalDetails.fuelType' => [
                'nullable',
                Rule::enum(FuelType::class),
            ],
            'additionalDetails.serialNumber' => [
                'nullable',
                'string',
                'max:50',
            ],
        ];
    }
}
