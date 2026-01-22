<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Models\Crm\MarketingTag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class AttachMarketingTagRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'id' => [
                'nullable',
                'string',
                Rule::requiredIf($this->missing('name')),
                Rule::exists(MarketingTag::class, 'id')
                    ->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id),
            ],
            'name' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($this->missing('id')),
                Rule::excludeIf($this->filled('id')),
            ],
        ];
    }
}
