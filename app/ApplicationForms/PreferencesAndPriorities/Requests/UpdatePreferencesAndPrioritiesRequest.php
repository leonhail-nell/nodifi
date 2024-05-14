<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Requests;

use App\ApplicationForms\Concerns\ValidatesApplicationRequests;
use App\Enums\ConsumerAsset\CustomerPriority;
use App\Enums\LoanTerm;
use App\Enums\Settlement;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdatePreferencesAndPrioritiesRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;
    use ValidatesApplicationRequests;

    public function rules()
    {
        return [
            'preferences.preferredLoanAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'preferences.preferredBalloon' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'preferences.personalLoanReason' => [
                'nullable',
                new AcceptedEnum(PersonalLoanReason::class),
            ],
            'preferences.preferredTerm' => [
                'nullable',
                new Enum(LoanTerm::class),
            ],
            'preferences.preferredSettlement' => [
                'nullable',
                new Enum(Settlement::class),
            ],
            'preferences.preferredPayment' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'preferences.preferredFrequency' => [
                'nullable',
                Rule::in([
                    Frequency::weekly()->value,
                    Frequency::fortnightly()->value,
                    Frequency::monthly()->value,
                ]),
            ],
            'preferences.additionalPayments' => [
                'nullable',
                'boolean',
            ],
            'preferences.preferredLender' => [
                'nullable',
                'string',
                'max:255',
            ],
            'preferences.lenderReason' => [
                'nullable',
                'string',
            ],
            'priorities.customerPriorities' => [
                'nullable',
                'array',
            ],
            'priorities.customerPriorities.*' => [
                'required',
                new Enum(CustomerPriority::class),
            ],
            'priorities.otherCustomerPriorities' => [
                'nullable',
                'string',
            ],
        ];
    }

    protected function passedValidation()
    {
        $this->ensureApplicationHasLoan($this->route('application'));

        parent::passedValidation();
    }
}
