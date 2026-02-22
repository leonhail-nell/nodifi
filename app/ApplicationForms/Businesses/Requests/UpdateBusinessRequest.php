<?php

declare(strict_types=1);

namespace App\ApplicationForms\Businesses\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBusinessRequest extends FormRequest
{
    public function rules()
    {
        return [
            ...Ruleset::business(),
            'entityType' => [
                new AcceptedEnum(Kinds\Business::class),
            ],
            'organisationId' => [
                'nullable',
                'string',
                Rule::exists(Organisation::class, 'id')
                    ->where('owning_broker_group_id', $this->application->group_id),
            ],
        ];
    }
}
