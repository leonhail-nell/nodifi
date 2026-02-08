<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Models\Crm\Organisation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetIntroducerUsersRequest extends FormRequest
{
    public function rules(): array
    {
        $owningBrokerGroupId = $this->authenticatedUser()->defaultGroupOrFail()->id;

        return [
            'organisationId' => [
                'required',
                'string',
                Rule::exists(Organisation::class, 'id')
                    ->where('owning_broker_group_id', $owningBrokerGroupId)
                    ->whereNotNull('introducer_group_id'),
            ],
        ];
    }
}
