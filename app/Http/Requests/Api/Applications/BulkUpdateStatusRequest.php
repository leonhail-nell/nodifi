<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Applications;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class BulkUpdateStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'applications' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'applications.*' => [
                'required',
                'string',
                Rule::exists(Application::class, 'guid'),
            ],
            'status' => [
                'required',
                new AcceptedEnum(ApplicationStatus::class),
            ],
            'stage' => [
                'required',
                new AcceptedEnum(ApplicationStage::class),
            ],
        ];
    }
}
