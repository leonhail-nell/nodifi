<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

class GetApplicationNotesRequest extends FormRequest implements HasPagination
{
    use Paginatable;

    public function rules(): array
    {
        return [
            ...$this->paginationRules(),
        ];
    }
}
