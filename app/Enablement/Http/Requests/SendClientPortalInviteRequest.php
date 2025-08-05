<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendClientPortalInviteRequest extends FormRequest
{
    public function rules()
    {
        return [
            'personId' => [
                'required',
                Rule::exists(Person::class, 'id'),
            ],
            'factFindEnabled' => [
                'required',
                'boolean',
            ],
        ];
    }
}
