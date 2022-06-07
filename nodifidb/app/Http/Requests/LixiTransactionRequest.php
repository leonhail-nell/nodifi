<?php

namespace App\Http\Requests;

use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Enum\SupportedTransactionType;
use App\Rules\ValidLixiPackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LixiTransactionRequest extends FormRequest
{
    public function authorize()
    {
        // User has already been authorised by application middleware at this point.
        return true;
    }

    public function rules()
    {
        return [
            'lixi' => [
                'required',
                'array',
                new ValidLixiPackage,
            ],
            'lixi.Package.SchemaVersion.@LIXITransactionType' => [
                Rule::in(SupportedTransactionType::cases()),
            ],
            'lixi.Package.SchemaVersion.@LIXIVersion' => [
                function ($attribute, $value, $fail) {
                    if (version_compare($value, '2.6.35', '<')) {
                        $fail('The minimum supported transaction version is 2.6.35');
                    }
                },
            ],
            'loans.kind' => [
                'nullable',
                Rule::in(array_keys(Loan::toArray())),
            ],
            'loans.type' => [
                'nullable',
                Rule::in(LoanType::toArray()),
            ],
            'loans.product' => [
                'nullable',
                Rule::in(LoanProduct::toArray()),
            ],
        ];
    }

    public function messages()
    {
        return [
            'lixi.Package.SchemaVersion.@LIXITransactionType.in' => 'Supported LIXI transaction types are: '.implode(', ', SupportedTransactionType::cases()),
            'loans.kind.in' => 'Supported loan kinds are: '.implode(', ', array_keys(Loan::toArray())),
            'loans.type.in' => 'Supported loan types are: '.implode(', ', LoanType::toArray()),
            'loans.product.in' => 'Supported loan products are: '.implode(', ', LoanProduct::toArray()),
        ];
    }
}
