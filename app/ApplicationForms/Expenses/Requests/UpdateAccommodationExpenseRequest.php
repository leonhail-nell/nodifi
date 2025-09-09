<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Requests;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Container\Attributes\RouteParameter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccommodationExpenseRequest extends FormRequest
{
    public function rules(#[RouteParameter('application')] Application $application)
    {
        return [
            'kind' => [
                'required',
                Rule::in([
                    Expense::boarder(),
                    Expense::employerProvided(),
                    Expense::livingWithParents(),
                    Expense::renterAgent(),
                    Expense::renterPrivate(),
                ]),
            ],
            'paymentAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'paymentFrequency' => [
                'nullable',
                Rule::in([
                    Frequency::weekly(),
                    Frequency::fortnightly(),
                    Frequency::monthly(),
                    Frequency::annual(),
                ]),
            ],
            'people' => [
                'array',
                'min:1',
                'max:2',
            ],
            'people.*' => [
                'distinct',
                Rule::exists(Person::class, 'id')->where('application_id', $application->id),
            ],
        ];
    }
}
