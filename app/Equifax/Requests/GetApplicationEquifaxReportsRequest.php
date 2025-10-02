<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetApplicationEquifaxReportsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'personId' => [
                'sometimes',
                'prohibits::businessId,purchaseId',
                'string',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application->id),
            ],
            'businessId' => [
                'sometimes',
                'prohibits:personId,purchaseId',
                'string',
                Rule::exists(Business::class, 'id')->where('application_id', $this->application->id),
            ],
            'purchaseId' => [
                'sometimes',
                'prohibits:personId,businessId',
                'string',
                Rule::exists(Purchase::class, 'id')->where('application_id', $this->application->id),
            ],
        ];
    }

    public function entity(): Person|Business|Purchase|null
    {
        return match (true) {
            $this->has('personId') => Person::findOrFail($this->string('personId')->toString()),
            $this->has('businessId') => Business::findOrFail($this->string('businessId')->toString()),
            $this->has('purchaseId') => Purchase::findOrFail($this->string('purchaseId')->toString()),
            default => null,
        };
    }
}
