<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Crm\Deals\Enum\DealRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateRelatedContactRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'dealRoles' => [
                'present',
                'array',
            ],
            'dealRoles.*' => [
                new Enum(DealRole::class),
            ],
        ];
    }
}
