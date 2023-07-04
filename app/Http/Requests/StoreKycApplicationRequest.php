<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\Group;
use App\Nodifi\Enum\Kyc\LookupStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKycApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('update', $this->lookup);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'group' => [
                'nullable',
                Rule::exists(Group::class, 'id')->where('can_own_applications', 1),
            ],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (! $this->lookup->isComplete()) {
                $validator->errors()->add(
                    'lookup',
                    vsprintf('Lookup status `%s` must be `%s` before creating an application.', [
                        $this->lookup->status->name,
                        LookupStatus::Complete->name,
                    ])
                );
            }

            // If the group is specified, the user must either have permission to
            // create group app or they must be directly attached to the group.
            if ($this->group && (
                ! $this->user()->hasPermission('create', 'applications', 'group') &&
                ! $this->user()->hasPermission('create', 'applications', 'all') &&
                ! $this->user()->groups()->where('id', $this->group)->exists()
            )) {
                $validator->errors()->add('group', 'Unable to associate application with selected group.');
            }
        });
    }
}
