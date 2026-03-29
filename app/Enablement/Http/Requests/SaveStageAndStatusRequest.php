<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Enums\Applications\ClosedReason;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
                'before_or_equal:tomorrow',
            ],
            'submittedDate' => [
                'nullable',
                'date',
                'before_or_equal:tomorrow',
            ],
            'approvedDate' => [
                'nullable',
                'date',
                'before_or_equal:tomorrow',
            ],
            'closedDate' => [
                'nullable',
                'date',
                'before_or_equal:tomorrow',
            ],
            'closedReason' => [
                'nullable',
                Rule::enum(ClosedReason::class),
            ],
        ];
    }
}
