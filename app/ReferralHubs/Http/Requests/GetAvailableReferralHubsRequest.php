<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Requests;

use App\Enums\ReferralHubs\ReferralLoanType;
use App\Http\Requests\Api\Integrations\ClientGroupFormRequest;
use App\Leads\Enum\State;
use Illuminate\Validation\Rule;

final class GetAvailableReferralHubsRequest extends ClientGroupFormRequest
{
    public function rules(): array
    {
        return [
            // Filter hubs by supported loan types for the hub
            'loan_type' => [
                'nullable',
                Rule::in(ReferralLoanType::cases()),
            ],

            // Filter hubs by operating states the hub supports
            'state' => [
                'nullable',
                Rule::in(State::cases()),
            ],
        ];
    }
}
