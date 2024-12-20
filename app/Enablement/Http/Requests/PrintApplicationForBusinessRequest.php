<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrintApplicationForBusinessRequest extends FormRequest
{
    public function rules()
    {
        return [
            'applicationSummary' => [
                'boolean',
            ],
            'securities' => [
                'boolean',
            ],
            'references' => [
                'boolean',
            ],
            'structures' => [
                'array',
            ],
            'structures.*.id' => [
                'required',
                'string',
                Rule::exists(Part::class)->where('application_id', $this->application?->id),
            ],
            'businesses' => [
                'array',
            ],
            'businesses.*.id' => [
                'required',
                'string',
                Rule::exists(Business::class)->where('application_id', $this->application?->id),
            ],
            'businesses.*.income' => [
                'boolean',
            ],
            'businesses.*.assetsAndLiabilities' => [
                'boolean',
            ],
            'people' => [
                'array',
            ],
            'people.*.id' => [
                'required',
                'string',
                Rule::exists(Person::class)->where('application_id', $this->application?->id),
            ],
            'people.*.creditDetails' => [
                'boolean',
            ],
            'people.*.addressHistory' => [
                'boolean',
            ],
            'people.*.income' => [
                'boolean',
            ],
            'people.*.assetsAndLiabilities' => [
                'boolean',
            ],
            'people.*.expenses' => [
                'boolean',
            ],
        ];
    }
}
