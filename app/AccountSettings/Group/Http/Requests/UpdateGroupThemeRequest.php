<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Requests;

use App\Rules\ValidHex;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class UpdateGroupThemeRequest extends FormRequest
{
    private const MAX_LOGO_SIZE = '512kb';

    private const MAX_HERO_IMAGE_SIZE = '2048kb';

    public function rules(): array
    {
        return [
            'primaryColour' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'secondaryColour' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'tertiaryColour' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'sidebar.main' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'sidebar.contrast' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'sidebar.contrastText' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'sidebar.logoPreference' => [
                'string',
                'nullable',
            ],
            'lightLogo' => [
                'sometimes',
                File::image()->max(self::MAX_LOGO_SIZE),
            ],
            'darkLogo' => [
                'sometimes',
                File::image()->max(self::MAX_LOGO_SIZE),
            ],
            'appIcon' => [
                'sometimes',
                File::image()->max(self::MAX_LOGO_SIZE),
            ],
            'introducerPortalHeroImage' => [
                'sometimes',
                File::image()->max(self::MAX_HERO_IMAGE_SIZE),
            ],
        ];
    }
}
