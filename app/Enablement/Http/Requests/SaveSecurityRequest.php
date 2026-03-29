<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Enums\Purchases\ValuationMethod;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Kind;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\State;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSecurityRequest extends FormRequest
{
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
            'priceDetails.stampDuty' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'priceDetails.gst' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'additionalDetails' => [
                'nullable',
                'array',
            ],
            'additionalDetails.nvic' => [
                'nullable',
                'string',
                'max:20',
            ],
            'additionalDetails.hin' => [
                'nullable',
                'string',
                'max:14',
            ],
            'additionalDetails.vin' => [
                'nullable',
                'string',
                'size:17',
            ],
            'additionalDetails.engineNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'additionalDetails.registrationNumber' => [
                'nullable',
                'string',
                'max:20',
            ],
            'additionalDetails.registrationState' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'additionalDetails.buildDate' => [
                'nullable',
                'string',
            ],
            'additionalDetails.complianceDate' => [
                'nullable',
                'string',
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
            'valuation.valuerName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'valuation.valuationMethod' => [
                'nullable',
                Rule::enum(ValuationMethod::class),
            ],
            'valuation.valuationDate' => [
                'nullable',
                'date',
            ],
            'valuation.valuationAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            ...Ruleset::address('propertyAddress.'),
        ];
    }
}
