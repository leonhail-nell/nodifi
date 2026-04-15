<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Requests;

use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RevokeApplicationAccessRequest extends FormRequest
{
    public function rules()
    {
        /** @var Application $application */
        $application = $this->route('application');

        return [
            'person' => [
                'required',
                'string',
                Rule::exists(Person::class, 'id'),
                Rule::exists('application_user', 'person_id')->where('application_id', $application->id),
            ],
        ];
    }
}
