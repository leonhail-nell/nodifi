<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use App\Nodifi\Enum\Values\ApplicationStage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CloseApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'stage' => [
                'required',
                Rule::in([
                    ApplicationStage::won(),
                    ApplicationStage::lost(),
                ]),
            ],
        ];
    }
}
