<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Requests;

use App\Nodifi\Enum\RoleName;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTopSixLendersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(RoleName::GroupAppManager) ?? false;
    }

    public function rules(): array
    {
        return [
            'lenderOne' => 'string|nullable',
            'lenderTwo' => 'string|nullable',
            'lenderThree' => 'string|nullable',
            'lenderFour' => 'string|nullable',
            'lenderFive' => 'string|nullable',
            'lenderSix' => 'string|nullable',
        ];
    }
}
