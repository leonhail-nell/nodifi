<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class UploadLogoRequest extends FormRequest
{
    private const MAX_LOGO_SIZE = '2mb';

    public function authorize(): bool
    {
        $user = $this->user();

        return $user?->can('update', $user->defaultGroup) ?? false;
    }

    public function rules(): array
    {
        return [
            'groupLogo' => [
                'required',
                File::image()
                    ->max(self::MAX_LOGO_SIZE),
            ],
        ];
    }
}
