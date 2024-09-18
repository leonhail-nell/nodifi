<?php

declare(strict_types=1);

namespace App\Leads\Http\Requests\Api\Embr;

use App\Leads\Data\LeadData;
use App\Leads\Enum\Embr\CreditRating;
use App\Leads\Enum\Embr\EmploymentStatus;
use App\Models\Application\Group;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use App\Rules\MobilePhone;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            $builder->body('city')->example('Netley');
            $builder->body('state')->example('South Australia');
            $builder->body('postcode')->string()->example('5037');
            $builder->body('vehicle_make')->example('DeLorean')->optional();
            $builder->body('vehicle_model')->example('DMC-12')->optional();
            $builder->body('vehicle_type')->example('')->optional();
            $builder->body('borrow_amount')->example(50000);
            $builder->body('submission_ip')->example('127.0.0.1');
        });
    }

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
            'city' => [
                'required',
                'string',
            ],
            'state' => [
                'required',
                'string',
            ],
            'postcode' => [
                'required',
                'numeric',
                'digits:4',
            ],
            'employment_status' => [
                'required',
                'string',
                Rule::enum(EmploymentStatus::class),
            ],
            'over_18_years' => [
                'required',
                'boolean',
            ],
            'australian_resident' => [
                'required',
                'boolean',
            ],
            'borrow_amount' => [
                'required',
                'numeric',
            ],
            'credit_rating' => [
                'string',
                'required',
                Rule::enum(CreditRating::class),
            ],
            'broker_id' => [
                'required',
                'integer',
                Rule::exists(User::class, 'id'),
            ],
            'broker_group_id' => [
                'required',
                'integer',
                Rule::exists(Group::class, 'id'),
            ],
            'submission_date' => [
                'required',
                'string',
                'date_format:Y-m-d H:i:s',
            ],
            'submission_ip' => [
                'ip',
                'string',
                'required',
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
        ];
    }

    public function dto(): LeadData
    {
        return LeadData::fromEmbrCreateLeadRequest($this);
    }
}
