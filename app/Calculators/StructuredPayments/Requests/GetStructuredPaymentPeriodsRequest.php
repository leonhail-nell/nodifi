<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Requests;

use App\Nodifi\Enum\Values\PaymentTerm;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class GetStructuredPaymentPeriodsRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estimatedSettlementDate' => [
                'required',
                'date',
            ],
            'paymentTerms' => [
                'required',
                new AcceptedEnum(PaymentTerm::class),
            ],
            'term' => [
                'required',
                'numeric',
                'min:1',
            ],
        ];
    }
}
