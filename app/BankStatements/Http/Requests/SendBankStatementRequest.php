<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Requests;

use App\BankStatements\Rules\Ruleset;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendBankStatementRequest extends FormRequest
{
    public function rules()
    {
        return [
            'recipient' => [
                'required',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'sendToPhone' => [
                'boolean',
            ],
            ...Ruleset::type(),
            ...Ruleset::period(),
            ...Ruleset::business(
                $this->application
            ),
            ...Ruleset::individuals(
                $this->application
            ),
        ];
    }
}
