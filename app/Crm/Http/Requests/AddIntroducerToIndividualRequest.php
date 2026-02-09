<?php

declare(strict_types=1);

namespace App\Crm\Http\Requests;

use App\Models\Crm\Organisation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddIntroducerToIndividualRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'organisationId' => [
                'required',
                'string',
                Rule::exists(Organisation::class, 'id')
                    ->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id)
                    ->whereNotNull('introducer_group_id'),
            ],
        ];
    }
}
