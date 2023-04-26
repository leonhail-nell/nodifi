<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Nodifi\Enum\Kyc\LookupStatus;
use Illuminate\Foundation\Http\FormRequest;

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
            //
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
        });
    }
}
