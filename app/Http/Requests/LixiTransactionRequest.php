<?php

namespace App\Http\Requests;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Enums\RequestHeader;
use App\Models\Application\Group;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Enum\ReferralType as EnumReferralType;
use App\Nodifi\Lixi\Enum\SupportedTransactionType;
use App\Rules\ValidLixiPackage;
use App\User;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LixiTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // A user must have the ability to read all users, in order to be able to
        // use this endpoint. This implies Tenant App Managers and Admin users.
        return $this->user()->hasPermission('read', 'users', 'all');
    }

    public function rules(): array
    {
        return [
            'lixi' => [
                'required',
                'array',
                new ValidLixiPackage('lixi.'),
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
            'lixi.Package.Content.Application.SalesChannel.LoanWriter' => [
                'required_without:lixi.Package.Content.Application.SalesChannel.Introducer',
            ],
            'lixi.Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email' => [
                'required_without:lixi.Package.Content.Application.SalesChannel.Introducer.@IntroducerID',
                'email',
                Rule::exists('users', 'email')->where('active', 1),
            ],
            'lixi.Package.Content.Application.SalesChannel.Introducer' => [
                'required_without:lixi.Package.Content.Application.SalesChannel.LoanWriter',
            ],
            'lixi.Package.Content.Application.SalesChannel.Introducer.@IntroducerID' => [
                'nullable',
                'required_without:lixi.Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email',
                'email',
                Rule::exists('users', 'email')->where('active', 1),
            ],
            'groups.id' => [
                'required',
                'integer',
                Rule::exists('groups')->where('can_own_applications', 1),
            ],
            'users.id' => [
                'required',
                'integer',
                Rule::exists('users')->where('active', 1),
            ],
            'loans.kind' => [
                'nullable',
                Rule::in(array_keys(Loan::toArray())),
            ],
            'loans.type' => [
                'nullable',
                Rule::in(LoanType::toArray()),
            ],
            'loans.loanType' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    if (is_null(ReferralHubLoanType::tryFromName($value))) {
                        $fail('The specified loan type is invalid.');
                    }
                },
            ],
            'loans.product' => [
                'nullable',
                Rule::in(LoanProduct::toArray()),
            ],
            'loans.application_type' => [
                'nullable',
                Rule::in(ApplicationType::toArray()),
            ],
            'referralTypeId' => [
                'nullable',
                Rule::enum(EnumReferralType::class),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'lixi.Package.SchemaVersion.@LIXITransactionType.in' => 'Supported LIXI transaction types are: '.implode(', ', SupportedTransactionType::cases()),
            'lixi.Package.Content.Application.SalesChannel.LoanWriter.required_without' => 'The LoanWriter must be specified when Introducer is not set.',
            'lixi.Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email.required_without' => 'The LoanWriter email must be specified when Introducer is not set.',
            'lixi.Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email.exists' => 'The LoanWriter must exist in the Nodifi platform.',
            'lixi.Package.Content.Application.SalesChannel.Introducer.required_without' => 'The Introducer must be specified when LoanWriter is not set.',
            'lixi.Package.Content.Application.SalesChannel.Introducer.@IntroducerID.required_without' => 'The Introducer email must be specified when LoanWriter is not set.',
            'lixi.Package.Content.Application.SalesChannel.Introducer.@IntroducerID.exists' => 'The Introducer must exist in the Nodifi platform.',
            'loans.kind.in' => 'Supported loan kinds are: '.implode(', ', array_keys(Loan::toArray())),
            'loans.type.in' => 'Supported loan types are: '.implode(', ', LoanType::toArray()),
            'loans.product.in' => 'Supported loan products are: '.implode(', ', LoanProduct::toArray()),
        ];
    }

    public function requestId(): ?string
    {
        return $this->header(RequestHeader::RequestId->value);
    }

    protected function failedValidation(Validator $validator)
    {
        Log::warning("Invalid Lixi transaction request. {$validator->getMessageBag()->first()}", [
            'request-id' => $this->requestId(),
            // This could be a ValidationException or it could be some other
            // framework exception, which we should still catch for debug.
            'errors' => $validator->errors()->all(),
        ]);

        Storage::put(
            "lixi-request-{$this->requestId()}",
            Crypt::encryptString($this->getContent())
        );

        parent::failedValidation($validator);
    }

    protected function prepareForValidation()
    {
        if (filled($userId = $this->header(RequestHeader::MyCrmUserIdentifier->value))) {
            $this->merge([
                'users' => [
                    'id' => User::active()->where('mycrm_id', $userId)->value('id'),
                ],
            ]);
        }

        if (filled($groupId = $this->header(RequestHeader::MyCrmOrgIdentifier->value))) {
            $this->merge([
                'groups' => [
                    'id' => Group::where('mycrm_id', $groupId)->value('id'),
                ],
            ]);
        }

        if (filled($applicationType = $this->header(RequestHeader::NodifiApplicationType->value))) {
            $this->merge([
                'loans' => [
                    'application_type' => $applicationType,
                ],
            ]);
        }
    }
}
