<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class SaveStageAndStatusRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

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
