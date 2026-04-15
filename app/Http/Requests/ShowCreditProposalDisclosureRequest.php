<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShowCreditProposalDisclosureRequest extends FormRequest
{
    public function authorize(): Response|bool
    {
        if (! $this->application->creditProposalDisclosure) {
            return Response::denyAsNotFound();
        }

        return $this->user()->can('view', $this->application->creditProposalDisclosure);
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
