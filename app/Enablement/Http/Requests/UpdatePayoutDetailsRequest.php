<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePayoutDetailsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'quoted_payout_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'quoted_payout_expiry_date' => [
                'nullable',
                'date',
            ],
            'actual_payout_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'actual_payout_date' => [
                'nullable',
                'date',
            ],
        ];
    }
}
