<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages;

use App\Actions\Users\GetAccessibleUsers;
use Illuminate\Foundation\Http\FormRequest;

class CreateTickFlickRequest extends FormRequest
{
    public function __construct(private GetAccessibleUsers $getAccessibleUsers)
    {
    }

    public function attributes()
    {
        return [
            'person_1_first_name' => 'first name',
            'person_1_last_name' => 'last name',
            'person_1_mobile' => 'mobile number',
            'person_1_email' => 'email',
            'notes' => 'submission notes',
        ];
    }

    public function authorize()
    {
        return $this->canCreateForSelf() ||
            $this->user()->canSelectForOther($this->input('owner_user_id')) &&
            $this->user()->canSelectForGroup($this->input('group_id'));
    }

    public function rules()
    {
        return [
            'group_id' => [
                'int',
                'required',
            ],
            'owner_user_id' => [
                'int',
                'required',
            ],
            'loan_type' => [
                'string',
                'required',
            ],
            'application_type' => [
                'string',
                'required',
            ],
            'finance_for_business_purposes' => [
                'string',
                'required',
            ],
            'person_1_first_name' => [
                'required',
            ],
            'person_1_middle_name' => [
                'sometimes',
            ],
            'person_1_last_name' => [
                'required',
            ],
            'person_1_email' => [
                'required',
                'email',
            ],
            'person_1_mobile' => [
                'required',
                'size:10',
            ],
            'person_1_other_phone' => [
                'sometimes',
            ],
            'notes' => [
                'required',
                'min:100',
                'max:500',
            ],
        ];
    }

    private function canCreateForSelf(): bool
    {
        return $this->user()->id === $this->input('owner_user_id') && $this->user()->canSelectForOwn();
    }
}
