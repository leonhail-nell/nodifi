<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Widget;

use App\Http\Requests\Concerns\AuthorizesAfterValidation;
use App\Models\Application\QuoteSetting;
use App\Rules\MobilePhone;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitRequest extends FormRequest
{
    use AuthorizesAfterValidation;

    private ?QuoteSetting $quoteSetting = null;

    public function authorizeValidated()
    {
        return filled(
            User::query()
                ->accessible($this->user())
                ->find($this->quoteSetting()->user_id)
        );
    }

    public function rules(): array
    {
        return [
            'quote_id' => [
                'required',
                Rule::exists('quote_settings', 'id'),
            ],
            'selected_lender_name' => [
                'required',
                'string',
            ],
            'first_name' => [
                'required',
                'string',
            ],
            'last_name' => [
                'required',
                'string',
            ],
            'mobile_number' => [
                'required',
                'string',
                new MobilePhone(),
            ],
            'email' => [
                'required',
                'email',
            ],
        ];
    }

    public function quoteSetting(): QuoteSetting
    {
        return $this->quoteSetting ?: tap(
            QuoteSetting::findOrFail($this->quote_id),
            fn ($quoteSetting) => $this->quoteSetting = $quoteSetting
        );
    }
}
