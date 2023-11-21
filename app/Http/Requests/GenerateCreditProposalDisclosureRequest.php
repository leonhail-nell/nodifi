<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class GenerateCreditProposalDisclosureRequest extends FormRequest
{
    public function authorize(): Response|bool
    {
        if ($this->user()->cannot('update', [
            CreditProposalDisclosure::class,
            $this->application->creditProposalDisclosure,
        ])) {
            return Response::deny();
        }

        if (! $this->application->creditProposalDisclosure) {
            return Response::denyAsNotFound();
        }

        return true;
    }

    public function after(): array
    {
        return [
            fn (Validator $validator) => $validator->errors()->addIf(
                is_null($this->application->loan?->actual_lender_id),
                'application',
                'There is no lender selected for this application.'
            ),
        ];
    }
}
