<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class SaveStageAndStatusRequest extends FormRequest
{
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
            'settlementDate' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'settlementDate' => $this->localDate('settlementDate'),
        ]);
    }
}
