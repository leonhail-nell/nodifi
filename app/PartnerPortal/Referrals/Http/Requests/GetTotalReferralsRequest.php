<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Models\Application\ReferralHub;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\PartnerPortal\Referrals\Enums\Interval;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetTotalReferralsRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'referralHub' => [
                'nullable',
                Rule::exists(ReferralHub::class, 'id'),
            ],
            'interval' => [
                'required',
                Rule::enum(Interval::class),
            ],
            'showOwnReferrals' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
