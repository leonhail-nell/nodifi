<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Requests;

use App\Enablement\DirectIntegrations\Enums\ComplianceTerm;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplianceStatusRequest extends FormRequest
{
    public function rules()
    {
        return [
            'personId' => [
                'required',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'term' => [
                'required',
                Rule::enum(ComplianceTerm::class),
            ],
            'accepted' => [
                'required',
                'boolean',
            ],
        ];
    }
}
