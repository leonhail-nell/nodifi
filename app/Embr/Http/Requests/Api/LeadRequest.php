<?php

declare(strict_types=1);

namespace App\Embr\Http\Requests\Api;

use App\Embr\Data\LeadData;
use App\Embr\Enum\CreditRating;
use App\Embr\Enum\EmploymentStatus;
use App\Models\Application\Group;
use App\Rules\MobilePhone;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
            ],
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
            'mobile' => [
                'required',
                new MobilePhone,
            ],
            'submission_date' => [
                'required',
                'date',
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
            'vehicle_type' => [
                'nullable',
                'sometimes',
                'string',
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
        ];
    }

    public function dto(): LeadData
    {
        return LeadData::fromEmbrLeadRequest($this);
    }
}
