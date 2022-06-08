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
        if ($groupId = $this->input('groups.id')) {
            if ($this->user()->hasPermission('create', 'applications', 'all')) {
                return true;
            }

            if ($this->user()->hasPermission('create', 'applications', 'group')) {
                return $this->user()->groups()->where('id', $groupId)->exists();
            }

            return $this->user()->hasPermission('create', 'applications', 'own');
        }

        // Group was not passed, which will trigger validation failure.
        // The request is otherwise authorised to proceed from here.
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
            'groups.id' => [
                'required',
                'integer',
                Rule::exists('groups')->where('can_own_applications', 1),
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
