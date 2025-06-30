<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Requests;

use App\BankStatements\Rules\Ruleset;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBankStatementRequest extends FormRequest
{
    public function rules()
    {
        return [
            'notifyRecipient' => [
                'sometimes',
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
