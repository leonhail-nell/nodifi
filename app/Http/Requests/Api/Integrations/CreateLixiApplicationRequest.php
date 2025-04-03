<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Integrations;

use App\Enums\RequestHeader;
use App\Models\Passport\Client;
use App\Rules\ValidLixiPackage;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * @property \Laravel\Passport\Guards\TokenGuard $guard
 */
class CreateLixiApplicationRequest extends FormRequest
{
    protected Client $client;

    public function authorize(): bool
    {
        if (blank($this->header(RequestHeader::NodifiGroupId->value)) ||
            blank($this->header(RequestHeader::NodifiUserId->value))
        ) {
            throw new AuthorizationException(vsprintf('Missing `%s` or `%s` headers.', [
                RequestHeader::NodifiGroupId->value,
                RequestHeader::NodifiUserId->value,
            ]));
        }

        /** @var \Laravel\Passport\Guards\TokenGuard */
        $guard = Auth::guard('api');

        /** @var \App\Models\Passport\Client */
        $client = $guard->client();

        if ($client
            ->groups()->where('groups.id', '=', $this->header(RequestHeader::NodifiGroupId->value))
            ->whereHas('users', function ($query) {
                $query->where([
                    ['users.id', '=', $this->header(RequestHeader::NodifiUserId->value)],
                    'active' => 1,
                ]);
            })
            ->doesntExist()
        ) {
            throw new AuthorizationException('Inaccessible group or user inactive.');
        }

        return true;
    }

    public function rules(): array
    {
        return [
            /**
             * A valid Lixi package. Supported versions >= 2.6.35 and <= 2.6.74.
             *
             * @var object
             */
            'data' => [
                'required',
                'array',
                new ValidLixiPackage(),
            ],
        ];
    }
}
