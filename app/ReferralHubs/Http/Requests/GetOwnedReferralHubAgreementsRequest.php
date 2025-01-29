<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

class GetOwnedReferralHubAgreementsRequest extends FormRequest implements HasPagination
{
    use Paginatable;

    public function rules(): array
    {
        return [
            'filter' => ['nullable', 'string'],
        ];
    }
}
