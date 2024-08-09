<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;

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
}
