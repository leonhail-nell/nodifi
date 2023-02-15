<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Concerns\AuthorizesAfterValidation;
use App\Models\Application\ConnectorType;
use App\Rules\SingleConnectorOfType;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Rule;

class StoreConnectorRequest extends FormRequest
{
    use AuthorizesAfterValidation;

    public function authorizeValidated()
    {
        // Authorize if the connector(s) are owned by user, or the user
        // has the read all users permission.
        return (string) $this->user()->id === (string) $this->input('users.0')
            || $this->user()->hasPermission('read', 'users', 'all');
    }

    public function rules()
    {
        return [
            'connector-type' => [
                'required',
                Rule::exists('connector_types', 'slug'),
                App::make(SingleConnectorOfType::class),
            ],
            'settings' => [
                'required',
                'array',
            ],
            'users' => [
                'required',
                'array',
                'size:1',
                Rule::exists('users', 'id'),
            ],
            'users.*' => [
                'integer',
            ],
        ];
    }

    public function withValidator($validator)
    {
        $this->authorizeWithValidator($validator);

        $validator->after(function (Validator $validator) {
            /** @var \App\Models\Application\ConnectorType|null */
            $connectorType = ConnectorType::active()->firstWhere('slug', $this->input('connector-type'));

            if ($validator->errors()->isEmpty()
                && ! is_null($connectorType)
                && ! $connectorType->makeCredentials($this->input('settings'))->makeTester()->test()) {
                $validator->errors()->add('settings', 'The provided lender credentials are invalid.');
            }
        });
    }

    public function connectorType(): ConnectorType
    {
        return ConnectorType::active()->firstWhere('slug', $this->input('connector-type'));
    }
}
