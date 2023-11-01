<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class StatusStageRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'status' => [
                new AcceptedEnum(ApplicationStatus::class),
                'required',
            ],
            'stage' => [
                new AcceptedEnum(ApplicationStage::class),
                'required',
            ],
        ];
    }
}
