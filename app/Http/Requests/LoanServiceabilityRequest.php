<?php

namespace App\Http\Requests;

use App\Nodifi\Enum\Values\State;
use App\Nodifi\Serviceability\Enum\RelationshipStatus;
use App\Nodifi\Serviceability\Enum\ResidentialStatus;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class LoanServiceabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'new_commitment_monthly_payment' => [
                'sometimes',
                'nullable',
                'numeric',
                'gte:0',
            ],

            'accommodation_expense' => [
                'sometimes',
                'nullable',
                'numeric',
                'gte:0',
            ],

            'credit_card_limit' => [
                'sometimes',
                'nullable',
                'numeric',
                'gte:0',
            ],

            'owner_occupied_mortgage_balance' => [
                'sometimes',
                'nullable',
                'numeric',
                'gte:0',
            ],

            'other_liability_expenses' => [
                'sometimes',
                'nullable',
                'numeric',
                'gte:0',
            ],

            'general_living_declared' => [
                'sometimes',
                'nullable',
                'numeric',
                'gt:0',
            ],

            'applicants' => [
                'required',
                Rule::in([1, 2]),
            ],

            'relationship_status' => [
                'required',
                new AcceptedEnum(RelationshipStatus::class),
            ],

            'dependant_count' => [
                'required',
                Rule::in([0, 1, 2, 3, 4, 5, 6, 7, 8]),
            ],

            'residential_status' => [
                'required',
                new AcceptedEnum(ResidentialStatus::class),
            ],

            'net_monthly_total_income_primary_applicant' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'net_monthly_total_income_secondary_applicant' => [
                'nullable',
                Rule::requiredIf($this->input('applicants') == 2),
                'numeric',
                'gte:0,',
            ],

            'net_monthly_total_income_non_borrowing_spouse' => [
                'sometimes',
                'nullable',
                'numeric',
                'gte:0',
            ],

            'state' => [
                'required',
                new AcceptedEnum(function ($value): bool {
                    try {
                        State::fromAbbreviation($value);

                        return true;
                    } catch (InvalidArgumentException $e) {
                        return false;
                    }
                }),
            ],
        ];
    }
}
