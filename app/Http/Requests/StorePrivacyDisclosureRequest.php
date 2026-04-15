<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\PrivacyDisclosure;
use App\Rules\AustralianPhone;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePrivacyDisclosureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): Response|bool
    {
        if ($this->application->id !== $this->person->application_id) {
            return Response::denyAsNotFound();
        }

        return $this->user()->can('create', [
            PrivacyDisclosure::class,
            $this->application,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string'],
            'last_name' => ['required', 'string', 'min:2'],
            'email' => ['required', 'email'],
            'phone' => ['required', new AustralianPhone()],
        ];
    }
}
