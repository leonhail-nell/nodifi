<?php

declare(strict_types=1);

namespace App\SMS\Requests;

use App\Models\Application\Person;
use App\Rules\BelongsToApplication;
use App\Rules\MobilePhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateSmsMessageRequest extends FormRequest
{
    public function rules()
    {
        return [
            'recipientId' => [
                'required_without:mobileNumber',
                'string',
                Rule::exists(Person::class, 'id'),
                new BelongsToApplication(
                    Person::class,
                    $this->route('application')
                ),
            ],
            'mobileNumber' => [
                'required_without:recipientId',
                'string',
                new MobilePhone(),
            ],
            'message' => [
                'required',
                'max:700',
            ],
        ];
    }
}
