<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class UpdateGroupLogoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasPermission('create', 'applications', ['group', 'all']) ||
            $this->user()->groups()->where('id', $this->group)->exists();
    }

    public function rules()
    {
        return [
            'logo' => [
                'sometimes',
                'nullable',
                File::image()
                    ->min(1)
                    ->max(2 * 1000 * 1000),
            ],
        ];
    }
}
