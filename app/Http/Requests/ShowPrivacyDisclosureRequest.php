<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShowPrivacyDisclosureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): Response|bool
    {
        if ($this->application->id !== $this->person->application_id) {
            return Response::denyAsNotFound();
        }

        if (is_null($this->person->privacyDisclosure)) {
            return Response::denyAsNotFound();
        }

        return $this->user()->can('view', $this->person->privacyDisclosure);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
