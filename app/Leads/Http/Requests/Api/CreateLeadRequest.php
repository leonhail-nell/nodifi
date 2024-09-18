<?php

declare(strict_types=1);

namespace App\Leads\Http\Requests\Api;

use App\Leads\Data\LeadData;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use App\Rules\MobilePhone;
use Illuminate\Foundation\Http\FormRequest;

class CreateLeadRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(class_basename(static::class), function (PropertiesBuilder $builder) {
            $builder->resolve(static::class);

            $builder->body('first_name')->example('Jane');
            $builder->body('last_name')->example('Smith');
            $builder->body('mobile')->example('0423 456 789');
            $builder->body('email')->example('doc.brown@october1985.test');
            $builder->body('postcode')->string()->example('5037');
            $builder->body('vehicle_make')->example('DeLorean')->optional();
            $builder->body('vehicle_model')->example('DMC-12')->optional();
            $builder->body('vehicle_type')->example('')->optional();
            $builder->body('amount')->example(50000);
            $builder->body('notes')->example('Some information about time travel.');
        });
    }

    /**
     * @return array <string, mixed>
     */
    public function rules(): array
    {
        return [
            'first_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],
            'last_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
            ],
            'mobile' => [
                'required',
                'string',
                new MobilePhone(),
            ],
            'postcode' => [
                'required',
                'numeric',
                'digits:4',
            ],
            'amount' => [
                'required',
                'numeric',
            ],
            'vehicle_make' => [
                'nullable',
                'sometimes',
                'string',
            ],
            'vehicle_model' => [
                'nullable',
                'sometimes',
                'string',
            ],
            'vehicle_type' => [
                'nullable',
                'sometimes',
                'string',
            ],
            'vehicle_year' => [
                'nullable',
                'sometimes',
                'numeric',
                'digits:4',
            ],
            'utm_content' => [
                'sometimes',
                'string',
            ],
            'utm_medium' => [
                'sometimes',
                'string',
            ],
            'utm_source' => [
                'sometimes',
                'string',
            ],
            'utm_campaign' => [
                'sometimes',
                'string',
            ],
        ];
    }

    public function dto(): LeadData
    {
        return LeadData::fromCreateLeadRequest($this);
    }
}
